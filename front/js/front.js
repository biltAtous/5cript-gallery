"use strict";
var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    function adopt(value) { return value instanceof P ? value : new P(function (resolve) { resolve(value); }); }
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : adopt(result.value).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};
document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.querySelector(".g5-gallery dialog");
    const galleryArray = [];
    const galleries = document.querySelectorAll('.g5-gallery-wrapper');
    const pictureArray = [];
    let isModal = false;
    var globalOrder = 0;
    let startVector = { x: null, y: null };
    let endVector = { x: null, y: null };
    let followID = 0;
    let currentGallery = null;
    const passIds = () => {
        const pictures = document.querySelectorAll('.g5-gallery picture');
        pictures.forEach((pic, index) => {
            pic.setAttribute('data-id', index);
        });
    };
    passIds();
    const applySafariDialogFix = (dialog) => {
        const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        if (!isSafari) {
            return;
        }
        dialog.classList.add('g5-safari-dialog');
    };
    if (galleries) {
        galleries.forEach((gallery) => {
            const pictures = gallery.querySelectorAll('.g5-gallery picture');
            const galleryId = Number(gallery.id.split('-')[gallery.id.split.length]);
            if (pictures) {
                const tempPics = [];
                pictures.forEach((pic, index) => {
                    const imageItem = {
                        order: Number(pic.getAttribute('data-gallery-order')),
                        id: Number(pic.getAttribute('data-id')),
                        source: pic.getAttribute('data-dialog-image'),
                        alt: pic.getAttribute('data-alt') === null ? 'image' : pic.getAttribute('data-alt'),
                        caption: pic.getAttribute('data-caption'),
                        video: pic.getAttribute('data-video'),
                        galleryId: Number(pic.getAttribute('data-gallery-id'))
                    };
                    pictureArray.push(imageItem);
                    tempPics.push(imageItem);
                    pic.addEventListener('click', (e) => {
                        globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));
                        followID = Number(e.target.parentNode.getAttribute('data-id'));
                        const galleryElement = findById(followID, pictureArray);
                        openDialog(dialog);
                        populateDialog(galleryElement);
                    });
                });
                galleryArray.push({
                    id: galleryId,
                    length: gallery.querySelectorAll('picture').length,
                    inject: gallery.id + ' dialog',
                    list: tempPics
                });
            }
            const dialog = gallery.querySelector('#' + gallery.id + ' dialog');
            if (dialog) {
                applySafariDialogFix(dialog);
                const closeButton = gallery.querySelector('.g5-close-dialog');
                const previousImageBtn = gallery.querySelector('.g5-left-arrow');
                const nextImageBtn = gallery.querySelector('.g5-right-arrow');
                dialog.addEventListener('animationend', () => {
                    isModal = true;
                });
                dialog.addEventListener('click', (e) => {
                    const doesTouchOutside = (e.target === dialog) ? false : true;
                    if (!doesTouchOutside) {
                        closeDialog(dialog);
                    }
                    ;
                });
                dialog.addEventListener('close', () => {
                    closeDialog(dialog);
                });
                closeButton === null || closeButton === void 0 ? void 0 : closeButton.addEventListener('click', () => {
                    closeDialog(dialog);
                });
                previousImageBtn === null || previousImageBtn === void 0 ? void 0 : previousImageBtn.addEventListener('click', (e) => {
                    move(globalOrder, galleryId, -1);
                });
                nextImageBtn === null || nextImageBtn === void 0 ? void 0 : nextImageBtn.addEventListener('click', (e) => {
                    move(globalOrder, galleryId, 1);
                });
            }
        });
    }
    const openDialog = (dialog) => {
        if (dialog.classList.contains('hide')) {
            dialog.classList.remove('hide');
        }
        dialog.showModal();
    };
    const closeDialog = (dialog) => {
        if (isModal) {
            isModal = false;
            dialog.classList.add('hide');
            setTimeout(() => {
                const modal = dialog.querySelector('.g5-modal');
                const loader = modal.querySelector('.g5-loader');
                if (loader.classList.contains('g5-hidden')) {
                    loader.classList.remove('g5-hidden');
                }
                clearModal(modal);
                dialog.close();
            }, 900);
        }
    };
    const makeGalleryId = (galleryId) => {
        return '#g5-gallery-' + String(galleryId);
    };
    const getModal = (galleryId) => {
        return document.querySelector(makeGalleryId(galleryId) + ' .g5-modal');
    };
    const createImage = () => {
        const image = document.createElement('img');
        image.classList.add('g5-max-h-[90vh]');
        image.classList.add('g5-max-w-[80vw]');
        image.classList.add('g5-w-auto');
        image.classList.add('g5-object-contain');
        image.autofocus = true;
        return image;
    };
    const clearModal = (modal) => {
        if (modal.hasChildNodes()) {
            const imgs = modal.querySelectorAll('img');
            imgs.forEach((img) => {
                img.remove();
            });
            const iframe = modal.querySelector('iframe');
            if (iframe) {
                iframe.remove();
            }
            const loader = modal.querySelector('.g5-loader');
            if (loader.classList.contains('g5-hidden')) {
                loader.classList.remove('g5-hidden');
            }
        }
    };
    const youtubeEmbed = (url) => {
        url = 'https://www.youtube-nocookie.com/embed/' + url;
        const iframe = document.createElement('iframe');
        iframe.src = url;
        iframe.title = "YouTube video player";
        iframe.setAttribute('gyroscope', 'true');
        iframe.setAttribute('picture-in-picture', 'true');
        iframe.referrerPolicy = "strict-origin-when-cross-origin";
        iframe.setAttribute('allowfullscreen', 'true');
        return iframe;
    };
    const loadImage = (galleryItem) => __awaiter(void 0, void 0, void 0, function* () {
        return new Promise((resolve, reject) => {
            const modal = getModal(galleryItem.galleryId);
            clearModal(modal);
            const injectTo = modal.querySelector('.g5-image-injection');
            const image = createImage();
            injectTo.appendChild(image);
            image.src = galleryItem.source;
            image.alt = galleryItem.alt;
            image.onload = () => {
                const modal = getModal(galleryItem.galleryId);
                const loader = modal.querySelector('.g5-loader');
                if (!loader.classList.contains('g5-hidden')) {
                    loader.classList.add('g5-hidden');
                }
                resolve(() => {
                });
            };
        });
    });
    const loadVideo = (galleryItem) => {
        const modal = getModal(galleryItem.galleryId);
        const loader = modal.querySelector('.g5-loader');
        clearModal(modal);
        if (!loader.classList.contains('g5-hidden')) {
            loader.classList.add('g5-hidden');
        }
        const injectTo = modal.querySelector('.g5-image-injection');
        const video = youtubeEmbed(galleryItem.video);
        injectTo.appendChild(video);
    };
    const populateDialog = (galleryItem) => __awaiter(void 0, void 0, void 0, function* () {
        currentGallery = galleryItem.galleryId;
        globalOrder = galleryItem.order;
        if (galleryItem.video.length > 0) {
            loadVideo(galleryItem);
        }
        else {
            yield loadImage(galleryItem);
        }
        const galleryId = makeGalleryId(galleryItem.galleryId);
        const captionElem = document.querySelector(galleryId + ' .g5-caption p');
        if (galleryItem.caption) {
            captionElem.innerHTML = galleryItem.caption;
        }
        else {
            captionElem.innerHTML = '';
        }
    });
    const findByOrder = (globalOrder, pictureArray) => {
        for (let index = 0; index < pictureArray.length; index++) {
            if (pictureArray[index].order === globalOrder) {
                return pictureArray[index];
            }
        }
        return pictureArray[pictureArray.length - 1];
    };
    const findById = (followID, pictureArray) => {
        for (let index = 0; index < pictureArray.length; index++) {
            if (pictureArray[index].id === followID) {
                return pictureArray[index];
            }
        }
        return pictureArray[pictureArray.length - 1];
    };
    const move = (globalOrder, galleryId, direction) => {
        const lookingIn = galleryArray.find(gallery => gallery.id == galleryId);
        const modal = getModal(galleryId);
        clearModal(modal);
        if (lookingIn) {
            const lookingInList = lookingIn.list;
            if (direction === -1) {
                globalOrder = (globalOrder - 1 < 0) ? lookingInList.length - 1 : globalOrder - 1;
            }
            else if (direction === 1) {
                globalOrder = (globalOrder + 1 > lookingInList.length - 1) ? 0 : globalOrder + 1;
            }
            const foundElement = findByOrder(globalOrder, lookingInList);
            populateDialog(foundElement);
        }
    };
    document.addEventListener('keydown', (e) => {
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
    const direction = (startVector, endVector) => {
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
        if (isModal && currentGallery) {
            endVector.x = e.changedTouches[0].clientX;
            endVector.y = e.changedTouches[0].clientY;
            const dir = direction(startVector, endVector);
            if (dir == -1) {
                move(globalOrder, currentGallery, 1);
            }
            else if (dir == 1) {
                move(globalOrder, currentGallery, -1);
            }
        }
    });
});
