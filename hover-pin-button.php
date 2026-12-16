<?php
/**
 * Plugin Name:       Hover Pin Button - Save Images on Hover
 * Plugin URI:        https://github.com/wiks-sq/hover-pin-button
 * Description:       A lightweight "Save" button over your images on hover or tap, for sharing to Pinterest. No jQuery, no tracking.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            wikssq
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hover-pin-button
 *
 * @package HoverPinButton
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HVRPB_VERSION', '1.0.0' );
define( 'HVRPB_FILE', __FILE__ );
define( 'HVRPB_OPTION', 'hvrpb_settings' );
define( 'HVRPB_META', '_hvrpb_disabled' );

require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/frontend.php';
require_once __DIR__ . '/includes/metabox.php';

register_activation_hook( __FILE__, 'hvrpb_activate' );
