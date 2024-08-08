<?php

/*
 * Plugin Name:       Gallery 5cript
 * Plugin URI:        https://5cript.com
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
if (! defined('ABSPATH') ) {
    exit;
}

class Gallery_5cript_Plugin
{

    public $plugin_data;

    public function __construct()
    {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
        $this->plugin_data = get_plugin_data( __FILE__ );
    }
    
    /**
     * Define plugin constants.
     */
    private function define_constants()
    {
        define('GALLERY_5CRIPT_PATH', plugin_dir_path(__FILE__));
        define('GALLERY_5CRIPT_URL', plugin_dir_url(__FILE__));
        define('GALLERY_5CRIPT_EDIT', 'edit-gallery-5cript');
        define('GALLERY_5CRIPT_NEW', 'new-gallery-5cript');
    }
    /**
     * Include necessary files.
     */
    private function includes()
    {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    }
    /**
     * Initialize WordPress hooks.
     */
    private function init_hooks()
    {
        register_activation_hook( __FILE__, [$this, 'setup_db'] );
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_styles']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_frontend_styles']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_scripts']);
        add_action('admin_footer', [$this, 'enqueue_admin_scripts']);
        add_action('admin_menu', [$this, 'add_admin_menus']);
        add_action('admin_post_gallery5criptnewaction', [$this, 'new_gallery_record']);
        add_action('admin_post_gallery5cript_insert_media', [$this, 'insert_media']);
        add_action('init', [$this, 'init_shortcodes']);
        add_action('wp_ajax_save_images', [$this, 'save_images']);
    }
    /**
     * Setup database tables.
     */
    public function setup_db()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $gallery_table = $wpdb->prefix . "gallery_5cript";
        $sql_gallery_table = " CREATE TABLE IF NOT EXISTS $gallery_table (
            `id` INT(200) UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(200) NOT NULL, 
            `type` VARCHAR(200) DEFAULT NULL,
            `css` LONGTEXT DEFAULT NULL,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) $charset_collate; ";
        dbDelta($sql_gallery_table);

        $gallery_table_media = $wpdb->prefix . "gallery_5cript_media";
        $sql_gallery_media = " CREATE TABLE IF NOT EXISTS $gallery_table_media (
            `id` INT(200) UNSIGNED NOT NULL AUTO_INCREMENT,
            `media_id` INT(200) NOT NULL, 
            `order` INT(200) UNSIGNED NULL,
            `gallery_id` INT(200) NOT NULL,
            `video_id` VARCHAR(2000) NULL,
            `caption` VARCHAR(2000) NULL,
            PRIMARY KEY (`id`)
        ) $charset_collate; ";
        dbDelta($sql_gallery_media);
    }
    /**
     * Enqueue styles for front-end.
     */
    public function enqueue_frontend_styles()
    {
        wp_register_style('output_css', GALLERY_5CRIPT_URL . 'output.css', [], $this->plugin_data["Version"]);
        wp_enqueue_style('output_css');
    }
    /**
     * Enqueue scripts for front-end.
     */
    public function enqueue_frontend_scripts()
    {
        wp_enqueue_script('front_gallery_5cript_js', GALLERY_5CRIPT_URL . 'front/js/front.js', [], $this->plugin_data["Version"]);
    }
    /**
     * Enqueue scripts for admin area.
     */
    public function enqueue_admin_scripts()
    {
        wp_enqueue_script('g5-edit-js', GALLERY_5CRIPT_URL . 'admin/js/edit.js', ['jquery'], null, true);
        wp_enqueue_script('g5-new-js', GALLERY_5CRIPT_URL . 'admin/js/new.js', [], null, true);

        wp_localize_script(
            'g5-edit-js', 'edit_js_object', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'saveImagesNonce' => wp_create_nonce('save_images_nonce'),
            ]
        );
    }

    /**
     * Add admin menus and submenus.
     */
    public function add_admin_menus()
    {
        add_menu_page(
            'Gallery5script',
            'Manage Galleries',
            'administrator',
            GALLERY_5CRIPT_PATH . 'manage.php',
            null,
            'dashicons-format-image',
            4
        );

        add_submenu_page(
            GALLERY_5CRIPT_PATH . 'manage.php',
            'new gallery',
            'new',
            'administrator',
            GALLERY_5CRIPT_NEW,
            [$this, 'new_gallery']
        );

        add_submenu_page(
            GALLERY_5CRIPT_PATH . 'manage.php',
            'edit gallery',
            'edit',
            'administrator',
            GALLERY_5CRIPT_EDIT,
            [$this, 'edit_gallery']
        );
    }
    /**
     * Callback function for new gallery submenu.
     */
    public function new_gallery()
    {
        include_once GALLERY_5CRIPT_PATH . 'new.php';
    }
    /**
     * Callback function for edit gallery submenu.
     */
    public function edit_gallery()
    {
        include_once GALLERY_5CRIPT_PATH . 'edit.php';
    }

    /**
     * Handle the creation of a new gallery record.
     */
    public function new_gallery_record()
    {
        global $wpdb;
        $text = isset($_POST['title']) ? $_POST['title'] : '';
        $type = isset($_POST['type']) ? $_POST['type'] : '';

        $gallery_table = $wpdb->prefix . "gallery_5cript";
        $wpdb->insert($gallery_table, ['name' => $text, 'type' => $type]);
        $new_id = $wpdb->insert_id;
        $new_link = '/admin.php?page=edit-gallery-5cript&id='.$new_id;
        
        wp_redirect(get_admin_url().$new_link);
        exit();
    }
    /**
     * Handle the insertion of media into a gallery.
     */
    public function insert_media()
    {
        global $wpdb;
        $ids = isset($_POST['ids']) ? $_POST['ids'] : [];
        $gallery_id = isset($_POST['gallery_id']) ? $_POST['gallery_id'] : '';
        $gallery_table = $wpdb->prefix . "gallery_5cript_media";

        include_once GALLERY_5CRIPT_PATH . 'helper.php';
        $helper = new Gallery_5cript_Helper();
        $order = $helper->find_max_order_in_gallery($gallery_id);

        foreach ($ids as $details) {
            $details = explode(',', $details);
            $id = $details[0];
            $order = $details[1];

            // $order -= 1;
            if ($gallery_id) {
                // $order += 1;
                $wpdb->insert(
                    $gallery_table, [
                    'media_id' => $id,
                    'order' => $order,
                    'gallery_id' => $gallery_id
                    ]
                );
            }
        }

        wp_redirect($_SERVER['HTTP_REFERER']);
        exit();
    }
    /**
     * Initialize shortcodes.
     */
    public function init_shortcodes()
    {
        if (!shortcode_exists('gallery_shortcode')) {
            add_shortcode('gallery_shortcode', [$this, 'gallery_shortcode_callback']);
        }
    }
    /**
     * Callback function for the gallery shortcode.
     */
    public function gallery_shortcode_callback($atts = [], $content = null, $tag = '')
    {
        $atts = array_change_key_case((array)$atts, CASE_LOWER);
        ob_start();
        include_once GALLERY_5CRIPT_PATH . 'front/templates/lightbox.php';
        include_once GALLERY_5CRIPT_PATH . 'front/templates/dark.php';
        include_once GALLERY_5CRIPT_PATH . 'front/templates/mansory-light.php';
    
        $gallery_atts = shortcode_atts(
            [
                'id' => NULL,
            ], $atts, $tag
        );
        $gallery_id  = $gallery_atts['id'];

        include_once GALLERY_5CRIPT_PATH . 'helper.php';
        $helper = new Gallery_5cript_Helper();
        $type = $helper->get_gallery_type($gallery_id);
        
        if( 'lightbox' == $type ){
            esc_html(lightbox($gallery_id));
        }else if( 'dark' == $type ){
            esc_html(dark($gallery_id));
        }else if( 'mansory-light' == $type ){
            esc_html(mansory_light($gallery_id));
        }

        $css = $helper->get_gallery_css($gallery_id)[0]['css'];
        if(strlen($css)>0){
            echo '<style>';
            echo $helper->get_gallery_css($gallery_id)[0]['css'] ;
            echo '</style>';
        }

        return ob_get_clean();
    }

    /**
     * Handle AJAX request to save images.
     */
    public function save_images()
    {
        if (!isset($_REQUEST['nonce']) || !wp_verify_nonce($_REQUEST['nonce'], 'save_images_nonce')) {
            wp_send_json_error("You are not allowed for this!", 403);
        }

        include_once GALLERY_5CRIPT_PATH . 'helper.php';
        $helper = new Gallery_5cript_Helper();
        $query = [];
        if (isset($_POST['update'])) {
            $data_update = $_POST['update'];
            $query = $helper->update_image($data_update);
        }

        if(isset($_POST['cssArea']) && isset($_POST['galleryId'])){
            $css = $_POST['cssArea']['css'];
            if( 0 == strlen($css)){
                $css = NULL;
            }
            $query = $helper->update_css($_POST['galleryId'], $css);
        }        

        if (isset($_POST['delete'])) {
            $data_delete = $_POST['delete'];
            $query = $helper->remove_images_from_gallery($data_delete);
        }

        if(isset($_POST['type']) && isset($_POST['galleryId'])){
            $type = $_POST['type'];
            $gallery_id = $_POST['galleryId'];
            $query = $helper->change_gallery_type($type, $gallery_id);
        }

        if (empty($query) || $query == []) {
            wp_send_json(['success' => true]);
        }

        wp_send_json(['error' => 'something went wrong']);
    }


}

