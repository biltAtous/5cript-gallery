document.addEventListener('DOMContentLoaded', ()=>{
    
    interface Gallery{
        id: number,
        length: number,
        inject: string,
        list: GalleryImage[]
    }
    
    interface GalleryImage{
        id: number,
        order : number,
        source : string,
        alt: string,
        caption: string,
        video: string,
        galleryId: number
    }
    
    interface Vector{
        x: number|null,
        y: number|null
    }
    
    const dialog:HTMLDialogElement|null = document.querySelector(".g5-gallery dialog"); //needs to find at least one
    const galleryArray:Gallery[] = [];
    const galleries:any = document.querySelectorAll('.g5-gallery-wrapper');
    const pictureArray:GalleryImage[] = [];
    let isModal:boolean = false;
    var globalOrder:number = 0; //updates upon first click to gallery image
    let startVector:Vector = {x:null, y:null };
    let endVector:Vector = {x:null, y:null };
    let followID:number = 0; //updates upon first click to gallery image
    let currentGallery:number|null = null;


    //first pass an incremental ID[data-id] to the picture elements, across all galleries in the page
    const passIds = ()=>{
        const pictures:NodeListOf<HTMLPictureElement>|null = document.querySelectorAll('.g5-gallery picture');
        pictures.forEach( (pic:any, index:number):void=>{
            pic.setAttribute('data-id', index);
        })
    }

    passIds();

    const applySafariDialogFix = (dialog: HTMLDialogElement): void => {
    const isSafari = /^((?!chrome|android).)*safari/i.test(
            navigator.userAgent
        );

        if (!isSafari) {
            return;
        }

        dialog.classList.add('g5-safari-dialog');
    };
        
    
    if(galleries){
        galleries.forEach((gallery:any) => {
            const pictures:NodeListOf<HTMLPictureElement>|null = gallery.querySelectorAll('.g5-gallery picture');
            const galleryId = Number(gallery.id.split('-')[gallery.id.split.length ]);

                
            if(pictures){
                const tempPics:GalleryImage[] = [];
                pictures.forEach( (pic:any, index:number):void => {
                    // console.log(pic.getAttribute('data-gallery-order'))
                    //create objects
                    const imageItem:GalleryImage = {
                        order: Number(pic.getAttribute('data-gallery-order')),
                        id: Number(pic.getAttribute('data-id')), 
                        source: pic.getAttribute('data-dialog-image'),
                        alt: pic.getAttribute('data-alt') === null ? 'image' : pic.getAttribute('data-alt'),
                        caption: pic.getAttribute('data-caption'),
                        video: pic.getAttribute('data-video'),
                        galleryId: Number(pic.getAttribute('data-gallery-id'))
                    };
                    pictureArray.push( imageItem );
                    tempPics.push( imageItem );
                    //add eventlistener on click
                    pic.addEventListener('click', (e:any):void => {
                        //openDialog();
                        globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));
                        followID = Number(e.target.parentNode.getAttribute('data-id'));

                        // const source = e.target.src;
                        // const galleryElement:GalleryImage = findByOrder(globalOrder, pictureArray);
                        const galleryElement:GalleryImage = findById(followID, pictureArray);
                        openDialog(dialog);
                        populateDialog(galleryElement);
                    });
                });

                galleryArray.push({
                    id: galleryId,
                    length: gallery.querySelectorAll('picture').length,
                    inject: gallery.id + ' dialog',
                    list: tempPics
                })

            }    


            const dialog = gallery.querySelector('#' + gallery.id + ' dialog');

            if(dialog){

                applySafariDialogFix(dialog);

                const closeButton = gallery.querySelector('.g5-close-dialog') as HTMLElement;
                const previousImageBtn = gallery.querySelector('.g5-left-arrow');
                const nextImageBtn = gallery.querySelector('.g5-right-arrow');
                // const caption = gallery.querySelector('.g5-caption p');

                
                dialog.addEventListener('animationend', () => {
                    //finish of animation when it OPENS
                    isModal = true;
                });

                dialog.addEventListener('click', (e:any):void => {
                    const doesTouchOutside = (e.target === dialog) ? false : true;
                    if (!doesTouchOutside) {
                        closeDialog(dialog);
                    };
                });
                
                dialog.addEventListener('close', ():void => {
                    //for good measure
                    closeDialog(dialog);
                });
                
                closeButton?.addEventListener('click', ():void => {
                    closeDialog(dialog);
                });
            
                previousImageBtn?.addEventListener('click', (e:any):void=>{
                    //left                
                    move(globalOrder, galleryId, -1 );
                });
        
                nextImageBtn?.addEventListener('click', (e:any):void=>{
                    //right
                    move(globalOrder, galleryId, 1);
                });
            
            
            }

        });
    }

    const openDialog = (dialog:any):void => {
        if (dialog.classList.contains('hide')) {
            dialog.classList.remove('hide');
        }
        dialog.showModal();
    };
    const closeDialog = (dialog:any):void => {
        if (isModal) {
            isModal = false;
            dialog.classList.add('hide');
            setTimeout(() => {
                const modal = dialog.querySelector('.g5-modal');
                const loader = modal.querySelector('.g5-loader');
                if(loader.classList.contains('g5-hidden')){
                    loader.classList.remove('g5-hidden');        
                }
                clearModal(modal);
                dialog.close();
            }, 900);
        }
    
    };

    const makeGalleryId = (galleryId:number):string => {
        return '#g5-gallery-' + String(galleryId);
    };

    const getModal = (galleryId:number):any => {
        return document.querySelector(makeGalleryId(galleryId) + ' .g5-modal');
    };

    const createImage = ():HTMLImageElement => {
        const image = document.createElement('img');
        image.classList.add('g5-max-h-[90vh]');
        image.classList.add('g5-max-w-[80vw]');
        image.classList.add('g5-w-auto');
        image.classList.add('g5-object-contain');
        image.autofocus = true;
        return image;
    };

    const clearModal = (modal:any):void => {
        if(modal.hasChildNodes()){
            const imgs = modal.querySelectorAll('img');
            imgs.forEach((img:any)=>{
                img.remove();
            })
            const iframe = modal.querySelector('iframe');
            if(iframe){
                iframe.remove();
            }

            const loader = modal.querySelector('.g5-loader');
            if(loader.classList.contains('g5-hidden')){
                loader.classList.remove('g5-hidden');        
            }

        }
    }

    const youtubeEmbed = (url:string):any => {
        url = 'https://www.youtube-nocookie.com/embed/' + url;
        const iframe = document.createElement('iframe');
        // iframe.width = '100%';
        // iframe.style.minWidth = " 60vw";
        // iframe.style.aspectRatio = " 16 / 9;";
        iframe.src = url;
        iframe.title = "YouTube video player" ;
        // iframe.allow = "accelerometer";
        // iframe.setAttribute('autoplay', 'true');
        iframe.setAttribute('gyroscope', 'true');
        iframe.setAttribute('picture-in-picture', 'true');
        iframe.referrerPolicy = "strict-origin-when-cross-origin";
        iframe.setAttribute('allowfullscreen', 'true');

        return iframe;

        // return `<iframe width="560" height="315" src="${url}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
        
    };

    const loadImage = async (galleryItem:GalleryImage):Promise<any> => {
        return new Promise((resolve, reject)=>{
            const modal = getModal(galleryItem.galleryId);
            clearModal(modal);
            const injectTo = modal.querySelector('.g5-image-injection');
            const image = createImage();
            injectTo.appendChild(image);
            image.src = galleryItem.source;
            image.alt = galleryItem.alt;
            image.onload = ()=>{
                const modal = getModal(galleryItem.galleryId);
                const loader = modal.querySelector('.g5-loader');
                if(!loader.classList.contains('g5-hidden')){
                    loader.classList.add('g5-hidden');        
                }
                resolve(()=>{
                });
            }
        });
    };

    const loadVideo = (galleryItem:GalleryImage):void => {
        const modal = getModal(galleryItem.galleryId);
        const loader = modal.querySelector('.g5-loader');
        clearModal(modal);
        if(!loader.classList.contains('g5-hidden')){
            loader.classList.add('g5-hidden');        
        }
        const injectTo = modal.querySelector('.g5-image-injection');
        const video = youtubeEmbed(galleryItem.video);
        injectTo.appendChild(video);
    };  

    const populateDialog = async (galleryItem:GalleryImage):Promise<void> => {
        currentGallery = galleryItem.galleryId
        globalOrder = galleryItem.order
        if(galleryItem.video.length > 0){
            loadVideo(galleryItem);
        }else{
            await loadImage(galleryItem);
        }
        // const modal = getModal(galleryItem.galleryId);
        // const loader = modal.querySelector('.g5-loader');
        // if(!loader.classList.contains('g5-hidden')){
        //     loader.classList.add('g5-hidden');        
        // }
        const galleryId = makeGalleryId(galleryItem.galleryId);
        const captionElem = document.querySelector(galleryId + ' .g5-caption p');
        if(galleryItem.caption){
            captionElem!.innerHTML = galleryItem.caption;
        }else{
            captionElem!.innerHTML = '';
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

    const findById = (followID:number, pictureArray:GalleryImage[]):GalleryImage => {
        for (let index = 0; index < pictureArray.length; index++) {
            if (pictureArray[index].id === followID) {
                return pictureArray[index];
            }
        }
        return pictureArray[pictureArray.length - 1]; //returns last element, should improve here
    };

    
    const move = (globalOrder:number, galleryId:number, direction:number):void => {
        const lookingIn:Gallery|undefined = galleryArray.find(gallery=> gallery.id == galleryId);
        const modal = getModal(galleryId);
        clearModal(modal);
        if(lookingIn){
            const lookingInList = lookingIn.list;
            if(direction === -1){
                //left
                globalOrder = (globalOrder - 1 < 0) ? lookingInList.length - 1 : globalOrder - 1;
            }else if(direction === 1){
                //right
                globalOrder = (globalOrder + 1 > lookingInList.length - 1) ? 0 : globalOrder + 1;
            }
            const foundElement:GalleryImage = findByOrder(globalOrder, lookingInList);
            populateDialog(foundElement);
        }
    };

    document.addEventListener('keydown', (e):void => {
        if (isModal && currentGallery) {
            const key = e.key;
            if (key == 'ArrowRight') {
                move(globalOrder, currentGallery, 1);
            }
            else if (key == 'ArrowLeft') {
                move(globalOrder, currentGallery, -1);
            }
            else if (key == "Escape") {
                e.preventDefault();
                closeDialog(dialog);
            }
    
        }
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
        if(isModal && currentGallery){
            endVector.x = e.changedTouches[0].clientX;
            endVector.y = e.changedTouches[0].clientY;
            const dir = direction(startVector, endVector);
            if(dir == -1){
                //left                
                move(globalOrder, currentGallery, 1); // works the opposite maybe cause of direction function
            }else if(dir == 1){
                //right
                move(globalOrder, currentGallery, -1);
            }
        }
    });

});
