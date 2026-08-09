<?php

/*
 * Plugin Name:       Gallery 5cript
 * Plugin URI:        https://gallery.5cript.com/
 * Description:       Create a frontend gallery utilizing the fully cross-browser supported <dialog> HTML element, which offers enhanced accessibility and SEO benefits. Additionally, it incorporates the <picture> HTML element to support responsive images, ensuring optimal image sizes based on your website's configuration. This approach minimizes network redundancies by adapting to the device's viewport. The gallery is built using Tailwind CSS and TypeScript, with a simple shortcode for easy implementation.
 * Version:           2.1.0
 * Requires at least: 6.6.0
 * Requires PHP:      8.1
 * Author:            Billy Basdras
 * Author URI:        https://www.linkedin.com/in/billybasdras/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gallery-5cript
 */

 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

class Gallery_5cript_Plugin
{

    public $plugin_data;
    public $helper;

    public function __construct()
    {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
        include_once GALLERY_5CRIPT_PATH . 'helper.php';
        $this->helper = new Gallery_5cript_Helper();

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
        include_once ABSPATH . 'wp-admin/includes/upgrade.php';
    }
    /**
     * Initialize WordPress hooks.
     */
    private function init_hooks()
    {
        register_activation_hook(__FILE__, [$this, 'setup_db']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_styles']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_frontend_styles']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_scripts']);
        add_action('admin_footer', [$this, 'enqueue_admin_scripts']);
        add_action('admin_menu', [$this, 'add_admin_menus']);
        add_action('admin_post_gallery_5cript_new', [$this, 'new_gallery_record_action']);
        add_action('admin_post_gallery_5cript_insert_media', [$this, 'insert_media_action']);
        add_action('admin_post_gallery_5cript_delete_gallery', [$this, 'delete_gallery_action']);
        add_action('init', [$this, 'init_shortcodes']);
        add_action('init', [$this, 'initialize_plugin_data']);
        add_action('wp_ajax_save_images', [$this, 'save_images']);
        add_action('delete_attachment', [$this, 'update_galleries_after_attachment_deletion']);    
        add_action('admin_post_gallery_5cript_duplicate', [$this, 'gallery_5cript_duplicate_callback']);

    }
    /***
     *  Moved as of wp 6.7.0 
     */
    public function initialize_plugin_data()
    {
        $this->plugin_data = get_plugin_data(__FILE__);
        include_once GALLERY_5CRIPT_PATH . 'helper.php';
        $this->helper = new Gallery_5cript_Helper();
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
            `show_caption_overlay` TINYINT(1) DEFAULT 1,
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
        // Check if the front-end script is disabled
        $disable_script = get_option('gallery_5cript_disable_frontend_script', 0);
        if ($disable_script) {
            return;
        }
        wp_register_style('gallery_5cript_output_css', GALLERY_5CRIPT_URL . 'output.css', [], $this->plugin_data["Version"]);
        wp_enqueue_style('gallery_5cript_output_css');
    }
    /**
     * Enqueue scripts for front-end.
     */
    public function enqueue_frontend_scripts()
    {
        // Check if the front-end script is disabled
        $disable_script = get_option('gallery_5cript_disable_frontend_script', 0);
        if ($disable_script) {
            return;
        }
        wp_enqueue_script('front_gallery_5cript_js', GALLERY_5CRIPT_URL . 'front/js/front.js', [], $this->plugin_data["Version"], true);
    }
    /**
     * Enqueue scripts for admin area.
     */
    public function enqueue_admin_scripts()
    {
        wp_enqueue_script('g5-new-js', GALLERY_5CRIPT_URL . 'admin/js/new.js', [], $this->plugin_data["Version"], true);

        wp_register_script('g5-edit-js', GALLERY_5CRIPT_URL . 'admin/js/edit.js', ['jquery'], $this->plugin_data["Version"], true);
        wp_localize_script(
            'g5-edit-js', 'edit_js_object', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'saveImagesNonce' => wp_create_nonce('save_images_nonce'),
            ]
        );
        wp_enqueue_script('g5-edit-js');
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
    public function new_gallery_record_action()
    {
        global $wpdb;
        $text = isset($_POST['title']) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
        $type = isset($_POST['type']) ? sanitize_text_field( wp_unslash( $_POST['type'] ) ) : '';
        check_admin_referer( 'new-gallery' );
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
    public function insert_media_action()
    {
        global $wpdb;

        $ids = isset($_POST['ids']) ? filter_input(INPUT_POST, 'ids', FILTER_SANITIZE_FULL_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY) : [] ;
        $gallery_id = isset($_POST['gallery_id']) ? sanitize_text_field( wp_unslash( $_POST['gallery_id'] ) ) : '';
        $gallery_table = $wpdb->prefix . "gallery_5cript_media";
        $order = $this->helper->find_max_order_in_gallery($gallery_id);
        check_admin_referer( 'insert-media' );

        foreach ($ids as $details) {
            $details = explode(',', sanitize_text_field( wp_unslash( $details ) ));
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

        if( isset( $_SERVER['HTTP_REFERER'] ) && !empty( $_SERVER['HTTP_REFERER'] ) )
        {
            wp_redirect(wp_unslash( $_SERVER['HTTP_REFERER'] ) );
        }
        else
        {
            wp_redirect( admin_url() );
        }
        exit();
    }
    /**
     * Handle the deletion of a gallery.
     */
    public function delete_gallery_action()
    {
        global $wpdb;
        $gallery_id = isset($_POST['gallery_id']) ? sanitize_text_field( wp_unslash( $_POST['gallery_id'] ) ) : '';
        check_admin_referer( 'delete-gallery_'.$gallery_id );
        $this->helper->delete_gallery($gallery_id);
        wp_redirect(admin_url());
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

        $gallery_atts = shortcode_atts([
            'id' => null,
        ], $atts, $tag);

        $gallery_id = $gallery_atts['id'];

        ob_start();

        // Validate gallery existence
        if (!$this->helper->gallery_id_exists($gallery_id)) {
            echo '<h2>Gallery ID does not exist</h2>';
            return ob_get_clean();
        }

        // Load gallery layout
        $type = $this->helper->get_gallery_type($gallery_id);

        // Load layout file + function
        $map = [
            'lightbox'      => ['file' => 'lightbox.php',      'fn' => 'lightbox_template'],
            'dark'          => ['file' => 'dark.php',          'fn' => 'dark_template'],
            'mansory-light' => ['file' => 'mansory-light.php', 'fn' => 'mansory_light_template'],
        ];

        if (!isset($map[$type])) {
            echo '<div>Invalid gallery layout type</div>';
            return ob_get_clean();
        }

        $layout = $map[$type];
        $template_path = GALLERY_5CRIPT_PATH . 'front/templates/' . $layout['file'];

        if (!file_exists($template_path)) {
            echo '<div>Gallery layout template not found</div>';
            return ob_get_clean();
        }

        include_once $template_path;

        if (!function_exists($layout['fn'])) {
            echo '<div>Render function not found</div>';
            return ob_get_clean();
        }

        echo $layout['fn']($gallery_id);

        // Inject custom CSS
        $css_records = $this->helper->get_gallery_css($gallery_id);
        $css = $css_records[0]['css'] ?? null;

        if (!empty($css)) {
            wp_register_style('gallery_5cript_output_css_inline', false);
            wp_enqueue_style('gallery_5cript_output_css_inline');
            wp_add_inline_style('gallery_5cript_output_css_inline', $css);
        }

        return ob_get_clean();
    }

    /**
     * Handle AJAX request to save images.
     */
    public function save_images()
    {

        if ( !isset($_REQUEST['nonce']) || !wp_verify_nonce( sanitize_text_field( wp_unslash ( $_REQUEST['nonce'] )) , 'save_images_nonce')) {
            wp_send_json_error("You are not allowed for this!", 403);
        }

        $gallery_id = isset($_POST['galleryId']) ? sanitize_text_field( wp_unslash( $_POST['galleryId'] ) ) : null ;

        $query = [];
        if (isset($_POST['update'])) {

            $updates = filter_input(INPUT_POST, 'update', FILTER_SANITIZE_FULL_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);

            $data_update = [];
            foreach( $updates as $item){  //can't sanitize just yet. 
                $temp = [];
                $temp['id'] = sanitize_text_field( wp_unslash( $item['id'] ) );
                $temp['media_id'] = sanitize_text_field( wp_unslash( $item['media_id'] ) );
                $temp['order'] = sanitize_text_field( wp_unslash( $item['order'] ) );
                $temp['caption'] = sanitize_text_field( wp_unslash( $item['caption'] ) );
                $temp['video'] = sanitize_text_field( wp_unslash( $item['video'] ) );
                array_push($data_update, $temp);
            }
            $query = $this->helper->update_image($data_update);
        }

        if(isset($_POST['cssArea']) && $gallery_id) {
            $css = sanitize_text_field( wp_unslash( $_POST['cssArea'] ) );
            if(0 == strlen($css)) {
                $css = null;
            }
            $query = $this->helper->update_css(sanitize_text_field( wp_unslash( $_POST['galleryId'] ) ), $css);
        }        

        if (isset($_POST['delete'])) {
            $deletes = filter_input(INPUT_POST, 'delete', FILTER_SANITIZE_FULL_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);
            $query = $this->helper->remove_images_from_gallery($deletes);
        }

        if(isset($_POST['type']) && $gallery_id) {
            $type = sanitize_text_field( wp_unslash( $_POST['type'] ) );
            $query = $this->helper->change_gallery_type($type, $gallery_id);
        }

        if (isset($_POST['captionOverlay']) && $gallery_id) {
            $enabled = (int) sanitize_text_field( wp_unslash( $_POST['captionOverlay'] ) );
            $this->helper->update_gallery_option_caption_overlay($gallery_id, $enabled);
        }

        if (isset($_POST['galleryTitle']) && $gallery_id) {
            $title = sanitize_text_field( wp_unslash( $_POST['galleryTitle'] ) );
            $this->helper->update_gallery_title($gallery_id, $title);
        }

        if (empty($query) || $query == []) {
            wp_send_json(['success' => true]);
        }

        wp_send_json(['error' => 'something went wrong', 'query' => $query]);
    }


    public function log_5cript($error_message)
    {
        global $wp_filesystem;
        if (empty($wp_filesystem)) {
            require_once (ABSPATH . '/wp-admin/includes/file.php');
            WP_Filesystem();
        }
        $file = GALLERY_5CRIPT_PATH . 'log.txt';
        $previous_contents = $wp_filesystem->get_contents($file);
        $wp_filesystem->put_contents(
            $file,
            $previous_contents . $error_message . PHP_EOL,
            FS_CHMOD_FILE
        );
    }

    public function update_galleries_after_attachment_deletion($post_id)
    {
        $gallery_ids = $this->helper->get_gallery_ids();
        foreach($gallery_ids as $gallery_id){
            $gallery_id = $gallery_id['id'];
            $images_object = $this->helper->get_gallery_images_objects($gallery_id);
            $update_order_bool = false;
            foreach($images_object as $obj){
                if(strval($post_id) == $obj['media_id']) {
                    $this->helper->remove_image($obj['id']);
                    $update_order_bool = true;
                }
            }
            if($update_order_bool) {
                $this->helper->update_image_order($gallery_id);
            }
        }

    }

    public function gallery_5cript_duplicate_callback() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$id) wp_die('Invalid ID');

        $helper = new Gallery_5cript_Helper();
        $new_id = $helper->duplicate_gallery($id);

        if ($new_id) {
            wp_redirect(admin_url('admin.php?page=' . GALLERY_5CRIPT_EDIT . '&id=' . $new_id));
            exit;
        }

        wp_die('Duplication failed');
    }


}

