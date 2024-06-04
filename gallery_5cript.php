<?php

/*
 * Plugin Name:       Gallery 5cript
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       Handle the basics with this plugin.
 * Version:           1.0.0
 * Requires at least: 6.5.2
 * Requires PHP:      8.0
 * Author:            Billy Basdras
 * Author URI:        https://www.linkedin.com/in/billybasdras/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://5cript.com
 * Text Domain:       gallery-5cript
 */


 /**
 * Create tables
 */

function gallery_5cript_setup_db() {
    global $wpdb;

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php');

    $charset_collate = $wpdb->get_charset_collate();

    //gallery table -> info about each gallery
    $gallery_table = $wpdb->prefix . "gallery_5cript";

    $sql_gallery_table = "CREATE TABLE IF NOT EXISTS $gallery_table (
        `id` INT(200) UNSIGNED NOT NULL AUTO_INCREMENT ,
        `name` VARCHAR(200) NULL NOT NULL, 
        `shortcode` VARCHAR(200) NULL DEFAULT NULL, 
        `type` VARCHAR(200) NULL DEFAULT NULL ,
        `settings` JSON DEFAULT NULL,
        PRIMARY KEY (`id`)) $charset_collate; ";

    dbDelta( $sql_gallery_table );

    //gallery table -> info about each gallery
    $gallery_table_media = $wpdb->prefix . "gallery_5cript_media";


    $sql_gallery_media = "CREATE TABLE IF NOT EXISTS $gallery_table_media (
        `id` INT(200) UNSIGNED NOT NULL AUTO_INCREMENT ,
        `media_id` INT(200) NULL NOT NULL, 
        `gallery_id` INT(200) NULL NOT NULL ,
        PRIMARY KEY (`id`)) $charset_collate; ";

    dbDelta( $sql_gallery_media );

} 
add_action( 'init', 'gallery_5cript_setup_db' );





function gallery_5cript_menu(){
    add_menu_page( 
        'Gallery5script', 
        'Manage Galleries' , 
        'administrator' ,
        plugin_dir_path(__FILE__) . 'manage.php',
        null,
        plugin_dir_url(__FILE__) . 'five.png',
    4 );    
}
add_action('admin_menu', 'gallery_5cript_menu');
    



