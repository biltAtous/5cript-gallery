<?php

if (!function_exists('render_card')) {
    function render_card_deprecated($image_data, $config) {
        $image_id = $image_data['image_id'];
        $main_source = wp_get_attachment_image_url($image_id, count(get_intermediate_image_sizes()) ?: 'full');
        $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: get_the_title($image_id);
        ?>

        <picture tabindex="0" aria-label="<?php echo esc_attr($image_alt); ?>"
            class="<?php echo esc_attr($config['card_classes']); ?>"
            data-gallery-order="<?php echo esc_attr($image_data['order']); ?>"
            data-dialog-image="<?php echo esc_url($main_source); ?>"
            data-caption="<?php echo esc_attr($image_data['caption']); ?>"
            data-video="<?php echo esc_attr($image_data['video_id']); ?>"
            data-gallery-id="<?php echo esc_attr($image_data['gallery_id']); ?>"
            data-alt="<?php echo esc_attr($image_alt); ?>">

            <?php echo wp_kses($image_data['sources'], ['source' => ['src' => [], 'media' => []]]); ?>
            <img loading="lazy" decoding="async" aria-hidden="true" class="<?php echo esc_attr($config['img_classes']); ?>" src="<?php echo esc_url($main_source); ?>" alt="<?php echo esc_attr($image_alt); ?>">
        </picture>

        <?php
    }

  function render_card($image_data, $config, $gallery_id) {
        $image_id     = $image_data['image_id'];
        $main_source  = wp_get_attachment_image_url($image_id, count(get_intermediate_image_sizes()) ?: 'full');
        $image_alt    = get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: get_the_title($image_id);
        $caption      = $image_data['caption'];
        require_once GALLERY_5CRIPT_PATH . 'helper.php';
        $helper = new Gallery_5cript_Helper();
        $show_overlay = $helper->gallery_allows_overlay($gallery_id);
        ?>


        <div class="g5-relative g5-group">
            <picture
                tabindex="0"
                aria-label="<?php echo esc_attr($image_alt); ?>"
                class="<?php echo esc_attr($config['card_classes']); ?>"
                data-gallery-order="<?php echo esc_attr($image_data['order']); ?>"
                data-dialog-image="<?php echo esc_url($main_source); ?>"
                data-caption="<?php echo esc_attr($caption); ?>"
                data-video="<?php echo esc_attr($image_data['video_id']); ?>"
                data-gallery-id="<?php echo esc_attr($image_data['gallery_id']); ?>"
                data-alt="<?php echo esc_attr($image_alt); ?>"
            >
                <?php echo wp_kses(
                    $image_data['sources'],
                    ['source' => ['src' => [], 'media' => []]]
                ); ?>
                <img
                    loading="lazy"
                    decoding="async"
                    aria-hidden="true"
                    class="<?php echo esc_attr($config['img_classes']); ?>"
                    src="<?php echo esc_url($main_source); ?>"
                    alt="<?php echo esc_attr($image_alt); ?>"
                >
            </picture>

            <?php if (!empty($image_data['caption']) && $helper->gallery_allows_overlay($gallery_id) && (!wp_is_mobile())) : ?>
                <?php if (!empty($caption)) : ?>
                    <div class="g5-hidden md:g5-flex g5-pointer-events-none g5-absolute g5-inset-0 g5-bg-black/60 g5-opacity-0 group-hover:g5-opacity-100 g5-transition-opacity g5-items-center g5-justify-center">
                        <p class="g5-text-white g5-text-center g5-text-sm g5-px-2">
                            <?php echo esc_html($caption); ?>
                        </p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        </div>

        <?php
    }
    
    

    
}