class Gallery_5cript_Settings
{

    public function __construct()
    {
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);

        // Initialize API based on the setting
        if (get_option('gallery_5cript_api_enabled', 1)) {
            new Gallery_5cript_API();
        }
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
        register_setting('gallery_5cript_settings_group', 'gallery_5cript_api_enabled');
        register_setting('gallery_5cript_settings_group', 'gallery_5cript_disable_frontend_script');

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

        add_settings_field(
            'gallery_5cript_api_enabled',
            'Enable API',
            [$this, 'api_enabled_callback'],
            'gallery_5cript_settings',
            'gallery_5cript_settings_section'
        );

        add_settings_field(
            'gallery_5cript_disable_frontend_script',
            'Disable Frontend Script',
            [$this, 'disable_frontend_script_callback'],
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

    /**
     * Callback for the API enabled field.
     */
    public function api_enabled_callback()
    {
        $value = get_option('gallery_5cript_api_enabled', 1);
        echo '<input type="checkbox" id="gallery_5cript_api_enabled" name="gallery_5cript_api_enabled" value="1"' . checked(1, $value, false) . ' />';
        echo '<label for="gallery_5cript_api_enabled"> Check this box to enable the Gallery 5cript API.</label>';
    }

    /**
     * Callback for the disable frontend script field.
     */
    public function disable_frontend_script_callback()
    {
        $value = get_option('gallery_5cript_disable_frontend_script', 0);
        echo '<input type="checkbox" id="gallery_5cript_disable_frontend_script" name="gallery_5cript_disable_frontend_script" value="1"' . checked(1, $value, false) . ' />';
        echo '<label for="gallery_5cript_disable_frontend_script"> Check this box to disable the front-end scripts and styles.</label>';
    }
}


new Gallery_5cript_Plugin();
new Gallery_5cript_Settings();


