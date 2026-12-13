#!/usr/bin/env bash
# Safer LiteSpeed settings — keeps speed gains without blank/unstyled pages
# that make PageSpeed Performance show "!" (failed LCP).
# Run: bash scripts/litespeed-safe-perf.sh
set -euo pipefail

wp plugin is-active litespeed-cache || { echo "LiteSpeed Cache not active"; exit 1; }

set_opt() {
  local key="$1"
  local val="$2"
  if wp litespeed-option set "$key" "$val"; then
    echo "OK  $key=$val"
  else
    echo "SKIP $key"
  fi
}

echo "=== Keep useful opts ==="
set_opt cache 1
set_opt cache-mobile 1
set_opt optm-css_min 1
set_opt optm-js_min 1
set_opt optm-html_min 1
set_opt media-lazy 1
set_opt optm-ggfonts_async 1
set_opt optm-css_font_display 1
set_opt optm-emoji_rm 1
set_opt guest 1
# WebP replacement (works when .ext.webp siblings exist OR Quic cloud img opt)
set_opt img_optm-webp 1
set_opt img_optm-webp_replace_srcset 1

echo "=== Turn OFF aggressive opts that break Elementor / PSI ==="
# Async CSS + UCSS often leave Elementor white/blank → LCP fails → Performance "!"
set_opt optm-css_async 0
set_opt optm-ucss 0
set_opt optm-ucss_inline 0
set_opt optm-ccss_per_url 0
set_opt optm-css_comb 0
# Delayed JS (2) can prevent paint in Lighthouse; use deferred (1) instead
set_opt optm-js_defer 1
set_opt optm-js_comb 0
set_opt guest_optm 0

echo "=== Clear broken combined/UCSS artifacts + purge ==="
rm -rf wp-content/litespeed/css/* 2>/dev/null || true
rm -rf wp-content/litespeed/js/* 2>/dev/null || true
rm -rf wp-content/litespeed/ucss/* 2>/dev/null || true
rm -rf wp-content/litespeed/ccss/* 2>/dev/null || true
wp litespeed-purge all || true
wp cache flush 2>/dev/null || true

echo
echo "Done. Verify page looks styled in browser, then retest PageSpeed."
echo "  curl -sI https://mainstaging.southernhomehandyman.com/ | head -5"
