<?php
/**
 * WooCommerce order hooks that trigger WhatsApp notifications.
 *
 * @package Lulgusta_Order_Status_Messages
 */

namespace KirimwaWC;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sends one WhatsApp message per configured order status, once per order.
 */
class WooCommerce {

	/**
	 * Order meta key holding the statuses a notification was already sent for.
	 */
	const META_SENT = '_kirimwa_woocommerce_sent';

	/**
	 * Register a hook for each configured status.
	 */
	public static function init() {
		$options = Settings::get();

		if ( '1' !== $options['enabled'] ) {
			return;
		}

		$statuses = is_array( $options['statuses'] ) ? $options['statuses'] : array();

		foreach ( $statuses as $status ) {
			add_action( 'woocommerce_order_status_' . $status, array( __CLASS__, 'on_status_change' ), 20, 1 );
		}
	}

	/**
	 * Fired when an order enters a configured status.
	 *
	 * @param int $order_id Order ID.
	 */
	public static function on_status_change( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order instanceof \WC_Order ) {
			return;
		}

		$status = $order->get_status();

		$sent = $order->get_meta( self::META_SENT );
		if ( ! is_array( $sent ) ) {
			$sent = array();
		}
		if ( in_array( $status, $sent, true ) ) {
			return;
		}

		$phone = $order->get_billing_phone();
		if ( '' === trim( (string) $phone ) ) {
			return;
		}

		$options = Settings::get();
		$message = self::render_template( $options['template'], $order, $status );

		$client = new Client( $options['api_key'], $options['base_url'] );
		$result = $client->send( $phone, (string) $order->get_id(), $message );

		if ( ! empty( $result['ok'] ) ) {
			$sent[] = $status;
			$order->update_meta_data( self::META_SENT, array_values( array_unique( $sent ) ) );
			$order->save();

			$order->add_order_note(
				sprintf(
					/* translators: 1: phone number, 2: order status slug. */
					__( 'KirimWA: notifikasi WhatsApp terkirim ke %1$s (status %2$s).', 'lulgusta-order-status-messages' ),
					$phone,
					$status
				)
			);
			return;
		}

		$reason = isset( $result['message'] ) ? (string) $result['message'] : '';
		$order->add_order_note(
			sprintf(
				/* translators: 1: phone number, 2: error message from the API. */
				__( 'KirimWA: gagal mengirim WhatsApp ke %1$s — %2$s', 'lulgusta-order-status-messages' ),
				$phone,
				$reason
			)
		);
	}

	/**
	 * Replace placeholders in the message template.
	 *
	 * @param string      $template Raw template.
	 * @param \WC_Order   $order    Order being notified.
	 * @param string      $status   Current status slug.
	 * @return string
	 */
	private static function render_template( $template, $order, $status ) {
		$first = (string) $order->get_billing_first_name();
		$last  = (string) $order->get_billing_last_name();

		$items = array();
		foreach ( $order->get_items() as $item ) {
			$name  = $item->get_name();
			$qty   = (int) $item->get_quantity();
			$items[] = $qty > 0 ? sprintf( '%s x%d', $name, $qty ) : $name;
		}

		$replace = array(
			'{name}'       => $first,
			'{full_name}'  => trim( $first . ' ' . $last ),
			'{order_id}'   => (string) $order->get_id(),
			'{total}'      => number_format( (float) $order->get_total(), 0, ',', '.' ),
			'{status}'     => wc_get_order_status_name( $status ),
			'{order_date}' => $order->get_date_created() ? $order->get_date_created()->date_i18n( get_option( 'date_format' ) ) : '',
			'{site_name}'  => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'{items}'      => implode( ', ', $items ),
		);

		return strtr( (string) $template, $replace );
	}
}
