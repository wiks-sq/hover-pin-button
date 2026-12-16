<?php
/**
 * Remove our data on uninstall.
 *
 * @package HoverPinButton
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'hvrpb_settings' );
delete_post_meta_by_key( '_hvrpb_disabled' );
