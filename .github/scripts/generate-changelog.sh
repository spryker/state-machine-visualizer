#!/bin/bash
set -e

# ==============================================================================
# Changelog Generation Main Script
# ==============================================================================
# This script orchestrates the changelog generation process for Spryker PRs.
# Execution flow:
#   1. Extract diffs from PR (organized by module)
#   2. Identify changed modules
#   3. Generate changelog using AI (Copilot)
#   4. Output changelog to file
# ==============================================================================

# ------------------------------------------------------------------------------
# Configuration
# ------------------------------------------------------------------------------

readonly BASE_BRANCH="master"
readonly SPRYKER_ORGS=("Spryker" "SprykerShop" "SprykerFeature")
readonly DIFFS_DIR="diffs"
readonly TEMP_DIR="temp-outputs"
readonly OUTPUT_FILE="changelog-output.md"
readonly MODULE_DIFF_SPLIT_THRESHOLD=${MODULE_DIFF_SPLIT_THRESHOLD:-1000}
readonly COPILOT_TIMEOUT=${COPILOT_TIMEOUT:-10m}

# ------------------------------------------------------------------------------
# Load Utility Functions
# ------------------------------------------------------------------------------

SCRIPT_DIR="$(dirname "$0")"
source "$SCRIPT_DIR/changelog-utils.sh"

# ------------------------------------------------------------------------------
# Main Execution
# ------------------------------------------------------------------------------

main() {
  local PR_NUMBER=$1
  local CONTEXT=$2
  local GH_TOKEN=$3
  local COPILOT_TOKEN=$4

  # Export tokens for child processes (copilot CLI needs these as env vars)
  export GH_TOKEN
  export COPILOT_TOKEN

  echo "========================================================================"
  echo "Changelog Generation for PR #$PR_NUMBER"
  echo "========================================================================"
  echo "Context: $CONTEXT"
  echo ""

  # Validate required tokens
  if [ -z "$COPILOT_TOKEN" ]; then
    echo "ERROR: COPILOT_TOKEN is required but not provided"
    echo "COPILOT_TOKEN is required for AI-powered changelog generation"
    echo ""
    echo "In GitHub Actions, ensure the secret is configured:"
    echo "  Repository Settings → Secrets and variables → Actions → COPILOT_TOKEN"
    echo ""
    exit 1
  fi
  echo ""

  echo "Step 1: Extracting diffs from PR..."
  extract_diffs "$PR_NUMBER"
  echo ""

  echo "Step 2: Setting up working directory..."
  mkdir -p "$TEMP_DIR"
  echo ""

  echo "Step 3: Identifying changed modules..."
  ORGS_WITH_CHANGES=($(get_orgs_with_changes))

  if [ ${#ORGS_WITH_CHANGES[@]} -eq 0 ]; then
    echo "  ✗ No Spryker module changes found"
    create_no_changes_output
    echo "Changelog generated successfully!"
    exit 0
  fi

  echo "Organizations with changes: ${ORGS_WITH_CHANGES[*]}"
  echo ""

  echo "Step 4: Analyzing diff size..."
  TOTAL_DIFF_LINES=$(count_total_diff_lines)
  echo "Total diff lines: $TOTAL_DIFF_LINES"
  echo ""

  echo "Step 5: Building module list..."
  MODULE_LIST_FILE="modules-list.tmp"
  build_module_list "$MODULE_LIST_FILE"
  echo "Module list created"
  echo ""

  echo "Step 6: Generating changelog with AI..."
  if ! generate_changelog_prompt "$MODULE_LIST_FILE" "$CONTEXT"; then
    echo ""
    echo "Step 7: Cleaning up after failure..."
    rm -f "$MODULE_LIST_FILE"
    cleanup
    echo ""
    echo "========================================================================"
    echo "Changelog generation FAILED!"
    echo "Fallback output: $OUTPUT_FILE"
    echo "========================================================================"
    exit 1
  fi
  echo ""

  # Step 7: Cleanup
  echo "Step 7: Cleaning up..."
  rm -f "$MODULE_LIST_FILE"
  cleanup
  echo ""

  echo "========================================================================"
  echo "Changelog generated successfully!"
  echo "Output: $OUTPUT_FILE"
  echo "========================================================================"
}

# ------------------------------------------------------------------------------
# Entry Point
# ------------------------------------------------------------------------------

# Validate arguments
if [ $# -lt 4 ]; then
  echo "Usage: $0 <pr_number> <context> <github_token> <copilot_token>"
  echo ""
  echo "Arguments:"
  echo "  pr_number      - GitHub Pull Request number"
  echo "  context        - Context for changelog generation (e.g., PR title)"
  echo "  github_token   - GitHub token for API access"
  echo "  copilot_token  - GitHub Copilot token for AI generation"
  exit 1
fi

# Run main function
main "$@"
