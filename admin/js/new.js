const newGalleryTitle = document.getElementById('g5-title');
const newTitleSubmit = document.getElementById('new-title-submit');
if(newGalleryTitle){
    newGalleryTitle.addEventListener('input', (e)=>{
        if( newGalleryTitle.value.length > 0  ){
            newTitleSubmit.disabled = false;
        }else if( newGalleryTitle.value.length == 0 ){
            newTitleSubmit.disabled = true;
        }
    });

}