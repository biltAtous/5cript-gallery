<?php
/**
 * @file
 * A helper function to assist with the db operation and some rendering.
 */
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
        $query = $wpdb->get_results(" SELECT `id` FROM `$this->table_gallery` ", ARRAY_A);
        $wpdb->flush();
        return $query;

    }
    /**
     * Get gallery images.
     */
    public function get_gallery_images($id)
    {
        global $wpdb;
        $query = $wpdb->get_results(" SELECT * FROM `$this->table_gallery_media` WHERE `gallery_id` LIKE $id ", OBJECT);
        $wpdb->flush();
        return $query;
    }
    /**
     * Get gallery images objects.
     */
    public function get_gallery_images_objects($id)
    {
        global $wpdb;
        $query = $wpdb->get_results(" SELECT * FROM `$this->table_gallery_media` WHERE `gallery_id` LIKE $id ORDER BY `order` ASC ", ARRAY_A);

        $objects = [];
        foreach ($query as $item) {
            $url = wp_get_attachment_image_url($item["media_id"], 'thumbnail');
            array_push($objects, ['id' => $item["id"], 'order' => $item["order"], 'url' => $url, 'media_id' => $item['media_id']]);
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
        $query = $wpdb->get_results(" SELECT `media_id` FROM `$this->table_gallery_media` WHERE `gallery_id` LIKE $gallery_id ORDER BY `order` ASC ", ARRAY_A);
        $wpdb->flush();
        return $query;
    }
    /**
     * Check if gallery id exists.
     */
    public function gallery_id_exists($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(" SELECT * FROM `$this->table_gallery` WHERE `id` LIKE $gallery_id ", ARRAY_A);
        $wpdb->flush();
        return count($query) > 0;
    }
    /**
     * Get gallery title.
     */
    public function get_gallery_title($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(" SELECT `name` FROM `$this->table_gallery` WHERE `id` LIKE $gallery_id ", ARRAY_A);
        $wpdb->flush();
        return $query[0]['name'];
    }

    /**
     * Get gallery object.
     */
    public function get_gallery_object($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(" SELECT * FROM `$this->table_gallery` WHERE `id` LIKE $gallery_id ", ARRAY_A);
        $wpdb->flush();
        return $query;
    }
    /**
     * Get all attachments.
     */
    public function get_all_attachments()
    {
        global $wpdb;
        $wp_posts = $this->db_prefix . "posts";
        $query = $wpdb->get_results(" SELECT `ID` FROM `$wp_posts` WHERE `post_type` LIKE 'attachment' AND `post_status` LIKE 'inherit'; ", ARRAY_A);
        $wpdb->flush();
        return array_reverse($query);  //newest first
    }


    /**
     * Find max order in gallery.
     */
    public function find_max_order_in_gallery($gallery_id)
    {
        global $wpdb;
        $query = $wpdb->get_results(" SELECT MAX(`order`) AS 'order' FROM `$this->table_gallery_media` WHERE `gallery_id` LIKE '$gallery_id';  ", ARRAY_A);
        $order = $query[0]["order"]; 
        if ($order !== null) {
            return intval($order);
        }
        $wpdb->flush();
        return 0;
    }
    /**
     * Update image order.
     */
    public function update_image_order($data)
    {
        global $wpdb;
        foreach ($data as $item) {
            $media_id = $item['media_id'];
            $id = $item['id'];
            $order = $item['order'];
            $query = $wpdb->get_results(" UPDATE `$this->table_gallery_media` SET `order`='$order' WHERE `id`='$id' ;  ", OBJECT);
        }
        $wpdb->flush();
    }
    /**
     * Remove images from gallery.
     */
    public function remove_images_from_gallery($data)
    {
        global $wpdb;
        foreach ($data as $item) {
            $id = $item;
            $wpdb->get_results(" DELETE FROM `$this->table_gallery_media` WHERE `id`='$id' ;  ", OBJECT);
        }
        $wpdb->flush();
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
            <div class="g5-flex g5-flex-row g5-gap-8">
                <div class="g5-max-w-md">
                    <button id="g5-open-media-dialog" class="g5-text-xl g5-border g5-p-4 g5-shadow-lg g5-border g5-border-2">Insert Media</button>
                    <p>Already uploaded in<br> media gallery</p>
                </div>
                <div class="g5-flex g5-flex-col">
                    <a class="g5-text-xl g5-border g5-p-4 g5-shadow-lg g5-border g5-border-2" href="<?php echo admin_url(); ?>media-new.php" target="_blank">Upload Media</a><br>
                    <p>Not yet in the media gallery</p>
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

                <form id="g5-form-media" method="POST" action="<?php echo admin_url('admin-post.php'); ?>">
                    <input type="hidden" name="action" value="gallery5cript_insert_media" />
                    <input type="hidden" name="gallery_id" value="<?php echo $_GET['id']; ?>" />
                    <input type="submit" value="ADD" id="g5-add-media" class="g5-px-4 g5-py-2 g5-bg-green g5-text-gray-700 g5-text-xl g5-border g5-shadow-lg g5-fixed g5-bottom-12 g5-right-8 g5-cursor-pointer">
                </form>
            </dialog>
        </section>
        <?php
    }
    /**
     * Render image card modal.
     */
    public static function image_card_modal($image_id)
    {
        $image_url = wp_get_attachment_image_url($image_id['ID'], 'thumbnail');
        ?>
        <label class="g5 g5-cursor-pointer g5-shadow-lg g5-relative g5-gallery-image g5-border-2" >
            <input class="g5 g5-absolute g5-top-2 g5-right-2" type="checkbox" name="id" value="<?php echo $image_id["ID"]; ?>" />
            <img loading="lazy" class="g5-object-cover g5-object-center g5-max-h-[120px]" src="<?php echo $image_url; ?>" alt="image">
        </label>
        <?php
    }
    /**
     * Render image card for admin.
     */
    public static function image_card_admin($media_id, $id, $order, $url)
    {
        ?>
        <div 
            class="g5-relative g5-cursor-move g5-drag-drop-element"
            draggable="true" 
            data-media-id="<?php echo $media_id; ?>" 
            data-order="<?php echo $order; ?>" 
            data-id="<?php echo $id; ?>" 
        >
            <img 
            loading="lazy" 
            class="g5-object-cover g5-object-center g5-aspect-square g5-z-0 g5-h-[120px] g5-w-[120px]" 
            src="<?php echo $url; ?>" 
            alt="image" 
            />
            <div class="g5-trash g5-absolute g5-z-10 g5-cursor-pointer g5-top-0 g5-right-0 g5-w-8 g5-h-8 g5-flex g5-justify-center g5-items-center g5-bg-white">
                <svg class="g5-w-8 g5-h-8" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 110 110">
                    <path d="m40.02 14.312c-1.3047 0-2.3594 1.0547-2.3594 2.3594s1.0586 2.3594 2.3594 2.3594l19.957 0.003906c1.3047 0 2.3594-1.0586 2.3594-2.3633s-1.0547-2.3594-2.3594-2.3594zm39.711 13.051v6.3281h-59.465v-6.3281zm-42.457 18.531c-1.3047 0-2.3633 1.0586-2.3633 2.3633v22.469c0 1.3047 1.0586 2.3633 2.3633 2.3633 1.3047 0 2.3594-1.0586 2.3594-2.3633v-22.469c0-1.3047-1.0547-2.3633-2.3594-2.3633zm12.727 0c-1.3047 0-2.3633 1.0586-2.3633 2.3633v22.469c0 1.3047 1.0586 2.3633 2.3633 2.3633 1.3008 0 2.3594-1.0586 2.3594-2.3633v-22.469c0-1.3047-1.0586-2.3633-2.3594-2.3633zm12.723 0c-1.3047 0-2.3594 1.0586-2.3594 2.3633v22.469c0 1.3047 1.0547 2.3633 2.3594 2.3633 1.3047 0 2.3633-1.0586 2.3633-2.3633v-22.469c0-1.3047-1.0586-2.3633-2.3633-2.3633zm11.445-7.4805 0.003906 37.707v0.007812c0 2.6602-2.1523 4.8164-4.8086 4.832h-38.754c-2.6484-0.015626-4.793-2.1719-4.793-4.832v-0.007812l0.007813-37.703zm-56.262-15.777v0.003906h-0.007812c-0.625 0-1.2227 0.24609-1.6641 0.69141-0.44141 0.44141-0.69141 1.043-0.69141 1.668v11.055c0 0.625 0.25 1.2266 0.69141 1.668 0.44531 0.44531 1.043 0.69141 1.6719 0.69141l3.1992 0.003907v37.773c0.035156 5.2422 4.2852 9.4844 9.5273 9.4883h38.707c5.2539 0 9.5195-4.2461 9.5508-9.4883v-37.777h3.2031c1.3008 0 2.3594-1.0586 2.3594-2.3633v-11.051c0-1.3008-1.0586-2.3594-2.3594-2.3594z"/>
                </svg>  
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
   
        $title = $gallery_object['name'];
        $type = $gallery_object['type'];
        $created_at = $gallery_object['created_at'];
        $created_at = substr($created_at, 0, 10);
        ?>
        <a href="?page=edit-gallery-5cript&id=<?php echo $gallery_id; ?>" class="g5-grid g5-gap-2 g5-p-8 g5-max-w-lg g5-rounded-md g5-border g5-shadow-md g5-bg-white">
            <h1 class="g5-text-2xl g5-pb-4"><?php echo $title ?></h1>
            <h3 class="g5-text-lg">ID: <?php echo $gallery_id ?></h3>
            <p class="g5-text-sm"><?php echo $type ?></p>
            <p class="g5-text-sm"><?php echo $created_at ?></p>
        </a>
        <?php
   

    }

}