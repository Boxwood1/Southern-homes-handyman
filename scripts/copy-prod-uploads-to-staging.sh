#!/usr/bin/env bash
# Copy production wp-content/uploads into staging so mainstaging uses its own media.
# Run ON the Hostinger server (SSH), not on your laptop.
#
#   bash scripts/copy-prod-uploads-to-staging.sh
#
set -euo pipefail

# Common Hostinger layouts — first existing pair wins.
CANDIDATES=(
  "$HOME/domains/southernhomehandyman.com/public_html|$HOME/domains/southernhomehandyman.com/public_html/mainstaging"
  "$HOME/domains/southernhomehandyman.com/public_html|$HOME/domains/mainstaging.southernhomehandyman.com/public_html"
  "/home/u541073603/domains/southernhomehandyman.com/public_html|/home/u541073603/domains/southernhomehandyman.com/public_html/mainstaging"
  "/home/u541073603/domains/southernhomehandyman.com/public_html|/home/u541073603/domains/mainstaging.southernhomehandyman.com/public_html"
)

PROD=""
STAGE=""
for pair in "${CANDIDATES[@]}"; do
  p="${pair%%|*}"
  s="${pair##*|}"
  if [[ -d "$p/wp-content/uploads" && -d "$s/wp-content" ]]; then
    PROD="$p"
    STAGE="$s"
    break
  fi
done

if [[ -z "$PROD" || -z "$STAGE" ]]; then
  echo "Could not find production + staging WordPress folders."
  echo "Pass them explicitly:"
  echo "  PROD_ROOT=/path/to/live STAGE_ROOT=/path/to/mainstaging bash scripts/copy-prod-uploads-to-staging.sh"
  exit 1
fi

PROD="${PROD_ROOT:-$PROD}"
STAGE="${STAGE_ROOT:-$STAGE}"
SRC="$PROD/wp-content/uploads/"
DEST="$STAGE/wp-content/uploads/"

echo "FROM  $SRC"
echo "TO    $DEST"
echo

mkdir -p "$DEST"

if command -v rsync >/dev/null 2>&1; then
  # -a archive, -h human, --info=progress2 if supported
  rsync -a --human-readable "$SRC" "$DEST"
else
  echo "rsync not found — using cp -a (may take longer)"
  cp -a "$SRC." "$DEST"
fi

echo
echo "Staging uploads size:"
du -sh "$DEST" || true
echo
echo "Sample check:"
ls "$DEST/2026/12" 2>/dev/null | head -8 || ls "$DEST/2025/09" | head -8
echo
echo "Done. Next:"
echo "  1. git pull on staging (so the URL rewrite uses staging uploads)"
echo "  2. wp cache flush && wp litespeed-purge all"
echo "  3. Hard-refresh https://mainstaging.southernhomehandyman.com/"
