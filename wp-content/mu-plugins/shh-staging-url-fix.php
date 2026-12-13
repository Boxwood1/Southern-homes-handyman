<?php
/**
 * Plugin Name: SHH Staging URL Fix
 * Description: On mainstaging only: keep page links and media on staging (after uploads are copied from production).
 * Author: SHH Launch
 * Version: 1.2.0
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
 * - Page/nav/CTA links → mainstaging
 * - /wp-content/uploads/ → mainstaging (use the staging uploads folder)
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

	// Local-dev URLs accidentally saved into Elementor while editing via tunnel.
	$content = str_replace(
		array(
			'http://127.0.0.1:8081',
			'https://127.0.0.1:8081',
			'http://localhost:8081',
			'https://localhost:8081',
			'http://127.0.0.1:8000',
			'https://127.0.0.1:8000',
		),
		$stage,
		$content
	);

	// Serve media from staging uploads (files copied from production).
	$content = str_replace(
		array(
			$prod . '/wp-content/uploads/',
			'http://southernhomehandyman.com/wp-content/uploads/',
			'https://www.southernhomehandyman.com/wp-content/uploads/',
			'http://www.southernhomehandyman.com/wp-content/uploads/',
		),
		$stage . '/wp-content/uploads/',
		$content
	);

	// Point remaining production URLs at staging so CTAs/nav stay on staging.
	$content = preg_replace(
		'#https?://(?:www\.)?southernhomehandyman\.com#i',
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

	foreach ( array( 'home_url', 'site_url' ) as $hook ) {
		add_filter( $hook, 'shh_rewrite_staging_urls', 99 );
	}

	// Keep attachment URLs on staging.
	add_filter(
		'wp_get_attachment_url',
		static function ( $url ) {
			if ( ! is_string( $url ) || $url === '' ) {
				return $url;
			}
			return str_replace(
				array(
					'https://southernhomehandyman.com/wp-content/uploads/',
					'http://southernhomehandyman.com/wp-content/uploads/',
					'https://www.southernhomehandyman.com/wp-content/uploads/',
					'http://www.southernhomehandyman.com/wp-content/uploads/',
				),
				'https://mainstaging.southernhomehandyman.com/wp-content/uploads/',
				$url
			);
		},
		100
	);
}
