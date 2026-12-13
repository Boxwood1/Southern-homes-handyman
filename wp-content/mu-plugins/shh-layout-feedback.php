<?php
/**
 * Plugin Name: SHH Layout Feedback (Adarsh)
 * Description: Center Service Areas / Boxwood CTAs, Discover Our Story spacing helpers.
 * Author: SHH Launch
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_admin() ) {
			return;
		}
		$css = <<<'CSS'
/* Service Areas + Larger Construction: center like Respectful Service CTA */
.elementor-element-cd1c3dc,
.elementor-element-7db3d0a,
.elementor-element-b156e76,
.elementor-element-972cf0d,
.elementor-element-2cc5e22,
.elementor-element-622ed72,
.elementor-element-16da901,
.elementor-element-c1041f3,
.elementor-element-d309700,
.elementor-element-010d362,
.elementor-element-691e72b,
.elementor-element-97a517e,
.elementor-element-7f0d280,
.elementor-element-1f12713 {
	text-align: center !important;
}
.elementor-element-16da901 .elementor-widget-container,
.elementor-element-c1041f3 .elementor-widget-container,
.elementor-element-691e72b .elementor-widget-container,
.elementor-element-1f12713 .elementor-widget-container,
.elementor-element-16da901 .elementor-button,
.elementor-element-c1041f3 .elementor-button,
.elementor-element-691e72b .elementor-button,
.elementor-element-1f12713 .elementor-button {
	margin-left: auto !important;
	margin-right: auto !important;
	text-align: center !important;
}
.elementor-element-622ed72 ul,
.elementor-element-7f0d280 ul {
	display: inline-block;
	text-align: left;
	margin-left: auto;
	margin-right: auto;
}

/* Discover Our Story: center label + gap under image */
.elementor-element-be863a0,
.elementor-element-be863a0 .elementor-heading-title {
	text-align: center !important;
}
.elementor-element-261ed5d {
	margin-bottom: 28px !important;
}
.elementor-element-91c01e4,
.elementor-element-91c01e4 .elementor-icon-box-wrapper,
.elementor-element-91c01e4 .elementor-icon-box-content {
	text-align: center !important;
}
CSS;
		wp_register_style( 'shh-layout-feedback', false, array(), '1.0.0' );
		wp_enqueue_style( 'shh-layout-feedback' );
		wp_add_inline_style( 'shh-layout-feedback', $css );
	},
	45
);
