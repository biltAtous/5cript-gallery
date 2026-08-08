<?php
/**
 * @file
 * A helper function to assist with the db operation and some rendering.
 */

 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

class Gallery_5cript_Helper
{

    public string $db_prefix;
    public string $table_gallery;
    public string $table_gallery_media;


    public function __construct()
    {
        global $wpdb;
        $this->db_prefix = $wpdb->prefix;
        $this->table_gallery = $this->db_prefix . "gallery_5cript";
        $this->table_gallery_media = $this->db_prefix . "gallery_5cript_media";   
        $wpdb->flush();
    }

    /**
     * Return all the gallery ids.
     */
    public function get_gallery_ids()
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT `id`
                FROM %i",
                $this->table_gallery    
            ),
            ARRAY_A
        );
        $wpdb->flush();
        return $query;
    }
    /**
     * Get gallery images.
     */
    public function get_gallery_images($id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * 
                FROM %i
                WHERE `gallery_id`
                LIKE %s",
                array($this->table_gallery_media, $id)
            ),
            OBJECT
        );
        $wpdb->flush();
        return $query;
    }
        /**
     * Retrieve an alternative field for an image based on its ID.
     *
     * @param int $image_id The ID of the image.
     * @return string|null The alternative field value, or null if not found.
     */
    public static function get_image_alternative_field($image_id) {
        global $wpdb;
        $table_postmeta = $wpdb->prefix . 'postmeta';

        // Query to fetch the alternative field for the given image ID.
        $query = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT meta_value 
                 FROM $table_postmeta
                 WHERE post_id = %d AND meta_key = '_wp_attachment_image_alt'",
                $image_id
            )
        );

        return $query ? $query : null;
    }
    /**
     * Get gallery images objects.
     */
    public function get_gallery_images_objects($id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * 
                FROM %i
                WHERE `gallery_id`
                LIKE %s
                ORDER BY `order` ASC",
                array($this->table_gallery_media, $id)
            ),
            ARRAY_A
        );

        $objects = [];
        foreach ($query as $item) {
            $url = wp_get_attachment_image_url($item["media_id"], 'thumbnail');
            $alt_field = self::get_image_alternative_field($item["media_id"]);
            array_push(
                $objects, [
                    'id' => $item["id"], 
                    'order' => $item["order"], 
                    'url' => $url, 
                    'media_id' => $item['media_id'],
                    'caption' => $item['caption'],
                    'video_id' => $item['video_id'],
                    'alt' => $alt_field
                    ]
            );
        }
        $wpdb->flush();
        return $objects;
    }
    /**
     * Get gallery images ids.
     */
    public function get_gallery_images_ids($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT `media_id`
                FROM %i
                WHERE `gallery_id`
                LIKE %s
                ORDER BY `order` ASC",
                array($this->table_gallery_media, $gallery_id)
            ),
            ARRAY_N
        );
        $wpdb->flush();
        return $query;
    }
    /**
     * Check if gallery id exists.
     */
    public function gallery_id_exists($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results($wpdb->prepare(
                " SELECT * 
                FROM %i 
                WHERE `id` 
                LIKE %s ;", 
                array($this->table_gallery,  $gallery_id)
            ),ARRAY_A
        );
        $wpdb->flush();
        return count($query) > 0;
    }
    /**
     * Get gallery title.
     */
    public function get_gallery_title($gallery_id)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'gallery_5cript'; // use full table name here

        $query = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT `name` FROM {$table} WHERE `id` = %d",
                $gallery_id
            ),
            ARRAY_A
        );

        if (!empty($query)) {
            return $query[0]['name'];
        }

        return null; // or a default fallback
    }

    /**
     * Update gallery title.
     */
    public function update_gallery_title($gallery_id, $new_title)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'gallery_5cript';

        return $wpdb->update(
            $table,
            ['name' => $new_title],
            ['id' => $gallery_id],
            ['%s'],
            ['%d']
        );
    }

    /**
     * Get gallery type.
     */
    public function get_gallery_type($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                " SELECT `type` 
                FROM %i
                WHERE `id` 
                LIKE %s ", 
                array($this->table_gallery,  $gallery_id)
            ), 
            ARRAY_A
        );
        
        
        $wpdb->flush();
        return $query[0]['type'];
    }
    /**
     * Get gallery object.
     */
    public function get_gallery_object($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                " SELECT *
                FROM %i
                WHERE `id` 
                LIKE %s ", 
                array($this->table_gallery,  $gallery_id)
            ), 
            ARRAY_A
        );
        
        $wpdb->flush();
        return $query;
    }
    /**
     * Get all attachments.
     */
    // public function get_all_attachments()
    // {
    //     global $wpdb;
    //     $wp_posts = $this->db_prefix . "posts";
    //     $query = $wpdb->get_results(
    //         $wpdb->prepare(
    //             " SELECT `ID`
    //             FROM %i
    //             WHERE `post_type` 
    //             LIKE 'attachment'
    //             AND `post_status` 
    //             LIKE 'inherit' ;",
    //             $wp_posts
    //         ), 
    //         ARRAY_A
    //     );
    //     $wpdb->flush();
    //     return array_reverse($query);  //newest first
    // }
    public function get_all_attachments() {
        // Using WordPress query
        $args = array(
            'post_type'      => 'attachment',
            'post_mime_type' => 'image',
            'post_status'    => 'inherit',
            'posts_per_page' => -1, // Get all images
            'fields'         => 'ids',
			'no_found_rows'  => true,
        );

        $attachments = new WP_Query( $args );
        
        return array_reverse($attachments->posts);  //newest first
    }
    /**
     * Find max order in gallery.
     */
    public function find_max_order_in_gallery($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                " SELECT MAX(`order`) AS 'order'
                FROM %i
                WHERE `gallery_id` 
                LIKE %s ;",
                array($this->table_gallery_media, $gallery_id)
            ), 
            ARRAY_A
        );
        
        $order = $query[0]["order"]; 
        if ($order !== null ) {
            return intval($order);
        }
        $wpdb->flush();
        return 0;
    }
    /**
     * Update image data.
     */
    public function update_image($data)
    {
        global $wpdb;
        foreach ($data as $item) {
            $media_id = $item['media_id'];
            $id = $item['id'];
            $order = $item['order'];
            $caption = $item['caption'];
            $video = $item['video'];
            $query = $wpdb->get_results(
                $wpdb->prepare(
                    " UPDATE %i
                     SET `order`= %s,
                      `caption`= %s,
                       `video_id`= %s 
                       WHERE `id`= %s ; ",
                       array($this->table_gallery_media, $order, $caption, $video, $id)
                    )
                ,OBJECT
            );
        }
        $wpdb->flush();
    }
    /**
     * Update gallery type.
     */
    public function change_gallery_type($type, $gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(
            $wpdb->prepare(
                " UPDATE %i 
                SET `type`= %s 
                WHERE `id`= %s ;  ",
                array($this->table_gallery, $type, $gallery_id)
            )
            , OBJECT
        );
        $wpdb->flush();
    }
    /***
     * Remove image from Gallery.
     */
    public function remove_image($id)
    {
        global $wpdb;
        $query = $wpdb->get_results(            
            $wpdb->prepare(
            " DELETE FROM %i 
            WHERE `id`=%s ;  ",
            array($this->table_gallery_media, $id))
            , OBJECT
        );
        $wpdb->flush();
        return $query;
    }
    /**
     * Remove images from gallery.
     */
    public function remove_images_from_gallery($data)
    {
        foreach ($data as $item) {
            $id = $item;
            $this->remove_image($id);
        }
    }
    /**
     * Update the css for gallery by gallery id.
     */
    public function update_css($gallery_id, $css)
    {
        global $wpdb;

        $query = $wpdb->get_results(
            $wpdb->prepare(
                " UPDATE %i 
                SET `css`= %s
                WHERE `id`= %s ;  ",
                array($this->table_gallery, $css, $gallery_id))
            , OBJECT
        );
        
        $wpdb->flush();
        return $query;
    }

    /**
     * Finds all the image sizes and prepares the sources to be injected in html picture tag.
     */
    public function get_picture_sources($image_id)
    {
        $global_images_sizes = get_intermediate_image_sizes();
        $image_size_objects = [];
        $sources = '';
        $sources_array = []; //to compare
        $counter = -1;
        if(1 == count($global_images_sizes) ) {
            //then are no sizes images there should be no sources
            unset($image_id);
            return '';
        }
        foreach($global_images_sizes as $s){
            $image_url = wp_get_attachment_image_url($image_id, $s);
            $dimensions = wp_getimagesize(wp_get_attachment_image_url($image_id, $s))[3]; //hopefully always at index 3
            $dimension_array = explode('"', $dimensions);
    
            if('width=' == $dimension_array[0] ) {
                $width = $dimension_array[1];
            }else{
                $width = null;
            }

            $source_tag = "<source src='$image_url' media='(min-width:".$width."px)' />";
            if(-1 == $counter ) {
                $sources .= $source_tag;
            }else if($sources_array[$counter] !== $source_tag 
                && $counter > -1
                && $width !== null    
            ) {
                $sources .= $source_tag;
            } 
            array_push($sources_array, $source_tag);
            $counter+=1;
        }
        unset($media_id);
        return $sources;

    }
    /***
     * Retrieve CSS for gallery by gallery id.
     */
    public function get_gallery_css($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(            
            $wpdb->prepare(
                " SELECT `css`
                FROM %i
                WHERE `id`= %s ;  ",
                array($this->table_gallery, $gallery_id)
            ), 
            ARRAY_A
        );
        $wpdb->flush();
        return $query;
    }
    /***
     * Update image order.
     */
    public function update_image_order($gallery_id)
    {
        global $wpdb;
        $image_objects = $this->get_gallery_images_objects($gallery_id);
        $order_counter = 1;
        foreach($image_objects as $obj){
            $id = $obj['id'];

            $query = $wpdb->get_results(            
                $wpdb->prepare(
                    " UPDATE %i 
                    SET `order`=%s 
                    WHERE `id`=%s ;  ",
                    array($this->table_gallery_media, $order_counter, $id)
                ), 
                OBJECT
            );
            $order_counter += 1;
        }
        $wpdb->flush();
    }
    /**
     *  Delete gallery.
     */
    public function delete_gallery($gallery_id)
    {
        global $wpdb;
        //from table gallery
        $query = $wpdb->get_results(
            $wpdb->prepare(
                " DELETE FROM %i
                WHERE `id`=%s ;  ",
                array($this->table_gallery, $gallery_id)
            ), 
            OBJECT
        );
        //from table gallery media
        $query = $wpdb->get_results(
            $wpdb->prepare(
                " DELETE FROM %i
                WHERE `id`=%s ;  ",
                array($this->table_gallery_media, $gallery_id)
            ), 
            OBJECT
        );
        $wpdb->flush();
    }
    /**
     *  Gets the option to apply or not the overaly effect
     */
    public function gallery_allows_overlay($gallery_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'gallery_5cript';
        
        $value = $wpdb->get_var(
            $wpdb->prepare("SELECT show_caption_overlay FROM $table WHERE id = %d", $gallery_id)
        );

        // Default to true if not found
        return $value !== null ? (bool) $value : true;
    }

    /**
     *  Updates the option to apply or not the overaly effect
     */
    public function update_gallery_option_caption_overlay($gallery_id, $enabled) {
        global $wpdb;
        $table = $wpdb->prefix . 'gallery_5cript';

        return $wpdb->update(
            $table,
            ['show_caption_overlay' => $enabled ? 1 : 0],
            ['id' => $gallery_id],
            ['%d'],
            ['%d']
        );
    }

    /**
     *  Updates the option to apply or not the overaly effect
     */
    public function duplicate_gallery($gallery_id) {
        global $wpdb;

        $table_gallery = $wpdb->prefix . 'gallery_5cript';
        $table_media = $wpdb->prefix . 'gallery_5cript_media';

        // 1. Duplicate gallery metadata
        $gallery = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table_gallery WHERE id = %d", $gallery_id),
            ARRAY_A
        );

        if (!$gallery) return false;

        unset($gallery['id']);
        $gallery['name'] = $gallery['name'] . ' (Copy)';
        $wpdb->insert($table_gallery, $gallery);
        $new_gallery_id = $wpdb->insert_id;

        // 2. Duplicate media items
        $media_items = $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM $table_media WHERE gallery_id = %d", $gallery_id),
            ARRAY_A
        );

        foreach ($media_items as $media) {
            unset($media['id']);
            $media['gallery_id'] = $new_gallery_id;
            $wpdb->insert($table_media, $media);
        }

        return $new_gallery_id;
    }

}

