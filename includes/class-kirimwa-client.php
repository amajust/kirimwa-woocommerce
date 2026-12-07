<?php
/**
 * KirimWA REST API client (uses the WordPress HTTP API).
 *
 * @package Lulgusta_Order_Status_Messages
 */

namespace KirimwaWC;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Thin wrapper around POST /api/v1/otp.
 *
 * The KirimWA API requires `phone` and `otp` on every request. Even free-form
 * notifications must send an `otp` reference value; the human-readable text goes
 * in `message`.
 */
class Client {

	const DEFAULT_BASE = 'https://kirimwa.cloud';

	/**
	 * API key (Bearer token).
	 *
	 * @var string
	 */
	private $api_key;

	/**
	 * API base URL.
	 *
	 * @var string
	 */
	private $base_url;

	/**
	 * @param string $api_key  KirimWA API key.
	 * @param string $base_url Optional base URL override.
	 */
	public function __construct( $api_key, $base_url = '' ) {
		$this->api_key  = (string) $api_key;
		$base           = '' !== (string) $base_url ? (string) $base_url : self::DEFAULT_BASE;
		$this->base_url = untrailingslashit( $base );
	}

	/**
	 * Convert a local Indonesian number to the 62… format the API expects.
	 *
	 * Accepts 08…, 8…, 62…, +62…, 00…, and strips spaces, dashes and brackets.
	 *
	 * @param string $raw Raw input.
	 * @return string Normalised digits, or '' when nothing usable remains.
	 */
	public static function normalize_phone( $raw ) {
		$digits = preg_replace( '/[^0-9]/', '', (string) $raw );

		if ( ! is_string( $digits ) || '' === $digits ) {
			return '';
		}

		if ( 0 === strpos( $digits, '00' ) ) {
			$digits = substr( $digits, 2 );
		}

		if ( 0 === strpos( $digits, '62' ) ) {
			return $digits;
		}

		if ( 0 === strpos( $digits, '0' ) ) {
			return '62' . substr( $digits, 1 );
		}

		if ( 0 === strpos( $digits, '8' ) ) {
			return '62' . $digits;
		}

		return $digits;
	}

	/**
	 * Send one text message.
	 *
	 * @param string     $phone     Recipient phone number (any supported format).
	 * @param string|int $reference Reference value for the required `otp` field.
	 * @param string     $message   Message text.
	 * @return array{ok:bool,code:int,message:string}
	 */
	public function send( $phone, $reference, $message ) {
		$result = array(
			'ok'      => false,
			'code'    => 0,
			'message' => '',
		);

		if ( '' === $this->api_key ) {
			$result['message'] = __( 'API key KirimWA belum diisi.', 'lulgusta-order-status-messages' );
			return $result;
		}

		$normalized = self::normalize_phone( $phone );
		if ( '' === $normalized ) {
			$result['message'] = __( 'Nomor telepon tidak valid.', 'lulgusta-order-status-messages' );
			return $result;
		}

		$payload = array(
			'phone'   => $normalized,
			'otp'     => (string) $reference,
			'message' => (string) $message,
		);

		$response = wp_remote_post(
			$this->base_url . '/api/v1/otp',
			array(
				'timeout' => 15,
				'headers' => array(
					'Authorization' => 'Bearer ' . $this->api_key,
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $response ) ) {
			$result['message'] = $response->get_error_message();
			return $result;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );

		$result['code'] = $code;
		$result['ok']   = ( $code >= 200 && $code < 300 );

		if ( is_array( $data ) && isset( $data['message'] ) ) {
			$result['message'] = (string) $data['message'];
		} elseif ( ! $result['ok'] ) {
			$result['message'] = sprintf(
				/* translators: %d: HTTP status code returned by the API. */
				__( 'Permintaan gagal (HTTP %d).', 'lulgusta-order-status-messages' ),
				$code
			);
		}

		return $result;
	}
}
