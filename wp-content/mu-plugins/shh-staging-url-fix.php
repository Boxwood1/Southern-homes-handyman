<?php
/**
 * Plugin Name: SHH Staging URL Fix
 * Description: On mainstaging only: keep page links on staging, but load media from production uploads (staging has no uploads copy).
 * Author: SHH Launch
 * Version: 1.1.0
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
 * Rewrite HTML/URLs for staging:
 * - Page/nav/CTA links → mainstaging (stay on staging)
 * - /wp-content/uploads/ → live domain (images actually exist there)
 *
 * @param string $content Content or HTML.
 * @return string
 */
function shh_rewrite_staging_urls( $content ) {
	if ( ! is_string( $content ) || $content === '' || ! shh_is_mainstaging_host() ) {
		return $content;
	}

	$prod  = 'https://southernhomehandyman.com';
	$stage = 'https://mainstaging.southernhomehandyman.com';

	// 0) Local-dev URLs accidentally saved into Elementor while editing via tunnel.
	$content = str_replace(
		array(
			'http://127.0.0.1:8081',
			'https://127.0.0.1:8081',
			'http://localhost:8081',
			'https://localhost:8081',
			'http://127.0.0.1:8000',
			'https://127.0.0.1:8000',
		),
		$prod,
		$content
	);

	// 1) Always serve media from production — staging uploads are missing / incomplete.
	$content = str_replace(
		array(
			$stage . '/wp-content/uploads/',
			'http://mainstaging.southernhomehandyman.com/wp-content/uploads/',
		),
		$prod . '/wp-content/uploads/',
		$content
	);

	// 2) Point non-upload production URLs at staging so CTAs/nav do not leave staging.
	//    Negative lookahead keeps /wp-content/uploads/ on production.
	$content = preg_replace(
		'#https?://(?:www\.)?southernhomehandyman\.com(?!/wp-content/uploads)#i',
		$stage,
		$content
	);

	return is_string( $content ) ? $content : '';
}

if ( shh_is_mainstaging_host() ) {
	add_action(
		'template_redirect',
		static function () {
			ob_start( 'shh_rewrite_staging_urls' );
		},
		0
	);

	add_action(
		'shutdown',
		static function () {
			if ( ob_get_level() > 0 ) {
				@ob_end_flush();
			}
		},
		0
	);

	// Page URLs → staging.
	foreach ( array( 'home_url', 'site_url' ) as $hook ) {
		add_filter( $hook, 'shh_rewrite_staging_urls', 99 );
	}

	// Attachment/media URLs must stay on production (files are not on staging disk).
	add_filter(
		'wp_get_attachment_url',
		static function ( $url ) {
			if ( ! is_string( $url ) || $url === '' ) {
				return $url;
			}
			return str_replace(
				array(
					'https://mainstaging.southernhomehandyman.com/wp-content/uploads/',
					'http://mainstaging.southernhomehandyman.com/wp-content/uploads/',
				),
				'https://southernhomehandyman.com/wp-content/uploads/',
				$url
			);
		},
		100
	);
}
