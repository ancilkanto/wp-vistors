<?php

/**
 * Install the plugin
 *
 * @package WP_Visitors
 * @since 1.0.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


class WP_Visitors_Install {
    public static function activate_plugin() {
        // Create the database table
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

        $table_name = $wpdb->prefix . 'wp_visitors';
        $create_wp_visitors_table_query = "CREATE TABLE IF NOT EXISTS $table_name (
            id INT AUTO_INCREMENT PRIMARY KEY,  
            ip_address VARCHAR(255) NOT NULL,
            user_agent VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY ip_address (ip_address)
        ) $charset_collate";

        @dbDelta($create_wp_visitors_table_query);        
    }
}