<?php 

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

require_once GALLERY_5CRIPT_PATH . 'helper.php';

function gallery_5cript_dark_card($image_id, $order, $caption, $video_id, $sources, $gallery_id)
{
    if(0 == count(get_intermediate_image_sizes()) ) {
        $main_source = wp_get_attachment_image_url($image_id);
    }else{
        $main_source = wp_get_attachment_image_url($image_id, count(get_intermediate_image_sizes()));
    }
    //alternative text
    $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
    //case no alt, take the title instead
    if(empty($image_alt) || $image_alt == '' ) {
        $image_title = get_the_title($image_id);
        $image_alt = $image_title;
    }
    ?>

    <picture tabindex="0" aria-label="<?php echo esc_html( $image_alt );  ?>" class="g5-cursor-pointer g5-shadow-lg g5-aspect-custom-square" 
        data-gallery-order="<?php echo  esc_html( $order ); ?>" 
        data-dialog-image="<?php echo esc_html( $main_source ); ?>" 
        data-caption="<?php echo esc_html( $caption ); ?>" 
        data-video="<?php echo esc_html( $video_id ); ?>"
        data-gallery-id="<?php echo esc_html( $gallery_id ); ?>"
        data-alt="<?php echo esc_html( $image_alt ); ?>"

        >
        <?php echo wp_kses( $sources,  [ 'source' => ['src' => [], 'media' => [] ] ]); ?>
        <img aria-hidden="true" class="g5-w-full g5-h-full g5-object-center g5-object-cover" src="<?php echo esc_url( $main_source ); ?>" alt="<?php echo esc_html( $image_alt );  ?>">
    </picture>

    <?php
}


function gallery_5cript_dark($gallery_id)
{
    
    $helper = new Gallery_5cript_Helper();

    $image_objects = $helper->get_gallery_images_objects($gallery_id); 

    ?>

    <section id="g5-gallery-<?php echo esc_html( $gallery_id ) ?>" class="g5-gallery-wrapper g5-gallery g5-max-w-[1280px] g5-mx-auto" aria-label="Image gallery." tabindex="0">
        <div class="g5-gallery g5-p-8" tabindex="-1" aria-label="Image gallery.">
            <div class="g5-grid g5-grid-cols-1 md:g5-grid-cols-2 lg:g5-grid-cols-3 g5-gap-4">
                
                <?php 
                    $order = 0; //because they come sorted from SQL
                foreach($image_objects as $image_info){
                    $media_id = $image_info['media_id'];
                    // $order = $image_info['order'];
                    $caption = $image_info['caption'];
                    $video_id = $image_info['video_id'];    
                    $sources = $helper->get_picture_sources($media_id);
                    gallery_5cript_dark_card($media_id, $order, $caption, $video_id, $sources, $gallery_id);
                    $order+=1; 
                } 
                
                ?>
            
            </div>
        </div>

        <section class="g5-gallery" id="g5-lightbox-modal-<?php echo esc_html( $gallery_id ) ?>">
            <dialog class="g5-p-0 g5-pt-6 g5-h-full g5-bg-gray-900">
                <div class="g5-w-18 g5-h-18 g5-bg-white g5-fixed g5-rounded-full g5-top-10 g5-right-10 g5-cursor-pointer g5-flex g5-justify-center g5-items-center">               
                    <div class="g5-close-dialog g5-w-12 g5-h-12 g5-rounded-full g5-relative g5-flex g5-justify-center g5-items-center">                  
                        <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-black g5-rotate-45 g5-absolute"></div>
                        <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-black g5-rotate-135 g5-absolute"></div>
                    </div>
                </div>
                
    
                <div class="g5-grid g5-justify-center g5-h-full g5-w-full">
                    <div class="g5-modal g5-flex g5-flex-row g5-flex-nowrap g5-items-center g5-min-w-[60px] g5-min-h-[60px]">
                        
                        <div class="g5-left-arrow g5-hidden md:g5-flex g5-cursor-pointer g5-w-12 g5-h-12 g5-rounded-full g5-justify-center g5-items-center">                  
                            <svg aria-hidden="true" focusable="false" class="g5-rotate-180" width="16px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 21 38" version="1.1" x="0px" y="0px"><title>Previous Image</title><g stroke="white" stroke-width="1" fill="none" fill-rule="evenodd"><g transform="translate(-709.000000, -295.000000)" fill="white"><g transform="translate(709.000000, 295.000000)"><path d="M3.08,1.28 C2.48898049,0.729282279 1.56798056,0.745532248 0.996756402,1.3167564 C0.425532248,1.88798056 0.409282279,2.80898049 0.96,3.4 L16.96,19.4 L0.96,34.84 C0.409282279,35.4310195 0.425532248,36.3520194 0.996756402,36.9232436 C1.56798056,37.4944678 2.48898049,37.5107177 3.08,36.96 L20.92,19.4 L3.08,1.28 Z"/></g></g></g></svg>
                        </div>
                        
                        <div class="g5-image-injection g5-flex">
                            <div class="g5-loader"></div>
                        </div>
        
                        
                        <div class="g5-right-arrow g5-hidden md:g5-flex g5-cursor-pointer g5-w-12 g5-h-12 g5-rounded-full g5-justify-center g5-items-center">                  
                            <svg aria-hidden="true" focusable="false" width="16px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 21 38" version="1.1" x="0px" y="0px"><title>Next Image</title><g stroke="white" stroke-width="1" fill="none" fill-rule="evenodd"><g transform="translate(-709.000000, -295.000000)" fill="white"><g transform="translate(709.000000, 295.000000)"><path d="M3.08,1.28 C2.48898049,0.729282279 1.56798056,0.745532248 0.996756402,1.3167564 C0.425532248,1.88798056 0.409282279,2.80898049 0.96,3.4 L16.96,19.4 L0.96,34.84 C0.409282279,35.4310195 0.425532248,36.3520194 0.996756402,36.9232436 C1.56798056,37.4944678 2.48898049,37.5107177 3.08,36.96 L20.92,19.4 L3.08,1.28 Z"/></g></g></g></svg>
                        </div>
        
                    </div>
    
                    <div class="g5-caption g5-text-white g5-mx-auto max-w-[80%] g5-italic g5-px-4 g5-text-lg">
                        <p>
    
                        </p>
                    </div>
                </div>
    
    
            </dialog>
        </section>

    </section>



    

    <?php
}





