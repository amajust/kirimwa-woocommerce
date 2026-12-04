<?php
/**
 * Runs when the plugin is deleted from the WordPress admin.
 *
 * @package KirimWA_WooCommerce
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kirimwa_woocommerce_settings' );
