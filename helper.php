<?php


function create_gallery_card_backend($id){
    global $wpdb;
    $gallery_table = $wpdb->prefix . "gallery_5cript";

    $query = $wpdb->get_results(" SELECT * FROM `$gallery_table` WHERE `id` LIKE $id ", OBJECT);
    ?>
    <section style="padding:8px; display:flex; flex-direction:row; gap:8px; flex-wrap:wrap;">
        <?php
    foreach($query as $item){
        $title = $item->name;
        $type = $item->type;
        $created_at = $item->created_at;
        ?>
            <a href="?page=edit&id=<?php echo $id; ?>" style="padding:4px; max-width:320px; border-radius:12px; border:1px solid gray; display:flex; flex-direction:column; gap:8px; flex-wrap:wrap;">
                <h1><?php echo $title ?></h1>
                <h2><?php echo $type ?></h2>
                <h3><?php echo $created_at ?></h3>
            </a>

        <?php

    }
    ?>
    </section>
    <?php


    return ;

}