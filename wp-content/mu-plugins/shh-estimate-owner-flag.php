<?php
/**
 * Plugin Name: SHH Estimate Owner Review Flag
 * Description: Internally flags estimate submissions likely above $3,000 for owner review. Threshold is never shown to customers.
 * Author: SHH Launch
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** SureForms estimate form ID. */
const SHH_ESTIMATE_FORM_ID = 2096;

/**
 * Whether a submitted budget string should trigger owner review.
 *
 * @param string $budget Raw submitted budget value.
 */
function shh_estimate_budget_needs_owner_review( $budget ) {
	$budget = strtolower( wp_strip_all_tags( (string) $budget ) );
	$budget = str_replace( array( '–', '—', '−' ), '-', $budget );
	$budget = preg_replace( '/\s+/', ' ', $budget );

	if ( $budget === '' ) {
		return false;
	}

	// Exact option labels from the estimate form (avoid matching "$1,500 - $3,000").
	$exact = array(
		'$3,000 - $7,500',
		'$3,000-$7,500',
		'$3000 - $7500',
		'$7,500+',
		'$7500+',
		'7,500+',
		'7500+',
	);

	foreach ( $exact as $needle ) {
		if ( $budget === strtolower( $needle ) || 0 === strpos( $budget, strtolower( $needle ) ) ) {
			return true;
		}
	}

	// Fallback patterns for "$3,000 - ..." ranges that start at 3k (not end at 3k).
	if ( preg_match( '/^\$?\s*3[,.]?000\s*-\s*\$?\s*7[,.]?500/', $budget ) ) {
		return true;
	}
	if ( preg_match( '/^\$?\s*7[,.]?500\s*\+/', $budget ) ) {
		return true;
	}

	return false;
}

/**
 * Whether a service category should trigger owner review.
 *
 * @param string $category Raw submitted category value.
 */
function shh_estimate_category_needs_owner_review( $category ) {
	$category = strtolower( wp_strip_all_tags( (string) $category ) );
	if ( $category === '' ) {
		return false;
	}

	// Only explicit larger-construction path — do not flag every remodel/handyman job.
	return false !== strpos( $category, 'larger construction' );
}

/**
 * Read a field value from SureForms submission / prepared data by slug-ish keys.
 *
 * @param array  $data Submission or prepared data.
 * @param array  $candidates Candidate keys / substrings.
 */
function shh_estimate_find_field_value( $data, $candidates ) {
	if ( empty( $data ) || ! is_array( $data ) ) {
		return '';
	}

	foreach ( $candidates as $key ) {
		if ( isset( $data[ $key ] ) && $data[ $key ] !== '' && $data[ $key ] !== null ) {
			$value = $data[ $key ];
			return is_array( $value ) ? implode( ', ', $value ) : (string) $value;
		}
	}

	foreach ( $data as $key => $value ) {
		$key_l = strtolower( (string) $key );
		foreach ( $candidates as $needle ) {
			if ( false !== strpos( $key_l, strtolower( $needle ) ) ) {
				return is_array( $value ) ? implode( ', ', $value ) : (string) $value;
			}
		}
	}

	return '';
}

/**
 * Determine whether this submission needs owner review.
 *
 * @param array $data Submission or prepared data.
 */
function shh_estimate_submission_needs_owner_review( $data ) {
	$budget   = shh_estimate_find_field_value(
		$data,
		array( 'estimated-budget', 'estimated_budget', 'budget', 'Estimated Budget' )
	);
	$category = shh_estimate_find_field_value(
		$data,
		array( 'service-category', 'service_category', 'Service Category' )
	);

	return shh_estimate_budget_needs_owner_review( $budget )
		|| shh_estimate_category_needs_owner_review( $category );
}

/**
 * Inject an internal flag into prepared submission data (admin emails / integrations).
 * Never rendered as a customer-facing form field.
 */
add_filter(
	'srfm_update_prepared_submission_data',
	static function ( $prepared ) {
		if ( ! is_array( $prepared ) ) {
			return $prepared;
		}

		if ( ! shh_estimate_submission_needs_owner_review( $prepared ) ) {
			return $prepared;
		}

		$prepared['Internal Owner Review'] = 'YES — likely larger project based on budget/category. Not shown to customer.';

		return $prepared;
	},
	20
);

/**
 * Prefix admin notification email when owner review is recommended.
 */
add_filter(
	'srfm_email_notification',
	static function ( $parsed, $submission_data, $item, $form_data ) {
		$form_id = 0;
		if ( is_array( $form_data ) ) {
			if ( ! empty( $form_data['form-id'] ) ) {
				$form_id = (int) $form_data['form-id'];
			} elseif ( ! empty( $form_data['form_id'] ) ) {
				$form_id = (int) $form_data['form_id'];
			}
		}

		if ( $form_id && SHH_ESTIMATE_FORM_ID !== $form_id ) {
			return $parsed;
		}

		$pool = array();
		if ( is_array( $submission_data ) ) {
			$pool = $submission_data;
		}
		if ( is_array( $form_data ) ) {
			$pool = array_merge( $pool, $form_data );
		}

		if ( ! shh_estimate_submission_needs_owner_review( $pool ) ) {
			return $parsed;
		}

		if ( ! is_array( $parsed ) ) {
			return $parsed;
		}

		if ( ! empty( $parsed['subject'] ) && false === stripos( $parsed['subject'], 'OWNER REVIEW' ) ) {
			$parsed['subject'] = '[OWNER REVIEW] ' . $parsed['subject'];
		}

		$flag_html = '<p style="padding:12px;border:1px solid #c9a227;background:#fff8e5;"><strong>Internal routing:</strong> Owner review recommended (likely larger project based on estimated budget/category). This note is not shown to the customer.</p>';
		if ( ! empty( $parsed['message'] ) && false === stripos( $parsed['message'], 'Owner review recommended' ) ) {
			$parsed['message'] = $flag_html . $parsed['message'];
		}

		return $parsed;
	},
	10,
	4
);

/**
 * Persist a lightweight flag after submission for later Jobber/automation use.
 */
add_action(
	'srfm_after_submission_process',
	static function ( $form_data ) {
		if ( ! is_array( $form_data ) ) {
			return;
		}

		$form_id = isset( $form_data['form_id'] ) ? (int) $form_data['form_id'] : 0;
		if ( $form_id && SHH_ESTIMATE_FORM_ID !== $form_id ) {
			return;
		}

		if ( ! shh_estimate_submission_needs_owner_review( $form_data ) ) {
			return;
		}

		$entry_id = isset( $form_data['submission_id'] ) ? (int) $form_data['submission_id'] : 0;
		$record   = array(
			'flagged_at' => gmdate( 'c' ),
			'form_id'    => $form_id ? $form_id : SHH_ESTIMATE_FORM_ID,
			'entry_id'   => $entry_id,
			'budget'     => shh_estimate_find_field_value( $form_data, array( 'estimated-budget', 'budget', 'Estimated Budget' ) ),
			'category'   => shh_estimate_find_field_value( $form_data, array( 'service-category', 'Service Category' ) ),
		);

		$log = get_option( 'shh_owner_review_flags', array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		$log[] = $record;
		// Keep last 200 flags.
		$log = array_slice( $log, -200 );
		update_option( 'shh_owner_review_flags', $log, false );

		/**
		 * Fires when an estimate is flagged for owner review.
		 *
		 * @param array $record Flag record.
		 * @param array $form_data Submission payload.
		 */
		do_action( 'shh_estimate_owner_review_flagged', $record, $form_data );
	},
	20
);
