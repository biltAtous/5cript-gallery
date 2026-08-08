<?php

if (!defined('ABSPATH')) exit;

require_once GALLERY_5CRIPT_PATH . 'front/src/modal.php';
require_once GALLERY_5CRIPT_PATH . 'front/src/card.php';

function render_gallery($gallery_id, $config = []) {
    $helper = new Gallery_5cript_Helper();
    $images = $helper->get_gallery_images_objects($gallery_id);

    $default_config = [
        'card_classes' => '',
        'img_classes' => '',
        'layout_classes' => '',
        'modal_theme' => 'light',
    ];

    $config = wp_parse_args($config, $default_config);
    ?>

    <section id="g5-gallery-<?php echo esc_attr($gallery_id); ?>" class="g5-gallery-wrapper g5-max-w-[1280px] g5-mx-auto">
        <div class="g5-gallery md:g5-p-8">
            <div class="<?php echo esc_attr($config['layout_classes']); ?>">
                <?php
                $order = 0;
                foreach ($images as $image) {
                    $image_data = [
                        'image_id'   => $image['media_id'],
                        'order'      => $order++,
                        'caption'    => $image['caption'],
                        'video_id'   => $image['video_id'],
                        'sources'    => $helper->get_picture_sources($image['media_id']),
                        'gallery_id' => $gallery_id,
                    ];
                    render_card($image_data, $config, $gallery_id);
                }
                ?>
            </div>
        </div>

        <?php render_gallery_modal($gallery_id, $config['modal_theme']); ?>
    </section>

    <?php
}
