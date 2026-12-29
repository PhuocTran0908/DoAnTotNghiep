
function getAllImage(galleryType) {
    let length = $('.item-image-block').length;
    let result = [];

    for (let i = 1; i <= length; i++) {
        var obj;
        if (galleryType == 'image'){
            let urlImage = $(`#image-${i}`).val();
            let altImage = $(`#image-alt-${i}`).val();
            let titleImage = $(`#image-title-${i}`).val();
            let linkImage = $(`#image-url-${i}`).val();
            if (urlImage.length == 0) continue;
            obj = {
                'image': urlImage,
                'alt': altImage,
                'title' : titleImage,
                'url' : linkImage
            }
        }else{
            if($(`#video_embeded-${i}`).length > 0)
            {
                let videoEmbeder = $(`#video_embeded-${i}`).val();
                let titleVideo = $(`#video_title-${i}`).val();
                if (videoEmbeder.length == 0) continue;
                obj = {
                    'title' : titleVideo,
                    'video' : videoEmbeder
                }
            }
        }
        result.push(obj);
    }
    return JSON.stringify(result);
}

$('.btn-test').click(function(){
    
})

$('#gallery_content').change(function () {
    let data = $(this).val();
    let array = data.split(',');
    $('.list-image').removeClass('d-none');
    let i = 0;
    if (typeof startImage !== 'undefined') {
        i = startImage;
    }
    array.forEach(item => {
        i = $('.item-image-block').length + 1;
        let temp = $('#temp-image-js').html();
        temp = temp.replace(/_KEY_/g, i);
        temp = temp.replace(/_IMG_/g, item);
        $('.list-image').append(temp);
    })
});

$(document).on('click','.remove-item-list-image',function () {
    let id = $(this).data('id');
    $(this).parent().parent().remove()
   
   $('.item-image-block').each(function(k, item){
       k++;
       $(this).attr('datd-id', k);
       $(this).find('.remove-item-list-image').attr('data-id', k);
       $(this).find('.preview-image').attr('id', 'image-'+k+'-preview');
       $(this).find('.lfm-upload-image').attr('data-input', 'image-'+k).attr('data-preview', 'image-'+k+'-preview');
       $(this).find('input[name="image"]').attr('id', 'image-'+k);
       $(this).find('input[name="image_alt"]').attr('id', 'image-alt-'+k);
       $(this).find('input[name="image_title"]').attr('id', 'image-title-'+k);
       $(this).find('input[name="image_url"]').attr('id', 'image-url-'+k);
   });
})

$('#form').submit(function () {
    let result = getAllImage('image');
    $('#dataRaw').val(result);
    $(this).submit();
    return false;
});