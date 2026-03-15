<?php
/**
 * Plugin Name: Al-Badar Pharmacy Management System
 * Description: A High-End, Native WP standalone pharmacy application for Al-Badar Pharmacy (Opposite BVH Bahawalpur).
 * Version: 1.0.0
 * Author: Sikandar Hayat Baba
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. DATABASE SCHEMA & ACTIVATION
 */
register_activation_hook( __FILE__, 'ab_pharmacy_activate' );

function ab_pharmacy_activate() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    // Custom Tables for Inventory, Sales, and Prescriptions
    $sql = "CREATE TABLE {$wpdb->prefix}ab_inventory (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        med_name varchar(255) NOT NULL,
        generic_name varchar(255),
        batch_no varchar(100),
        expiry_date date,
        stock_qty int(11) DEFAULT 0,
        sale_price decimal(10,2),
        PRIMARY KEY  (id)
    ) $charset_collate;
    
    CREATE TABLE {$wpdb->prefix}ab_sales (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        sale_date datetime DEFAULT CURRENT_TIMESTAMP,
        total_amount decimal(10,2),
        items_json text,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );

    // 2. AUTOMATIC ZERO-TOUCH SETUP: Create Dashboard Page
    $page_check = get_page_by_path('al-badar-app');
    if ( ! $page_check ) {
        wp_insert_post( array(
            'post_title'   => 'Al-Badar Dashboard',
            'post_content' => '[al_badar_system]',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_name'    => 'al-badar-app'
        ) );
    }
}

/**
 * 3. STANDALONE FRONTEND SHELL (Theme Bypass)
 */
add_action( 'template_redirect', 'ab_pharmacy_redirect_shell' );
function ab_pharmacy_redirect_shell() {
    if ( is_page( 'al-badar-app' ) ) {
        $shell_file = plugin_dir_path( __FILE__ ) . 'app-shell.php';
        if ( file_exists( $shell_file ) ) {
            include $shell_file;
            exit;
        }
    }
}
