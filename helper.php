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

function get_gallery_images_objects($id){

    $images = [];
    
    global $wpdb;
    $gallery_table_media = $wpdb->prefix . "gallery_5cript_media";
    $query = $wpdb->get_results(" SELECT * FROM `$gallery_table_media` WHERE `gallery_id` LIKE $id ORDER BY `order` ASC ", ARRAY_A);

    $objects = [];
    foreach($query as $item){
        $url = wp_get_attachment_image_url($item["media_id"], 'thumbnail');
        array_push($objects, ['id' => $item["id"], 'order' => $item["order"], 'url' => $url, 'media_id' => $item['media_id']]);
    }
    return $objects;

}

function image_card_admin($id, $order, $url){
    ?>
        <img 
        draggable="true" 
        data-id="<?php echo $id; ?>" 
        data-order="<?php echo $order; ?>" 
        loading="lazy" 
        class="object-cover object-center aspect-square cursor-move z-0 dragdropelement h-[120px] w-[120px]" 
        src="<?php echo $url; ?>" 
        alt="image" 
        />
    <?php
}

function get_all_attachments(){
    $image_ids = [];
    
    global $wpdb;
    $wp_posts = $wpdb->prefix . "posts";
    $query = $wpdb->get_results(" SELECT `ID` FROM $wp_posts WHERE `post_type` LIKE 'attachment' AND `post_status` LIKE 'inherit'; ", ARRAY_A);
    

    return array_reverse($query);  //newest first
}


function image_card_modal($image_id){
        $image_url = wp_get_attachment_image_url($image_id['ID'], 'thumbnail');
    ?>
        <label class="cursor-pointer shadow-lg relative gallery-image border-2" >
            <input class="absolute top-2 right-2" type="checkbox" name="id" value="<?php echo $image_id["ID"]; ?>" />
            <img loading="lazy" class="object-cover object-center max-h-[120px]" src="<?php echo $image_url; ?>" alt="image">
        </label>


    <?php
}


function image_modal_admin(){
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
                            image_card_modal($id);
                        }
                    ?>
                </div>


                <form id="form-media" method="POST" action="<?php echo admin_url( 'admin-post.php' ); ?>">
                    <input type="hidden" name="action" value="gallery5cript_insert_media" />
                    <input type="hidden" name="gallery_id" value="<?php echo $_GET['id']; ?>" />
                    <input type="submit" value="ADD" id="add-media" class="px-4 py-2 bg-green text-gray-700 text-xl border shadow-lg fixed bottom-12 right-8 cursor-pointer">
                </form>
            </dialog>
        </section>
        <script>
            const openBtn = document.getElementById("open-media-dialog");
            const dialog = document.querySelector('dialog#media-dialog');
            const add = document.getElementById('add-media');
            let imagesToAdd = [];
            const closeDialog = document.getElementById("close-dialog");
            const form = document.getElementById("form-media");

            const createHiddenInput = (value)=>{
                let inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = value;
                return inp;
            } 

            const injectToForm = (form, input)=>{
                form.append(input);
            }

            const removeFromForm = (form, id)=>{
                const inputs = form.querySelectorAll('input');
                inputs.forEach(inp=>{
                    if(inp.value === id){
                        inp.remove();
                    }
                })
            }

            openBtn.addEventListener('click', ()=>{
                dialog.showModal();
                const labels = dialog.querySelectorAll('label input');
                imagesToAdd = [];
                labels.forEach(lab=>{ 
                    lab.addEventListener('click', (e)=>{
                        let checked = e.target.checked;
                        const imageId = e.target.value;
                        if(checked){
                            imagesToAdd.push(imageId);
                            let inp = createHiddenInput(imageId);
                            injectToForm(form, inp);
                        }else{
                            imagesToAdd.pop(imageId);
                            removeFromForm(form, imageId);
                        }   
                    });
                 });
            });
            


            add.addEventListener('click', ()=>{
                dialog.close();
            });

            closeDialog.addEventListener('click', ()=>{
                dialog.close();
            });







            
        </script>
    <?php   
}


function find_max_order_in_gallery($gallery_id){
    global $wpdb;
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php');    
    $table = $wpdb->prefix . `gallery_5cript_media`;
    $query = $wpdb->get_results(" SELECT MAX(`order`) AS 'order' FROM `$table` WHERE `gallery_id` LIKE '$gallery_id';  ", ARRAY_A);
    $order = $query[0]["order"]; 
    if($order !== NULL){
        return intval($order);
    }
    return 0;
}


function update_image_order($data){
    global $wpdb;
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php');   
    $table = $wpdb->prefix . 'gallery_5cript_media';
    foreach($data as $item){
        $id = $item['media_id'];
        $order = $item['order'];
        $query = $wpdb->get_results(" UPDATE $table SET `order`='$order' WHERE `media_id`='$id' ;  ", OBJECT);
    }

    return $query;

}
