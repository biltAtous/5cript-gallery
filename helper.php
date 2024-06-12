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
    

    return array_reverse($query);  //newest first
}


function image_card($image_id){
        $image_url = wp_get_attachment_image_url($image_id['ID'], 'thumbnail');
    ?>
        <label class="cursor-pointer shadow-lg relative gallery-image border-2" >
            <input class="absolute top-2 right-2" type="checkbox" name="id" value="<?php echo $image_id["ID"]; ?>" />
            <img loading="lazy" class="object-cover object-center max-h-[120px]" src="<?php echo $image_url; ?>" alt="image">
        </label>


    <?php
}


function image_modal(){
    $image_ids = get_all_attachments();
    ?>
        <section class="p-8">
            <class class="flex flex-row" style="gap:20px;">
                <div class="max-w-md">
                    <button id="open-media-dialog" class="text-xl border p-4 shadow-lg">Insert Media</button>
                    <p>Already uploaded in<br> media gallery</p>
                </div>
                <div class="flex flex-col">
                    <a class="text-xl border p-4 shadow-lg" href="<?php echo admin_url(); ?>media-new.php" target="_blank">Upload Media</a><br>
                    <p>Not yet in the media gallery</p>
                </div>
            </class>


            <dialog id="media-dialog" class="p-8 relative">

                <div class="flex justify-end">
                    <button id="close-dialog" class="p-2 px-4 border-2 text-2xl scale-75">X</button>
                </div>

                <div class="flex justify-start flex-row flex-wrap gap-4 py-8">
                    <?php 
                        foreach($image_ids as $id){
                            image_card($id);
                        }
                    ?>
                </div>


                <button id="add-media" class="px-4 py-2 bg-green text-gray-700 text-xl border shadow-lg fixed bottom-12 right-8">ADD</button>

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