<?php

/**
 * Add Visitors to the database
 *
 * @package WP_Visitors
 * @since 1.0.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Visitors_Add_Visitor {
    public static function add_visitor() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wp_visitors';
        $ip_address = sanitize_text_field($_SERVER['REMOTE_ADDR']); // Get the IP address of the visitor
        $user_agent = sanitize_text_field($_SERVER['HTTP_USER_AGENT']); // Get the user agent of the visitor
        $created_at = current_time('mysql'); // Get the current time
        
        // Add the visitor to the database if they don't already exist
        if ( ! self::check_if_visitor_exists($ip_address) ) { // Check if the visitor already exists in the database
            $wpdb->insert( $table_name, array( 'ip_address' => $ip_address, 'user_agent' => $user_agent, 'created_at' => $created_at ) );            
        }
    }

    public static function check_if_visitor_exists($ip_address) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wp_visitors';
        $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table_name WHERE ip_address = %s", $ip_address ) );
        if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table_name WHERE ip_address = %s", $ip_address ) ) ) {
            return true;
        } else {
            return false;
        }
    }

}

add_action('init', 'wp_vistors_init');
function wp_vistors_init() {    
    WP_Visitors_Add_Visitor::add_visitor();    
}