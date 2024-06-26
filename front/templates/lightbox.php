<?php 
var_dump(GALLERY_5CRIPT . 'helper.php');
require_once( GALLERY_5CRIPT . 'helper.php' );
function lightbox($gallery_id){
    

    $ids = get_gallery_images_ids($gallery_id); 
    var_dump($ids);
?>

    <section class="max-w-[1280px] mx-auto">
        <div class="gallery p-8">
            <h1 class="text-2xl text-center p-4"><?php echo get_gallery_title($gallery_id); ?></h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <picture class="cursor-pointer shadow-lg" data-gallery-order="0">
                    <img loading="lazy" class="object-cover object-center aspect-square" src="../img/flower1.jpg" alt="flower">
                </picture>
            </div>
        </div>
    </section>

    <section>
        <dialog id="lightbox-modal" >
            <div class="w-18 h-18 bg-white fixed rounded-full top-10 right-10 cursor-pointer flex justify-center items-center">
                <div id="close-dialog" class="w-12 h-12 border-4 border-black rounded-full relative flex justify-center items-center">                  
                    <div class="w-[95%] h-2 rounded-full bg-black rotate-45 absolute"></div>
                    <div class="w-[95%] h-2 rounded-full bg-black -rotate-45 absolute"></div>
                </div>
            </div>
            <div class="p-8">
                <img loading="lazy" id="modal-image" src="../img/loading.gif" alt="loading">
            </div>
        </dialog>
    </section>


    

<?php
}





