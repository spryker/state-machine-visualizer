#!/bin/bash
set -e

readonly SPRYKER_ORGS=("Spryker" "SprykerShop" "SprykerFeature")
readonly DIFFS_DIR="diffs"
readonly TEMP_DIR="temp-outputs"
readonly OUTPUT_FILE="changelog-output.md"
readonly MODULE_DIFF_SPLIT_THRESHOLD=${MODULE_DIFF_SPLIT_THRESHOLD:-1000}  # Lines threshold for splitting module diffs
readonly COPILOT_TIMEOUT=${COPILOT_TIMEOUT:-10m}  # Timeout for copilot command (default: 10 minutes)

split_large_module_diff() {
  local org=$1
  local module=$2
  local merge_base=$3
  local head_ref=$4

  local diff_file="$DIFFS_DIR/$org/$module.diff"

  git diff $merge_base origin/$head_ref -- "src/$org/$module/" \
    ':!**/tests/**' ':!**/Tests/**' ':!**/_support/**' \
    > "$diff_file"

  local line_count=$(wc -l < "$diff_file")

  # If the diff is too big - this leads Copilot to read infinitely in the loop
  if [ "$line_count" -gt "$MODULE_DIFF_SPLIT_THRESHOLD" ]; then
    echo "    ⚠ Large diff ($line_count lines), splitting by file..."

    local changed_files=$(git diff --name-only $merge_base origin/$head_ref -- "src/$org/$module/" \
      ':!**/tests/**' ':!**/Tests/**' ':!**/_support/**')

    local part=1
    for file in $changed_files; do
      local part_file="$DIFFS_DIR/$org/$module.part$part.diff"
      git diff $merge_base origin/$head_ref -- "$file" > "$part_file"

      local part_lines=$(wc -l < "$part_file")
      if [ "$part_lines" -gt 0 ]; then
        echo "      Part $part: $(basename $file) ($part_lines lines)"
        ((part++))
      else
        rm -f "$part_file"
      fi
    done

    rm -f "$diff_file"
  fi
}

extract_diffs() {
  local pr_number=$1

  echo "Extracting diffs for PR #$pr_number"

  local base_branch=$(gh pr view $pr_number --json baseRefName -q .baseRefName)
  local head_ref=$(gh pr view $pr_number --json headRefName -q .headRefName)

  echo "Base branch: $base_branch"
  echo "Head ref: $head_ref"

  echo "Fetching latest changes..."
  git fetch origin $base_branch $head_ref --depth=100 2>/dev/null || git fetch origin $base_branch $head_ref

  local merge_base=$(git merge-base origin/$base_branch origin/$head_ref)

  echo "Splitting diffs by module..."

  for ORG in "${SPRYKER_ORGS[@]}"; do
    mkdir -p "$DIFFS_DIR/$ORG"
  done

  for ORG in "${SPRYKER_ORGS[@]}"; do
    local modules=$(git diff --name-only $merge_base origin/$head_ref -- "src/$ORG/" | \
      awk -F/ '{if ($1=="src" && $3!="") print $3}' | sort -u)

    for MODULE in $modules; do
      if [ -n "$MODULE" ]; then
        echo "  - Extracting diff for $ORG/$MODULE (excluding tests)"
        split_large_module_diff "$ORG" "$MODULE" "$merge_base" "$head_ref"
      fi
    done
  done

  echo "Diff extraction complete"
}

get_orgs_with_changes() {
  local orgs=()
  for ORG in "${SPRYKER_ORGS[@]}"; do
    if [ -d "$DIFFS_DIR/$ORG" ] && [ -n "$(ls -A $DIFFS_DIR/$ORG/*.diff 2>/dev/null)" ]; then
      orgs+=("$ORG")
    fi
  done
  echo "${orgs[@]}"
}

count_total_diff_lines() {
  find "$DIFFS_DIR" -name "*.diff" -exec wc -l {} + | tail -1 | awk '{print $1}'
}

