#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

# build-i18n.py needs bs4: prefer the Markdown venv (build-markdown.sh creates it).
PY=python3
[[ -x .venv-markdown/bin/python ]] && PY=.venv-markdown/bin/python

echo "1/7 stack icons";  "$PY" scripts/sync_stack_icons.py
echo "2/7 translations"; "$PY" scripts/build-i18n.py
echo "3/7 schema";       python3 scripts/schema.py
echo "4/7 markdown";     bash scripts/build-markdown.sh
echo "5/7 llms";         python3 scripts/build-llms.py
echo "6/7 agent files";  python3 scripts/build-agent-files.py
echo "7/7 tests"

if [[ -x .venv-markdown/bin/python && -d tests ]]; then
  .venv-markdown/bin/python -m unittest discover -s tests
fi
