<?php 

require_once( GALLERY_5CRIPT_PATH . 'helper.php' );


function lightbox_card($image_id){
    $url =     wp_get_attachment_image_url($image_id);
    var_dump($url);
    $sizes = wp_getimagesize($url);
    var_dump($sizes);
    var_dump(get_intermediate_image_sizes());
?>

    <picture class="g5-cursor-pointer g5-shadow-lg" data-gallery-order="0">
        <img loading="lazy" class="g5-object-cover g5-object-center g5-aspect-square" src="../img/flower1.jpg" alt="flower">
    </picture>

<?php
}


function lightbox($gallery_id){
    

    $ids = get_gallery_images_ids($gallery_id); 

    lightbox_card('35');
?>

    <section class="g5-max-w-[1280px] g5-mx-auto">
        <div class="g5-gallery g5-p-8">
            <h1 class="g5-text-2xl g5-text-center g5-p-4"><?php echo get_gallery_title($gallery_id); ?></h1>
            <div class="g5-grid g5-grid-cols-1 md:g5-grid-cols-2 lg:g5-grid-cols-3 g5-gap-4">
                <picture class="g5-cursor-pointer g5-shadow-lg" data-gallery-order="0">
                    <img loading="lazy" class="g5-object-cover g5-object-center g5-aspect-square" src="../img/flower1.jpg" alt="flower">
                </picture>
            </div>
        </div>
    </section>

    <section>
        <dialog id="lightbox-modal" >
            <div class="g5-w-18 g5-h-18 g5-bg-white g5-fixed g5-rounded-full g5-top-10 g5-right-10 g5-cursor-pointer g5-flex g5-justify-center g5-items-center">
                <div id="close-dialog" class="g5-w-12 g5-h-12 g5-border-4 g5-border-black g5-rounded-full g5-relative g5-flex g5-justify-center g5-items-center">                  
                    <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-black g5-rotate-45 g5-absolute"></div>
                    <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-black g5-rotate-45 g5-absolute"></div>
                </div>
            </div>
            <div class="g5-p-8">
                <img loading="lazy" id="modal-image" src="../img/loading.gif" alt="loading">
            </div>
        </dialog>
    </section>


    

<?php
}





