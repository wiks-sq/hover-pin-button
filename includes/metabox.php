<?php
/**
 * Per post/page opt-out.
 *
 * @package HoverPinButton
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'hvrpb', __( 'Hover Pin Button', 'hover-pin-button' ), 'hvrpb_meta_box', array( 'post', 'page' ), 'side', 'low' );
	}
);

/**
 * Print the meta box.
 *
 * @param WP_Post $post Post being edited.
 */
function hvrpb_meta_box( $post ) {
	wp_nonce_field( 'hvrpb_meta', 'hvrpb_nonce' );
	printf(
		'<label><input type="checkbox" name="hvrpb_disabled" value="1"%s> %s</label>',
		checked( (bool) get_post_meta( $post->ID, HVRPB_META, true ), true, false ),
		esc_html__( 'Hide the save button here', 'hover-pin-button' )
	);
}

add_action(
	'save_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['hvrpb_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hvrpb_nonce'] ) ), 'hvrpb_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( empty( $_POST['hvrpb_disabled'] ) ) {
			delete_post_meta( $post_id, HVRPB_META );
		} else {
			update_post_meta( $post_id, HVRPB_META, 1 );
		}
	}
);
