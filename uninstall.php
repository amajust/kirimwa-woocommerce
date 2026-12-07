<?php
/**
 * Runs when the plugin is deleted from the WordPress admin.
 *
 * @package Lulgusta_Order_Status_Messages
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kirimwa_woocommerce_settings' );
