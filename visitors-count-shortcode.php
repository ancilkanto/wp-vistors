<?php

/**
 * Display visitors count in the frontend using shortcode [wp_visitors_count]
 *
 * @package WP_Visitors
 * @since 1.0.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode('wp_visitors_count', 'wp_visitors_count_shortcode');
function wp_visitors_count_shortcode() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'wp_visitors';
    $visitors_count = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
    // make the count to at least four digits (only if below 1000)
    if ($visitors_count < 1000) {
        $visitors_count = str_pad($visitors_count, 4, '0', STR_PAD_LEFT);
    }
    return '<div class="wp-visitors-count">' .esc_html($visitors_count) . '</div>';
}
