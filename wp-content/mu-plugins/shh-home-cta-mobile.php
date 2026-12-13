<?php
/**
 * Plugin Name: SHH Home CTA + Mobile Polish
 * Description: Keeps homepage estimate CTA text on one line and improves hero CTA row on mobile.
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
/* Homepage hero primary CTA: one-line label, balanced padding */
.elementor-page-1535 .elementor-element-3c917db {
	width: auto !important;
	max-width: 100%;
	flex: 0 1 auto;
}
.elementor-page-1535 .elementor-element-3c917db .elementor-widget-container,
.elementor-page-1535 .elementor-element-3c917db .elementor-button {
	width: auto !important;
	max-width: 100%;
}
.elementor-page-1535 .elementor-element-3c917db .elementor-button {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	white-space: nowrap;
	padding: 14px 22px 14px 18px !important;
	box-sizing: border-box;
}
.elementor-page-1535 .elementor-element-3c917db .elementor-button-content-wrapper {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 8px;
	flex-wrap: nowrap;
	white-space: nowrap;
}
.elementor-page-1535 .elementor-element-3c917db .elementor-button-text {
	white-space: nowrap;
}

/* Hero CTA row (button + "Text or call") */
.elementor-page-1535 .elementor-element-8d72cc7 {
	flex-wrap: wrap !important;
	align-items: center !important;
	gap: 12px 20px;
}
.elementor-page-1535 .elementor-element-8d72cc7 .elementor-element-da3c0e2 {
	flex: 1 1 auto;
	min-width: 180px;
}

/* Other estimate buttons: avoid awkward mid-word wraps */
.elementor-page-1535 .elementor-button .elementor-button-text {
	white-space: nowrap;
}

@media (max-width: 1024px) {
	.elementor-page-1535 .elementor-element-8d72cc7 {
		flex-direction: column !important;
		align-items: flex-start !important;
		width: 100%;
	}
	.elementor-page-1535 .elementor-element-3c917db,
	.elementor-page-1535 .elementor-element-3c917db .elementor-button {
		width: 100% !important;
	}
	.elementor-page-1535 .elementor-element-da3c0e2 {
		width: 100%;
		min-width: 0;
	}
}

@media (max-width: 767px) {
	.elementor-page-1535 .elementor-element-3c917db .elementor-button {
		width: 100% !important;
		font-size: 15px !important;
		padding: 14px 18px !important;
	}
	/* Header estimate button: keep one line + readable contrast */
	.ast-header-break-point .ast-builder-button-wrap a.ast-custom-button,
	.ast-header-break-point .ast-builder-button-wrap .menu-link,
	.header-main-layout-1 .ast-builder-button-wrap a {
		white-space: nowrap !important;
		color: #ffffff !important;
	}
	.ast-header-break-point .ast-builder-button-wrap a.ast-custom-button *,
	.header-main-layout-1 .ast-builder-button-wrap a * {
		color: #ffffff !important;
		fill: #ffffff !important;
	}
	/* Stack hero columns cleanly */
	.elementor-page-1535 .elementor-element-672ef9a {
		row-gap: 28px;
	}
	.elementor-page-1535 .elementor-element-dd89ca7 {
		width: 100% !important;
	}
}
CSS;

		wp_register_style( 'shh-home-cta-mobile', false, array(), '1.0.0' );
		wp_enqueue_style( 'shh-home-cta-mobile' );
		wp_add_inline_style( 'shh-home-cta-mobile', $css );
	},
	40
);
