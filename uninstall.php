<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'mentorsync_api_key' );
delete_option( 'mentorsync_account' );
delete_option( 'mentorsync_event_counts' );
wp_clear_scheduled_hook( 'mentorsync_daily_check' );
