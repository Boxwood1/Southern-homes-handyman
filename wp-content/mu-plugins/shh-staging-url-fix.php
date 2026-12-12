<?php
/**
 * Plugin Name: SHH Staging URL Fix
 * Description: On mainstaging host only, rewrite absolute production links/assets to the staging domain so CTAs do not jump to live.
 * Author: SHH Launch
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current request is the Hostinger staging subdomain.
 */
function shh_is_mainstaging_host(): bool {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( (string) $_SERVER['HTTP_HOST'] ) : '';
	return ( false !== strpos( $host, 'mainstaging.southernhomehandyman.com' ) );
}

/**
 * Rewrite production absolute URLs to staging. Leaves emails untouched
 * (they do not use the https:// scheme prefix).
 *
 * @param string $content Content or HTML.
 * @return string
 */
function shh_rewrite_prod_urls_to_staging( $content ) {
	if ( ! is_string( $content ) || $content === '' || ! shh_is_mainstaging_host() ) {
		return $content;
	}

	$prod  = array(
		'https://southernhomehandyman.com',
		'http://southernhomehandyman.com',
		'https://www.southernhomehandyman.com',
		'http://www.southernhomehandyman.com',
	);
	$stage = 'https://mainstaging.southernhomehandyman.com';

	return str_replace( $prod, $stage, $content );
}

if ( shh_is_mainstaging_host() ) {
	// Catch Elementor / theme / widget output that still has hardcoded live URLs.
	add_action(
		'template_redirect',
		static function () {
			ob_start( 'shh_rewrite_prod_urls_to_staging' );
		},
		0
	);

	add_action(
		'shutdown',
		static function () {
			if ( ob_get_level() > 0 ) {
				ob_end_flush();
			}
		},
		0
	);

	// Also fix common WP URL filters when Hostinger preview misseshardcoded strings.
	foreach ( array( 'home_url', 'site_url', 'content_url', 'plugins_url', 'wp_get_attachment_url' ) as $hook ) {
		add_filter( $hook, 'shh_rewrite_prod_urls_to_staging', 99 );
	}
}
