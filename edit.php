<?php ?>
<h2>Edit Galleries</h2>
<?php
if(isset($_GET['id'])){
    //case that has parameter so you get to edit the specific gallery
    var_dump($_GET['id']);
}else{
    //case no id so you have to choose what to edit
    require_once(plugin_dir_path(__FILE__) . 'helper.php');
    
    global $wpdb;
    $gallery_table = $wpdb->prefix . "gallery_5cript";
    $query = $wpdb->get_results(" SELECT `id` FROM `$gallery_table` ", OBJECT);
    $ids = [];
    if(empty($query)){

        echo '<h4>No gallery yet ...</h4>';

    }
    foreach($query as $id){
        array_push($ids, $id->id);
        create_gallery_card_backend($id->id);
    }

}


?>
<?php