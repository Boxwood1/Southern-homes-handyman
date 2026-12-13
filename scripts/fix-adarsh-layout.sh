#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
wp eval-file scripts/fix-adarsh-layout.php
wp elementor flush-css 2>/dev/null || true
wp litespeed-purge all 2>/dev/null || true
echo "Done. Hard-refresh / and /services/"
