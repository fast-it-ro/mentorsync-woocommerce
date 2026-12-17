<?php
/**
 * Plugin Name:       MentorSync pentru WooCommerce
 * Plugin URI:        https://mentorsync.ro/
 * Description:       Leagă magazinul de contul MentorSync, care va trimite comenzile în WinMENTOR. Acces anticipat: deocamdată pluginul verifică doar cheia de cont și nu trimite nicio comandă.
 * Version:           0.1.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.9
 * Author:            MentorSync
 * Author URI:        https://mentorsync.ro/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mentorsync-woocommerce
 */

defined( 'ABSPATH' ) || exit;

define( 'MENTORSYNC_WC_VERSION', '0.1.1' );
define( 'MENTORSYNC_WC_FILE', __FILE__ );
if ( ! defined( 'MENTORSYNC_API_URL' ) ) {
	// Can be set in wp-config.php for testing against another server.
	define( 'MENTORSYNC_API_URL', 'https://api.mentorsync.ro/v1' );
}

require_once __DIR__ . '/includes/class-api.php';
require_once __DIR__ . '/includes/class-events.php';
require_once __DIR__ . '/includes/class-admin.php';

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		MentorSync_Events::init();
		if ( is_admin() ) {
			MentorSync_Admin::init();
		}
	}
);

// Re-checks the account once a day, so the shop sees when the account is switched on.
add_action( 'mentorsync_daily_check', array( 'MentorSync_Api', 'refresh' ) );
register_activation_hook(
	__FILE__,
	function () {
		if ( ! wp_next_scheduled( 'mentorsync_daily_check' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'mentorsync_daily_check' );
		}
	}
);
register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'mentorsync_daily_check' );
	}
);
