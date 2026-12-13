#!/usr/bin/env bash
# Regenerate WebP siblings for homepage LCP / heavy assets into media-optimized/.
# Requires: cwebp (brew install webp)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
UP="$ROOT/wp-content/uploads/2025/09"
OUT="$ROOT/media-optimized/2025/09"
mkdir -p "$OUT"

if ! command -v cwebp >/dev/null 2>&1; then
  echo "cwebp not found. Install with: brew install webp"
  exit 1
fi

files=(
  "southern-home-handyman-high-end-home-repairs-and-projects.png"
  "southern-home-handyman-high-end-home-repairs-and-projects-768x768.png"
  "southern-home-handyman-high-end-home-repairs-and-projects-300x300.png"
  "southern-home-handyman-family-owned-and-client-endorsed.jpg"
  "southern-home-handyman-family-owned-and-client-endorsed-1024x1024.jpg"
  "southern-home-handyman-family-owned-and-client-endorsed-768x768.jpg"
  "southern-home-handyman-flower-emblem-transparent.png"
  "southern-home-handyman-flower-emblem-transparent-300x231.png"
  "southern-home-handyman-logo-transparent.png"
  "southern-home-handyman-logo-transparent-300x300.png"
  "contact-southern-home-handyman-schedule-your-project-consultation.png"
  "contact-southern-home-handyman-schedule-your-project-consultation-768x768.png"
  "built-in-bookshelves-2.png"
  "built-in-bookshelves-2-768x768.png"
  "pexels-tim-samuel-6697306-scaled.jpg"
  "pexels-tim-samuel-6697306-768x512.jpg"
  "pexels-photo-8832032.jpeg"
  "pexels-photo-8832032-768x512.jpeg"
  "Generated-Image-August-28-2025-8_34PM.jpeg"
  "62032445154__B4CA6F05-2D45-40C8-9B81-E17650F75741-scaled.jpeg"
  "62032445154__B4CA6F05-2D45-40C8-9B81-E17650F75741-768x1024.jpeg"
)

echo "=== Generating WebP into $OUT ==="
for f in "${files[@]}"; do
  src="$UP/$f"
  if [[ ! -f "$src" ]]; then
    echo "MISS $f"
    continue
  fi
  q=78
  case "$f" in
    *logo*|*flower*|*emblem*) q=90 ;;
  esac
  dest="$OUT/${f}.webp"
  cwebp -quiet -q "$q" "$src" -o "$dest"
  orig=$(wc -c < "$src" | tr -d ' ')
  new=$(wc -c < "$dest" | tr -d ' ')
  printf "%6dKB → %5dKB  %s\n" "$((orig / 1024))" "$((new / 1024))" "$f"
done

echo
echo "Done. Deploy with: bash scripts/deploy-optimized-images.sh"
