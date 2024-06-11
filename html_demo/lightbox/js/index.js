"use strict";
//const dialog = document.getElementById('lightbox-modal');
const dialog = document.querySelector("dialog");
const pictures = document.querySelectorAll('picture');
const pictureArray = [];
const closeButton = document.getElementById('close-dialog');
let isModal = false;
var globalOrder = 0; //updates upon first click to gallery image
const modalImage = document.getElementById('modal-image');
const loadingSrc = modalImage.src;
document.getElementById('modal-image');
if (dialog) {
    //todo touch events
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
    const populateDialog = (source = null, order = null) => {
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
        //create objects
        const imageItem = {
            order: Number(pic.getAttribute('data-gallery-order')),
            source: pic === null || pic === void 0 ? void 0 : pic.querySelector('img').src,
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
    document.addEventListener('keydown', (e) => {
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
