<?php
/**
 * Plugin Name: SHH Performance
 * Description: Mobile PageSpeed helpers — responsive LCP preload, WebP/srcset, lazy below-fold, leaner hints.
 * Author: SHH Launch
 * Version: 1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Production uploads base (staging rewrites media here).
 */
function shh_perf_uploads_base(): string {
	return 'https://southernhomehandyman.com/wp-content/uploads';
}

/**
 * Homepage LCP asset paths under uploads (no host).
 */
function shh_perf_lcp_paths(): array {
	return array(
		'full' => '/2025/09/southern-home-handyman-high-end-home-repairs-and-projects.png',
		'w768' => '/2025/09/southern-home-handyman-high-end-home-repairs-and-projects-768x768.png',
		'w300' => '/2025/09/southern-home-handyman-high-end-home-repairs-and-projects-300x300.png',
	);
}

/**
 * Heavy assets we ship WebP siblings for (basename → true).
 * Deploy via: bash scripts/deploy-optimized-images.sh
 */
function shh_perf_webp_basenames(): array {
	return array(
		'southern-home-handyman-high-end-home-repairs-and-projects.png'                 => true,
		'southern-home-handyman-high-end-home-repairs-and-projects-768x768.png'         => true,
		'southern-home-handyman-high-end-home-repairs-and-projects-300x300.png'         => true,
		'southern-home-handyman-family-owned-and-client-endorsed-1024x1024.jpg'         => true,
		'southern-home-handyman-family-owned-and-client-endorsed-768x768.jpg'           => true,
		'southern-home-handyman-flower-emblem-transparent.png'                          => true,
		'southern-home-handyman-flower-emblem-transparent-300x231.png'                  => true,
		'southern-home-handyman-logo-transparent.png'                                   => true,
		'southern-home-handyman-logo-transparent-300x300.png'                           => true,
		'contact-southern-home-handyman-schedule-your-project-consultation-768x768.png' => true,
		'built-in-bookshelves-2-768x768.png'                                            => true,
		'pexels-tim-samuel-6697306-768x512.jpg'                                         => true,
		'pexels-photo-8832032.jpeg'                                                     => true,
		'pexels-photo-8832032-768x512.jpeg'                                             => true,
		'Generated-Image-August-28-2025-8_34PM.jpeg'                                    => true,
		'62032445154__B4CA6F05-2D45-40C8-9B81-E17650F75741-768x1024.jpeg'               => true,
	);
}

/**
 * Map oversized originals to a display-sized sibling (PNG/JPEG fallback).
 */
function shh_perf_downsize_map(): array {
	return array(
		'southern-home-handyman-high-end-home-repairs-and-projects.png'
			=> 'southern-home-handyman-high-end-home-repairs-and-projects-768x768.png',
		'southern-home-handyman-family-owned-and-client-endorsed.jpg'
			=> 'southern-home-handyman-family-owned-and-client-endorsed-1024x1024.jpg',
		'southern-home-handyman-family-owned-and-client-endorsed-2048x2048.jpg'
			=> 'southern-home-handyman-family-owned-and-client-endorsed-1024x1024.jpg',
		'southern-home-handyman-family-owned-and-client-endorsed-1536x1536.jpg'
			=> 'southern-home-handyman-family-owned-and-client-endorsed-1024x1024.jpg',
		'contact-southern-home-handyman-schedule-your-project-consultation.png'
			=> 'contact-southern-home-handyman-schedule-your-project-consultation-768x768.png',
		'built-in-bookshelves-2.png'
			=> 'built-in-bookshelves-2-768x768.png',
		'pexels-tim-samuel-6697306-scaled.jpg'
			=> 'pexels-tim-samuel-6697306-768x512.jpg',
		'pexels-tim-samuel-6697306-2048x1365.jpg'
			=> 'pexels-tim-samuel-6697306-1024x683.jpg',
		'62032445154__B4CA6F05-2D45-40C8-9B81-E17650F75741-scaled.jpeg'
			=> '62032445154__B4CA6F05-2D45-40C8-9B81-E17650F75741-768x1024.jpeg',
	);
}

/**
 * Append .webp for known optimized uploads URLs.
 *
 * @param string $url Absolute or path URL.
 * @return string
 */
function shh_perf_to_webp_url( string $url ): string {
	if ( $url === '' || false !== strpos( $url, '.webp' ) ) {
		return $url;
	}
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	$base = $path !== '' ? wp_basename( $path ) : wp_basename( $url );
	if ( ! isset( shh_perf_webp_basenames()[ $base ] ) ) {
		return $url;
	}
	return $url . '.webp';
}

