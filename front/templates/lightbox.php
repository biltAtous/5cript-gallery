<?php 

require_once( GALLERY_5CRIPT_PATH . 'helper.php' );


function lightbox_card($image_id, $order){


    //get global sizes -> it will have to move somewhere higher on lifecycle
    $global_images_sizes = get_intermediate_image_sizes();

    //get all urls for all sizes
    
    //alternative text
    $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', TRUE);
    //case no alt, take the title instead
    if( empty($image_alt) || $image_alt == '' ){
        $image_title = get_the_title($image_id);
        $image_alt = $image_title;
    }


    
    $main_source = wp_get_attachment_image_url($image_id);
    
    // $sizes = wp_getimagesize($url);
    // var_dump($sizes);
    
    //construct the image tag below
?>

    <picture class="g5-cursor-pointer g5-shadow-lg g5-aspect-custom-square" data-gallery-order="<?php echo $order; ?>" data-dialog-image="<?php echo $main_source; ?>" data-alt="<?php echo $image_alt;  ?>">
        
        <img class="g5-w-full g5-h-full g5-object-center g5-object-cover" src="<?php echo $main_source; ?>" alt="<?php echo $image_alt;  ?>">
    </picture>

<?php
}


function lightbox($gallery_id){
    

    $ids = get_gallery_images_ids($gallery_id); 

?>

    <section class="g5-lightbox g5-max-w-[1280px] g5-mx-auto">
        <div class="g5-gallery g5-p-8">
            <h1 class="g5-text-2xl g5-text-center g5-p-4"><?php echo get_gallery_title($gallery_id); ?></h1>
            <div class="g5-grid g5-grid-cols-1 md:g5-grid-cols-2 lg:g5-grid-cols-3 g5-gap-4">
                
                <?php 
                    $order = 0;
                    foreach($ids as $id){
                        lightbox_card($id['media_id'], $order);
                        $order+=1; 
                    } 
                
                ?>
            
            </div>
        </div>
    </section>

    <section class="g5-lightbox">
        <dialog id="g5-lightbox-modal" >
            <div class="g5-w-18 g5-h-18 g5-bg-white g5-fixed g5-rounded-full g5-top-10 g5-right-10 g5-cursor-pointer g5-flex g5-justify-center g5-items-center">
                <div id="g5-close-dialog" class="g5-w-12 g5-h-12 g5-border-4 g5-border-black g5-rounded-full g5-relative g5-flex g5-justify-center g5-items-center">                  
                    <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-black g5-rotate-45 g5-absolute"></div>
                    <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-black -g5-rotate-45 g5-absolute"></div>
                </div>
            </div>
            <div class="g5-p-8 g5-min-w-[60px] g5-min-h-[60px]" id="g5-modal">
                <div class="g5-loader"></div>
            </div>
        </dialog>
    </section>


    

<?php
}





