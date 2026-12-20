#!/usr/bin/env bash
# Run WP-CLI inside the Docker stand and translate host paths to container paths.
set -euo pipefail

TESTS_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
COMPOSE_FILE="${MUDRAVA_COMPOSE_FILE:-$TESTS_DIR/docker-compose.stand.yml}"
args=()

while [[ $# -gt 0 ]]; do
    arg="$1"
    shift

    case "$arg" in
        --path=*)
            args+=("--path=/var/www/html")
            ;;
        --path)
            if [[ $# -gt 0 ]]; then
                shift
            fi
            args+=("--path=/var/www/html")
            ;;
        *)
            args+=("$arg")
            ;;
    esac
done

exec docker compose -f "$COMPOSE_FILE" run --rm --no-deps cli "${args[@]}"
