#!/usr/bin/env sh
set -eu
PYTHON_BIN="${PLAYWRIGHT_PYTHON:-python3}"
"$PYTHON_BIN" -c 'import playwright' 2>/dev/null || {
  echo 'Playwright Python package is required. Install Playwright and Chromium, or set PLAYWRIGHT_PYTHON to that Python interpreter.' >&2
  exit 2
}
"$PYTHON_BIN" tests/e2e/playground.py
exec "$PYTHON_BIN" tests/e2e/public_client.py
