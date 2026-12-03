#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

# build-i18n.py needs bs4: prefer the Markdown venv (build-markdown.sh creates it).
PY=python3
[[ -x .venv-markdown/bin/python ]] && PY=.venv-markdown/bin/python

echo "1/6 translations"; "$PY" scripts/build-i18n.py
echo "2/6 schema";       python3 scripts/schema.py
echo "3/6 markdown";     bash scripts/build-markdown.sh
echo "4/6 llms";         python3 scripts/build-llms.py
echo "5/6 agent files";  python3 scripts/build-agent-files.py
echo "6/6 tests"

if [[ -x .venv-markdown/bin/python && -d tests ]]; then
  .venv-markdown/bin/python -m unittest discover -s tests
fi
