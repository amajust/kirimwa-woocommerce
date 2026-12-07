<?php
/**
 * Plugin Name:       Lulgusta Order Status Messages for WooCommerce
 * Plugin URI:        https://kirimwa.cloud/tutorial/wordpress-woocommerce
 * Description:       Send automated WooCommerce order status notifications to your customers through your KirimWA account.
 * Version:           0.1.1
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            KirimWA
 * Author URI:        https://kirimwa.cloud
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       lulgusta-order-status-messages
 * Domain Path:       /languages
 * WC requires at least: 6.0
 * WC tested up to:   9.5
 *
 * @package Lulgusta_Order_Status_Messages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KIRIMWA_WC_VERSION', '0.1.1' );
define( 'KIRIMWA_WC_FILE', __FILE__ );
define( 'KIRIMWA_WC_DIR', plugin_dir_path( __FILE__ ) );
define( 'KIRIMWA_WC_URL', plugin_dir_url( __FILE__ ) );

require_once KIRIMWA_WC_DIR . 'includes/class-kirimwa-client.php';
require_once KIRIMWA_WC_DIR . 'includes/class-kirimwa-settings.php';
require_once KIRIMWA_WC_DIR . 'includes/class-kirimwa-woocommerce.php';

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS).
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
				'custom_order_tables',
				KIRIMWA_WC_FILE,
				true
			);
		}
	}
);

/**
 * Boot the plugin once all plugins are loaded.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				function () {
					echo '<div class="notice notice-error"><p>' .
						esc_html__( 'KirimWA membutuhkan WooCommerce yang aktif. Aktifkan WooCommerce terlebih dahulu.', 'lulgusta-order-status-messages' ) .
						'</p></div>';
				}
			);
			return;
		}

		\KirimwaWC\Settings::init();
		\KirimwaWC\WooCommerce::init();
	}
);

/**
 * Seed default options on activation.
 */
register_activation_hook(
	KIRIMWA_WC_FILE,
	function () {
		if ( false === get_option( \KirimwaWC\Settings::OPTION ) ) {
			add_option( \KirimwaWC\Settings::OPTION, \KirimwaWC\Settings::defaults() );
		}
	}
);
