//modal
const insertMediaBtn = document.getElementById("g5-open-media-dialog");
const dialog = document.querySelector('dialog#g5-media-dialog');
const add = document.getElementById('g5-add-media');
let imagesToAdd = [];
const closeDialog = document.getElementById("g5-close-dialog");
const form = document.getElementById("g5-form-media");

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

if(insertMediaBtn){
    insertMediaBtn.addEventListener('click', ()=>{
        dialog.showModal();
        const labels = dialog.querySelectorAll('.g5 label input');
        imagesToAdd = [];
        labels.forEach(lab=>{ 
            lab.addEventListener('click', (e)=>{
                let checked = e.target.checked;
                const numberOfNewItems = imagesToAdd.length === 0 ? '' : imagesToAdd.length;
                const maxOrder = ()=>{
                    if(imagesToAdd.length === 0){
                        return Number(findMaxOrder(container)) + 1 ;
                    }
                    return Number(findMaxOrder(container)) + 1 + imagesToAdd.length;
                }
                const imageId = e.target.value + ',' + maxOrder();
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
}


if(add){
    add.addEventListener('click', ()=>{
        dialog.close();
    });
}

if(closeDialog){
    closeDialog.addEventListener('click', ()=>{
        dialog.close();
    });
}


//the rest
const draggables = document.querySelectorAll('[draggable="true"]');
const container = document.querySelector('.g5-dragdrop-container');

const saveBtn = document.getElementById('g5-save');
const reloadBtn = document.getElementById('g5-reload-btn');

const trashBtns = document.querySelectorAll('.g5-trash');
const bin = []; //holds trashed items

const copyShortcode = document.getElementById('g5-copy-shortcode');
const shortcodeMessage = document.getElementById('g5-shortcode-message');

let clientX = undefined;
let clientY = undefined;

let correctOnX = 0;  
let correctOnY = 0; 

const captionBtns = document.querySelectorAll('.g5-caption');
const videoBtns = document.querySelectorAll('.g5-video');

const gallerySelect = document.getElementById('g5-type');
const galleryWrapper = document.querySelector('.g5-gallery-wrapper-admin');
const selectedType = document.querySelector('.g5-gallery-wrapper-admin') !== null ? document.querySelector('.g5-gallery-wrapper-admin').getAttribute('data-selected-type') : null ;

const cssArea = document.getElementById('g5-css');
let cssValue = '';


const deleteGalleryBtn = document.getElementById('g5-delete-gallery');
const deleteGalleryCheckbox = document.getElementById('g5-delete-checkbox');


const overlayCheckbox = document.getElementById('g5-caption-toggle');
const galleryTitleInput = document.getElementById('g5-gallery-title');

if (overlayCheckbox) {
    overlayCheckbox.addEventListener('change', () => {
        informSave();
    });
}
if (galleryTitleInput) {
    galleryTitleInput.addEventListener('input', () => {
        informSave();
    });
}

const distanceBetween = (x1, y1, x2, y2)=>{
    //pythagorian
    const gamma = Math.sqrt( ((y2-y1)**2) + ((x2-x1)**2) );
    if( x2 > x1 ){
        return {distance: gamma, placement: 1}; //means it's right
    }
    return {distance: gamma, placement: -1}; //means it's left
}

if(copyShortcode){
    copyShortcode.addEventListener('click', (e)=>{
        const shortCode = e.target.getAttribute('data-shortcode');
        navigator.clipboard.writeText(shortCode);
        if(shortcodeMessage.classList.contains('g5-hidden')){
            shortcodeMessage.classList.remove('g5-hidden');
            if(shortcodeMessage.classList.contains('g5-hide')){
                shortcodeMessage.classList.remove('g5-hide');
            }
        }
        setTimeout(()=>{
            shortcodeMessage.classList.add('g5-hide');
            shortcodeMessage.classList.add('g5-hidden');
        }, 2000);
    
    });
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
    saveBtn.classList.add('inform-user-change');
};

const resetSave = ()=>{
    if(saveBtn.classList.contains('inform-user-change')){
        saveBtn.classList.remove('inform-user-change');
    }
}

const findMaxOrder = (container)=>{
    const lastItem = container.lastElementChild;
    if(lastItem){
        const order = lastItem.getAttribute('data-order');
        return order;
    }
    return 0; //means no items in the gallery yet

}

const reOrder = (container) => {
    const elems = container.querySelectorAll('.g5-drag-drop-element');
    let counter = 1;
    elems.forEach( (elem) => {
        elem.setAttribute('data-order', String(counter));
        counter++;
    });
    informSave();
};

const gatherData = (container) =>{
    const data = [];
    const elems = container.querySelectorAll('.g5-drag-drop-element');
    elems.forEach(elem=>{
        const id = elem.getAttribute('data-id');
        const mediaId = elem.getAttribute('data-media-id');
        const order = elem.getAttribute('data-order');
        const caption = elem.getAttribute('data-caption');
        const video = elem.getAttribute('data-video');
        data.push({id: id, media_id: mediaId, order: order, caption: caption, video: video})
    });
    // console.log(data);
    return data;
}

const getType = ()=>{
    return gallerySelect.value;
}

trashBtns.forEach(trash=>{
    trash.addEventListener('click', (e)=>{
        let grandpapa = e.target.parentElement.parentElement;
        if(grandpapa.getAttribute('data-id')){  //typical js events
            addToBin(grandpapa);
        }else{
            addToBin(grandpapa.parentElement);
        }
        
    });
});

const captionDialog = (caption, grandpapa)=>{
    const dialog = document.createElement('dialog');
    const input = document.createElement('input');
    if(caption.length > 0){
        input.value = caption;
    }else{
        input.placeholder = 'Caption...';
    }
    input.autofocus = true;
    dialog.appendChild(input);

    input.addEventListener('input', (e)=>{
        let newCaption = e.target.value;
        grandpapa.setAttribute('data-caption', newCaption);
        informSave();
    });

    return dialog;
}

captionBtns.forEach(caption=>{
    caption.addEventListener('click', (e)=>{
        let grandpapa = e.target.parentElement.parentElement;
        let caption = '';
        //check if you are the correct element
        // needs to have this class: g5-drag-drop-element
        let tryTimes = 0; //times
        if( grandpapa.tagName === 'svg' || !grandpapa.classList.contains('g5-drag-drop-element')){
            //not the most elegant code but works, let's refactor soon.
            while (tryTimes < 2){
                if(tryTimes == 0){
                    grandpapa = e.target.parentElement.parentElement.parentElement;
                }else{
                    grandpapa = e.target.parentElement.parentElement.parentElement.parentElement;
                }
                if(grandpapa.getAttribute('data-caption')){
                    break;
                }    
                tryTimes +=1;
            }
        }
        if(grandpapa.getAttribute('data-caption')){
            caption = grandpapa.getAttribute('data-caption');            
        }
        const d = captionDialog(caption, grandpapa);
        const body = document.getElementById('wpcontent');
        body.appendChild(d);
        d.showModal();
        d.addEventListener('click', (e)=>{
            if(e.target.nodeName !== 'INPUT'){
                d.close();
            }
        })

    });
})

const videoDialog = (video, grandpapa)=>{
    const dialog = document.createElement('dialog');
    const input = document.createElement('input');
    if(video.length > 0){
        input.value = video;
    }else{
        input.placeholder = 'YouTube Video ID...';
    }
    input.autofocus = true;
    dialog.appendChild(input);

    input.addEventListener('input', (e)=>{
        let newVideo = e.target.value;
        grandpapa.setAttribute('data-video', newVideo);
        informSave();
    });

    return dialog;
}

videoBtns.forEach(video=>{
    video.addEventListener('click', (e)=>{
        let grandpapa = e.target.parentElement.parentElement;
        let video = '';
        if(grandpapa.getAttribute('data-video')){
            video = grandpapa.getAttribute('data-video');            
        }
        const v = videoDialog(video, grandpapa);
        const body = document.getElementById('wpcontent');
        body.appendChild(v);
        v.showModal();
        v.addEventListener('click', (e)=>{
            if(e.target.nodeName !== 'INPUT'){
                v.close();
            }
        })

    });
})

const addToBin = (item)=>{
    informSave();
    const id = item.getAttribute('data-id');
    bin.push(id);
    item.remove();
    reOrder(container);
    // console.log(bin)
    // makeItemDisappear(item);
}


const makeItemDisappear = (item) =>{
    item.classList.add('g5-hide');
};

if(gallerySelect){
    //set correctly the already selected type
    for(let index = 0 ; index < gallerySelect.length ; index++){
        let optionValue = gallerySelect[index].value;
        if(optionValue === selectedType){
            gallerySelect[index].selected = true;
        }
    }
    gallerySelect.addEventListener('change', (e)=>{
        informSave();
    });
}


const sendImageData = () => {

    //jQuery ajax

    const toUpdate = gatherData(container);
    const showCaptionOverlay = document.getElementById('g5-caption-toggle')?.checked ? 1 : 0;
    const galleryTitle = galleryTitleInput ? galleryTitleInput.value : '';

    let passObj = {
        action : 'save_images',
        nonce : edit_js_object.saveImagesNonce,
        update: toUpdate,
        type: getType(),
        cssArea: cssValue,
        galleryId: galleryWrapper.getAttribute('data-gallery-id'),
        delete: bin,
        captionOverlay: showCaptionOverlay,
        galleryTitle: galleryTitle,
    }
    // console.log(passObj)

    var ajax_url = edit_js_object.ajaxurl;
    jQuery.ajax({
        url:ajax_url,
        type:"POST",
        data:  passObj,
        success : function( response ){
            console.log(response)

        },
    })
    // setTimeout(() => {
    //     location.reload();            
    // }, 200);

}



draggables.forEach(draggable=>{
    draggable.addEventListener('dragstart',(e)=>{
        e.target.parentElement.style.opacity = '70%';
        // console.log(e.target.parentElement)
        if(!e.target.parentElement.classList.contains('dragging')){
            e.target.parentElement.classList.add('dragging');
        }
    });
    draggable.addEventListener('dragend', (e)=>{
        e.target.parentElement.style.opacity = '100%';
        if(e.target.parentElement.classList.contains('dragging')){
            e.target.parentElement.classList.remove('dragging');
        }
    });

});


if(container){

    correctOnX = container.getBoundingClientRect().x;
    correctOnY = container.getBoundingClientRect().y;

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
if(saveBtn){
    saveBtn.addEventListener('click', (e)=>{
        sendImageData();
        resetSave();
    });
}

if(reloadBtn){
    reloadBtn.addEventListener('click', ()=>{
        window.location.reload();
    });
}

if(cssArea){
    cssValue = cssArea.value;
    cssArea.addEventListener('input', e => {
        cssValue = e.target.value;
        informSave();
    })

}

if(deleteGalleryBtn){
    deleteGalleryCheckbox.addEventListener('change', (e)=>{
        deleteGalleryBtn.disabled = true;
        if(e.target.checked){
            deleteGalleryBtn.disabled = false;
        }
    });
    
}