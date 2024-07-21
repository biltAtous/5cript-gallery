<?php 
require_once GALLERY_5CRIPT_PATH . 'helper.php';
$helper = new Gallery_5cript_Helper();
$helper_render = new Gallery_5cript_Helper_Render();
if(isset($_GET['id']) && $helper->gallery_id_exists($_GET['id']) ) {

    echo '<h2>Edit Gallery</h2>';
  
    //case that has parameter so you get to edit the specific gallery
    $gallery_id = $_GET['id'];

    $image_objects = $helper->get_gallery_images_objects($gallery_id);

    ?>
        <section class="g5-p-8 g5-gallery-wrapper" 
        data-gallery-id="<?php echo $_GET['id'] ;  ?>"
        data-selected-type="<?php echo $helper->get_gallery_type($_GET['id']) ;  ?>"     >

            <p id="g5-shortcode-message" class="g5-text-xl g5-gray-700 g5-text-center g5-hidden">
                Shortcode copied!
            </p>

            <select name="type" id="g5-type">
                <option value="lightbox">lightbox</option>
                <option value="dark">dark</option>
                <option value="mansory">mansory</option>
            </select>
        
            <div class="g5-py-8 g5-flex g5-flex-row g5-gap-4">
                <button id="g5-save" class="g5-border g5-py-2 g5-px-4 g5-bg-gray-400 g5-font-medium">Save</button>
                <button id="g5-reload-btn" class="g5-border g5-py-2 g5-px-4 g5-bg-blue-200 g5-font-medium">Reload</button>
                <!-- <div class="g5-cursor-pointer">
                    <svg width="42px" height="42px" fill="black" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 110 110">
                        <path d="m55.117 97.5h-10.238c-3.5312 0-6.4688-2.6523-6.8359-6.168l-0.85547-8.4336c-3.3516-1.3047-6.4609-3.1016-9.2734-5.3633l-7.7227 3.4844c-3.2266 1.4492-6.9961 0.22656-8.7734-2.8281l-5.1133-8.875c-1.7695-3.0469-0.94531-6.918 1.9219-9.0039l6.875-4.957c-0.26953-1.7852-0.41016-3.5781-0.41016-5.3555s0.13672-3.5703 0.41406-5.3516l-6.8711-4.9531c-2.875-2.0898-3.6992-5.9609-1.9219-9.0156l5.1016-8.8594c1.7852-3.0664 5.5547-4.2812 8.7734-2.8398l7.7266 3.4883c2.8125-2.2617 5.9219-4.0625 9.2734-5.3633l0.85547-8.4297c0.37109-3.5234 3.3086-6.1758 6.8398-6.1758h10.238c3.5312 0 6.4688 2.6523 6.8359 6.168l0.85547 8.4336c3.3516 1.3047 6.4609 3.1016 9.2734 5.3633l7.7227-3.4844c3.2266-1.4453 6.9961-0.23047 8.7734 2.8281l5.1133 8.875c1.7695 3.0469 0.94531 6.918-1.9219 9.0039l-6.8789 4.957c0.27344 1.7852 0.41406 3.5781 0.41406 5.3555s-0.13672 3.5703-0.41406 5.3516l6.8711 4.9531c0.003906 0 0.003906 0.003906 0.007813 0.003906 2.8672 2.0859 3.6914 5.957 1.918 9.0117l-5.1016 8.8594c-1.7852 3.0664-5.5547 4.2852-8.7734 2.8398l-7.7266-3.4883c-2.8125 2.2617-5.9219 4.0625-9.2734 5.3633l-0.85547 8.4297c-0.375 3.5234-3.3125 6.1758-6.8438 6.1758zm-26.879-24.352c0.47656 0 0.94922 0.16797 1.3242 0.49219 3.0078 2.6055 6.4297 4.5859 10.172 5.8828 0.74219 0.25781 1.2695 0.92187 1.3477 1.707l0.98438 9.6875c0.14844 1.4453 1.3594 2.5391 2.8125 2.5391h10.238c1.4531 0 2.6641-1.0938 2.8164-2.5469l0.98438-9.6797c0.078125-0.78125 0.60547-1.4492 1.3477-1.707 3.7422-1.2969 7.1641-3.2773 10.172-5.8828 0.59766-0.51562 1.4375-0.63672 2.1562-0.31641l8.8789 4.0039c1.3203 0.59375 2.8789 0.089844 3.6172-1.1758l5.1016-8.8594c0.73438-1.2617 0.39062-2.8555-0.79297-3.7148l-7.8906-5.6875c-0.63672-0.46094-0.94922-1.2461-0.80469-2.0195 0.37109-1.9453 0.5625-3.9219 0.5625-5.8711s-0.1875-3.9258-0.5625-5.875c-0.14844-0.77344 0.16406-1.5586 0.80469-2.0195l7.8945-5.6914c1.1797-0.85547 1.5234-2.4492 0.79297-3.7031l-5.1133-8.875c-0.73047-1.2578-2.2891-1.7617-3.6172-1.168l-8.875 4.0039c-0.71875 0.32422-1.5586 0.20312-2.1562-0.31641-3.0078-2.6055-6.4297-4.5859-10.172-5.8828-0.74219-0.25781-1.2695-0.92188-1.3477-1.707l-0.98047-9.6836c-0.14844-1.4453-1.3594-2.5391-2.8125-2.5391h-10.238c-1.4531 0-2.6641 1.0938-2.8164 2.5469l-0.98438 9.6797c-0.078125 0.78125-0.60547 1.4492-1.3477 1.707-3.7422 1.2969-7.1641 3.2773-10.172 5.8828-0.59766 0.51562-1.4375 0.63672-2.1562 0.31641l-8.8789-4.0039c-1.3242-0.59375-2.8828-0.089844-3.6172 1.1758l-5.1016 8.8594c-0.73438 1.2617-0.39062 2.8555 0.79688 3.7148l7.8867 5.6875c0.63672 0.46094 0.94922 1.2461 0.80469 2.0195-0.37109 1.9453-0.5625 3.9219-0.5625 5.8711s0.1875 3.9258 0.5625 5.875c0.14844 0.77344-0.16406 1.5586-0.80469 2.0195l-7.8945 5.6914c-1.1797 0.85547-1.5234 2.4492-0.79297 3.7031l5.1133 8.875c0.73047 1.2578 2.2891 1.7656 3.6172 1.168l8.875-4.0039c0.26562-0.12109 0.54688-0.17969 0.82812-0.17969zm21.762-4.3438c-10.367 0-18.805-8.4375-18.805-18.805s8.4375-18.805 18.805-18.805 18.805 8.4375 18.805 18.805-8.4375 18.805-18.805 18.805zm0-33.566c-8.1406 0-14.762 6.6211-14.762 14.762s6.6211 14.762 14.762 14.762 14.762-6.6211 14.762-14.762-6.6211-14.762-14.762-14.762z"/>
                    </svg>
                </div> -->
                <button data-shortcode='[gallery_shortcode id="<?php echo $gallery_id; ?>"]' id="g5-copy-shortcode" class="g5-border g5-py-2 g5-px-4 g5-bg-blue-200 g5-font-medium">Copy Shortode</button>
            </div>

            <div class="g5-flex g5-flex-row g5-flex-wrap g5-gap-4 g5-dragdrop-container">
        <?php
        foreach($image_objects as $item){
            $media_id = $item['media_id'];
            $id = $item['id'];
            $order = $item['order'];
            $url = $item['url'];
            $caption = $item['caption'];
            $video = $item['video'];
            $helper_render->image_card_admin($media_id, $id, $order, $url, $caption, $video);
        }
        ?>
            </div>

            <p class="g5-pt-8 g5-text-sm g5-text-center">[gallery_shortcode id="<?php echo $gallery_id; ?>"]</p>

    </section>
        <?php
        $helper_render->image_modal_admin();

    
}else{


    

    $ids = $helper->get_gallery_ids();

    ?>
    <section class="g5-p-8">
        <h2 class="g5-text-2xl">Edit Galleries</h2>
        <?php
        if(!empty($ids)) {
            echo '<div class="g5-flex g5-flex-row g5-flex-wrap g5-gap-4 g5-py-8">';
            foreach($ids as $id){

                $helper_render->create_gallery_card_backend($id['id']);
            }
            echo '</section>';
        }
        ?>
        <?php
        if(empty($ids)) {
            echo '<section class="g5-py-8">';
                echo '<h4>No gallery yet ...</h4>';
            echo '</section>';
        }
            
}
