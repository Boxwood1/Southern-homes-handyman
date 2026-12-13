#!/usr/bin/env bash
set -euo pipefail
wp eval '
$post_id = 1535;
$raw = get_post_meta($post_id, "_elementor_data", true);
if (!$raw) { echo "no elementor data\n"; return; }
$data = json_decode($raw, true);
if (!is_array($data)) { echo "bad json\n"; return; }
$changed = 0;
$walk = function (&$nodes) use (&$walk, &$changed) {
  foreach ($nodes as &$n) {
    if (($n["id"] ?? "") === "3c917db") {
      $n["settings"]["_element_width"] = "auto";
      unset($n["settings"]["_element_custom_width"]);
      $n["settings"]["text_padding"] = ["unit"=>"px","top"=>"14","right"=>"22","bottom"=>"14","left"=>"18","isLinked"=>false];
      $changed++;
    }
    if (($n["id"] ?? "") === "8d72cc7") {
      $n["settings"]["flex_wrap"] = "wrap";
      $n["settings"]["flex_direction_mobile"] = "column";
      $n["settings"]["flex_align_items_mobile"] = "stretch";
      $changed++;
    }
    if (!empty($n["elements"]) && is_array($n["elements"])) $walk($n["elements"]);
  }
};
$walk($data);
update_post_meta($post_id, "_elementor_data", wp_slash(wp_json_encode($data)));
delete_post_meta($post_id, "_elementor_element_cache");
delete_post_meta($post_id, "_elementor_css");
echo "patched home CTA nodes=$changed\n";
'
wp elementor flush-css 2>/dev/null || true
wp litespeed-purge all 2>/dev/null || true
echo Done
