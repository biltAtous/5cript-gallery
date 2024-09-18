<?php
/**
 * @manage.php
 * Manage your galleries in the backend.
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
?>
<section class="g5-p-8">
    <h1 class="g5-text-2xl">Gallery 5cript</h1>
    <div class="g5-flex g5-flex-row g5-gap-2 g5-py-8">
        <a class="button" href="<?php echo esc_url ('?page=' .  GALLERY_5CRIPT_NEW ) ?>">Add New</a>
        <a class="button" href="<?php echo esc_url ('?page=' .  GALLERY_5CRIPT_EDIT ) ?>">Edit Galleries</a>
    </div>
</section>
<?php


