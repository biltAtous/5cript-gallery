<?php
/**
 * @manage.php
 * Manage your galleries in the backend.
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 

require_once GALLERY_5CRIPT_PATH . 'helper.php';
$helper = new Gallery_5cript_Helper();
$helper_render = new Gallery_5cript_Helper_Render();
?>
<section class="g5-p-8">
    <h1 class="g5-text-2xl">Gallery 5cript</h1>
    <div class="g5-flex g5-flex-row g5-gap-2 g5-py-8">
        <a class="button" href="<?php echo esc_url ('?page=' .  GALLERY_5CRIPT_NEW ) ?>">Add New</a>
        <a class="button" href="<?php echo esc_url ('?page=' .  GALLERY_5CRIPT_EDIT ) ?>">Edit Galleries</a>
    </div>

    <?php
        $ids = $helper->get_gallery_ids();

    ?>
    <section class="g5-p-8">
        <h2 class="g5-text-2xl">Edit Galleries</h2>
        <?php
        if(!empty($ids)) {
            echo '<div class="g5-grid g5-grid-cols-1 sm:g5-grid-cols-2 md:g5-grid-cols-3 lg:g5-grid-cols-4 xl:g5-grid-cols-5 g5-w-full g5-gap-4">';
            foreach($ids as $id){

                $helper_render->create_gallery_card_backend($id['id']);
            }
        }
        else 
        {
            echo '<section class="g5-py-8">';
            echo '<h4>No gallery yet ...</h4>';
        }
    echo '</section>';

?>
</section>
<?php


