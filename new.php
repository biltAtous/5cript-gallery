<?php   
/**
 * @new.php
 * Create a new gallery in the backend.
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
?>
    <section class="g5-p-8">
        <h1 class="g5-text-2xl">New Gallery</h1>

        <form class="g5-py-8" method="POST" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
            <input type="hidden" name="action" value="gallery_5cript_new" />
            <?php wp_nonce_field( 'new-gallery' );  ?>
            <div class="g5-flex g5-flex-col g5-justify-center g5-gap-4">
                <h3>Title</h1>
                <input class="g5-max-w-[320px]" type="text" id="g5-title" name="title" placeholder="Title.." />
                <select name="type" id="g5-type">
                    <option value="lightbox">lightbox</option>
                    <option value="dark">dark</option>
                    <option value="mansory-light">mansory light</option>
                </select>
                <input id="new-title-submit" class="button g5-max-w-[120px]" type="submit" value="Submit" disabled />
            </div>
        </form>
    </section>
<?php