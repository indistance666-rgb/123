#!/usr/bin/env bash
set -euo pipefail

HOST="${1:-127.0.0.1}"
PORT="${2:-8080}"
MODE="${3:-once}" # once | serve

echo "Starting PHP preview server at http://${HOST}:${PORT}/index.php"
php -S "${HOST}:${PORT}" >/tmp/php-preview.log 2>&1 &
PID=$!

cleanup() {
  if kill -0 "${PID}" >/dev/null 2>&1; then
    kill "${PID}" >/dev/null 2>&1 || true
  fi
}
trap cleanup EXIT INT TERM

sleep 1
printf '\n=== Preview: first 30 lines of rendered HTML ===\n'
curl -s "http://${HOST}:${PORT}/index.php" | head -n 30

printf '\nPID: %s\n' "${PID}"
echo "Log: /tmp/php-preview.log"

if [[ "${MODE}" == "serve" ]]; then
  echo "Serving continuously. Press Ctrl+C to stop."
  wait "${PID}"
fi
