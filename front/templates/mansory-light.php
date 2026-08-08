<?php
if (!defined('ABSPATH')) exit;

require_once GALLERY_5CRIPT_PATH . 'front/src/core.php';

function mansory_light_template($gallery_id){
    require_once GALLERY_5CRIPT_PATH . 'helper.php';
    $helper = new Gallery_5cript_Helper();
    $show_overlay = $helper->gallery_allows_overlay($gallery_id);

    return render_gallery($gallery_id, [
        'card_classes' => 'g5-cursor-pointer',
        'img_classes' => 'g5-w-full g5-rounded-lg',
        'layout_classes' => 'g5-gap-4 g5-columns-1 sm:g5-columns-2 md:g5-columns-3 lg:g5-columns-4',
        'modal_theme' => 'light',
        'show_overlay'    => $show_overlay, 
    ]);
}