build_module_list() {
  local module_list_file="$1"
  local temp_list=$(mktemp)

  for ORG in "${ORGS_WITH_CHANGES[@]}"; do
    for DIFF_FILE in "$DIFFS_DIR/$ORG"/*.diff; do
      if [ -f "$DIFF_FILE" ]; then
        local module=$(basename "$DIFF_FILE" .diff)
        # Remove .partN suffix if present
        module=$(echo "$module" | sed 's/\.part[0-9]*$//')
        echo "$ORG/$module" >> "$temp_list"
      fi
    done
  done

  # Remove duplicates and format with bullet points
  sort -u "$temp_list" | sed 's/^/- /' > "$module_list_file"
  rm -f "$temp_list"
}

prepare_prompt() {
  local template_file=$1
  local output_file=$2
  local module_list_file=$3
  local context=$4

  cp "$template_file" "$output_file"

  if [ -n "$module_list_file" ]; then
    sed -i.bak "/{ModuleList}/r $module_list_file" "$output_file"
    sed -i.bak "/{ModuleList}/d" "$output_file"
  fi

  local context_file="context.tmp"
  echo "$context" > "$context_file"
  sed -i.bak "/{ProvidedContext}/r $context_file" "$output_file"
  sed -i.bak "/{ProvidedContext}/d" "$output_file"

  rm -f "$context_file" "$output_file.bak"
}

run_copilot() {
  local prompt_file=$1
  local output_name=$2
  local start_pattern=$3

  # Check if timeout command is available (Linux/CI has it, macOS might not)
  local timeout_cmd=""
  if command -v timeout &> /dev/null; then
    timeout_cmd="timeout $COPILOT_TIMEOUT"
    echo "  - Calling Copilot (timeout: $COPILOT_TIMEOUT)..."
  else
    echo "  - Calling Copilot (no timeout - not available on this system)..."
  fi
  echo "  - Token set: ${COPILOT_TOKEN:+yes}"

  # Make instruction files accessible from current directory
  local cwd=$(pwd)

  cd "$cwd" && \
  TMPDIR="$cwd/$TEMP_DIR" TMP="$cwd/$TEMP_DIR" TEMP="$cwd/$TEMP_DIR" \
    COPILOT_GITHUB_TOKEN=$COPILOT_TOKEN $timeout_cmd copilot -p "$(cat $prompt_file)" \
    --allow-tool 'shell(ls)' \
    --allow-tool 'shell(cat)' \
    --allow-tool 'shell(find)' \
    --allow-tool 'shell(wc)' \
    --allow-tool 'shell(grep)' \
    2>&1 | tee "$TEMP_DIR/${output_name}-full.md"

  local exit_code=${PIPESTATUS[0]}

  if [ $exit_code -eq 124 ]; then
    echo "  ✗ Copilot execution timed out after $COPILOT_TIMEOUT"
    return 124
  elif [ $exit_code -ne 0 ]; then
    echo "  ✗ Copilot execution failed with exit code $exit_code"
    if grep -q "missing finish_reason" "$TEMP_DIR/${output_name}-full.md" 2>/dev/null; then
      echo "  ⚠️  API error: Response was incomplete. This may be due to request size or timeout."
      echo "  💡 Tip: Try reducing the PR size or splitting into smaller changes."
    fi
    return $exit_code
  fi

  # Extract only the relevant content
  awk "/$start_pattern/,0" "$TEMP_DIR/${output_name}-full.md" | \
    sed '/^Total usage est:/,$d' | \
    sed '/^Total duration/,$d' | \
    sed '/^Usage by model:/,$d' | \
    sed ':a;N;$!ba;s/```\s*\n\s*```\s*$/```/g' > "$TEMP_DIR/${output_name}.md"

  rm -f "$TEMP_DIR/${output_name}-full.md"

  return 0
}

generate_changelog_single_prompt() {
  local module_list_file=$1
  local context=$2

  echo "=== Generating Complete Changelog (single prompt) ==="

  local combined_prompt="prompt-combined.txt"

  echo "  - Preparing combined prompt..."
  prepare_prompt ".github/prompt-templates/combined-changelog-template.txt" "$combined_prompt" "$module_list_file" "$context"

  echo ""
  echo "  --- Combined Prompt ---"
  cat "$combined_prompt"
  echo "  --- End of Prompt ---"
  echo ""

  run_copilot "$combined_prompt" "combined-output" '^####.*Release Table'
  local exit_code=$?

  rm -f "$combined_prompt"

  echo ""
  if [ $exit_code -ne 0 ]; then
    echo "  ✗ Changelog generation failed with exit code: $exit_code"
    echo "  📝 Creating fallback changelog with module list..."
    echo "# Changelog" > "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    echo "⚠️ **Automated changelog generation failed. Please review changes manually.**" >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    echo "## Modified Modules" >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    cat "$module_list_file" >> "$OUTPUT_FILE"
    echo "" >> "$OUTPUT_FILE"
    echo "**Context:** $context" >> "$OUTPUT_FILE"
  else
    echo "  ✓ Changelog generated"
    cp "$TEMP_DIR/combined-output.md" "$OUTPUT_FILE"
  fi
  echo ""
}


PR_NUMBER=$1
CONTEXT=$2

echo "Generating changelog for PR #$PR_NUMBER"
echo "Context: $CONTEXT"

extract_diffs $PR_NUMBER

mkdir -p "$TEMP_DIR"

ORGS_WITH_CHANGES=($(get_orgs_with_changes))

if [ ${#ORGS_WITH_CHANGES[@]} -eq 0 ]; then
  echo "  ✗ No Spryker module changes found"
  echo "# Changelog" > "$OUTPUT_FILE"
  echo "" >> "$OUTPUT_FILE"
  echo "No Spryker module changes detected in this PR." >> "$OUTPUT_FILE"
  echo "Changelog generated successfully!"
  exit 0
fi

echo "Organizations with changes: ${ORGS_WITH_CHANGES[*]}"

TOTAL_DIFF_LINES=$(count_total_diff_lines)
echo "Total diff lines: $TOTAL_DIFF_LINES"
echo ""

echo "  - Building module list..."
MODULE_LIST_FILE="modules-list.tmp"
build_module_list "$MODULE_LIST_FILE"

generate_changelog_single_prompt "$MODULE_LIST_FILE" "$CONTEXT"

rm -f "$MODULE_LIST_FILE"

echo "Cleaning up temporary files..."
rm -rf "$DIFFS_DIR/"
rm -f prompt-*.txt

echo "Changelog generated successfully!"