class Gallery_5cript_Helper_Render extends Gallery_5cript_Helper
{
    /**
     * Render image modal for admin.
     */
    public function image_modal_admin()
    {
        $image_ids = $this->get_all_attachments();
        ?>
        <section class="g5-p-8">
            <div class="g5-flex g5-flex-row g5-gap-2">
                <div class="g5-max-w-md">
                    <button id="g5-open-media-dialog" class="button">Insert Media</button>
                    <p>Already uploaded in<br>media gallery</p>
                </div>
                <div class="g5-flex g5-flex-col">
                    <a class="button" href="<?php echo esc_url( admin_url() ); ?>media-new.php" target="_blank">Upload Media</a><br>
                    <p>Not yet in the<br>media gallery</p>
                </div>
            </div>

            <dialog id="g5-media-dialog" class="g5 g5-p-8 g5-relative">

                <div class="g5-flex g5-justify-end">
                    <button id="g5-close-dialog" class="g5-p-2 g5-px-4 g5-border-2 g5-text-2xl g5-scale-75">X</button>
                </div>

                <div class="g5-flex g5-justify-start g5-flex-row g5-flex-wrap g5-gap-4 g5-py-8">
                    <?php 
                    foreach ($image_ids as $id) {
                        self::image_card_modal($id);
                    }
                    ?>
                </div>

                <?php if( isset($_GET['id'] ) && !empty( $_GET['id'] )  ): ?>
                    <form id="g5-form-media" method="POST" class="g5-relative g5-p-4" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
                        <input type="hidden" name="action" value="gallery_5cript_insert_media" />
                        <input type="hidden" name="gallery_id" value="<?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['id'] ) ) ); ?>" />
                        <?php wp_nonce_field('insert-media');  ?>
                        <input type="submit" value="ADD" id="g5-add-media" class="button g5-absolute g5-bottom-2 g5-right-8 g5-cursor-pointer" style="font-size:22px;">
                    </form>
                <?php endif; ?>
  
            </dialog>
        </section>
        <?php
    }
    /**
     * Render image card modal.
     */
    public static function image_card_modal($image_id)
    {
        $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
        ?>
        <label class="g5 g5-cursor-pointer g5-shadow-lg g5-relative g5-gallery-image g5-border-2" >
            <input class="g5 g5-absolute g5-top-2 g5-right-2" type="checkbox" name="id" value="<?php echo esc_html( $image_id ); ?>" />
            <img loading="lazy" class="g5-object-cover g5-object-center g5-max-h-[120px]" src="<?php echo esc_url( $image_url ); ?>" alt="image">
        </label>
        <?php
    }
    /**
     * Render image card for admin.
     */
    public static function image_card_admin($media_id, $id, $order, $url, $caption, $video)
    {
        ?>
        <div 
            class="g5-relative g5-cursor-move g5-drag-drop-element"
            draggable="true" 
            data-media-id="<?php echo esc_html( $media_id ); ?>" 
            data-order="<?php echo esc_html( $order ); ?>" 
            data-id="<?php echo esc_html( $id ); ?>" 
            data-caption="<?php echo esc_html( $caption ) ?>"
            data-video="<?php echo esc_html( $video ) ?>"

        >
            <img 
            loading="lazy" 
            class="g5-object-cover g5-object-center g5-aspect-square g5-z-0 g5-h-[200px] g5-w-[200px]" 
            src="<?php echo esc_url( $url ); ?>" 
            alt="image" 
            />
            <div class="g5-hidden g5-trash g5-absolute g5-z-10 g5-cursor-pointer g5-top-0 g5-right-0 g5-w-10 g5-h-10 g5-flex g5-justify-center g5-items-center g5-bg-white">
                <svg class="g5-w-8 g5-h-8" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 110 110">
                <title>Remove Image</title>    
                <path d="m40.02 14.312c-1.3047 0-2.3594 1.0547-2.3594 2.3594s1.0586 2.3594 2.3594 2.3594l19.957 0.003906c1.3047 0 2.3594-1.0586 2.3594-2.3633s-1.0547-2.3594-2.3594-2.3594zm39.711 13.051v6.3281h-59.465v-6.3281zm-42.457 18.531c-1.3047 0-2.3633 1.0586-2.3633 2.3633v22.469c0 1.3047 1.0586 2.3633 2.3633 2.3633 1.3047 0 2.3594-1.0586 2.3594-2.3633v-22.469c0-1.3047-1.0547-2.3633-2.3594-2.3633zm12.727 0c-1.3047 0-2.3633 1.0586-2.3633 2.3633v22.469c0 1.3047 1.0586 2.3633 2.3633 2.3633 1.3008 0 2.3594-1.0586 2.3594-2.3633v-22.469c0-1.3047-1.0586-2.3633-2.3594-2.3633zm12.723 0c-1.3047 0-2.3594 1.0586-2.3594 2.3633v22.469c0 1.3047 1.0547 2.3633 2.3594 2.3633 1.3047 0 2.3633-1.0586 2.3633-2.3633v-22.469c0-1.3047-1.0586-2.3633-2.3633-2.3633zm11.445-7.4805 0.003906 37.707v0.007812c0 2.6602-2.1523 4.8164-4.8086 4.832h-38.754c-2.6484-0.015626-4.793-2.1719-4.793-4.832v-0.007812l0.007813-37.703zm-56.262-15.777v0.003906h-0.007812c-0.625 0-1.2227 0.24609-1.6641 0.69141-0.44141 0.44141-0.69141 1.043-0.69141 1.668v11.055c0 0.625 0.25 1.2266 0.69141 1.668 0.44531 0.44531 1.043 0.69141 1.6719 0.69141l3.1992 0.003907v37.773c0.035156 5.2422 4.2852 9.4844 9.5273 9.4883h38.707c5.2539 0 9.5195-4.2461 9.5508-9.4883v-37.777h3.2031c1.3008 0 2.3594-1.0586 2.3594-2.3633v-11.051c0-1.3008-1.0586-2.3594-2.3594-2.3594z"/>
                </svg>  
            </div>

            <div class="g5-hidden g5-caption g5-absolute g5-z-10 g5-cursor-pointer g5-bottom-1 g5-right-0 g5-w-10 g5-h-10 g5-flex g5-justify-center g5-items-center g5-bg-white">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve"><title>Add Caption</title><g><path fill-rule="evenodd" clip-rule="evenodd" d="M61.425,50.175c0-11.219-10.147-20.315-23.52-20.315   c-10.619,0-21.348,9.097-21.348,20.315c0,11.208,8.363,20.288,21.348,20.288c1.898,0,5.902-0.221,7.682-0.598l7.252,4.898v-7.565   C58.071,62.941,61.425,57.293,61.425,50.175L61.425,50.175z M45.075,74.209c-1.649,0.242-5.427,0.555-7.17,0.555   c-15.328,0-25.643-11.436-25.643-24.842c0-13.43,12.863-24.336,25.643-24.336c15.365,0,27.754,10.906,27.754,24.336   c0,7.76-2.92,14.387-8.527,19.135v12.109L45.075,74.209z M67.155,67.365c-0.553,0.086-1.313,0.178-2.164,0.264   c1.008-1.439,1.908-2.99,2.668-4.564l7.264,4.85v-7.592c5.216-4.203,8.563-9.861,8.563-16.99c0-11.209-10.18-20.295-23.5-20.295   c-2.301,0-4.597,0.437-6.758,1.186c-1.821-0.852-3.693-1.557-5.647-2.086c3.826-2.154,8.104-3.383,12.405-3.383   c15.363,0,27.752,10.917,27.752,24.324c0,7.781-2.97,14.35-8.525,19.113v12.152L67.155,67.365z"/></g><g><path fill="#000000" d="M57.243,81.358l-0.167-0.097l-12.024-6.938c-1.67,0.242-5.406,0.551-7.146,0.551   c-7.279,0-13.902-2.638-18.648-7.427c-4.582-4.622-7.105-10.847-7.105-17.526c0-6.387,2.863-12.525,8.064-17.286   c4.973-4.551,11.42-7.161,17.689-7.161c15.365,0,27.865,10.967,27.865,24.447c0,7.811-2.947,14.443-8.527,19.188V81.358z    M45.097,74.093l11.924,6.88V69.006l0.039-0.033c5.553-4.703,8.488-11.29,8.488-19.051c0-13.357-12.4-24.225-27.643-24.225   c-12.053,0-25.531,10.359-25.531,24.225c0,14.098,10.977,24.73,25.531,24.73c1.746,0,5.51-0.313,7.153-0.554L45.097,74.093z    M79.323,74.537l-12.19-7.057c-0.538,0.083-1.272,0.172-2.13,0.26l-0.242,0.023l0.139-0.199c0.988-1.409,1.883-2.939,2.658-4.549   l0.057-0.115l7.197,4.806v-7.438l0.041-0.033c5.654-4.557,8.521-10.244,8.521-16.903c0-11.318-10.273-20.184-23.389-20.184   c-2.203,0-4.465,0.397-6.721,1.18l-0.043,0.016l-0.041-0.02c-1.902-0.89-3.744-1.57-5.63-2.08l-0.263-0.07l0.237-0.134   c3.946-2.224,8.255-3.398,12.46-3.398c15.363,0,27.863,10.962,27.863,24.437c0,7.738-2.947,14.363-8.525,19.165V74.537z    M67.177,67.248l0.033,0.02l11.891,6.883v-12.01l0.039-0.033c5.552-4.761,8.486-11.341,8.486-19.029   c0-13.352-12.4-24.213-27.641-24.213c-4.083,0-8.266,1.118-12.113,3.236c1.793,0.502,3.551,1.157,5.361,2.002   c2.268-0.781,4.538-1.178,6.752-1.178c13.24,0,23.611,8.963,23.611,20.406c0,6.619-2.96,12.512-8.563,17.043v7.748l-7.331-4.895   c-0.731,1.502-1.565,2.936-2.481,4.266c0.771-0.082,1.43-0.164,1.916-0.24L67.177,67.248z M46.778,47.106"/></g><path fill-rule="evenodd" clip-rule="evenodd" d="M50,50"/></svg>
            </div>
            <div class="g5-hidden g5-video g5-absolute g5-z-10 g5-cursor-pointer g5-bottom-1 g5-left-0 g5-w-10 g5-h-10 g5-flex g5-justify-center g5-items-center g5-bg-white">
                <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 95 95" x="0px" y="0px"><defs></defs><title>Add Video</title><path style="fill-rule:evenodd;" d="M35.448,64.445V30.555L64.8,47.5,35.448,64.445ZM66.364,45.157l-29.67-17.13a2.707,2.707,0,0,0-4.059,2.343V64.63a2.678,2.678,0,0,0,1.354,2.343,2.669,2.669,0,0,0,2.705,0l29.67-17.13a2.7,2.7,0,0,0,0-4.686ZM89.687,74.809V20.191a4.749,4.749,0,0,0-4.744-4.747H10.06a4.753,4.753,0,0,0-4.746,4.747V74.809a4.752,4.752,0,0,0,4.746,4.746H84.943a4.748,4.748,0,0,0,4.744-4.746ZM84.943,12.632H10.06A7.567,7.567,0,0,0,2.5,20.191V74.809a7.567,7.567,0,0,0,7.558,7.559H84.943A7.567,7.567,0,0,0,92.5,74.809V20.191A7.567,7.567,0,0,0,84.943,12.632Z"/></svg>
            </div>
        </div>
        <?php
    }
    /**
     * Create gallery card for backend.
     */
    public function create_gallery_card_backend($gallery_id)
    {
        $gallery_object = $this->get_gallery_object($gallery_id)[0];
        $number_of_images = $this->find_max_order_in_gallery($gallery_id); //also tells you how many images
   
        $title = $gallery_object['name'];
        $type = $gallery_object['type'];
        $created_at = $gallery_object['created_at'];
        $created_at = substr($created_at, 0, 10);
        ?>
        <div class="g5-bg-blue-200 g5-card-backend g5-break-all g5-shadow-lg g5-p-4 g5-rounded-lg g5-grid g5-gap-4 hover:g5-shadow-none">

            <div class="g5-p-2 g5-px-4 g5-rounded-lg g5-bg-gray-100">
                <h2><?php echo esc_html( $title ) ?></h2>
            </div> 

            <div class="g5-px-4 g5-bg-gray-100 g5-rounded-lg">
                <h4>ID: <?php echo esc_html( $gallery_id ) ?></h4>
                <p class="g5-text-sm"><?php echo '<i>Num of imgs</i>: <b style="font-size:14px;">' . esc_html( $number_of_images ). '</b>' ; ?></p>
                <p class="g5-text-sm"><?php echo '<i>Type</i>: ' . esc_html( $type ) ?></p>
                <p class="g5-text-sm"><?php echo '<i>Created at</i>: ' . esc_html( $created_at ) ?></p>
                <p class="g5-text-sm g5-text-center"><?php echo '[gallery_shortcode id="'.esc_html( $gallery_id ). '"]'; ?></p>
            </div>

            <a href="<?php echo admin_url('admin-post.php?action=gallery_5cript_duplicate&id=' . $gallery_id); ?>" class="button">Duplicate</a>

            <div class="g5-flex g5-justify-end g5-items-center">
                <a href="?page=edit-gallery-5cript&id=<?php echo esc_html( $gallery_id ); ?>" class="button g5-max-w-[60px] g5-text-center">Edit</a>
            </div>
        </div>
        <?php
   

    }

}


