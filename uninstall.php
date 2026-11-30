<?php
/**
 * Removes the settings of EasyWeek Booking when the plugin is deleted.
 *
 * @package EasyWeek_Booking
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'easyweek_booking' );
