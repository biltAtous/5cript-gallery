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


function get_all_attachments(){
    $image_ids = [];
    
    global $wpdb;
    $wp_posts = $wpdb->prefix . "posts";
    $query = $wpdb->get_results(" SELECT `ID` FROM $wp_posts WHERE `post_type` LIKE 'attachment' AND `post_status` LIKE 'inherit'; ", ARRAY_A);
    

    return $query;
}


function image_card($image_id){
        $image_url = wp_get_attachment_image_url($image_id['ID'], 'thumbnail');
    ?>
        <label class="cursor-pointer shadow-lg relative gallery-image border-2">
        <input class="absolute top-2 right-2" type="checkbox" name="id" value="<?php echo $image_id["ID"]; ; ?>" />
            <img class="object-cover object-center max-h-[120px]" src="<?php echo $image_url; ?>" alt="image">
        </label>


    <?php
}


function image_modal(){
    $image_ids = get_all_attachments();
    ?>
        <section class="p-8">
            <button id="open-media-dialog" class="text-xl border p-4 shadow-lg">Add media</button>
            <dialog id="media-dialog" class="p-8">

                <div class="flex justify-end">
                    <button id="close-dialog" class="p-2 px-4 border-2 text-2xl scale-75">X</button>
                </div>

                <div class="flex justify-center flex-row flex-wrap gap-4 py-8">
                    <?php 
                        foreach($image_ids as $id){
                            image_card($id);
                        }
                    ?>
                </div>

                <div class="flex justify-end">
                    <button id="add-media" class="px-4 py-2 bg-green text-gray-700 text-xl border shadow-lg">ADD</button>
                </div>

            </dialog>
        </section>
        <script>
            const openBtn = document.getElementById("open-media-dialog");
            const dialog = document.querySelector('dialog#media-dialog');
            const add = document.getElementById('add-media');
            const imagesToAdd = [];
            const closeDialog = document.getElementById("close-dialog");
            
            openBtn.addEventListener('click', ()=>{
                dialog.showModal();
            });
            
            add.addEventListener('click', ()=>{
                const imgs = document.querySelectorAll('.gallery-image');
                
                imgs.forEach(img=>{
                    const checkbox = img.querySelector('input');
                    const checked = checkbox.checked;
                    if(checked){
                        imagesToAdd.push(checkbox.value);
                    }
                });
                dialog.close();
            });

            closeDialog.addEventListener('click', ()=>{
                dialog.close();
            });

        </script>
    <?php   
}