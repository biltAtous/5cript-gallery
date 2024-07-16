<?php

/*
 * Plugin Name:       Gallery 5cript
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       Create a front end gallery with a simple shortcode.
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

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
//Constants
if (!defined('GALLERY_5CRIPT_PATH')) {
    define('GALLERY_5CRIPT_PATH', plugin_dir_path(__FILE__));
}
if (!defined('GALLERY_5CRIPT_URL')) {
    define('GALLERY_5CRIPT_URL', plugin_dir_url(__FILE__));
}

if (!defined('GALLERY_5CRIPT_EDIT')) {
    define('GALLERY_5CRIPT_EDIT', 'edit-gallery-5cript');
}
if (!defined('GALLERY_5CRIPT_NEW')) {
    define('GALLERY_5CRIPT_NEW', 'new-gallery-5cript');
}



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
        `type` VARCHAR(200) NULL DEFAULT NULL ,
        `settings` JSON DEFAULT NULL,
        `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)) $charset_collate; ";

    dbDelta( $sql_gallery_table );

    //gallery table -> info about each gallery
    $gallery_table_media = $wpdb->prefix . "gallery_5cript_media";


    $sql_gallery_media = "CREATE TABLE IF NOT EXISTS $gallery_table_media (
        `id` INT(200) UNSIGNED NOT NULL AUTO_INCREMENT ,
        `media_id` INT(200) NULL NOT NULL, 
        `order` INT(200) UNSIGNED NULL, 
        `gallery_id` INT(200) NULL NOT NULL ,
        PRIMARY KEY (`id`)) $charset_collate; ";

    dbDelta( $sql_gallery_media );

} 
add_action( 'init', 'gallery_5cript_setup_db' );



/**
 * 
 * Admin CSS
 * 
 * 
*/

function gallery_5cript_pluginStyles() {
    //use the same style for front and back
    wp_register_style('output_css',  plugin_dir_url(__FILE__) . 'output.css', [], '1.2.2' );
    wp_enqueue_style('output_css');
}
add_action( 'init', 'gallery_5cript_pluginStyles' );


/**
 * 
 * Admin JS
 * 
 * 
*/

 function gallery_5cript_plugin_javascript_admin() {
    //this script has to load exclusively on admin area!
    //todo // 5cript_gallery GET['page']
	wp_enqueue_script( 'edit-js', plugin_dir_url(__FILE__) . 'admin/js/edit.js', array('jquery'), null, true );
	wp_localize_script( 'edit-js', 'edit_js_object',
		array( 
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'saveImagesNonce' => wp_create_nonce('save_images_nonce')
		)
	);

}
add_action( 'admin_footer', 'gallery_5cript_plugin_javascript_admin' );


//todo enqueue front js and style
// add_action( 'wp_enqueue_scripts', 'register_wprs' );

add_action( 'wp_enqueue_scripts', 'gallery_5cript_frontend_scripts' );
function gallery_5cript_frontend_scripts(){
    wp_enqueue_script( 'front_gallery_5cript_js', GALLERY_5CRIPT_URL . 'front/js/front.js' , array(), '1.0.0');
}

/**
 * 
 *  Admin Menus and Submenus
*/
function gallery_5cript_menu(){
    add_menu_page( 
        'Gallery5script', 
        'Manage Galleries' , 
        'administrator' ,
        GALLERY_5CRIPT_PATH . 'manage.php',
        null,
        //GALLERY_5CRIPT_URL . 'five.svg',
        'dashicons-format-image',
    4 );    

    add_submenu_page(
        GALLERY_5CRIPT_PATH . 'manage.php',
        'new gallery',
        'new',
        'administrator',
        GALLERY_5CRIPT_NEW,
        'new_gallery'
    );

    add_submenu_page(
        GALLERY_5CRIPT_PATH . 'manage.php',
        'edit gallery',
        'edit',
        'administrator',
        GALLERY_5CRIPT_EDIT,
        'edit_gallery'
    );
}
add_action('admin_menu', 'gallery_5cript_menu');

