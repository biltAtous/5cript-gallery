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
            <div class="flex flex-row flex-wrap gap-4 dragdrop-container">
        <?php
            foreach($image_objects as $item){
                $id = $item['id'];
                $order = $item['order'];
                $url = $item['url'];
                image_card_admin($id, $order, $url);
            }
                ?>

                <script>
                    const draggables = document.querySelectorAll('[draggable="true"]');
                    const container = document.querySelector('.dragdrop-container');
                    draggables.forEach(draggable=>{
                        draggable.addEventListener('dragstart',(e)=>{
                            e.target.style.opacity = '70%';
                            if(!e.target.classList.contains('dragging')){
                                e.target.classList.add('dragging');
                            }
                        });
                        draggable.addEventListener('dragend', (e)=>{
                            e.target.style.opacity = '100%';
                            if(e.target.classList.contains('dragging')){
                                e.target.classList.remove('dragging');
                            }
                        });

                    });
                    if(container){
                        container.addEventListener('dragover', (e)=>{
                            e.preventDefault();
                            const x = e.clientX;
                            const y = e.clientY;
                            console.log(x,y)
                            const positionElement = repositionElement(container, x, y);
                            // console.log('positionElement: ', positionElement);
                            const draggable = document.querySelector('.dragging');
                            if(positionElement == null){
                                container.appendChild(draggable);
                            }else{
                                container.insertBefore(draggable, positionElement);
                            }
                            
                        });
                    }

                    const repositionElement = (container, x, y)=>{
                       const draggableElements = [...container.querySelectorAll('[draggable="true"]:not(.dragging)')]
                 
                       return draggableElements.reduce((closest, child)=>{
                        const box = child.getBoundingClientRect();
                        // const offset = y - box.top - (box.height / 2);
                        console.log(box)
                        const offset = x - box.left - (box.width / 2);
                        // if(offset < 0 && offset > closest.offset){
                        if(offset > 0 && offset > closest.offset){

                            return { offset: offset, element: child}
                        }else{
                            return closest;
                        }
                        // console.log(offsetX);
                       },{offset: Number.NEGATIVE_INFINITY}).element

                    }



                </script> 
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
