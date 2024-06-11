<?php


function create_gallery_card_backend($id){
    global $wpdb;
    $gallery_table = $wpdb->prefix . "gallery_5cript";

    $query = $wpdb->get_results(" SELECT * FROM `$gallery_table` WHERE `id` LIKE $id ", OBJECT);


    foreach($query as $item){
        $title = $item->name;
        $type = $item->type;
        $created_at = $item->created_at;
        ?>
            <a href="?page=edit&id=<?php echo $id; ?>" style="padding:4px; max-width:320px; border-radius:12px; border:1px solid gray; display:flex; flex-direction:column; gap:8px; flex-wrap:wrap; text-decoration:none;">
                <h1><?php echo $title ?></h1>
                <h1><?php echo $id ?></h1>
                <h2><?php echo $type ?></h2>
                <p><?php echo $created_at ?></p>
            </a>

        <?php

    }
    

    return ;

}

function get_gallery_images($id){

    $images = [];
    
    global $wpdb;
    $gallery_table_media = $wpdb->prefix . "gallery_5cript_media";
    $query = $wpdb->get_results(" SELECT * FROM `$gallery_table_media` WHERE `gallery_id` LIKE $id ",OBJECT);

    return $query;

}