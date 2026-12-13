#!/usr/bin/env bash
# Run on staging: bash scripts/fix-2096-polish.sh
# Permanently fixes SureForms #2096 label/help/choiceWidth in the DB.
set -euo pipefail
cd "$(dirname "$0")/.."

wp post get 2096 --field=post_content > /tmp/srfm-2096-before.txt

wp eval '
$id = 2096;
$p = get_post($id);
if (!$p) { echo "missing form\n"; return; }
$c = $p->post_content;
$c = str_replace(
  "How should we contact you?\\u003cbr\\u003e(choose all that apply)",
  "How should we contact you?",
  $c
);
$c = str_replace(
  "How should we contact you?<br>(choose all that apply)",
  "How should we contact you?",
  $c
);
$c = preg_replace(
  "/(\"slug\":\"contact-preference\"[^}]*)\"required\":true/",
  "$1\"help\":\"Choose all that apply\",\"choiceWidth\":\"33.33\",\"required\":true",
  $c,
  1
);
$c = str_replace(
  "Helps us prepare the right estimate. This is never used to turn customers away.",
  "Approximate range for planning.",
  $c
);
wp_update_post(["ID" => $id, "post_content" => $c]);
clean_post_cache($id);
echo "form 2096 updated\n";
'

wp litespeed-purge all 2>/dev/null || true
wp cache flush 2>/dev/null || true
echo "Done. Hard-refresh /contact/"
