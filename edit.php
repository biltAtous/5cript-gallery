<?php ?>

<?php
require_once( plugin_dir_path(__FILE__) . 'helper.php' );
if(isset($_GET['id'])){

    echo '<h2>Edit Gallery</h2>';
  
    //case that has parameter so you get to edit the specific gallery
    $gallery_id = $_GET['id'];
    
    $image_objects = get_gallery_images_objects($gallery_id);
        ?>
        <section class="p-4">

            <div class="py-8 flex flex-row gap-4">
                <button id="save" class="border py-2 px-4 bg-gray-400 font-medium">Save</button>
                <button id="reload-btn" class="border py-2 px-4 bg-blue-400 font-medium">Reload</button>
            </div>

            <div class="flex flex-row flex-wrap gap-4 dragdrop-container">
        <?php
            foreach($image_objects as $item){
                $media_id = $item['media_id'];
                $id = $item['id'];
                $order = $item['order'];
                $url = $item['url'];
                image_card_admin($media_id, $id, $order, $url);
            }
                ?>
            </div>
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
    <section class="p-8 flex flex-row flex-wrap gap-4">
    <?php
    foreach($query as $id){
        array_push($ids, $id->id);
        create_gallery_card_backend($id->id);
    }
    ?>
    </section>
    <?php
}
