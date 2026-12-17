<?php
/**
 * Listens to the shop events the connector will need. Early access: nothing is sent anywhere.
 * Each event is only counted here, without any order or customer data, so the shop owner
 * can see on the MentorSync page how much would be synced.
 */

defined( 'ABSPATH' ) || exit;

final class MentorSync_Events {

	const OPT_COUNTS = 'mentorsync_event_counts';

	public static function init() {
		add_action( 'woocommerce_new_order', function ( $order_id ) {
			self::record( 'order_created', $order_id );
		} );
		add_action( 'woocommerce_order_status_changed', function ( $order_id, $from, $to ) {
			$map = array(
				'processing' => 'order_paid',
				'completed'  => 'order_completed',
				'cancelled'  => 'order_cancelled',
			);
			if ( isset( $map[ $to ] ) ) {
				self::record( $map[ $to ], $order_id );
			}
		}, 10, 3 );
		add_action( 'woocommerce_order_refunded', function ( $order_id ) {
			self::record( 'refund_created', $order_id );
		} );
		add_action( 'woocommerce_product_set_stock', function ( $product ) {
			self::record( 'stock_changed', $product->get_id() );
		} );
		add_action( 'woocommerce_variation_set_stock', function ( $product ) {
			self::record( 'stock_changed', $product->get_id() );
		} );
	}

	/**
	 * Single place every event goes through.
	 * When the account is active, the server will pull the changed orders through the WooCommerce
	 * REST API with keys the owner creates for it; the plugin will only notify it here.
	 * That notification is not part of this version.
	 */
	public static function record( $type, $object_id ) {
		$counts = self::counts();
		$counts[ $type ] = ( isset( $counts[ $type ] ) ? $counts[ $type ] : 0 ) + 1;
		if ( empty( $counts['since'] ) ) {
			$counts['since'] = time();
		}
		update_option( self::OPT_COUNTS, $counts, false );
	}

	public static function counts() {
		$c = get_option( self::OPT_COUNTS );
		return is_array( $c ) ? $c : array();
	}
}
