#!/usr/bin/env bash

set -e
#set -x # Enable debug mode

# CodeSniffer tool
CodeSniffer() {
    set +e # Disable exit on error for this function
    local module_paths=$1
    for path in $module_paths; do
        if [[ ! -d "$path/src/" && ! -d "$path/tests/" ]]; then
            continue
        fi

        local SRC_FOLDER=''
        local TESTS_FOLDER=''
        if [[ -d "$path/src/" ]]; then
            SRC_FOLDER="$path/src/"
        fi
        if [ -d "$path/tests/" ]; then
            TESTS_FOLDER="$path/tests/"
        fi

        local RULESET="$path/phpcs.xml"
        if [ -f "$RULESET" ]; then
          output=$(run_command "vendor/bin/phpcs $path --standard=$RULESET $SRC_FOLDER $TESTS_FOLDER")
          if [ $? -ne 0 ]; then
              echo "${output}"
              EXITCODE=1
              FAILED_MODULES+=("$path")
          fi
          continue
        fi

        LEVEL=$(get_cs_configuration_option $path/tooling.yml code-sniffer level)
        if [ -z "$LEVEL" ]; then
          LEVEL=1
        fi

        local RULESET="src/Spryker/Development/rulesetStrict.xml"

        if [[ "$path" == */SprykerFeature/* ]]; then
          RULESET="src/SprykerFeature/phpcs.xml"
        elif [ $LEVEL == 1 ]; then
          RULESET="src/Spryker/Development/ruleset.xml"
        fi

        echo $(convert_path_to_module_name "$path")
        output=$(run_command "vendor/bin/phpcs $path --standard=$RULESET $SRC_FOLDER $TESTS_FOLDER")
        if [ $? -ne 0 ]; then
            echo "${output}"
            EXITCODE=1
            FAILED_MODULES+=("$path")
        fi
    done
    set -e # Re-enable exit on error after function (optional)
}

# Architecture tool
Transfer() {
    local module_paths=$1

    for path in $module_paths; do
        module_name=$(convert_path_to_module_name "$path")

        if ! run_command "vendor/bin/spryker-dev-console dev:validate-module-transfers -v -m $module_name"; then
            EXITCODE=1
            FAILED_MODULES+=("$path")
        fi
    done
}

# Architecture tool
Architecture() {
    local module_paths=$1

    for path in $module_paths; do
        module_name=$(convert_path_to_module_name "$path")

        if ! run_command "vendor/bin/console code:sniff:architecture -v -m $module_name"; then
            EXITCODE=1
            FAILED_MODULES+=("$path")
        fi
    done
}

# command to upload changed modules to cache
CacheChangedModules() {
    exit 0
}

# Cypress tool
CypressSuite() {
    IS_FEATURE_PACKAGES=1
    local groups
    groups=$(get_suite_feature_packages "$1")

    env_args=(--env "ENV_REPOSITORY_ID=suite")
    if [[ -n "$groups" ]]; then
        env_args+=( --env "CYPRESS_grepTags=$(echo "$groups" | tr ' ' ',')")
    fi

    if ! docker/sdk exec "${env_args[@]}" cypress-tests npm run cy:ci; then
        EXITCODE=1
        if [[ -n "$groups" ]]; then
            FAILED_MODULES+=($groups)
        fi
    fi
}

# Robot dynamic ui suite tool
RobotDynamicUiSuite() {
    IS_FEATURE_PACKAGES=1
    local groups
    groups=$(get_suite_feature_packages "$1")
    include="--include smoke"
    if [[ -n "$groups" ]]; then
        groups="default-run-feature $groups"
        include="--include smokeAND${groups// / --include smokeAND} "
    fi

    echo "Running pabot: docker/sdk exec robot-framework pabot --processes $(nproc) --testlevelsplit --listener resources/libraries/failure_detail_listener.py -v env:ui_suite -v docker:True -v headless:true -v ignore_console:false -v dms:true -d results/dynamic_set --exclude skip-due-to-issueORskip-due-to-refactoringORstatic-set --runemptysuite ${include} -s '*'.tests.parallel_ui.suite ."
    if ! docker/sdk exec robot-framework pabot --processes $(nproc) --testlevelsplit --listener resources/libraries/failure_detail_listener.py -v env:ui_suite -v docker:True -v headless:true -v ignore_console:false -v dms:true -d results/dynamic_set --exclude skip-due-to-issueORskip-due-to-refactoringORstatic-set --runemptysuite ${include} -s '*'.tests.parallel_ui.suite .; then
        EXITCODE=1
        if [[ -n "$groups" ]]; then
            FAILED_MODULES+=($groups)
        fi
    fi
}

# Robot static ui suite tool
RobotStaticUiSuite() {
    IS_FEATURE_PACKAGES=1
    local groups
    groups=$(get_suite_feature_packages "$1")

    include="--include static-setANDsmoke"
    if [[ -n "$groups" ]]; then
        groups="default-run-feature $groups"
        include="--include static-setANDsmokeAND${groups// / --include static-setANDsmokeAND} "
    fi

    echo "Running pabot: docker/sdk exec robot-framework robot --listener resources/libraries/failure_detail_listener.py -v env:ui_suite -v docker:True -v headless:true -v ignore_console:false -v dms:true -d results/static_set --exclude skip-due-to-issueORskip-due-to-refactoring --runemptysuite ${include} -s '*'.tests.parallel_ui.suite ."
    if ! docker/sdk exec robot-framework robot --listener resources/libraries/failure_detail_listener.py -v env:ui_suite -v docker:True -v headless:true -v ignore_console:false -v dms:true -d results/static_set --exclude skip-due-to-issueORskip-due-to-refactoring --runemptysuite ${include} -s '*'.tests.parallel_ui.suite .; then
        EXITCODE=1
        if [[ -n "$groups" ]]; then
            FAILED_MODULES+=($groups)
        fi
    fi
}

# Robot api suite tool
RobotApiSuite() {
    IS_FEATURE_PACKAGES=1
    local groups
    groups=$(get_suite_feature_packages "$1")
    include=""
    if [[ -n "$groups" ]]; then
        groups="default-run-feature $groups"
        include="--include ${groups// /OR}"
    fi

    echo "Running pabot: docker/sdk exec robot-framework robot --listener resources/libraries/failure_detail_listener.py -v env:api_suite -v dms:true -v docker:true -d results --runemptysuite --exclude skip-due-to-issueORskip-due-to-refactoring ${include} -s '*'.tests.api.suite ."
    if ! docker/sdk exec robot-framework robot --listener resources/libraries/failure_detail_listener.py -v env:api_suite -v dms:true -v docker:true -d results --runemptysuite --exclude skip-due-to-issueORskip-due-to-refactoring ${include} -s '*'.tests.api.suite .; then
        EXITCODE=1
        if [[ -n "$groups" ]]; then
            FAILED_MODULES+=($groups)
        fi
    fi
}

# Codeception tool
Codeception() {
    local module_paths=$1
    local option=$2
    [[ "$option" == "null" ]] && option=""

    for path in $module_paths; do
        if [[ ! -f "$path/codeception.yml" ]]; then
            continue
        fi
        if ! run_command "vendor/bin/codecept run -c $path $option" "$(basename "$path")"; then
            EXITCODE=1
            FAILED_MODULES+=("$path")
        fi
    done
}

# PhpStan tool
PhpStan() {
    local module_paths=$1

    mkdir -p ./data/.ci/phpstan

    for path in $module_paths; do
        # Check if there are any PHP files in the src directory
        if [[ -z "$(find "$path/src" -name '*.php' -type f 2>/dev/null | head -n 1)" ]]; then
            echo "----------------------------------------------------------------------------------------------------"
            echo "Module: $(basename "$path")"
            echo "Skipping PHPStan: No PHP files found in $path/src"
            echo "----------------------------------------------------------------------------------------------------"
            continue
        fi
        
        local neonFiles=()
        local level=7
        local pathToMergedNeon="data/.ci/phpstan/phpstan-temp-$(basename "$path" | tr '[:upper:]' '[:lower:]').neon"

        if [[ -f "$path/phpstan.neon" ]]; then
            neonFiles+=("$path/phpstan.neon")
            if grep -qE '^\s*level\s*:' "$path/phpstan.neon"; then
              level=$(grep -E '^\s*level\s*:' "$path/phpstan.neon" | sed -E 's/.*level\s*:\s*//')
            fi
        fi
        if [[ -f "$path/../../phpstan.neon" ]]; then
            neonFiles+=("$path/../../phpstan.neon")
            if grep -qE '^\s*level\s*:' "$path/../../phpstan.neon"; then
              level=$(grep -E '^\s*level\s*:' "$path/../../phpstan.neon" | sed -E 's/.*level\s*:\s*//')
            fi
        fi
        # create neon file to merge vendor config and module one
        {
          echo "includes:"
          for file in "${neonFiles[@]}"; do
            echo "    - ../../../$file"
          done
        } > "$pathToMergedNeon"
        chmod +r $pathToMergedNeon

        if ! run_command "vendor/bin/phpstan analyze --memory-limit=4000M --no-progress -c $pathToMergedNeon  $path/src -l $level" "$(basename "$path")"; then
            EXITCODE=1
            FAILED_MODULES+=("$path")
        fi
    done
}

convert_path_to_module_name() {
    local path=$1

    echo "$path" | sed 's|^src/||; s|/|.|'
}

parse_diff_output() {
    awk '
        /"name": *"spryker[^"]*\/[^"]+"/ {
            name_found = 1
            package_name = ""
            if ($0 ~ /"name": *"([^"]+)"/) {
                split($0, parts, "\"")
                package_name = parts[4]
            }
        }
        /"reference": *"[^"]+"/ && name_found {
            if ($0 ~ /"reference": *"([^"]+)"/) {
                split($0, parts, "\"")
                reference = parts[4]
                print package_name
            }
            name_found = 0
        }
    '
}

