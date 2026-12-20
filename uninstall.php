<?php
/**
 * Uninstall handler for Price Calculator Block.
 *
 * Cleans up plugin data when the plugin is deleted from the admin.
 * Only runs if the user has opted in via the "Delete data on uninstall" setting.
 *
 * @package price-calculator
 */

// Exit if not called by WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Everything the plugin stores is in pclbOptions.
$pclb_options = get_option( 'pclbOptions', false );

if ( ! is_array( $pclb_options ) || empty( $pclb_options['deleteDataOnUninstall'] ) ) {
	return;
}

// The plugin's settings. Versions up to 1.1.1 stored no options and no transients, so there are no older names
// to delete; add any renamed option here as well as to PCLB\Options::LEGACY_OPTIONS.
// The Price Calculator blocks in posts and pages belong to that content and stay in it.
delete_option( 'pclbOptions' );
