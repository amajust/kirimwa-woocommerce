<?php
/**
 * Admin settings screen and test-send handler.
 *
 * @package KirimWA_WooCommerce
 */

namespace KirimwaWC;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the settings page under WooCommerce and stores options.
 */
class Settings {

	const OPTION = 'kirimwa_woocommerce_settings';
	const PAGE   = 'kirimwa-chat-order-notifications';

	/**
	 * Hook the admin UI.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_post_kirimwa_woocommerce_test', array( __CLASS__, 'handle_test_send' ) );
	}

	/**
	 * Default option values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'  => '1',
			'api_key'  => '',
			'base_url' => Client::DEFAULT_BASE,
			'statuses' => array( 'processing', 'completed' ),
			'template' => "Halo {name}, pesanan #{order_id} sebesar Rp {total} kini berstatus {status}.\n\nTerima kasih sudah berbelanja di {site_name}.",
		);
	}

	/**
	 * Current options merged with defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$options = wp_parse_args( $saved, self::defaults() );
		if ( ! is_array( $options['statuses'] ) ) {
			$options['statuses'] = array();
		}
		return $options;
	}

	/**
	 * Statuses a notification can be triggered on.
	 *
	 * @return array<string,string>
	 */
	public static function available_statuses() {
		return array(
			'pending'    => __( 'Menunggu pembayaran', 'kirimwa-chat-order-notifications' ),
			'processing' => __( 'Diproses (pembayaran diterima)', 'kirimwa-chat-order-notifications' ),
			'on-hold'    => __( 'Ditahan', 'kirimwa-chat-order-notifications' ),
			'completed'  => __( 'Selesai', 'kirimwa-chat-order-notifications' ),
			'cancelled'  => __( 'Dibatalkan', 'kirimwa-chat-order-notifications' ),
			'refunded'   => __( 'Dana dikembalikan', 'kirimwa-chat-order-notifications' ),
			'failed'     => __( 'Gagal', 'kirimwa-chat-order-notifications' ),
		);
	}

