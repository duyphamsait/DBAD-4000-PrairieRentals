#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")/.."
PY="${PRAIRIE_PYTHON:-/Users/duypham/opt/anaconda3/bin/python}"
command -v "$PY" >/dev/null || PY=python3
exec "$PY" scripts/export.py "$@"
