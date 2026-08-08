<?php 
/**
 * @edit.php
 * Edit your galleries in the backend.
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

require_once GALLERY_5CRIPT_PATH . 'helper.php';
$helper = new Gallery_5cript_Helper();
$helper_render = new Gallery_5cript_Helper_Render();

if(isset( $_GET['id'] ) && $helper->gallery_id_exists( esc_html( sanitize_text_field( wp_unslash( $_GET['id'] ) ) ) ) ) {
    //case that has parameter so you get to edit the specific gallery
    $gallery_id =  sanitize_text_field( wp_unslash( $_GET['id'] ) );

    $gallery_name = esc_html( $helper->get_gallery_title($gallery_id) );    
    ?>
    <div class="g5-my-4">
    <label for="g5-gallery-title" class="g5-block g5-font-semibold g5-mb-2">Gallery Title</label>
    <input 
        type="text" 
        id="g5-gallery-title" 
        class="g5-w-full g5-max-w-md g5-border g5-rounded g5-p-2"
        value="<?php echo esc_attr($gallery_name); ?>"
    >
</div>
<?php


    echo '<a '.'href="'.esc_url( admin_url() .'admin.php?page='. GALLERY_5CRIPT_EDIT ).'"><-Back to the galleries</a>';
  
    
    $image_objects = $helper->get_gallery_images_objects($gallery_id);
    $show_caption = $helper->gallery_allows_overlay($gallery_id);

    ?>
        <section class="g5-p-8 g5-gallery-wrapper-admin" 
        data-gallery-id="<?php echo esc_html( $gallery_id );  ?>"
        data-selected-type="<?php echo esc_html( $helper->get_gallery_type( $gallery_id ) );  ?>"     >

            <p id="g5-shortcode-message" class="g5-text-xl g5-gray-700 g5-text-center g5-hidden">
                Shortcode copied!
            </p>

            <select name="type" id="g5-type">
                <option value="lightbox">lightbox</option>
                <option value="dark">dark</option>
                <option value="mansory-light">mansory light</option>
            </select>
        
            <div class="g5-py-8 g5-flex g5-flex-row g5-gap-4">
                <button id="g5-save" class="button">Save</button>
                <button id="g5-reload-btn" class="button">Reload</button>
                <button data-shortcode='[gallery_shortcode id="<?php echo esc_html( $gallery_id ); ?>"]' id="g5-copy-shortcode" class="button">Copy Shortode</button>
            </div>

            <div class="g5-flex g5-flex-row g5-flex-wrap g5-gap-4 g5-dragdrop-container">
        <?php
        foreach($image_objects as $item){
            $media_id = $item['media_id'];
            $id = $item['id'];
            $order = $item['order'];
            $url = $item['url'];
            $caption = $item['caption'];
            $video = $item['video_id'];
            $helper_render->image_card_admin($media_id, $id, $order, $url, $caption, $video);
        }
        ?>
            </div>

            <p class="g5-pt-8 g5-text-sm g5-text-center">[gallery_shortcode id="<?php echo esc_html( $gallery_id ); ?>"]</p>

        </section>
        <?php
            $helper_render->image_modal_admin();
        ?>        
            <div class="g5-w-full g5-block g5-p-8">
                <div class="g5-my-4">
                    <label class="g5-flex g5-items-center g5-gap-2">
                        <input type="checkbox" id="g5-caption-toggle" <?php checked($show_caption, 1); ?>>
                        <span>Enable caption overlay on hover (desktop only)</span>
                    </label>
                </div>
                <details>
                    <summary class="g5-cursor-pointer">Add your CSS</summary>
                    <p>Only if you need some extra customization.</p>
                    <textarea rows="4" name="g5-css" id="g5-css" style="width: 90%;" placeholder="<?php echo '#g5-gallery-'. esc_html( $gallery_id ).'{ &#13;&#10;     background: red;&#13;&#10; }'; ?>" ><?php $gallery_css = $helper->get_gallery_css($gallery_id)[0]['css']; if($gallery_css !== null) { echo esc_html( htmlspecialchars($helper->get_gallery_css($gallery_id)[0]['css']) ); } ?></textarea>
                    <p>* Please ensure that your CSS is valid.</p>
                </details>
                <details>
                    <summary class="g5-cursor-pointer">Delete Gallery</summary>
                    <form method="POST" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
                        <input type="hidden" name="action" value="gallery_5cript_delete_gallery" />
                        <input type="hidden" name="gallery_id" value="<?php echo esc_html( $gallery_id ); ?>" />
                        <?php wp_nonce_field( 'delete-gallery_' . $gallery_id );  ?>
                        <h3>* This action can't be undone!</h3>
                        <div>
                            <input type="checkbox" id="g5-delete-checkbox" />
                            <label class="g5-text-xl g5-text-semibold" for="g5-delete-checkbox">I understand</label>
                        </div>
                        <div class="g5-mt-4">
                            <input id="g5-delete-gallery" class="button g5-max-w-[120px] g5-mt-4" type="submit" value="DELETE" disabled />
                        </div>
                    </form>
                </details>
            </div>
        <?php
}
else
{

    $ids = $helper->get_gallery_ids();

    ?>
    <section class="g5-p-8">
        <h2 class="g5-text-2xl">Edit Galleries</h2>
        <?php
        if(!empty($ids)) {
            echo '<div class="g5-grid g5-grid-cols-1 sm:g5-grid-cols-2 md:g5-grid-cols-3 lg:g5-grid-cols-4 xl:g5-grid-cols-5 g5-w-full g5-gap-4">';
            foreach($ids as $id){

                $helper_render->create_gallery_card_backend($id['id']);
            }
        }
        else 
        {
            echo '<section class="g5-py-8">';
            echo '<h4>No gallery yet ...</h4>';
        }
    echo '</section>';
}
