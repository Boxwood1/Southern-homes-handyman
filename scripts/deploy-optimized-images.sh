#!/usr/bin/env bash
# Copy media-optimized/*.ext.webp next to uploads on this WordPress root.
#
# Staging HTML loads media from https://southernhomehandyman.com/uploads — so
# these WebP files must exist on the PRODUCTION uploads disk (or shared Hostinger
# storage). Run on the environment that owns that uploads folder.
#
#   bash scripts/deploy-optimized-images.sh
# Then in wp-config.php:
#   define('SHH_PERF_WEBP', true);
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SRC="$ROOT/media-optimized"
DEST="$ROOT/wp-content/uploads"

if [[ ! -d "$SRC" ]]; then
  echo "Missing $SRC — run bash scripts/optimize-homepage-images.sh first"
  exit 1
fi

count=0
while IFS= read -r -d '' f; do
  rel="${f#"$SRC"/}"
  target="$DEST/$rel"
  mkdir -p "$(dirname "$target")"
  cp -f "$f" "$target"
  count=$((count + 1))
  echo "OK  $rel"
done < <(find "$SRC" -type f -name '*.webp' -print0)

echo
echo "Copied $count WebP file(s) into wp-content/uploads/"
echo "Verify on the CDN host browsers actually request:"
echo "  curl -sI https://southernhomehandyman.com/wp-content/uploads/2025/09/southern-home-handyman-high-end-home-repairs-and-projects-768x768.png.webp | head -5"
echo
echo "Enable WebP in wp-config.php (after verify returns 200):"
echo "  define('SHH_PERF_WEBP', true);"

if command -v wp >/dev/null 2>&1; then
  wp litespeed-purge all 2>/dev/null || true
  wp cache flush 2>/dev/null || true
fi
