#!/usr/bin/env bash

get_changed_php_files() {
    local all_paths
    all_paths=($(git diff $(git merge-base HEAD master) --name-only | grep '\.php$'))

    local filtered_paths=()
    for path in "${all_paths[@]}"; do
        if [ -f "$path" ]; then
            filtered_paths+=("$path")
        fi
    done

    echo "${filtered_paths[@]}"
}

validate_paths() {
    local paths=("$@")

    echo "$ docker/sdk cli vendor/bin/phpcbf --standard=src/Spryker/Development/ruleset.xml -p -s --extensions=php ..."
    docker/sdk cli vendor/bin/phpcbf --standard=src/Spryker/Development/ruleset.xml -p -s --extensions=php "${paths[@]}"

    echo ""
    echo "$ docker/sdk cli vendor/bin/phpcs --standard=src/Spryker/Development/ruleset.xml -p -s --extensions=php ..."
    docker/sdk cli vendor/bin/phpcs --standard=src/Spryker/Development/ruleset.xml -p -s --extensions=php "${paths[@]}"

    # Filter out test files
    local filtered_paths=()
    for path in "${paths[@]}"; do
        if [[ ! "$path" =~ /tests/ ]]; then
            filtered_paths+=("$path")
        fi
    done
    paths=("${filtered_paths[@]}")

    echo ""
    echo "$ docker/sdk cli vendor/bin/phpmd ... text vendor/spryker/architecture-sniffer/src/ruleset.xml --minimumpriority 2"
    docker/sdk cli vendor/bin/phpmd "${paths[*]}" text vendor/spryker/architecture-sniffer/src/ruleset.xml --minimumpriority 2

    echo ""
    echo "$ docker/sdk cli vendor/bin/phpstan analyse ... -l 8 -c phpstan.neon"
    docker/sdk cli vendor/bin/phpstan analyse "${paths[@]}" -l 8 -c phpstan.neon
}


paths=($(get_changed_php_files))

echo "Validating the following paths:"
for path in "${paths[@]}"; do
    echo "  - $path"
done
echo ""

validate_paths "${paths[@]}"
