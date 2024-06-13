<?php ?>

<?php
require_once( plugin_dir_path(__FILE__) . 'helper.php' );
if(isset($_GET['id'])){

    echo '<h2>Edit Gallery</h2>';
  
    //case that has parameter so you get to edit the specific gallery
    $gallery_id = $_GET['id'];
    
    $urls = get_gallery_images_urls($gallery_id);
        ?>
        <section class="flex flex-row flex-wrap gap-4 p-4">
        <?php
    foreach($urls as $url){
        image_card_admin($url);
    }
        ?>
        </section>
        <?php
    image_modal_admin();

    
}else{

    echo '<h2>Edit Galleries</h2>';
    //case no id so you have to choose what to edit
    require_once(plugin_dir_path(__FILE__) . 'helper.php');
    
    global $wpdb;
    $gallery_table = $wpdb->prefix . "gallery_5cript";
    $query = $wpdb->get_results(" SELECT `id` FROM `$gallery_table` ", OBJECT);
    $ids = [];
    if(empty($query)){

        echo '<h4>No gallery yet ...</h4>';

    }
    ?>
    <section style="padding:8px; display:flex; flex-direction:row; flex-wrap: wrap; gap:8px;">
    <?php
    foreach($query as $id){
        array_push($ids, $id->id);
        create_gallery_card_backend($id->id);
    }
    ?>
    </section>
    <?php
}
