<?php
/**
 * Plugin Name: SHH Performance
 * Description: Mobile PageSpeed helpers — LCP preload/fetchpriority, lazy below-fold images, leaner resource hints.
 * Author: SHH Launch
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preload homepage hero (LCP) image early.
 */
add_action(
	'wp_head',
	static function () {
		if ( is_admin() || ! is_front_page() ) {
			return;
		}

		// Production media (staging often rewrites uploads to live).
		$hero = 'https://southernhomehandyman.com/wp-content/uploads/2025/09/southern-home-handyman-high-end-home-repairs-and-projects.png';

		printf(
			"<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\" />\n",
			esc_url( $hero )
		);

		// Reduce Google Fonts render-blocking impact when present.
		echo "<link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin />\n";
		echo "<link rel=\"preconnect\" href=\"https://southernhomehandyman.com\" crossorigin />\n";
	},
	1
);

/**
 * Mark likely LCP hero image with fetchpriority; lazy-load the rest.
 *
 * @param string $content HTML.
 * @return string
 */
function shh_perf_filter_img_html( $content ) {
	if ( ! is_string( $content ) || $content === '' || is_admin() ) {
		return $content;
	}

	$is_home = is_front_page();
	$count   = 0;

	$content = preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) use ( &$count, $is_home ) {
			$tag = $m[0];
			$count++;

			$is_hero = $is_home && (
				false !== strpos( $tag, 'high-end-home-repairs' )
				|| false !== strpos( $tag, 'southern-home-handyman-high-end' )
			);

			// Logo should not steal LCP priority from the hero photo.
			if ( false !== strpos( $tag, 'flower-emblem' ) || false !== strpos( $tag, 'logo-transparent' ) ) {
				$tag = preg_replace( '/\sfetchpriority=(["\'])[^"\']*\1/i', '', $tag );
				if ( false === stripos( $tag, 'fetchpriority=' ) ) {
					$tag = str_ireplace( '<img', '<img fetchpriority="low"', $tag );
				}
			}

			if ( $is_hero ) {
				$tag = preg_replace( '/\sloading=(["\'])[^"\']*\1/i', '', $tag );
				$tag = preg_replace( '/\sfetchpriority=(["\'])[^"\']*\1/i', '', $tag );
				$tag = str_ireplace( '<img', '<img loading="eager" fetchpriority="high" decoding="async"', $tag );
				return $tag;
			}

			// Below-fold / later images.
			if ( $count > 2 && false === stripos( $tag, 'loading=' ) ) {
				$tag = str_ireplace( '<img', '<img loading="lazy" decoding="async"', $tag );
			}

			return $tag;
		},
		$content
	);

	return $content;
}

add_filter( 'the_content', 'shh_perf_filter_img_html', 20 );
add_filter( 'elementor/frontend/the_content', 'shh_perf_filter_img_html', 20 );
add_filter( 'wp_get_attachment_image_attributes', static function ( $attr, $attachment, $size ) {
	if ( is_admin() ) {
		return $attr;
	}
	$url = isset( $attr['src'] ) ? (string) $attr['src'] : '';
	if ( false !== strpos( $url, 'high-end-home-repairs' ) ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
		$attr['decoding']      = 'async';
	} elseif ( empty( $attr['loading'] ) ) {
		$attr['loading']  = 'lazy';
		$attr['decoding'] = 'async';
	}
	return $attr;
}, 20, 3 );

/**
 * Defer non-critical third-party scripts slightly (Site Kit / analytics).
 * Safe: only adds defer when script is in footer and not already async/defer.
 */
add_filter(
	'script_loader_tag',
	static function ( $tag, $handle, $src ) {
		if ( is_admin() ) {
			return $tag;
		}
		$defer_handles = array(
			'google_gtagjs',
			'google-site-kit',
			'googlesitekit',
		);
		$should = false;
		foreach ( $defer_handles as $h ) {
			if ( false !== strpos( (string) $handle, $h ) ) {
				$should = true;
				break;
			}
		}
		if ( ! $should && is_string( $src ) && false !== strpos( $src, 'googletagmanager.com' ) ) {
			$should = true;
		}
		if ( ! $should || false !== strpos( $tag, ' defer' ) || false !== strpos( $tag, ' async' ) ) {
			return $tag;
		}
		return str_replace( ' src', ' defer src', $tag );
	},
	20,
	3
);

/**
 * Font-display swap for Elementor / Astra Google fonts CSS when inlined.
 */
add_filter(
	'style_loader_tag',
	static function ( $html, $handle ) {
		if ( false !== strpos( (string) $handle, 'google-fonts' ) || false !== strpos( (string) $handle, 'elementor-gf' ) ) {
			$html = str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $html );
			$html = str_replace( 'media="all"', 'media="print" onload="this.media=\'all\'"', $html );
		}
		return $html;
	},
	20,
	2
);

/**
 * SEO: give icon-only / empty anchors an accessible name (helps PSI SEO score).
 *
 * @param string $content HTML.
 * @return string
 */
function shh_perf_label_empty_links( $content ) {
	if ( ! is_string( $content ) || $content === '' || is_admin() ) {
		return $content;
	}

	return preg_replace_callback(
		'/<a\b([^>]*)>(.*?)<\/a>/is',
		static function ( $m ) {
			$attrs = $m[1];
			$inner = $m[2];
			$text  = trim( wp_strip_all_tags( $inner ) );
			if ( $text !== '' || false !== stripos( $attrs, 'aria-label=' ) || false !== stripos( $attrs, 'aria-labelledby=' ) ) {
				return $m[0];
			}
			// Has image with alt?
			if ( preg_match( '/<img[^>]+alt=(["\'])([^"\']+)\1/i', $inner, $alt ) && $alt[2] !== '' ) {
				return $m[0];
			}
			$href = '';
			if ( preg_match( '/href=(["\'])([^"\']*)\1/i', $attrs, $hm ) ) {
				$href = $hm[2];
			}
			$path  = wp_parse_url( $href, PHP_URL_PATH );
			$label = 'Southern Home Handyman';
			if ( is_string( $path ) ) {
				if ( false !== strpos( $path, 'contact' ) ) {
					$label = 'Request an Estimate';
				} elseif ( false !== strpos( $path, 'service' ) ) {
					$label = 'View Services';
				} elseif ( false !== strpos( $path, 'about' ) ) {
					$label = 'About Southern Home Handyman';
				} elseif ( $path === '/' || $path === '' ) {
					$label = 'Southern Home Handyman home';
				}
			}
			$attrs .= ' aria-label="' . esc_attr( $label ) . '"';
			return '<a' . $attrs . '>' . $inner . '</a>';
		},
		$content
	);
}

add_filter( 'the_content', 'shh_perf_label_empty_links', 25 );
add_filter( 'elementor/frontend/the_content', 'shh_perf_label_empty_links', 25 );

/**
 * Output buffer pass for header/footer empty links + whole page.
 */
add_action(
	'template_redirect',
	static function () {
		if ( is_admin() ) {
			return;
		}
		ob_start(
			static function ( $html ) {
				$html = shh_perf_filter_img_html( $html );
				$html = shh_perf_label_empty_links( $html );
				return $html;
			}
		);
	},
	1
);
