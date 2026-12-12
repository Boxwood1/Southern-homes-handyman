<?php
/**
 * Plugin Name: SHH SEO + GA4 Tracking
 * Description: Local business JSON-LD schema plus GA4 events for estimate form submits and click-to-call.
 * Author: SHH Launch
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output LocalBusiness / HomeAndConstructionBusiness structured data.
 */
add_action(
	'wp_head',
	static function () {
		if ( is_admin() ) {
			return;
		}

		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => array( 'HomeAndConstructionBusiness', 'LocalBusiness' ),
			'@id'         => 'https://southernhomehandyman.com/#localbusiness',
			'name'        => 'Southern Home Handyman',
			'legalName'   => 'Boxwood Enterprises LLC',
			'alternateName' => array( 'Boxwood Construction', 'SHH' ),
			'url'         => 'https://southernhomehandyman.com/',
			'telephone'   => '+16152071931',
			'email'       => 'adam@southernhomehandyman.com',
			'image'       => 'https://southernhomehandyman.com/wp-content/uploads/2025/09/southern-home-handyman-logo-512.png',
			'logo'        => 'https://southernhomehandyman.com/wp-content/uploads/2025/09/southern-home-handyman-logo-512.png',
			'description' => 'Licensed and insured handyman serving Franklin, Spring Hill, Thompson\'s Station, Brentwood, Nashville, and nearby Williamson, Maury, and Davidson County communities. Home repairs, renovations, and custom projects.',
			'priceRange'  => '$$',
			'areaServed'  => array(
				array( '@type' => 'City', 'name' => 'Franklin' ),
				array( '@type' => 'City', 'name' => 'Spring Hill' ),
				array( '@type' => 'City', 'name' => "Thompson's Station" ),
				array( '@type' => 'City', 'name' => 'Brentwood' ),
				array( '@type' => 'City', 'name' => 'Nashville' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Williamson County' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Maury County' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Davidson County' ),
			),
			'serviceType' => array(
				'Handyman Services',
				'Home Repairs & Maintenance',
				'Carpentry & Custom Woodwork',
				'Drywall Repair & Painting',
				'Doors, Windows & Trim',
				'Flooring & Tile',
				'Kitchen & Bathroom Improvements',
				'Plumbing',
				'Electrical',
				'Ceiling Fans & Lighting',
				'Deck Construction & Repairs',
				'Roofing Repairs',
				'Gutters',
				'Pressure Washing',
				'Junk Removal & Hauling',
				'Property Maintenance',
				'Home Renovations & Remodeling',
			),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Southern Home Handyman Services',
				'itemListElement' => array(
					array(
						'@type' => 'Offer',
						'itemOffered' => array(
							'@type' => 'Service',
							'name'  => 'Request an Estimate',
							'url'   => 'https://southernhomehandyman.com/contact/',
						),
					),
				),
			),
			'parentOrganization' => array(
				'@type' => 'Organization',
				'name'  => 'Boxwood Enterprises LLC',
				'url'   => 'https://southernhomehandyman.com/',
			),
		);

		echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	30
);

/**
 * Front-end GA4 helpers: click-to-call + SureForms success.
 * Uses gtag when Site Kit / GTM has loaded it.
 */
add_action(
	'wp_footer',
	static function () {
		if ( is_admin() ) {
			return;
		}
		?>
<script id="shh-ga4-events">
(function () {
	function sendGA4(eventName, params) {
		params = params || {};
		try {
			if (typeof gtag === 'function') {
				gtag('event', eventName, params);
				return;
			}
			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push(Object.assign({ event: eventName }, params));
		} catch (e) {}
	}

	document.addEventListener('click', function (e) {
		var a = e.target && e.target.closest ? e.target.closest('a[href^="tel:"]') : null;
		if (!a) return;
		var href = a.getAttribute('href') || '';
		sendGA4('click_to_call', {
			event_category: 'engagement',
			event_label: href,
			link_url: href,
			page_location: window.location.href
		});
	}, true);

	document.addEventListener('srfm_form_submission_success', function (e) {
		var detail = e && e.detail ? e.detail : {};
		var formId = detail.formId || detail.form_id || '';
		sendGA4('generate_lead', {
			event_category: 'form',
			event_label: 'estimate_request',
			form_id: String(formId),
			form_name: 'Get Estimate Form',
			page_location: window.location.href
		});
		sendGA4('estimate_form_submit', {
			event_category: 'form',
			event_label: 'sureforms_2096',
			form_id: String(formId)
		});
	});
})();
</script>
		<?php
	},
	50
);