/**
 * Downsize a known oversized uploads URL (keeps host/query).
 *
 * @param string $url URL.
 * @return string
 */
function shh_perf_downsize_url( string $url ): string {
	$map = shh_perf_downsize_map();
	foreach ( $map as $from => $to ) {
		if ( false !== strpos( $url, $from ) ) {
			return str_replace( $from, $to, $url );
		}
	}
	return $url;
}

/**
 * Preload homepage LCP with responsive WebP + downsized PNG fallback.
 */
add_action(
	'wp_head',
	static function () {
		if ( is_admin() || ! is_front_page() ) {
			return;
		}

		$base    = shh_perf_uploads_base();
		$lcp     = shh_perf_lcp_paths();
		$png768  = $base . $lcp['w768'];
		$pngFull = $base . $lcp['full'];
		$sizes   = '(max-width: 768px) 92vw, (max-width: 1200px) 42vw, 520px';

		// Preload downsized PNG (always present). <picture> still offers WebP when deployed.
		printf(
			"<link rel=\"preload\" as=\"image\" href=\"%s\" imagesrcset=\"%s 768w, %s 1024w\" imagesizes=\"%s\" fetchpriority=\"high\" />\n",
			esc_url( $png768 ),
			esc_url( $png768 ),
			esc_url( $pngFull ),
			esc_attr( $sizes )
		);

		// Optional WebP preload: define('SHH_PERF_WEBP', true); after deploy-optimized-images.sh
		if ( defined( 'SHH_PERF_WEBP' ) && SHH_PERF_WEBP ) {
			printf(
				"<link rel=\"preload\" as=\"image\" type=\"image/webp\" imagesrcset=\"%s 768w, %s 1024w\" imagesizes=\"%s\" fetchpriority=\"high\" />\n",
				esc_url( $png768 . '.webp' ),
				esc_url( $pngFull . '.webp' ),
				esc_attr( $sizes )
			);
		}

		// Only origins that matter for LCP on staging (fonts already preconnected by theme/LS).
		echo "<link rel=\"preconnect\" href=\"https://southernhomehandyman.com\" crossorigin />\n";
	},
	1
);

/**
 * Drop duplicate / low-value resource hints (PSI: >4 preconnects).
 *
 * @param string $html HTML.
 * @return string
 */
function shh_perf_trim_resource_hints( $html ) {
	if ( ! is_string( $html ) || $html === '' ) {
		return $html;
	}

	$seen_pc = array();
	$html    = preg_replace_callback(
		'/<link\b[^>]*rel=(["\'])preconnect\1[^>]*>\s*/i',
		static function ( $m ) use ( &$seen_pc ) {
			$tag = $m[0];
			$href = '';
			if ( preg_match( '/href=(["\'])([^"\']+)\1/i', $tag, $hm ) ) {
				$href = strtolower( untrailingslashit( $hm[2] ) );
			}
			// Same-origin preconnect is wasted.
			$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( (string) $_SERVER['HTTP_HOST'] ) : '';
			if ( $href !== '' && $host !== '' && false !== strpos( $href, $host ) ) {
				return '';
			}
			if ( $href === '' || isset( $seen_pc[ $href ] ) ) {
				return '';
			}
			// Cap at 3 unique preconnects.
			if ( count( $seen_pc ) >= 3 ) {
				return '';
			}
			$seen_pc[ $href ] = true;
			return $tag;
		},
		$html
	);

	return is_string( $html ) ? $html : '';
}

/**
 * Make later stylesheets non-blocking (keeps first few for above-fold paint).
 * Targets PSI "Render-blocking requests" without LiteSpeed UCSS/async CSS.
 *
 * @param string $html HTML.
 * @return string
 */
function shh_perf_defer_late_css( $html ) {
	if ( ! is_string( $html ) || $html === '' ) {
		return $html;
	}

	$n = 0;
	return preg_replace_callback(
		'/<link\b(?=[^>]*rel=(["\'])stylesheet\1)[^>]*>/i',
		static function ( $m ) use ( &$n ) {
			$n++;
			$tag = $m[0];
			// Keep the first stylesheets render-blocking (theme + core Elementor chrome).
			if ( $n <= 4 ) {
				return $tag;
			}
			if ( false !== stripos( $tag, 'onload=' ) ) {
				return $tag;
			}
			$href = '';
			if ( preg_match( '/href=(["\'])([^"\']+)\1/i', $tag, $hm ) ) {
				$href = $hm[2];
			}
			$tag = preg_replace( '/\smedia=(["\'])[^"\']*\1/i', '', $tag );
			$tag = preg_replace( '/<link\b/i', '<link media="print" onload="this.media=\'all\'"', $tag, 1 );
			$noscript = $href !== ''
				? '<noscript><link rel="stylesheet" href="' . esc_url( $href ) . '" /></noscript>'
				: '';
			return $tag . $noscript;
		},
		$html
	);
}

