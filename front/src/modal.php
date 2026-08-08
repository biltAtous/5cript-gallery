<?php




if (!function_exists('render_gallery_modal')) {
    function render_gallery_modal($gallery_id, $theme = 'light') {
        // Determine theme classes
        $is_dark = $theme === 'dark';

        $background_class = $is_dark ? 'g5-bg-gray-900' : 'g5-bg-white';
        $icon_color = $is_dark ? 'white' : 'gray-900';
        $caption_text = $icon_color;

        ?>
        <section class="g5-gallery" id="g5-lightbox-modal-<?php echo esc_attr($gallery_id); ?>">
            <dialog class="g5-p-0 g5-pt-6 <?php echo esc_attr($background_class); ?>">
                <!-- Close Button -->
                <div class="g5-w-18 g5-h-18 <?php echo esc_attr($background_class); ?> g5-fixed g5-rounded-full g5-top-10 g5-right-10 g5-cursor-pointer g5-flex g5-justify-center g5-items-center">
                    <div class="g5-close-dialog g5-w-12 g5-h-12 g5-rounded-full g5-relative g5-flex g5-justify-center g5-items-center">
                        <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-<?php echo esc_attr($icon_color); ?> g5-rotate-45 g5-absolute"></div>
                        <div class="g5-w-[95%] g5-h-2 g5-rounded-full g5-bg-<?php echo esc_attr($icon_color); ?> g5-rotate-135 g5-absolute"></div>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="g5-grid g5-justify-center g5-h-full">
                    <div class="g5-modal g5-flex g5-flex-row g5-flex-nowrap g5-items-center g5-min-w-[60px] g5-min-h-[60px]">
                        <!-- Left Arrow -->
                        <div class="g5-left-arrow g5-hidden md:g5-flex g5-cursor-pointer g5-w-12 g5-h-12 g5-rounded-full g5-justify-center g5-items-center">
                            <svg aria-hidden="true" focusable="false" class="g5-rotate-180" width="16px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 38">
                                <path fill="<?php echo esc_attr($icon_color); ?>" d="M3.08,1.28C2.49,0.73,1.57,0.75,1,1.32C0.43,1.89,0.41,2.81,0.96,3.4L16.96,19.4L0.96,34.84C0.41,35.43,0.43,36.35,1,36.92C1.57,37.49,2.49,37.51,3.08,36.96L20.92,19.4L3.08,1.28Z"/>
                            </svg>
                        </div>

                        <!-- Image Container -->
                        <div class="g5-image-injection g5-flex">
                            <div class="g5-loader"></div>
                        </div>

                        <!-- Right Arrow -->
                        <div class="g5-right-arrow g5-hidden md:g5-flex g5-cursor-pointer g5-w-12 g5-h-12 g5-rounded-full g5-justify-center g5-items-center">
                            <svg aria-hidden="true" focusable="false" width="16px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 38">
                                <path fill="<?php echo esc_attr($icon_color); ?>" d="M3.08,1.28C2.49,0.73,1.57,0.75,1,1.32C0.43,1.89,0.41,2.81,0.96,3.4L16.96,19.4L0.96,34.84C0.41,35.43,0.43,36.35,1,36.92C1.57,37.49,2.49,37.51,3.08,36.96L20.92,19.4L3.08,1.28Z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Caption -->
                    <div class="g5-caption g5-text-<?php echo esc_attr($caption_text); ?> g5-mx-auto max-w-[80%] g5-italic g5-px-4 g5-text-lg">
                        <p></p>
                    </div>
                </div>
            </dialog>
        </section>
        <?php
    }
}
