<?php
/**
 * Removes the plugin's one option.
 *
 * @package GaplesslyBooking
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'gaplessly_booking_slug' );
