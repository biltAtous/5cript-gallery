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
    const pictures = document.querySelectorAll('.g5-gallery picture');
    const pictureArray = [];
    const closeButton = document.getElementById('g5-close-dialog');
    const modal = document.getElementById('g5-modal');
    const injectionSpot = document.querySelector('.g5-image-injection');
    let isModal = false;
    var globalOrder = 0;
    let startVector = { x: null, y: null };
    let endVector = { x: null, y: null };
    const previousImageBtn = document.getElementById('g5-left-arrow');
    const nextImageBtn = document.getElementById('g5-right-arrow');
    const caption = document.querySelector('#g5-caption p');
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
                    const loader = modal.querySelector('.g5-loader');
                    if (loader.classList.contains('g5-hidden')) {
                        loader.classList.remove('g5-hidden');
                    }
                    clearModal();
                    dialog.close();
                }, 900);
            }
        };
        dialog.addEventListener('animationend', () => {
            isModal = true;
        });
        const createImage = () => {
            const image = document.createElement('img');
            image.classList.add('g5-max-h-[90vh]');
            image.classList.add('g5-max-w-[80vw]');
            image.autofocus = true;
            return image;
        };
        const clearModal = () => {
            if (modal.hasChildNodes()) {
                const imgs = modal.querySelectorAll('img');
                imgs.forEach((img) => {
                    img.remove();
                });
                const iframe = modal.querySelector('iframe');
                if (iframe) {
                    iframe.remove();
                }
            }
        };
        const youtubeEmbed = (url) => {
            url = 'https://www.youtube.com/embed/' + url;
            const iframe = document.createElement('iframe');
            iframe.src = url;
            iframe.title = "YouTube video player";
            iframe.allow = "accelerometer";
            iframe.setAttribute('autoplay', 'true');
            iframe.setAttribute('gyroscope', 'true');
            iframe.setAttribute('picture-in-picture', 'true');
            iframe.referrerPolicy = "strict-origin-when-cross-origin";
            iframe.setAttribute('allowfullscreen', 'true');
            return iframe;
        };
        const loadImage = (galleryItem, modal) => __awaiter(void 0, void 0, void 0, function* () {
            return new Promise((resolve, reject) => {
                clearModal();
                const image = createImage();
                modal.appendChild(image);
                image.src = galleryItem.source;
                image.alt = galleryItem.alt;
                image.onload = () => {
                    resolve('loaded');
                };
            });
        });
        const loadVideo = (galleryItem, injectionSpot) => {
            clearModal();
            const video = youtubeEmbed(galleryItem['video']);
            injectionSpot.appendChild(video);
        };
        const populateDialog = (galleryItem) => __awaiter(void 0, void 0, void 0, function* () {
            if (galleryItem['video'].length > 0) {
                loadVideo(galleryItem, injectionSpot);
            }
            else {
                yield loadImage(galleryItem, injectionSpot);
            }
            const loader = modal.querySelector('.g5-loader');
            if (!loader.classList.contains('g5-hidden')) {
                loader.classList.add('g5-hidden');
            }
            if (caption) {
                caption.innerHTML = galleryItem.caption;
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
        const move = (globalOrder) => {
            if (globalOrder !== null && pictureArray) {
                const foundElement = findByOrder(globalOrder, pictureArray);
                populateDialog(foundElement);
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
            closeDialog();
        });
        closeButton === null || closeButton === void 0 ? void 0 : closeButton.addEventListener('click', () => {
            closeDialog();
        });
        pictures.forEach((pic, index) => {
            const imageItem = {
                order: index,
                source: pic.getAttribute('data-dialog-image'),
                alt: pic.getAttribute('data-alt'),
                caption: pic.getAttribute('data-caption'),
                video: pic.getAttribute('data-video'),
            };
            pic.setAttribute('data-gallery-order', index);
            console.log(pic.getAttribute('data-gallery-order'));
            pictureArray.push(imageItem);
            pic.addEventListener('click', (e) => {
                globalOrder = Number(e.target.parentNode.getAttribute('data-gallery-order'));
                const galleryElement = findByOrder(globalOrder, pictureArray);
                openDialog();
                populateDialog(galleryElement);
            });
        });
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
        previousImageBtn === null || previousImageBtn === void 0 ? void 0 : previousImageBtn.addEventListener('click', (e) => {
            globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
            move(globalOrder);
        });
        nextImageBtn === null || nextImageBtn === void 0 ? void 0 : nextImageBtn.addEventListener('click', (e) => {
            globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
            move(globalOrder);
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
            if (isModal) {
                endVector.x = e.changedTouches[0].clientX;
                endVector.y = e.changedTouches[0].clientY;
                const dir = direction(startVector, endVector);
                if (dir == -1) {
                    globalOrder = (globalOrder - 1 < 0) ? pictureArray.length - 1 : globalOrder - 1;
                    move(globalOrder);
                }
                else if (dir == 1) {
                    globalOrder = (globalOrder + 1 > pictureArray.length - 1) ? 0 : globalOrder + 1;
                    move(globalOrder);
                }
            }
        });
    }
});
