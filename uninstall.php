<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

// if uninstall.php is not called by WordPress, die
if (! defined('WP_UNINSTALL_PLUGIN') ) {
    die;
}

class Gallery_5cript_Uninstaller
{

    /**
     * Uninstall the plugin.
     */
    public static function uninstall()
    {
        // Check if the user has requested to delete the plugin data
        $delete_data = get_option('gallery_5cript_delete_data_on_uninstall');

        if ($delete_data) {
            self::delete_plugin_data();
        }

        // Delete the option to keep the database clean
        delete_option('gallery_5cript_delete_data_on_uninstall');
    }

    /**
     * Delete the plugin data.
     */
    private static function delete_plugin_data()
    {
        global $wpdb;

        // Define the table names
        $gallery_table = $wpdb->prefix . "gallery_5cript";
        $gallery_table_media = $wpdb->prefix . "gallery_5cript_media";

        // Drop the tables
        $wpdb->query(            
            $wpdb->prepare(
                "DROP TABLE IF EXISTS %i", $gallery_table
            )
        );
        $wpdb->query(            
            $wpdb->prepare(
                "DROP TABLE IF EXISTS %i", $gallery_table_media
            )
        );
    }
}

// Execute the uninstallation
Gallery_5cript_Uninstaller::uninstall();