#returns all feature packages from changed modules for Suite repo
get_suite_feature_packages() {
        local module_paths=$1
        local packages=()

        for module_path in $module_paths; do
            if [[ -f "$module_path/composer.json" ]]; then
                pkg=$(jq -r '.name' "$module_path/composer.json")

                 if [[ "$pkg" == spryker-feature* ]]; then
                    continue
                fi
                packages+=("$pkg")
            fi
        done

        local packages_str="${packages[*]}"
        local api_url="https://release.spryker.com/feature-packages.txt"
        local groups=$(curl -s -X POST "$api_url" -H "Content-Type: text/plain" -d "$packages_str")

        echo $groups
}

# Returns all changed packages that starts from spryker*
get_changed_packages_on_project_level() {
      # Processing staged changes
      git diff --cached composer.lock | parse_diff_output
      # Processing changes in work directory
      git diff composer.lock | parse_diff_output
      # Processing diff with master
      git diff "$(git merge-base master HEAD)"...HEAD -- composer.lock | parse_diff_output
}

convert_package_name_to_camel_case() {
    local package_name=$1
    local org repo
    IFS='/' read -r org repo <<< "$package_name"
    org=$(echo "$org" | awk -F'[-_]' '{OFS=""; for(i=1;i<=NF;i++) $i=toupper(substr($i,1,1)) tolower(substr($i,2)); print}')
    repo=$(echo "$repo" | awk -F'[-_]' '{OFS=""; for(i=1;i<=NF;i++) $i=toupper(substr($i,1,1)) tolower(substr($i,2)); print}')
    echo "${org}.${repo}"
}

