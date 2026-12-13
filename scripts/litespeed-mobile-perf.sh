#!/usr/bin/env bash
# Apply LiteSpeed Cache settings that most improve mobile PageSpeed on this Elementor site.
# Run on staging: bash scripts/litespeed-mobile-perf.sh
set -euo pipefail

wp plugin is-active litespeed-cache || { echo "LiteSpeed Cache not active"; exit 1; }

# Core page cache
wp option patch update litespeed.conf.cache 1 2>/dev/null || wp litespeed-option set cache 1

# CSS
wp litespeed-option set css_min 1
wp litespeed-option set css_comb 1
wp litespeed-option set optm-css_async 1
wp litespeed-option set optm-ccss_per_url 1
wp litespeed-option set optm-ucss 1
wp litespeed-option set optm-ucss_inline 1

# JS — delay/defer heavy Elementor stacks on mobile
wp litespeed-option set js_min 1
wp litespeed-option set js_comb 0
wp litespeed-option set optm-js_defer 1
wp litespeed-option set optm-js_delay 2

# HTML minify
wp litespeed-option set optm-html_min 1

# Images / LQIP
wp litespeed-option set media-lazy 1
wp litespeed-option set media-lazy_iframe 1
wp litespeed-option set img_optm-auto 1 2>/dev/null || true
wp litespeed-option set img_optm-webp 1 2>/dev/null || true
wp litespeed-option set img_optm-webp_replace 1 2>/dev/null || true

# Guest / mobile optimization modes if available
wp litespeed-option set guest 1 2>/dev/null || true
wp litespeed-option set guest_optm 1 2>/dev/null || true

# Purge + rebuild
wp litespeed-purge all
wp cache flush 2>/dev/null || true

echo "LiteSpeed mobile opts applied. Re-run PageSpeed after a warm cache visit:"
echo "  curl -sI https://mainstaging.southernhomehandyman.com/ >/dev/null"
echo "  open 'https://pagespeed.web.dev/analysis?url=https://mainstaging.southernhomehandyman.com/'"
