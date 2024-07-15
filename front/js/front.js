"use strict";
document.addEventListener('DOMContentLoaded', () => {
    //const dialog = document.getElementById('lightbox-modal');
    const dialog = document.querySelector(".g5-lightbox dialog");
    const pictures = document.querySelectorAll('.g5-lightbox picture');
    const pictureArray = [];
    const closeButton = document.getElementById('g5-close-dialog');
    let isModal = false;
    var globalOrder = 0; //updates upon first click to gallery image
    const modalImage = document.getElementById('g5-modal-image');
    const loadingSrc = modalImage.src;
    let startVector = { x: null, y: null };
    let endVector = { x: null, y: null };
    if (dialog) {
        const openDialog = () => {
            if (dialog.classList.contains('hide')) {
                dialog.classList.remove('hide');
            }
            dialog.showModal();
        };
        const closeDialog = () => {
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
        const populateDialog = (source = null, order = null, alt = null) => {
            const image = modalImage;
            if (source) {
                image.src = source;
            }
            image.alt = 'flower';
            image.width = 250;
        };
        const findByOrder = (globalOrder, pictureArray) => {
            for (let index = 0; index < pictureArray.length; index++) {
                if (pictureArray[index].order === globalOrder) {
                    return pictureArray[index].order;
                }
            }
            return undefined;
        };
        const move = (globalOrder) => {
            if (globalOrder !== null && pictureArray) {
                const order = findByOrder(globalOrder, pictureArray);
                if (order !== undefined) {
                    const foundElement = pictureArray[order];
                    if (foundElement) {
                        populateDialog(foundElement.source);
                    }
                }
            }
        };
        dialog.addEventListener('click', (e) => {
            const doesTouchOutside = (e.target === dialog) ? false : true;
            if (!doesTouchOutside) {
                closeDialog();
            }
            ;
        });
        dialog.addEventListener('close', () => {
            //for good measure
            closeDialog();
        });
        closeButton === null || closeButton === void 0 ? void 0 : closeButton.addEventListener('click', () => {
            closeDialog();
        });
        pictures.forEach((pic) => {
            // console.log(pic.getAttribute('data-gallery-order'))
            //create objects
            const imageItem = {
                order: Number(pic.getAttribute('data-gallery-order')),
                source: pic === null || pic === void 0 ? void 0 : pic.querySelector('img').src,
                alt: pic.getAttribute('data-alt'),
                //alt name essentially aria
            };
            pictureArray.push(imageItem);
            //add eventlistener on click
            pic.addEventListener('click', (e) => {
                //openDialog();
                const source = e.target.src;
                globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));
                populateDialog(source);
                openDialog();
            });
        });
        // console.log(pictureArray);
        document.addEventListener('keydown', (e) => {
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
        //touch events
        const direction = (startVector, endVector) => {
            //Status codes
            // -1 : left
            // 0 : nothing
            // 1: right 
            //focus on x points as we try to detect the horizontal movement
            //set a minimum so it's not super sensitive aka 50 px
            const minimum = 50;
            if (startVector.x !== null && endVector.x !== null) {
                if (endVector.x - startVector.x > minimum) {
                    return 1;
                }
                else if (endVector.x - startVector.x < -minimum) {
                    return -1;
                }
            }
            return 0;
        };
        document.addEventListener('touchstart', (e) => {
            if (isModal) {
                startVector.x = e.changedTouches[0].clientX;
                startVector.y = e.changedTouches[0].clientY;
            }
        });
        document.addEventListener('touchend', (e) => {
            if (isModal) {
                endVector.x = e.changedTouches[0].clientX;
                endVector.y = e.changedTouches[0].clientY;
                const dir = direction(startVector, endVector);
                if (dir == -1) {
                    //left                
                    globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
                    move(globalOrder);
                }
                else if (dir == 1) {
                    //right
                    globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
                    move(globalOrder);
                }
            }
        });
    }
});
