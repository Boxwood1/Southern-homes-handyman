<?php
/**
 * Apply Adarsh layout feedback to Home (1535) + Services (1536).
 * Run: wp eval-file scripts/fix-adarsh-layout.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param array  $nodes Elements tree.
 * @param string $page  home|services
 */
function shh_patch_adarsh_tree( &$nodes, $page ) {
	if ( ! is_array( $nodes ) ) {
		return;
	}
	foreach ( $nodes as &$n ) {
		if ( ! is_array( $n ) ) {
			continue;
		}
		$id = $n['id'] ?? '';
		if ( ! isset( $n['settings'] ) || ! is_array( $n['settings'] ) ) {
			$n['settings'] = array();
		}
		$s = &$n['settings'];

		if ( 'home' === $page ) {
			if ( in_array( $id, array( 'b156e76', '972cf0d', 'be863a0' ), true ) ) {
				$s['align'] = 'center';
			}
			if ( 'be863a0' === $id ) {
				$s['_padding'] = array(
					'unit'     => 'px',
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '20',
					'left'     => '0',
					'isLinked' => false,
				);
			}
			if ( '2cc5e22' === $id ) {
				$s['align']  = 'center';
				$s['editor'] = "<p>We proudly serve homeowners across Middle Tennessee, including <strong>Franklin</strong>, <strong>Spring Hill</strong>, <strong>Thompson's Station</strong>, <strong>Brentwood</strong>, <strong>Nashville</strong>, and nearby communities in <strong>Williamson</strong>, <strong>Maury</strong>, and <strong>Davidson</strong> Counties.</p>\n<p>From routine handyman repairs to custom carpentry and renovations, our licensed and insured team brings careful craftsmanship and clear communication to every home we visit.</p>\n<p>Need help outside these areas? Request an estimate and we'll let you know if we can take the project.</p>";
			}
			if ( '622ed72' === $id ) {
				$s['align']  = 'center';
				$s['editor'] = "<p><strong>Larger Construction Projects &amp; Renovations</strong> are handled under our parent company structure so you stay with a trusted local team from first call to final walkthrough.</p>\n<p>Whether you need a major remodel, structural work, or a multi-room renovation, you continue working through Southern Home Handyman — same site, same crew, clear ownership.</p>\n<ul><li><strong>Boxwood Enterprises LLC</strong> is the legal parent company.</li><li><strong>Boxwood Construction</strong> is its DBA for larger construction and renovation work.</li><li>Customers continue working through <strong>Southern Home Handyman</strong> with the same respectful service from first call to final walkthrough.</li></ul>\n<p>From major remodels to larger builds, ask us about construction-scale projects when you request an estimate.</p>";
			}
			if ( in_array( $id, array( '16da901', 'c1041f3', '71fb50b' ), true ) ) {
				$s['align']           = 'center';
				$s['hover_animation'] = 'grow';
				$s['selected_icon']   = array(
					'library' => 'svg',
					'value'   => array(
						'id'  => 1855,
						'url' => 'https://southernhomehandyman.com/wp-content/uploads/2025/09/send.svg',
					),
				);
				$s['icon_align']  = 'left';
				$s['icon_indent'] = array(
					'unit'  => 'px',
					'size'  => 6,
					'sizes' => array(),
				);
			}
			if ( in_array( $id, array( 'cd1c3dc', '7db3d0a', '0c739f7' ), true ) ) {
				$s['flex_align_items'] = 'center';
			}
			if ( '261ed5d' === $id ) {
				$s['align']    = 'center';
				$s['_margin']  = array(
					'unit'     => 'px',
					'top'      => '12',
					'right'    => '0',
					'bottom'   => '28',
					'left'     => '0',
					'isLinked' => false,
				);
			}
			if ( '91c01e4' === $id ) {
				$s['position'] = 'center';
				$s['_padding'] = array(
					'unit'     => 'px',
					'top'      => '8',
					'right'    => '0',
					'bottom'   => '32',
					'left'     => '0',
					'isLinked' => false,
				);
			}
		}

		if ( 'services' === $page ) {
			if ( in_array( $id, array( 'd309700', '97a517e' ), true ) ) {
				$s['align'] = 'center';
			}
			if ( '010d362' === $id ) {
				$s['align']  = 'center';
				$s['editor'] = "<p>Southern Home Handyman serves <strong>Franklin</strong>, <strong>Spring Hill</strong>, <strong>Thompson's Station</strong>, <strong>Brentwood</strong>, <strong>Nashville</strong>, and nearby <strong>Williamson</strong>, <strong>Maury</strong>, and <strong>Davidson</strong> County communities.</p>\n<p>Whether you need drywall, plumbing, electrical, decks, or a full renovation, our licensed and insured team delivers careful workmanship with clear communication in every service area we cover.</p>\n<p>Need help outside these areas? Request an estimate and we'll let you know if we can take the project.</p>";
			}
			if ( '7f0d280' === $id ) {
				$s['align']  = 'center';
				$s['editor'] = "<p><strong>Boxwood Enterprises LLC</strong> is the legal parent company. <strong>Boxwood Construction</strong> is its DBA for larger construction and renovation work.</p>\n<p>Customers stay on the Southern Home Handyman site with the same trusted local team — so larger remodels and construction-scale projects feel as clear and personal as a simple repair.</p>\n<p>Ask us about construction-scale projects when you request an estimate.</p>";
			}
			if ( in_array( $id, array( '691e72b', '1f12713' ), true ) ) {
				$s['align']           = 'center';
				$s['hover_animation'] = 'grow';
				$s['selected_icon']   = array(
					'library' => 'svg',
					'value'   => array(
						'id'  => 1855,
						'url' => 'https://southernhomehandyman.com/wp-content/uploads/2025/09/send.svg',
					),
				);
				$s['icon_align']  = 'left';
				$s['icon_indent'] = array(
					'unit'  => 'px',
					'size'  => 6,
					'sizes' => array(),
				);
			}
		}

		if ( ! empty( $n['elements'] ) && is_array( $n['elements'] ) ) {
			shh_patch_adarsh_tree( $n['elements'], $page );
		}
	}
}

foreach ( array( 1535 => 'home', 1536 => 'services' ) as $pid => $page ) {
	$raw = get_post_meta( $pid, '_elementor_data', true );
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) ) {
		WP_CLI::warning( "skip $pid bad json" );
		continue;
	}
	shh_patch_adarsh_tree( $data, $page );
	update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $pid, '_elementor_element_cache' );
	delete_post_meta( $pid, '_elementor_css' );
	WP_CLI::success( "patched $page ($pid)" );
}
