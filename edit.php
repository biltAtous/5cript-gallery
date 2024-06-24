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

            <div class="py-8">
                <button id="save" class="border py-2 px-4 bg-gray-400">Save</button>
            </div>

            <div class="flex flex-row flex-wrap gap-4 dragdrop-container">
        <?php
            foreach($image_objects as $item){
                $id = $item['media_id'];
                $order = $item['order'];
                $url = $item['url'];
                image_card_admin($id, $order, $url);
            }
                ?>

                <script>
                    const draggables = document.querySelectorAll('[draggable="true"]');
                    const container = document.querySelector('.dragdrop-container');

                    const saveBtn = document.getElementById('save');

                    var clientX = undefined;
                    var clientY = undefined;

                    const correctOnX = container.getBoundingClientRect().x;
                    const correctOnY = container.getBoundingClientRect().y;

                    const distanceBetween = (x1, y1, x2, y2)=>{
                        //pythagorian
                        const gamma = Math.sqrt( ((y2-y1)**2) + ((x2-x1)**2) );
                        if(x2>x1){
                            return {distance: gamma, placement: 1}; //means it's right
                        }
                        return {distance: gamma, placement: -1}; //means it's left
                    }
                    

                    const overElement = (container, x, y) =>{
                        const draggableElements = [...container.querySelectorAll('[draggable="true"]:not(.dragging)')]

                        let counter = 1;
                        let closestDistance = Number.POSITIVE_INFINITY;
                        let closestElement = 0;
                        let distance = 0;
                        let placement = -1; // let us know if they come after or before
                        draggableElements.forEach((elem)=>{
                            const x = (elem.getBoundingClientRect().x - correctOnX) + elem.getBoundingClientRect().width / 2 ;
                            const y = (elem.getBoundingClientRect().y - correctOnY) + elem.getBoundingClientRect().height / 2 ;
                            let distanceObject = distanceBetween(x, y, clientX, clientY);
                            distance = distanceObject.distance;
                            if( distance < closestDistance ){
                                closestDistance = distance;
                                closestElement = elem;
                                placement = distanceObject.placement;
                                if(placement === 1 && counter === draggableElements.length){
                                    //it means it's the very last item
                                    placement == null;
                                }
                            }
                            //console.log(counter, ': ', distanceBetween(x, y, clientX, clientY));
                            counter++;
                        });
                        //console.log(closestElement);
                        return { elem: closestElement, placement: placement };

                    }

                    const informSave = ()=>{
                        saveBtn.classList.add('bg-red-400');
                    };

                    const resetSave = ()=>{
                        if(saveBtn.classList.contains('bg-red-400')){
                            saveBtn.classList.remove('bg-red-400');
                        }
                    }

                    const reOrder = (container) => {
                        const elems = container.querySelectorAll('img');
                        let counter = 1;
                        elems.forEach( (elem) => {
                            elem.setAttribute('data-order', String(counter));
                            counter++;
                        });
                        informSave();
                    };

                    const gatherData = (container) =>{
                        const data = [];
                        const elems = container.querySelectorAll('img');
                        elems.forEach(elem=>{
                            const id = elem.getAttribute('data-id');
                            const order = elem.getAttribute('data-order');
                            data.push({media_id: id, order: order})
                        });
                        return data;
                    }

                    const sendImageData = () => {

                        //jQuery ajax

                        const data = gatherData(container);

                        let passObj = {
                            action : 'save_images',
                            nonce : '<?php echo wp_create_nonce('save_images_nonce') ?>',
                            data: data
                        }
                        //console.log(passObj)

                        var ajax_url = '<?php echo admin_url('admin-ajax.php'); ?>';
                        jQuery.ajax({
                            url:ajax_url,
                            type:"POST",
                            data:  passObj,
                            success : function( response ){
                                console.log(response)

                            },
                        })
                        setTimeout(() => {
                            //location.reload();            
                        }, 200);

                    }

                    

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
                            clientX = e.clientX - correctOnX;
                            clientY = e.clientY - correctOnY;
                            //console.log('Mouse posisitions: ',clientX, clientY);
                            const distanceObject = overElement(container, clientX, clientY);
                            const placement = distanceObject.placement;
                            const draggable = document.querySelector('.dragging');
                            const element = distanceObject.elem;
                            if( placement === null ){
                                container.appendChild(draggable);
                                reOrder(container);
                            }else{
                                if( placement < 0 ){
                                    container.insertBefore(draggable, element);
                                }else{
                                    container.insertBefore(draggable, element.nextElementSibling);

                                }
                                reOrder(container);
                            
                            }
                            
                        });
                    }

                    saveBtn.addEventListener('click', (e)=>{
                        sendImageData();
                        resetSave();
                    });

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
