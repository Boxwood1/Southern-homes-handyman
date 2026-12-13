<?php
/**
 * Plugin Name: SHH Estimate Form Polish
 * Description: Fixes SureForms estimate label (&lt;br&gt; text), equal-width contact options, and aligned timeframe/budget fields.
 * Author: SHH Launch
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalize SureForms block attributes before render.
 *
 * @param array $parsed_block Parsed block.
 * @return array
 */
add_filter(
	'render_block_data',
	static function ( $parsed_block ) {
		if ( ! is_array( $parsed_block ) || empty( $parsed_block['blockName'] ) ) {
			return $parsed_block;
		}

		$name  = $parsed_block['blockName'];
		$attrs = isset( $parsed_block['attrs'] ) && is_array( $parsed_block['attrs'] ) ? $parsed_block['attrs'] : array();
		$slug  = isset( $attrs['slug'] ) ? (string) $attrs['slug'] : '';

		if ( 'srfm/multi-choice' === $name && ( 'contact-preference' === $slug || ( isset( $attrs['label'] ) && false !== strpos( (string) $attrs['label'], 'contact you' ) ) ) ) {
			$label = isset( $attrs['label'] ) ? (string) $attrs['label'] : '';
			$label = html_entity_decode( $label, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$label = preg_replace( '/<br\s*\/?>/i', ' ', $label );
			$label = str_replace( array( '\u003cbr\u003e', '\\u003cbr\\u003e' ), ' ', $label );
			$label = trim( preg_replace( '/\s+/', ' ', (string) $label ) );
			// Drop the parenthetical; move it to help so the label stays one clean line.
			$label = trim( preg_replace( '/\s*\(choose all that apply\)\s*/i', '', $label ) );

			$attrs['label']       = $label !== '' ? $label : 'How should we contact you?';
			$attrs['help']        = 'Choose all that apply';
			$attrs['choiceWidth'] = '33.33'; // equal thirds: Phone / Text / Email
		}

		if ( 'srfm/dropdown' === $name && 'estimated-budget' === $slug ) {
			// Keep help roughly one line so it aligns with Preferred Timeframe.
			$attrs['help'] = 'Approximate range for planning.';
		}

		if ( 'srfm/dropdown' === $name && 'preferred-timeframe' === $slug ) {
			$attrs['help'] = 'When would you like the work done?';
		}

		$parsed_block['attrs'] = $attrs;
		return $parsed_block;
	},
	20
);

/**
 * Front-end CSS: bottom-align side-by-side fields; equal multi-choice chips.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$css = <<<'CSS'
/* Side-by-side SureForms fields: push controls to a shared baseline */
.srfm-form .srfm-dropdown-block.srfm-width-50,
.srfm-form .srfm-block.srfm-width-50,
.srfm-form [class*="srfm-"][class*="width-50"] {
	display: flex;
	flex-direction: column;
}
.srfm-form .srfm-dropdown-block.srfm-width-50 .srfm-block-wrap,
.srfm-form .srfm-block.srfm-width-50 .srfm-block-wrap,
.srfm-form [class*="srfm-"][class*="width-50"] .srfm-block-wrap,
.srfm-form .srfm-dropdown-block.srfm-width-50 .srfm-dropdown-common-wrap,
.srfm-form .srfm-block.srfm-width-50 .srfm-dropdown-common-wrap {
	margin-top: auto;
}
.srfm-form .srfm-description {
	min-height: 1.35em;
}

/* Contact preference: equal-width options */
.srfm-multi-choice-block .srfm-block-wrap.srfm-choice-width-33-33 {
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
}
.srfm-multi-choice-block .srfm-block-wrap.srfm-choice-width-33-33 .srfm-multi-choice-single {
	flex: 1 1 calc(33.333% - 8px);
	min-width: 140px;
	max-width: 100%;
	box-sizing: border-box;
}
@media (max-width: 600px) {
	.srfm-multi-choice-block .srfm-block-wrap.srfm-choice-width-33-33 .srfm-multi-choice-single {
		flex: 1 1 100%;
	}
}
CSS;
		wp_register_style( 'shh-estimate-form-polish', false, array(), '1.0.0' );
		wp_enqueue_style( 'shh-estimate-form-polish' );
		wp_add_inline_style( 'shh-estimate-form-polish', $css );
	},
	30
);