/**
 * Optimize a single <img> tag for LCP / weight.
 *
 * @param string $tag Img HTML.
 * @param int    $count 1-based img index on page.
 * @param bool   $is_home Front page.
 * @return string
 */
function shh_perf_optimize_img_tag( string $tag, int $count, bool $is_home ): string {
	$is_hero = $is_home && (
		false !== strpos( $tag, 'high-end-home-repairs' )
		|| false !== strpos( $tag, 'southern-home-handyman-high-end' )
	);

	$is_logo = (
		false !== strpos( $tag, 'flower-emblem' )
		|| false !== strpos( $tag, 'logo-transparent' )
		|| false !== strpos( $tag, 'logo-512' )
	);

	// Soften logo priority so it does not compete with LCP.
	if ( $is_logo ) {
		$tag = preg_replace( '/\sfetchpriority=(["\'])[^"\']*\1/i', '', $tag );
		if ( false === stripos( $tag, 'fetchpriority=' ) ) {
			$tag = str_ireplace( '<img', '<img fetchpriority="low"', $tag );
		}
		if ( false === stripos( $tag, 'loading=' ) ) {
			$tag = str_ireplace( '<img', '<img loading="eager" decoding="async"', $tag );
		}
	}

	if ( $is_hero ) {
		$base = shh_perf_uploads_base();
		$lcp  = shh_perf_lcp_paths();
		$png768  = $base . $lcp['w768'];
		$pngFull = $base . $lcp['full'];
		$png300  = $base . $lcp['w300'];
		$sizes   = '(max-width: 768px) 92vw, (max-width: 1200px) 42vw, 520px';

		$srcset_png = sprintf(
			'%s 300w, %s 768w, %s 1024w',
			$png300,
			$png768,
			$pngFull
		);

		// Rebuild a lean hero image — downsized by default; WebP when enabled.
		$attrs = '';
		if ( preg_match( '/\bclass=(["\'])([^"\']*)\1/i', $tag, $m ) ) {
			$attrs .= ' class="' . esc_attr( $m[2] ) . '"';
		}
		if ( preg_match( '/\balt=(["\'])([^"\']*)\1/i', $tag, $m ) ) {
			$attrs .= ' alt="' . esc_attr( $m[2] ) . '"';
		} else {
			$attrs .= ' alt="Smiling handyman shaking hands with a satisfied homeowner"';
		}
		$attrs .= ' width="1024" height="1024"';
		$attrs .= ' loading="eager" fetchpriority="high" decoding="async"';

		$img = '<img src="' . esc_url( $png768 ) . '" srcset="' . esc_attr( $srcset_png ) . '" sizes="' . esc_attr( $sizes ) . '"' . $attrs . ' />';

		// After deploy-optimized-images.sh + define('SHH_PERF_WEBP', true);
		if ( defined( 'SHH_PERF_WEBP' ) && SHH_PERF_WEBP ) {
			$srcset_webp = sprintf(
				'%s.webp 300w, %s.webp 768w, %s.webp 1024w',
				$png300,
				$png768,
				$pngFull
			);
			return '<picture>'
				. '<source type="image/webp" srcset="' . esc_attr( $srcset_webp ) . '" sizes="' . esc_attr( $sizes ) . '" />'
				. $img
				. '</picture>';
		}

		return $img;
	}

	// Downsize oversized originals in src/srcset (WebP for non-hero via LiteSpeed or future pass).
	$tag = preg_replace_callback(
		'/\b(src|data-src|data-lazy-src)=(["\'])([^"\']+)\2/i',
		static function ( $m ) {
			$url = shh_perf_downsize_url( $m[3] );
			return $m[1] . '=' . $m[2] . $url . $m[2];
		},
		$tag
	);

	$tag = preg_replace_callback(
		'/\b(srcset|data-srcset)=(["\'])([^"\']+)\2/i',
		static function ( $m ) {
			$parts = array_map( 'trim', explode( ',', $m[3] ) );
			$out   = array();
			foreach ( $parts as $part ) {
				if ( $part === '' ) {
					continue;
				}
				$bits  = preg_split( '/\s+/', $part, 2 );
				$url   = shh_perf_downsize_url( $bits[0] );
				$out[] = isset( $bits[1] ) ? ( $url . ' ' . $bits[1] ) : $url;
			}
			return $m[1] . '=' . $m[2] . implode( ', ', $out ) . $m[2];
		},
		$tag
	);

	if ( $count > 2 && false === stripos( $tag, 'loading=' ) && ! $is_logo ) {
		$tag = str_ireplace( '<img', '<img loading="lazy" decoding="async"', $tag );
	}

	return $tag;
}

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
			$count++;
			return shh_perf_optimize_img_tag( $m[0], $count, $is_home );
		},
		$content
	);

	return $content;
}

