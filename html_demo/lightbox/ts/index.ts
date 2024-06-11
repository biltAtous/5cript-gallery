//const dialog = document.getElementById('lightbox-modal');
const dialog:HTMLDialogElement|null = document.querySelector("dialog");
const pictures:NodeListOf<HTMLPictureElement>|null = document.querySelectorAll('picture');


interface GalleryImage{
    order : number,
    source : string
}

const pictureArray:GalleryImage[] = [];
const closeButton = document.getElementById('close-dialog') as HTMLElement;
let isModal:boolean = false;
var globalOrder:number = 0; //updates upon first click to gallery image
const modalImage = document.getElementById('modal-image') as HTMLImageElement;
const loadingSrc:string|undefined = modalImage.src;


document.getElementById('modal-image')
if(dialog){


    //todo touch events
    
    const openDialog = ():void => {
        if (dialog.classList.contains('hide')) {
            dialog.classList.remove('hide');
        }
        dialog.showModal();
    };
    const closeDialog = ():void => {
        if (isModal) {
            isModal = false;
            dialog.classList.add('hide');
            setTimeout(() => {
                
                populateDialog(loadingSrc);
                
                dialog.close();
            }, 900);
        }
    
    };
    
    dialog.addEventListener('animationend', () => {
        //finish of animation when it OPENS
        isModal = true;
    });
    
    const populateDialog = (source:string|null = null, order:number|null = null):void => {
        const image = modalImage;
        if(source){
            image.src = source;
            
        }
        image.alt = 'flower';
        image.width = 250;
    };
    
    const findByOrder = (globalOrder:number, pictureArray:GalleryImage[]):number|undefined => {
        for (let index = 0; index < pictureArray.length; index++) {
            if (pictureArray[index].order === globalOrder) {
                return pictureArray[index].order;
            }
        }
    
        return undefined;
    };
    
    
    const move = (globalOrder:number):void => {
        if(globalOrder!==null && pictureArray){
            const order:number|undefined = findByOrder(globalOrder, pictureArray);
            if(order!==undefined){
                const foundElement:GalleryImage = pictureArray[order];
                if (foundElement) {
                    populateDialog(foundElement.source);
                }
            }
        }
    }
    
    
    
    dialog.addEventListener('click', (e:any):void => {
        const doesTouchOutside = (e.target === dialog) ? false : true;
        if (!doesTouchOutside) {
            closeDialog();
        };
    });
    
    dialog.addEventListener('close', ():void => {
        //for good measure
        closeDialog();
    });
    
    closeButton?.addEventListener('click', ():void => {
        closeDialog();
    });
    
    
    pictures.forEach( (pic:any):void => {
        //create objects
        const imageItem:GalleryImage = {
            order: Number(pic.getAttribute('data-gallery-order')),
            source: pic?.querySelector('img').src,
            //alt name essentially aria
        }
        pictureArray.push(
            imageItem
        )
        //add eventlistener on click
        pic.addEventListener('click', (e:any):void => {
            //openDialog();
            const source = e.target.src;
            globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));
            populateDialog(source);
            openDialog();
        })
    });
    
    document.addEventListener('keydown', (e):void => {
        if (isModal) {
            const key = e.key;
            if (key == 'ArrowRight') {

                globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
                console.log(globalOrder);
                move(globalOrder);
            }
            else if (key == 'ArrowLeft') {
                globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
                console.log(globalOrder);
                
                move(globalOrder);
            }
            else if (key == "Escape") {
                e.preventDefault();
                closeDialog();
            }
    
        }
    });



}