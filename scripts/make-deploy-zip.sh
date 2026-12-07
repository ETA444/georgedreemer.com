#!/usr/bin/env bash
# Build a cPanel extract zip from repo files, with paths as they live under
# public_html. Upload the zip into public_html in File Manager, then Extract
# (overwrite) and delete the zip on the server.
#
#   bash scripts/make-deploy-zip.sh HEAD~19
#   bash scripts/make-deploy-zip.sh dev_html/nl build/markdown/llms-full.txt
#   bash scripts/make-deploy-zip.sh -o ~/Desktop/gd-deploy.zip HEAD~3
#
# Git ranges are from that rev to HEAD (HEAD~N means the last N commits).
# A A..B range is used as-is. Directories are included recursively.
#
# Only files that have a public_html path are packed. English Home
# (dev_html/index.html), .htaccess, and ncsitebuilder/ are skipped: those
# belong to Site Builder, not a File Manager extract.
set -euo pipefail

ROOT="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

OUT="${HOME}/Desktop/gd-deploy.zip"
LIST=()

usage() {
  sed -n '2,16p' "$0" | sed 's/^# \?//'
  exit 2
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    -h|--help) usage ;;
    -o|--output)
      [[ $# -ge 2 ]] || usage
      OUT="$2"
      shift 2
      ;;
    --)
      shift
      LIST+=("$@")
      break
      ;;
    -*)
      echo "unknown option: $1" >&2
      usage
      ;;
    *)
      LIST+=("$1")
      shift
      ;;
  esac
done

if [[ ${#LIST[@]} -eq 0 ]]; then
  echo "pass a git range (HEAD~N or A..B) or a list of repo files" >&2
  usage
fi

is_git_rev() {
  local spec="$1"
  [[ -e $spec ]] && return 1
  git rev-parse --verify --quiet "$spec^{commit}" >/dev/null 2>&1
}

collect_sources() {
  local item range
  for item in "${LIST[@]}"; do
    if [[ $item == *..* ]]; then
      range="$item"
    elif is_git_rev "$item"; then
      range="${item}..HEAD"
    else
      range=""
    fi
    if [[ -n $range ]]; then
      git diff --name-only --diff-filter=ACMR "$range"
    elif [[ -d $item ]]; then
      find "$item" -type f \
        ! -name '.DS_Store' ! -name '._*' ! -name '*.bak'
    elif [[ -f $item ]]; then
      printf '%s\n' "$item"
    else
      echo "not a file, directory, or git revision: $item" >&2
      exit 1
    fi
  done
}

# Map a repo path to a path relative to public_html. Prints nothing to skip.
server_path() {
  local f="$1"
  case "$f" in
    dev_html/index.html)
      echo "skip (Site Builder owns Home): $f" >&2
      return 1
      ;;
    seo/htaccess|.htaccess|public_html/.htaccess)
      echo "skip (Site Builder / server rewrite file): $f" >&2
      return 1
      ;;
    public_html/ncsitebuilder/*|ncsitebuilder/*)
      echo "skip (Site Builder runtime): $f" >&2
      return 1
      ;;
    dev_html/*)
      printf '%s\n' "${f#dev_html/}"
      ;;
    build/markdown/*)
      printf '%s\n' "${f#build/markdown/}"
      ;;
    build/agent/cv.json)
      printf '%s\n' "cv.json"
      ;;
    build/agent/faq.md)
      printf '%s\n' "faq.md"
      ;;
    seo/robots.txt|seo/llms.txt)
      printf '%s\n' "${f#seo/}"
      ;;
    public_html/*)
      printf '%s\n' "${f#public_html/}"
      ;;
    *)
      echo "skip (no public_html path): $f" >&2
      return 1
      ;;
  esac
}

SOURCES=()
while IFS= read -r _line; do
  [[ -n $_line ]] && SOURCES+=("$_line")
done < <(collect_sources | sed '/^$/d' | sort -u)

STAGE="$(mktemp -d "${TMPDIR:-/tmp}/gd-deploy.XXXXXX")"
trap 'rm -rf "$STAGE"' EXIT

PACKED=0
SKIPPED=0
declare -a DEST_LIST=()

for src in "${SOURCES[@]}"; do
  dest=""
  if ! dest="$(server_path "$src")"; then
    SKIPPED=$((SKIPPED + 1))
    continue
  fi
  if [[ -z $dest || $dest == *..* || $dest == /* ]]; then
    echo "refusing unsafe server path for $src: $dest" >&2
    exit 1
  fi
  if [[ ! -f $src ]]; then
    echo "skip (missing locally): $src" >&2
    SKIPPED=$((SKIPPED + 1))
    continue
  fi
  mkdir -p "$STAGE/$(dirname "$dest")"
  cp -X "$src" "$STAGE/$dest" 2>/dev/null || cp "$src" "$STAGE/$dest"
  DEST_LIST+=("$dest")
  PACKED=$((PACKED + 1))
done

if [[ $PACKED -eq 0 ]]; then
  echo "nothing to pack" >&2
  exit 1
fi

mkdir -p "$(dirname "$OUT")"
rm -f "$OUT"
(
  cd "$STAGE"
  COPYFILE_DISABLE=1 zip -r -X "$OUT" . >/dev/null
)

# Summary on stdout; unzip -l is left to the caller if they want the full list.
echo "wrote $OUT"
echo "packed $PACKED file(s), skipped $SKIPPED"
echo "extract inside public_html (overwrite), then delete the zip on the server"
printf '%s\n' "${DEST_LIST[@]}" | awk -F/ '
  NF==1 { root++ }
  NF>1 && !seen[$1]++ { dirs[++n]=$1 }
  END {
    printf "top-level: "
    for (i=1;i<=n;i++) printf "%s%s", dirs[i], (i<n?", ":"")
    if (root) printf "%s%d file(s) at zip root", (n?", ":""), root
    print ""
  }'
ls -lh "$OUT" | awk '{print "size: "$5}'