	/**
	 * Add the submenu page under WooCommerce.
	 */
	public static function add_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'KirimWA WhatsApp', 'kirimwa-chat-order-notifications' ),
			__( 'KirimWA WhatsApp', 'kirimwa-chat-order-notifications' ),
			'manage_woocommerce',
			self::PAGE,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Register the option and fields.
	 */
	public static function register() {
		register_setting(
			'kirimwa_woocommerce',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section(
			'kirimwa_woocommerce_main',
			__( 'Pengaturan Notifikasi', 'kirimwa-chat-order-notifications' ),
			array( __CLASS__, 'section_intro' ),
			self::PAGE
		);

		add_settings_field( 'kirimwa_enabled', __( 'Status', 'kirimwa-chat-order-notifications' ), array( __CLASS__, 'field_enabled' ), self::PAGE, 'kirimwa_woocommerce_main' );
		add_settings_field( 'kirimwa_api_key', __( 'API Key', 'kirimwa-chat-order-notifications' ), array( __CLASS__, 'field_api_key' ), self::PAGE, 'kirimwa_woocommerce_main' );
		add_settings_field( 'kirimwa_base_url', __( 'Base URL API', 'kirimwa-chat-order-notifications' ), array( __CLASS__, 'field_base_url' ), self::PAGE, 'kirimwa_woocommerce_main' );
		add_settings_field( 'kirimwa_statuses', __( 'Kirim saat status', 'kirimwa-chat-order-notifications' ), array( __CLASS__, 'field_statuses' ), self::PAGE, 'kirimwa_woocommerce_main' );
		add_settings_field( 'kirimwa_template', __( 'Template pesan', 'kirimwa-chat-order-notifications' ), array( __CLASS__, 'field_template' ), self::PAGE, 'kirimwa_woocommerce_main' );
	}

	/**
	 * Section description.
	 */
	public static function section_intro() {
		echo '<p>' . esc_html__( 'Hubungkan toko WooCommerce Anda ke nomor WhatsApp lewat API KirimWA. Dapatkan API key gratis di console KirimWA.', 'kirimwa-chat-order-notifications' ) . '</p>';
		echo '<p><a class="button" href="https://kirimwa.cloud/api/v1/dashboard" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Buka console KirimWA', 'kirimwa-chat-order-notifications' ) . '</a> <a class="button" href="https://kirimwa.cloud/docs" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Dokumentasi API', 'kirimwa-chat-order-notifications' ) . '</a></p>';
	}

	/**
	 * Enable checkbox.
	 */
	public static function field_enabled() {
		$options = self::get();
		printf(
			'<label><input type="checkbox" name="%1$s[enabled]" value="1" %2$s /> %3$s</label>',
			esc_attr( self::OPTION ),
			checked( '1', $options['enabled'], false ),
			esc_html__( 'Aktifkan pengiriman notifikasi WhatsApp', 'kirimwa-chat-order-notifications' )
		);
	}

	/**
	 * API key field.
	 */
	public static function field_api_key() {
		$options = self::get();
		printf(
			'<input type="password" class="regular-text" autocomplete="off" name="%1$s[api_key]" value="%2$s" />',
			esc_attr( self::OPTION ),
			esc_attr( $options['api_key'] )
		);
		echo '<p class="description">' . esc_html__( 'API key rahasia dari console KirimWA. Jangan bagikan ke siapa pun.', 'kirimwa-chat-order-notifications' ) . '</p>';
	}

	/**
	 * Base URL field.
	 */
	public static function field_base_url() {
		$options = self::get();
		printf(
			'<input type="url" class="regular-text" name="%1$s[base_url]" value="%2$s" placeholder="https://kirimwa.cloud" />',
			esc_attr( self::OPTION ),
			esc_attr( $options['base_url'] )
		);
		echo '<p class="description">' . esc_html__( 'Biarkan default kecuali Anda memakai domain KirimWA lain.', 'kirimwa-chat-order-notifications' ) . '</p>';
	}

	/**
	 * Status checkboxes.
	 */
	public static function field_statuses() {
		$options   = self::get();
		$selected  = is_array( $options['statuses'] ) ? $options['statuses'] : array();
		$available = self::available_statuses();

		echo '<fieldset>';
		foreach ( $available as $slug => $label ) {
			printf(
				'<label style="display:block;margin-bottom:4px;"><input type="checkbox" name="%1$s[statuses][]" value="%2$s" %3$s /> %4$s</label>',
				esc_attr( self::OPTION ),
				esc_attr( $slug ),
				checked( in_array( $slug, $selected, true ), true, false ),
				esc_html( $label )
			);
		}
		echo '</fieldset>';
		echo '<p class="description">' . esc_html__( 'Notifikasi dikirim sekali per status per pesanan.', 'kirimwa-chat-order-notifications' ) . '</p>';
	}

	/**
	 * Template textarea.
	 */
	public static function field_template() {
		$options = self::get();
		printf(
			'<textarea class="large-text code" rows="5" name="%1$s[template]">%2$s</textarea>',
			esc_attr( self::OPTION ),
			esc_textarea( $options['template'] )
		);
		echo '<p class="description">' . esc_html__( 'Placeholder: {name}, {full_name}, {order_id}, {total}, {status}, {order_date}, {site_name}, {items}', 'kirimwa-chat-order-notifications' ) . '</p>';
	}

	/**
	 * Sanitize the submitted options.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$defaults = self::defaults();
		$input    = is_array( $input ) ? $input : array();
		$output   = array();

		$output['enabled'] = ! empty( $input['enabled'] ) ? '1' : '';

		$output['api_key'] = isset( $input['api_key'] ) ? sanitize_text_field( $input['api_key'] ) : '';

		$base                = isset( $input['base_url'] ) ? esc_url_raw( trim( (string) $input['base_url'] ) ) : '';
		$output['base_url']  = '' !== $base ? $base : $defaults['base_url'];

		$allowed  = array_keys( self::available_statuses() );
		$statuses = isset( $input['statuses'] ) && is_array( $input['statuses'] ) ? $input['statuses'] : array();
		$statuses = array_map( 'sanitize_key', $statuses );
		$output['statuses'] = array_values( array_intersect( $statuses, $allowed ) );

		$template           = isset( $input['template'] ) ? sanitize_textarea_field( $input['template'] ) : '';
		$output['template'] = '' !== $template ? $template : $defaults['template'];

		return $output;
	}

	/**
	 * Render the settings page and the test-send form.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$result = get_transient( 'kirimwa_woocommerce_test_result' );
		if ( false !== $result ) {
			delete_transient( 'kirimwa_woocommerce_test_result' );
			if ( is_array( $result ) && ! empty( $result['ok'] ) ) {
				echo '<div class="notice notice-success"><p>' . esc_html__( 'Pesan tes berhasil dikirim.', 'kirimwa-chat-order-notifications' ) . '</p></div>';
			} else {
				$msg = is_array( $result ) && isset( $result['message'] ) ? (string) $result['message'] : __( 'Pesan tes gagal dikirim.', 'kirimwa-chat-order-notifications' );
				echo '<div class="notice notice-error"><p>' . esc_html( $msg ) . '</p></div>';
			}
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'KirimWA — Notifikasi WhatsApp', 'kirimwa-chat-order-notifications' ); ?></h1>
			<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
				<?php
				settings_fields( 'kirimwa_woocommerce' );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>

			<hr />

			<h2><?php echo esc_html__( 'Kirim pesan tes', 'kirimwa-chat-order-notifications' ); ?></h2>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="kirimwa_woocommerce_test" />
				<?php wp_nonce_field( 'kirimwa_woocommerce_test' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="kirimwa-test-phone"><?php echo esc_html__( 'Nomor WhatsApp', 'kirimwa-chat-order-notifications' ); ?></label></th>
						<td><input type="text" id="kirimwa-test-phone" class="regular-text" name="test_phone" placeholder="081234567890" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="kirimwa-test-message"><?php echo esc_html__( 'Pesan', 'kirimwa-chat-order-notifications' ); ?></label></th>
						<td><textarea id="kirimwa-test-message" class="large-text" rows="3" name="test_message"><?php echo esc_textarea( __( 'Tes notifikasi KirimWA dari WooCommerce.', 'kirimwa-chat-order-notifications' ) ); ?></textarea></td>
					</tr>
				</table>
				<?php submit_button( __( 'Kirim pesan tes', 'kirimwa-chat-order-notifications' ), 'secondary', 'submit', false ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Handle the test-send form.
	 */
	public static function handle_test_send() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die(
				esc_html__( 'Anda tidak memiliki izin.', 'kirimwa-chat-order-notifications' ),
				esc_html__( 'Forbidden', 'kirimwa-chat-order-notifications' ),
				array( 'response' => 403 )
			);
		}

		check_admin_referer( 'kirimwa_woocommerce_test' );

		$phone   = isset( $_POST['test_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['test_phone'] ) ) : '';
		$message = isset( $_POST['test_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['test_message'] ) ) : '';
		if ( '' === $message ) {
			$message = __( 'Tes notifikasi KirimWA dari WooCommerce.', 'kirimwa-chat-order-notifications' );
		}

		$options = self::get();
		$client  = new Client( $options['api_key'], $options['base_url'] );
		$result  = $client->send( $phone, 'TEST-' . gmdate( 'YmdHis' ), $message );

		set_transient( 'kirimwa_woocommerce_test_result', $result, 60 );

		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
