#!/usr/bin/env bash
# Apply LiteSpeed Cache settings that help mobile PageSpeed on this Elementor site.
# Run on staging: bash scripts/litespeed-mobile-perf.sh
set -euo pipefail

wp plugin is-active litespeed-cache || { echo "LiteSpeed Cache not active"; exit 1; }

set_opt() {
  local key="$1"
  local val="$2"
  if wp litespeed-option set "$key" "$val"; then
    echo "OK  $key=$val"
  else
    echo "SKIP $key (not available on this LiteSpeed version)"
  fi
}

echo "=== Cache ==="
set_opt cache 1
set_opt cache-mobile 1

echo "=== CSS ==="
set_opt optm-css_min 1
set_opt optm-css_comb 1
set_opt optm-css_async 1
set_opt optm-ccss_per_url 1
set_opt optm-ucss 1
set_opt optm-ucss_inline 1

echo "=== JS ==="
set_opt optm-js_min 1
set_opt optm-js_comb 0
# Load JS Deferred: 0=off, 1=deferred, 2=delayed
set_opt optm-js_defer 2
set_opt optm-ggfonts_async 1
set_opt optm-css_font_display 1
set_opt optm-emoji_rm 1

echo "=== HTML ==="
set_opt optm-html_min 1

echo "=== Media / images ==="
set_opt media-lazy 1
set_opt media-iframe_lazy 1
set_opt img_optm-auto 1
set_opt img_optm-webp 1
set_opt img_optm-webp_replace 1

echo "=== Guest mode (faster first visit) ==="
set_opt guest 1
set_opt guest_optm 1

echo "=== Purge ==="
wp litespeed-purge all || true
wp cache flush 2>/dev/null || true

echo
echo "Done. Warm the homepage, then retest PageSpeed mobile:"
echo "  curl -sI https://mainstaging.southernhomehandyman.com/ | head -5"
echo "  https://pagespeed.web.dev/analysis?url=https%3A%2F%2Fmainstaging.southernhomehandyman.com%2F&form_factor=mobile"
