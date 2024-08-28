document.addEventListener('DOMContentLoaded', ()=>{

    //const dialog = document.getElementById('lightbox-modal');
    const dialog:HTMLDialogElement|null = document.querySelector(".g5-gallery dialog");
    const pictures:NodeListOf<HTMLPictureElement>|null = document.querySelectorAll('.g5-gallery picture');
    

    interface GalleryImage{
        order : number,
        source : string,
        alt: string,
        caption: string,
        video: string
    }
    
    interface Vector{
        x: number|null,
        y: number|null
    }

    const pictureArray:GalleryImage[] = [];
    const closeButton = document.getElementById('g5-close-dialog') as HTMLElement;
    const modal:any = document.getElementById('g5-modal');
    const injectionSpot:any = document.querySelector('.g5-image-injection');
    let isModal:boolean = false;
    var globalOrder:number = 0; //updates upon first click to gallery image
    let startVector:Vector = {x:null, y:null };
    let endVector:Vector = {x:null, y:null };
    const previousImageBtn = document.getElementById('g5-left-arrow');
    const nextImageBtn = document.getElementById('g5-right-arrow');
    const caption = document.querySelector('#g5-caption p');

    if(dialog){  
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
                    const loader = modal.querySelector('.g5-loader');
                    if(loader.classList.contains('g5-hidden')){
                        loader.classList.remove('g5-hidden');        
                    }
                    clearModal();
                    dialog.close();
                }, 900);
            }
        
        };
        
        dialog.addEventListener('animationend', () => {
            //finish of animation when it OPENS
            isModal = true;
        });

        const createImage = ():HTMLImageElement => {
            const image = document.createElement('img');
            image.classList.add('g5-max-h-[90vh]');
            image.classList.add('g5-max-w-[80vw]');
            image.autofocus = true;
            return image;
        };

        const clearModal = ():void=>{
            if(modal.hasChildNodes()){
                const imgs = modal.querySelectorAll('img');
                imgs.forEach((img:any)=>{
                    img.remove();
                })
                const iframe = modal.querySelector('iframe');
                if(iframe){
                    iframe.remove();
                }
            }
        }

        const youtubeEmbed = (url:string):any=>{
            url = 'https://www.youtube.com/embed/' + url;
            const iframe = document.createElement('iframe');
            // iframe.width = '100%';
            // iframe.style.minWidth = " 60vw";
            // iframe.style.aspectRatio = " 16 / 9;";
            iframe.src = url;
            iframe.title = "YouTube video player" ;
            iframe.allow = "accelerometer";
            iframe.setAttribute('autoplay', 'true');
            iframe.setAttribute('gyroscope', 'true');
            iframe.setAttribute('picture-in-picture', 'true');
            iframe.referrerPolicy = "strict-origin-when-cross-origin";
            iframe.setAttribute('allowfullscreen', 'true');

            return iframe;

            // return `<iframe width="560" height="315" src="${url}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
            
        };
        
        const loadImage = async (galleryItem:GalleryImage, modal:HTMLElement):Promise<any>=>{
            return new Promise((resolve, reject)=>{
                clearModal();
                const image = createImage();
                modal.appendChild(image);
                image.src = galleryItem.source;
                image.alt = galleryItem.alt;
                image.onload = ()=>{
                    resolve('loaded');
                }
            });
        };
        
        const loadVideo = (galleryItem:GalleryImage, injectionSpot:HTMLElement):void=>{
            clearModal();
            const video = youtubeEmbed(galleryItem['video']);
            injectionSpot.appendChild(video);
        };  



        const populateDialog = async (galleryItem:GalleryImage):Promise<void> => {
            if(galleryItem['video'].length > 0){
                loadVideo(galleryItem, injectionSpot);
            }else{
                await loadImage(galleryItem, injectionSpot);
            }
            const loader = modal.querySelector('.g5-loader');
            if(!loader.classList.contains('g5-hidden')){
                loader.classList.add('g5-hidden');        
            }
            if(caption){
                caption.innerHTML = galleryItem.caption;
            }
        };
        
        const findByOrder = (globalOrder:number, pictureArray:GalleryImage[]):GalleryImage => {
            for (let index = 0; index < pictureArray.length; index++) {
                if (pictureArray[index].order === globalOrder) {
                    return pictureArray[index];
                }
            }
            return pictureArray[pictureArray.length - 1]; //returns last element, should improve here
        };
        
        const move = (globalOrder:number):void => {
            if(globalOrder!==null && pictureArray){
                const foundElement:GalleryImage = findByOrder(globalOrder, pictureArray);
                populateDialog(foundElement);
            }
        };
        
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
        
        
        pictures.forEach( (pic:any, index:number):void => {
            // console.log(pic.getAttribute('data-gallery-order'))
            //create objects
            const imageItem:GalleryImage = {
                // order: Number(pic.getAttribute('data-gallery-order')),
                order: index, // to iterate over
                source: pic.getAttribute('data-dialog-image'),
                alt: pic.getAttribute('data-alt'),
                caption: pic.getAttribute('data-caption'),
                video: pic.getAttribute('data-video'),
            };

            // globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));

            pic.setAttribute('data-gallery-order', index);
            console.log(pic.getAttribute('data-gallery-order'));

            pictureArray.push( imageItem );
            //add eventlistener on click
            pic.addEventListener('click', (e:any):void => {
                //openDialog();
                globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));
                // const source = e.target.src;
                const galleryElement:GalleryImage = findByOrder(globalOrder, pictureArray);
                openDialog();
                populateDialog(galleryElement);
            });
        });
        // console.log(pictureArray);
        
        document.addEventListener('keydown', (e):void => {
            if (isModal) {
                const key = e.key;
                if (key == 'ArrowRight') {
                    globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
                    move(globalOrder);
                }
                else if (key == 'ArrowLeft') {
                    globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
                    move(globalOrder);
                }
                else if (key == "Escape") {
                    e.preventDefault();
                    closeDialog();
                }
        
            }
        });

        previousImageBtn?.addEventListener('click', (e:any):void=>{
            //left                
            globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
            move(globalOrder);
        });

        nextImageBtn?.addEventListener('click', (e:any):void=>{
            //right
            globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
            move(globalOrder);
        });

        //touch events
        const direction = (startVector:Vector, endVector:Vector):number=>{
            //Status codes
            // -1 : left
            // 0 : nothing
            // 1: right 
            //focus on x points as we try to detect the horizontal movement
            //set a minimum so it's not super sensitive aka 50 px
            const minimum = 50;
            if(startVector.x !== null && endVector.x !== null){
                if(endVector.x - startVector.x > minimum){
                    return 1;
                }else if(endVector.x - startVector.x < -minimum){
                    return -1;
                }
            }
        
            return 0;
        };

        document.addEventListener('touchstart', (e:any):void=>{
            if(isModal){
                startVector.x = e.changedTouches[0].clientX;
                startVector.y = e.changedTouches[0].clientY;
            }
        });
        document.addEventListener('touchend', (e:any):void=>{
            if(isModal){
                endVector.x = e.changedTouches[0].clientX;
                endVector.y = e.changedTouches[0].clientY;
                const dir = direction(startVector, endVector);
                if(dir == -1){
                    //left                
                    globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
                    move(globalOrder);
                }else if(dir == 1){
                    //right
                    globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
                    move(globalOrder);
                }
            }
        });

    
    
    }


});
