<?php
/**
 * Plugin Name: SHH Layout Feedback (Adarsh)
 * Description: Center Service Areas / Boxwood CTAs, Discover Our Story spacing, align excellence card links.
 * Author: SHH Launch
 * Version: 1.1.3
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

/* Dedicated to Excellence: equal-height cards, all content centered, CTAs on one baseline */
.elementor-element-4ff1cdc {
	align-items: stretch !important;
}
.elementor-element-e718fc4,
.elementor-element-99c80cc,
.elementor-element-53bc638 {
	position: relative !important;
	display: flex !important;
	flex-direction: column !important;
	align-items: center !important;
	align-self: stretch !important;
	height: auto !important;
	min-height: 100% !important;
	text-align: center !important;
	padding-bottom: 96px !important;
}
.elementor-element-e718fc4 .elementor-widget,
.elementor-element-99c80cc .elementor-widget,
.elementor-element-53bc638 .elementor-widget,
.elementor-element-e718fc4 .elementor-heading-title,
.elementor-element-99c80cc .elementor-heading-title,
.elementor-element-53bc638 .elementor-heading-title,
.elementor-element-e718fc4 .elementor-widget-container,
.elementor-element-99c80cc .elementor-widget-container,
.elementor-element-53bc638 .elementor-widget-container,
.elementor-element-e718fc4 .elementor-icon-wrapper,
.elementor-element-99c80cc .elementor-icon-wrapper,
.elementor-element-53bc638 .elementor-icon-wrapper,
.elementor-element-e718fc4 .elementor-icon,
.elementor-element-99c80cc .elementor-icon,
.elementor-element-53bc638 .elementor-icon {
	text-align: center !important;
	justify-content: center !important;
	align-self: center !important;
	margin-left: auto !important;
	margin-right: auto !important;
}
.elementor-element-48d975c,
.elementor-element-78024f9,
.elementor-element-6b13ecb {
	position: absolute !important;
	left: 50px !important;
	right: 50px !important;
	bottom: 48px !important;
	margin-top: 0 !important;
	width: auto !important;
	align-self: auto !important;
	text-align: center !important;
}
.elementor-element-48d975c .elementor-icon-box-wrapper,
.elementor-element-78024f9 .elementor-icon-box-wrapper,
.elementor-element-6b13ecb .elementor-icon-box-wrapper {
	justify-content: center !important;
	align-items: center !important;
}
.elementor-element-48d975c .elementor-icon-box-content,
.elementor-element-78024f9 .elementor-icon-box-content,
.elementor-element-6b13ecb .elementor-icon-box-content,
.elementor-element-48d975c .elementor-icon-box-title,
.elementor-element-78024f9 .elementor-icon-box-title,
.elementor-element-6b13ecb .elementor-icon-box-title {
	text-align: center !important;
}
@media (max-width: 1024px) {
	.elementor-element-48d975c,
	.elementor-element-78024f9,
	.elementor-element-6b13ecb {
		left: 24px !important;
		right: 24px !important;
		bottom: 32px !important;
	}
	.elementor-element-e718fc4,
	.elementor-element-99c80cc,
	.elementor-element-53bc638 {
		padding-bottom: 80px !important;
	}
}
CSS;
		wp_register_style( 'shh-layout-feedback', false, array(), '1.1.3' );
		wp_enqueue_style( 'shh-layout-feedback' );
		wp_add_inline_style( 'shh-layout-feedback', $css );
	},
	45
);