/**
 * callback function for submenu
*/
function new_gallery(){
    require_once( GALLERY_5CRIPT_PATH . 'new.php' );
}
/**
 * callback function for submenu
*/
function edit_gallery(){
    require_once( GALLERY_5CRIPT_PATH . 'edit.php' );
}

function new_gallery_record_admin_action(){

    global $wpdb;

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php');
    // $txt = $_REQUEST['data'];
    $text = isset($_POST['title'])? $_POST['title'] : '';
    $type = isset($_POST['type'])? $_POST['type'] : '';

    $gallery_table = $wpdb->prefix . "gallery_5cript";
    $query = $wpdb->get_results(" INSERT INTO `$gallery_table` (`name`, `type`) VALUES ('$text', '$type') ", OBJECT);

    wp_redirect( $_SERVER['HTTP_REFERER'] );
    exit();
}

add_action( 'admin_post_gallery5criptnewaction', 'new_gallery_record_admin_action' );


function gallery5cript_insert_media_action(){

    global $wpdb;

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php');
    $ids = isset($_POST['ids']) ? $_POST['ids'] : [];
    $gallery_id = isset($_POST['gallery_id']) ? $_POST['gallery_id'] : '';
    $gallery_table = $wpdb->prefix . "gallery_5cript_media";

    require_once( GALLERY_5CRIPT_PATH . 'helper.php' );

    $order = find_max_order_in_gallery($gallery_id);

    foreach($ids as $details){
        $details = explode(',', $details);
        $id = $details[0];
        $order = $details[1];
        if($gallery_id){
            $order += 1;
            $query = $wpdb->get_results(" INSERT INTO `$gallery_table` (`media_id`, `order`, `gallery_id`) VALUES ('$id', '$order', '$gallery_id') ", OBJECT);
        }
    }
    
    wp_redirect( $_SERVER['HTTP_REFERER'] );
    exit();
}

add_action( 'admin_post_gallery5cript_insert_media', 'gallery5cript_insert_media_action' );



function gallery_shortcode_callback( $atts = [], $content = null, $tag = '') {
    // do something to $content
    // always return

    // normalize attribute keys, lowercase
	$atts = array_change_key_case( (array) $atts, CASE_LOWER );

    ob_start();
    require_once( GALLERY_5CRIPT_PATH . 'front/templates/lightbox.php' );
    

	// override default attributes with user attributes
	$gallery_atts = shortcode_atts(
		array(
			'id' => 99,
		), $atts, $tag
	);
    // return lightbox($gallery_atts['id']);
    
    // return;
    
    esc_html( lightbox($gallery_atts['id']) );
    
    return ob_get_clean();

    return esc_html( 'id is : ' . $gallery_atts['id'] );
}


/**
 * Central location to create all shortcodes.
*/
function gallery_5cript_shortcodes_init() {
    if(!shortcode_exists('gallery_shortcode')){
        add_shortcode('gallery_shortcode', 'gallery_shortcode_callback');
    }
}
add_action( 'init', 'gallery_5cript_shortcodes_init' );



// add_action( 'admin_enqueue_scripts', 'add_media_script' );

// function add_media_script( $hook_suffix ) {

//   wp_enqueue_media();

// }


add_action( 'wp_ajax_save_images', 'save_images' );
function save_images(){

    if( 
		! isset( $_REQUEST['nonce'] ) or 
       	! wp_verify_nonce( $_REQUEST['nonce'], 'save_images_nonce' ) 
    ) {
    	wp_send_json_error( "You are not allowed for this!", 403 );
  	}

    require_once( GALLERY_5CRIPT_PATH . 'helper.php' );

	if(isset($_POST['update'])){

		$data = $_POST['update'];	
        $query = update_image_order($data);
    }

    if(isset($_POST['delete'])){
		$data = $_POST['delete'];	
        $query = remove_images_from_gallery($data);
    }

    if(empty($query) || $query == [] ){
        wp_send_json(['success' => true]);
    }
    
    wp_send_json(['error' => 'something went wrong']);
    
}