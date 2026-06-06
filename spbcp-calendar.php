<?php
/**
 * Plugin Name: Saint Paul's 1928 BCP Calendar
 * Plugin URI: https://www.saintpauls.net/
 * Description: Lightweight shortcode for a 1928 Book of Common Prayer liturgical calendar.
 * Version: 0.5.3
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Steve Macias
 * Text Domain: spbcp-calendar
 *
 * @package SPBCP_Calendar
 */

defined( 'ABSPATH' ) || exit;

define( 'SPBCP_CALENDAR_VERSION', '0.5.3' );
define( 'SPBCP_CALENDAR_FILE', __FILE__ );
define( 'SPBCP_CALENDAR_PATH', plugin_dir_path( __FILE__ ) );
define( 'SPBCP_CALENDAR_URL', plugin_dir_url( __FILE__ ) );
define( 'SPBCP_CALENDAR_PAGE_SLUG', '1928-bcp-calendar' );
define( 'SPBCP_CALENDAR_MIN_YEAR', 2025 );
define( 'SPBCP_CALENDAR_MAX_YEAR', 2028 );

require_once SPBCP_CALENDAR_PATH . 'includes/class-spbcp-calendar-propers.php';
require_once SPBCP_CALENDAR_PATH . 'includes/class-spbcp-calendar-data.php';
require_once SPBCP_CALENDAR_PATH . 'includes/class-spbcp-calendar-renderer.php';
require_once SPBCP_CALENDAR_PATH . 'includes/class-spbcp-calendar-schema.php';
require_once SPBCP_CALENDAR_PATH . 'includes/class-spbcp-calendar-sitemaps.php';
require_once SPBCP_CALENDAR_PATH . 'includes/class-spbcp-calendar-plugin.php';

if ( ! function_exists( 'spbcp_calendar_bootstrap' ) ) {
	/**
	 * Boots the Saint Paul's 1928 BCP Calendar plugin.
	 *
	 * @return void
	 */
	function spbcp_calendar_bootstrap() {
		SPBCP_Calendar_Plugin::instance();
	}
}

add_action( 'plugins_loaded', 'spbcp_calendar_bootstrap' );

if ( ! function_exists( 'spbcp_calendar_activate' ) ) {
	/**
	 * Registers rewrite rules when the plugin is activated.
	 *
	 * @return void
	 */
	function spbcp_calendar_activate() {
		SPBCP_Calendar_Plugin::maybe_create_calendar_page();
		SPBCP_Calendar_Plugin::register_rewrite_rules();
		flush_rewrite_rules();
	}
}

if ( ! function_exists( 'spbcp_calendar_deactivate' ) ) {
	/**
	 * Flushes rewrite rules when the plugin is deactivated.
	 *
	 * @return void
	 */
	function spbcp_calendar_deactivate() {
		flush_rewrite_rules();
	}
}

register_activation_hook( SPBCP_CALENDAR_FILE, 'spbcp_calendar_activate' );
register_deactivation_hook( SPBCP_CALENDAR_FILE, 'spbcp_calendar_deactivate' );
