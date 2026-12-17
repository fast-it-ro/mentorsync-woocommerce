<?php
/**
 * Talks to the MentorSync server. In this version: account key check only.
 * The sync itself runs on the server, not in the plugin.
 */

defined( 'ABSPATH' ) || exit;

final class MentorSync_Api {

	const OPT_KEY    = 'mentorsync_api_key';
	const OPT_STATUS = 'mentorsync_account';

	public static function key() {
		return (string) get_option( self::OPT_KEY, '' );
	}

	/**
	 * Last known account state:
	 * state = none | waitlist | active | invalid | unreachable, plus message and checked (timestamp).
	 */
	public static function status() {
		$s = get_option( self::OPT_STATUS );
		return is_array( $s ) ? $s : array( 'state' => 'none', 'message' => '', 'checked' => 0 );
	}

	public static function is_active() {
		$s = self::status();
		return 'active' === $s['state'];
	}

	/** Sends only the key, the shop address and the versions. No orders, no customer data. */
	public static function verify( $key ) {
		$response = wp_remote_post(
			trailingslashit( MENTORSYNC_API_URL ) . 'license/verify',
			array(
				'timeout' => 10,
				'headers' => array(
					'Authorization' => 'Bearer ' . $key,
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'site'           => home_url(),
						'plugin_version' => MENTORSYNC_WC_VERSION,
						'wc_version'     => defined( 'WC_VERSION' ) ? WC_VERSION : '',
						'wp_version'     => get_bloginfo( 'version' ),
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			$status = array( 'state' => 'unreachable', 'message' => $response->get_error_message() );
		} else {
			$code = wp_remote_retrieve_response_code( $response );
			$data = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( 200 === $code && is_array( $data ) && ! empty( $data['valid'] ) ) {
				$state  = isset( $data['status'] ) && in_array( $data['status'], array( 'waitlist', 'active' ), true ) ? $data['status'] : 'waitlist';
				$status = array( 'state' => $state, 'message' => isset( $data['message'] ) ? sanitize_text_field( $data['message'] ) : '' );
			} elseif ( in_array( $code, array( 401, 403 ), true ) ) {
				$status = array( 'state' => 'invalid', 'message' => '' );
			} else {
				/* translators: %d: HTTP status code */
				$status = array( 'state' => 'unreachable', 'message' => sprintf( __( 'Serverul a răspuns cu codul %d.', 'mentorsync-woocommerce' ), $code ) );
			}
		}
		$status['checked'] = time();
		update_option( self::OPT_STATUS, $status, false );
		return $status;
	}

	/** Daily re-check. Keeps the last good state when the server cannot be reached. */
	public static function refresh() {
		$key = self::key();
		if ( '' === $key ) {
			return;
		}
		$before = self::status();
		$after  = self::verify( $key );
		if ( 'unreachable' === $after['state'] && in_array( $before['state'], array( 'waitlist', 'active' ), true ) ) {
			$before['checked'] = time();
			update_option( self::OPT_STATUS, $before, false );
		}
	}
}
