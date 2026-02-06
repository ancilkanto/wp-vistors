<?php
/**
 * Plugin Name: WP Visitors
 * Description: A plugin to track website visitors.
 * Version: 1.0.0
 * Plugin URI: https://github.com/ancilkanto/wp-visitors
 * Author: Ancil K Anto
 * Author URI: https://github.com/ancilkanto
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-visitors
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


// Define plugin constants
define('WP_VISITORS_VERSION', '1.0.0');
define('WP_VISITORS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WP_VISITORS_PLUGIN_PATH', plugin_dir_path(__FILE__));

//Install the plugin
require_once WP_VISITORS_PLUGIN_PATH . 'install-plugin.php';
register_activation_hook( __FILE__, function() {
	WP_Visitors_Install::activate_plugin( __FILE__ );
} );

// List visitors in WordPress Admin Panel (only load in admin area)
if ( is_admin() ) {
	require_once WP_VISITORS_PLUGIN_PATH . 'admin/visitors-list.php';
	new WP_Visitors_List_Table();
}

// Add visitors to the database (only load in frontend)
if ( ! is_admin() ) {
	require_once WP_VISITORS_PLUGIN_PATH . 'add-visitor.php';
}

// Display visitors count in the frontend using shortcode [wp_visitors_count]
require_once WP_VISITORS_PLUGIN_PATH . 'visitors-count-shortcode.php';