class Gallery_5cript_Settings
{

    public function __construct()
    {
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);

    }
    /**
     * Add settings page to the admin menu.
     */
    public function add_settings_page()
    {
        add_options_page(
            'Gallery 5cript Settings',
            'Gallery 5cript',
            'manage_options',
            'gallery_5cript_settings',
            [$this, 'create_settings_page']
        );
    }
    /**
     * Create the settings page content.
     */
    public function create_settings_page()
    {
        ?>
        <div class="wrap">
            <h1>Gallery 5cript Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('gallery_5cript_settings_group');
                do_settings_sections('gallery_5cript_settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
    /**
     * Register settings, section, and fields.
     */
    public function register_settings()
    {
        register_setting('gallery_5cript_settings_group', 'gallery_5cript_delete_data_on_uninstall');

        add_settings_section(
            'gallery_5cript_settings_section',
            'Settings',
            null,
            'gallery_5cript_settings'
        );

        add_settings_field(
            'gallery_5cript_delete_data_on_uninstall',
            'Delete Data on Uninstall',
            [$this, 'delete_data_on_uninstall_callback'],
            'gallery_5cript_settings',
            'gallery_5cript_settings_section'
        );
    }
    /**
     * Callback for the delete data on uninstall field.
     */
    public function delete_data_on_uninstall_callback()
    {
        $value = get_option('gallery_5cript_delete_data_on_uninstall', 0);
        echo '<input type="checkbox" id="gallery_5cript_delete_data_on_uninstall" name="gallery_5cript_delete_data_on_uninstall" value="1"' . checked(1, $value, false) . ' />';
        echo '<label for="gallery_5cript_delete_data_on_uninstall"> Check this box if you want to delete all plugin data upon uninstall.</label>';
    }
}

new Gallery_5cript_Plugin();
new Gallery_5cript_Settings();