# Change PackageName to package-name format
to_kebab_case() {
  echo "$1" \
    | sed -E 's/([a-z0-9])([A-Z])/\1-\2/g' \
    | sed -E 's/([A-Z]+)([A-Z][a-z])/\1-\2/g' \
    | tr '[:upper:]' '[:lower:]'
}

# Extract changed packages from nonsplit repos
extract_modules_from_nonsplit_repo() {
  local package=$1
  local module_directory=$2
  MODULES=$(git -C ./vendor/${package} diff --name-only --diff-filter=ACMRTUXB master... | grep "^$module_directory\/" | cut -d "/" -f2- | cut -d "/" -f1 | sort | uniq)
  for module in $MODULES
        do
            echo "${package#*/}/$(to_kebab_case $module)"
        done
  wait
}

# Extract changed module paths from nonsplit repos
extract_module_paths_from_nonsplit_repo() {
  echo $(git diff --name-only --diff-filter=ACMRTUXB origin/master... | grep "^$1/" | cut -d "/" -f1-3 | sort -u)
}

# Returns changed Spryker packages for the project
get_changed_package_paths() {
    local changedPackages=();
    for packageNoneSplit in $(extract_module_paths_from_nonsplit_repo "src"); do
        if [[ ! -d "$packageNoneSplit" ]]; then
            continue
        fi
        changedPackages+=("$packageNoneSplit")
    done

    echo "${changedPackages[@]}" | tr ' ' '\n' | sort | uniq
}
# Save file with changed module paths
create_file_with_changed_module_paths() {
    local filePath=$1
    paths=$(get_changed_package_paths)
    mkdir -p ./data/.ci
    if (( ${#paths[@]} > 0 )); then
        printf "%s\n" "${paths[@]}" > $filePath
    else
        : > $filePath
    fi
}

# Get CodeSniffer configuration option from tooling.yml
get_cs_configuration_option() {
   local tool=$2
   local option=$3
   local space='[[:space:]]*' key='[a-zA-Z0-9_]*' fs=$(echo @|tr @ '\034')
   sed -ne "s|^\($space\)\($key\)$space:$space\"\(.*\)\"$space\$|\1$fs\2$fs\3|p" \
        -e "s|^\($space\)\($key\)$space:$space\(.*\)$space\$|\1$fs\2$fs\3|p"  $1 |
   awk -F$fs '{
      indent = length($1)/2;
      vname[indent] = $2;
      for (i in vname) {if (i > indent) {delete vname[i]}}
         if (length($3) > 0 && "'$option'" == $3) {
            printf("%s\n", $value);
         }
   }'
}

# Read modules from file with offset and limit if they're provided
get_core_command_list() {
    local organization=$1
    local offset=$2
    local limit=$3
    local file="./data/.ci/changed_module_paths.txt"

    if [ ! -f "./data/.ci/changed_module_paths.txt" ] || (( !ENABLE_CACHE )); then
        create_file_with_changed_module_paths "$file"
    fi

    if [[ ! -s "$file" ]]; then
        printf ""
        return
    fi

    local all_paths=()

    if [[ "$organization" == "all" ]]; then
        mapfile -t all_paths < <(grep -E '^src/(Spryker|SprykerShop|SprykerFeature)/' "$file")
    else
        local path_prefix=""
        case "$organization" in
            Spryker)
                path_prefix="src/Spryker"
                ;;
            SprykerShop)
                path_prefix="src/SprykerShop"
                ;;
            SprykerFeature)
                path_prefix="src/SprykerFeature"
                ;;
            *)
                echo "❌ Unknown organization: '$organization'. Available: Spryker, SprykerShop, SprykerFeature, all" >&2
                return 1
                ;;
        esac

        while IFS= read -r line; do
            if [[ "$line" == "$path_prefix/"* ]] && [[ -d "$line" ]]; then
                all_paths+=("$line")
            fi
        done < "$file"
    fi

    local start_index=0
    local end_index=${#all_paths[@]}

    if [[ "$offset" != "null" ]]; then
        start_index=$((offset - 1))
    fi

    if [[ "$limit" != "null" ]]; then
        end_index=$((start_index + limit))
        if (( end_index > ${#all_paths[@]} )); then
            end_index=${#all_paths[@]}
        fi
    fi

    local paginated_paths=()
    for ((i = start_index; i < end_index; i++)); do
        if (( i >= 0 && i < ${#all_paths[@]} )); then
            paginated_paths+=("${all_paths[i]}")
        fi
    done

    printf '%s\n' "${paginated_paths[@]}"
}

run_command() {
    printf '%*s\n' "100" '' | tr ' ' '-'
    printf 'Module: %s\nCommand: %s\n' "$2" "$1"
    printf '%*s\n' "100" '' | tr ' ' '-'
    php -d memory_limit=-1 $1
}

EXITCODE=0
FAILED_MODULES=()
IS_FEATURE_PACKAGES=0
ENABLE_CACHE=0

command="$1"
organization="$2" # Spryker, SprykerShop, SprykerFeature, all
offset="${3:-null}"
limit="${4:-null}"
option="${5:-null}"

if [[ -z "$1" ]]; then
  echo "Error: command $0 [organisation] [offset] [limit] is missing."
  exit 1
fi
if ! declare -f "$command" > /dev/null; then
  echo "Error: the command tool '$command' is not found. Available: PhpStan, Codeception, RobotDynamicUiSuite, Transfer, Architecture, RobotStaticUiSuite, CodeSniffer."
  exit 1
fi

for arg in "$@"; do
  case $arg in
    --enableChange)
      ENABLE_CACHE=1
      ;;
  esac
done

module_paths=$(get_core_command_list "$organization" "$offset" "$limit")
echo "----------------------------------------------------------------------------------------------------"
echo "Running: $command"
echo "----------------------------------------------------------------------------------------------------"
"$command" "$module_paths" "$option"

mapfile -t array_modules < <(echo "$module_paths" | grep -v '^$')

echo "📦 ${#array_modules[@]} touched module(s)."

echo "✅ Checked module(s):"
for module in "${array_modules[@]}"; do
    echo "- $module"
done

if [ ${#FAILED_MODULES[@]} -gt 0 ]; then

  if (( IS_FEATURE_PACKAGES )); then
      echo "📦 ${#FAILED_MODULES[@]} touched feature(s)."
    echo "❌ The following feature(s) failed (See details above):"
  else
    echo "❌ The following module(s) failed:"
  fi
  for module in "${FAILED_MODULES[@]}"; do
    echo " - $module"
  done
elif [ -n "$array_modules" ]; then
  echo "✅ All module(s) passed."
fi

exit $EXITCODE