class Gallery_5cript_API {

    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
        add_action('init', [$this, 'ensure_permalinks']);
    }

    /**
     * Register custom REST API routes.
     */
    public function register_routes() {
        register_rest_route('5cript-gallery/v1', '/galleries', [
            'methods' => 'GET',
            'callback' => [$this, 'get_all_galleries'],
            'permission_callback' => '__return_true',
        ]);

        register_rest_route('5cript-gallery/v1', '/gallery/(?P<id>\d+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_gallery_by_id'],
            'permission_callback' => '__return_true',
            'args' => [
                'id' => [
                    'validate_callback' => function($param, $request, $key) {
                        return is_numeric($param);
                    }
                ]
            ]
        ]);

        register_rest_route('5cript-gallery/v1', '/gallery/(?P<id>\d+)/images', [
            'methods' => 'GET',
            'callback' => [$this, 'get_gallery_images'],
            'permission_callback' => '__return_true',
            'args' => [
                'id' => [
                    'validate_callback' => function($param, $request, $key) {
                        return is_numeric($param);
                    }
                ]
            ]
        ]);
    }

    /**
     * Ensure permalinks are enabled for the REST API to work.
     */
    public function ensure_permalinks() {
        global $wp_rewrite;
        $current_structure = $wp_rewrite->permalink_structure;

        if (!$wp_rewrite->using_permalinks()) {
            $wp_rewrite->set_permalink_structure($current_structure ? $current_structure : '/%postname%/');
            flush_rewrite_rules();
        }
    }

    /**
     * Get all galleries.
     */
    public function get_all_galleries(WP_REST_Request $request) {
        $helper = new Gallery_5cript_Helper();
        $galleries = $helper->get_gallery_ids();
        
        if (empty($galleries)) {
            return new WP_REST_Response(['message' => 'No galleries found'], 404);
        }

        return new WP_REST_Response($galleries, 200);
    }

    /**
     * Get gallery details by ID.
     */
    public function get_gallery_by_id(WP_REST_Request $request) {
        $id = $request->get_param('id');
        $helper = new Gallery_5cript_Helper();

        if (!$helper->gallery_id_exists($id)) {
            return new WP_REST_Response(['message' => 'Gallery not found'], 404);
        }

        $gallery = $helper->get_gallery_object($id);
        $gallery[0]['css'] = $helper->get_gallery_css($id);

        return new WP_REST_Response($gallery[0], 200);
    }

    /**
     * Get all images in a gallery by ID.
     */
    public function get_gallery_images(WP_REST_Request $request) {
        $id = $request->get_param('id');
        $helper = new Gallery_5cript_Helper();

        if (!$helper->gallery_id_exists($id)) {
            return new WP_REST_Response(['message' => 'Gallery not found'], 404);
        }

        $images = $helper->get_gallery_images_objects($id);

        if (empty($images)) {
            return new WP_REST_Response(['message' => 'No images found in this gallery'], 404);
        }

        return new WP_REST_Response($images, 200);
    }
}

