<?php
if (!defined('ABSPATH')) exit;

require_once GALLERY_5CRIPT_PATH . 'front/src/core.php';

function lightbox_template($gallery_id){
    require_once GALLERY_5CRIPT_PATH . 'helper.php';
    $helper = new Gallery_5cript_Helper();
    $show_overlay = $helper->gallery_allows_overlay($gallery_id);
    
    return render_gallery($gallery_id, [
        'card_classes' => 'g5-cursor-pointer g5-flex g5-shadow-lg g5-aspect-custom-square',
        'img_classes' => 'g5-w-full g5-h-full g5-object-center g5-object-cover',
        'layout_classes' => 'g5-grid g5-grid-cols-1 md:g5-grid-cols-2 lg:g5-grid-cols-3 g5-gap-4',
        'modal_theme' => 'light',
        'show_overlay'    => $show_overlay, 
    ]);
}



