<?php
/**
 * Front end assets.
 *
 * @package HoverPinButton
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the button should load on the current request.
 *
 * @param array $s Settings.
 * @return bool
 */
function hvrpb_should_load( array $s ) {
	$on   = $s['show_on'];
	$load = ( in_array( 'front', $on, true ) && is_front_page() )
		|| ( in_array( 'home', $on, true ) && is_home() )
		|| ( in_array( 'single', $on, true ) && is_singular() && ! is_page() )
		|| ( in_array( 'page', $on, true ) && is_page() && ! is_front_page() )
		|| ( in_array( 'archive', $on, true ) && is_archive() )
		|| ( in_array( 'search', $on, true ) && is_search() );

	if ( $load && is_singular() && get_post_meta( get_queried_object_id(), HVRPB_META, true ) ) {
		$load = false;
	}

	/**
	 * Filters whether the button loads on this request.
	 *
	 * @param bool $load Load or not.
	 */
	return (bool) apply_filters( 'hvrpb_should_load', $load );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$s = hvrpb_settings();
		if ( ! hvrpb_should_load( $s ) ) {
			return;
		}
		wp_enqueue_style( 'hover-pin-button', plugins_url( 'assets/button.css', HVRPB_FILE ), array(), HVRPB_VERSION );
		wp_enqueue_script(
			'hover-pin-button',
			plugins_url( 'assets/button.js', HVRPB_FILE ),
			array(),
			HVRPB_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		$config = array(
			'position'    => $s['position'],
			'margin'      => (int) $s['margin'],
			'label'       => $s['label'],
			'color'       => $s['color'],
			'shape'       => $s['shape'],
			'selector'    => $s['selector'],
			'exclude'     => array_values( array_filter( array_map( 'trim', explode( ',', $s['exclude'] ) ) ) ),
			'minWidth'    => (int) $s['min_width'],
			'minHeight'   => (int) $s['min_height'],
			'description' => $s['description'],
			'touch'       => $s['touch'],
		);
		wp_add_inline_script( 'hover-pin-button', 'window.hvrpbConfig=' . wp_json_encode( $config, JSON_HEX_TAG ) . ';', 'before' );
	}
);