/**
 * Downsize Elementor CSS background urls (safe PNG/JPEG siblings).
 * Uses image-set WebP when a known optimized sibling exists.
 *
 * @param string $content HTML/CSS.
 * @return string
 */
function shh_perf_filter_bg_urls( $content ) {
	if ( ! is_string( $content ) || $content === '' || is_admin() ) {
		return $content;
	}

	return preg_replace_callback(
		'/url\(\s*([\'"]?)(https?:\/\/[^)\'"\s]+\/wp-content\/uploads\/[^)\'"\s]+)\1\s*\)/i',
		static function ( $m ) {
			$quote = $m[1];
			$url = shh_perf_downsize_url( $m[2] );
			if ( ! defined( 'SHH_PERF_WEBP' ) || ! SHH_PERF_WEBP ) {
				return 'url(' . $quote . $url . $quote . ')';
			}
			$webp = shh_perf_to_webp_url( $url );
			if ( $webp === $url ) {
				return 'url(' . $quote . $url . $quote . ')';
			}
			$ext  = strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
			$type = ( $ext === 'jpg' || $ext === 'jpeg' ) ? 'image/jpeg' : 'image/png';
			return 'image-set(url(' . $quote . $webp . $quote . ') type("image/webp"), url(' . $quote . $url . $quote . ') type("' . $type . '"))';
		},
		$content
	);
}

add_filter( 'the_content', 'shh_perf_filter_img_html', 20 );
add_filter( 'elementor/frontend/the_content', 'shh_perf_filter_img_html', 20 );
add_filter(
	'wp_get_attachment_image_attributes',
	static function ( $attr, $attachment, $size ) {
		if ( is_admin() ) {
			return $attr;
		}
		$url = isset( $attr['src'] ) ? (string) $attr['src'] : '';
		if ( false !== strpos( $url, 'high-end-home-repairs' ) ) {
			$attr['loading']       = 'eager';
			$attr['fetchpriority'] = 'high';
			$attr['decoding']      = 'async';
			$attr['src']           = shh_perf_downsize_url( $url );
		} elseif ( empty( $attr['loading'] ) ) {
			$attr['loading']  = 'lazy';
			$attr['decoding'] = 'async';
		}
		return $attr;
	},
	20,
	3
);

/**
 * Drop unused front-end scripts/styles (PSI unused JS / main-thread).
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_admin() ) {
			return;
		}
		wp_dequeue_script( 'wp-embed' );
		wp_deregister_script( 'wp-embed' );
		if ( ! is_user_logged_in() ) {
			wp_dequeue_style( 'dashicons' );
		}
		// Homepage does not need booking/forms stacks.
		if ( is_front_page() ) {
			foreach ( array( 'latepoint-main-front', 'latepoint', 'sureforms', 'srfm', 'sure-forms' ) as $h ) {
				wp_dequeue_script( $h );
				wp_dequeue_style( $h );
			}
		}
	},
	100
);

/**
 * Defer non-critical third-party scripts (Site Kit / analytics / emoji).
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
			'wp-i18n',
			'wp-hooks',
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
 * Font-display swap for Elementor / Astra Google fonts CSS when linked.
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
 * Output buffer pass for whole-page img/bg/link fixes.
 */
add_action(
	'template_redirect',
	static function () {
		if ( is_admin() ) {
			return;
		}
		ob_start(
			static function ( $html ) {
				$html = shh_perf_trim_resource_hints( $html );
				$html = shh_perf_defer_late_css( $html );
				$html = shh_perf_filter_img_html( $html );
				$html = shh_perf_filter_bg_urls( $html );
				$html = shh_perf_label_empty_links( $html );
				return $html;
			}
		);
	},
	1
);
