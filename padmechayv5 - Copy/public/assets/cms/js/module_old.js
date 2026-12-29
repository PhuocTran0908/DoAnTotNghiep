if ($('#content_intro_ck').length > 0){
    CKEDITOR.instances.content_intro_ck.on('change', function() {
        let data = CKEDITOR.instances.content_intro_ck.getData();
        $('#content_intro').val(data)
    });
}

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
$(".button-submit").click(function () {
    let isSaveOut = "default";
    isSaveOut = $(this).data('event');
    $('#eventInput').val(isSaveOut);
    // Add loading icon
    $(this).addClass('kt-spinner');
});

$('body').on('click', ".btn-test", function () {
    // getFeature();
    // Add loading icon
    /*let startItem = $('.card').length;
    let result = [];
    let mediaData, imagecorner;
    let data = [];
    mediaData = getAllImage('image');
    imagecorner = getAllImageCorner();

    for (let i = 1;i <= startItem;i++){
        let dataRaw = $(`#form-item-${i}`).serializeArray();
        if (dataRaw.length > 0){
            
            if($('#item_slide_desc_'+i).length > 0)
            {
                let item_slide_desc = CKEDITOR.instances['item_slide_desc_'+i].getData();
            }
            
            let item = {};
            dataRaw.forEach(value => {
                let name = value.name;
                item[name] = value.value;
                if($('#item_slide_desc_'+i).length > 0 && name == 'item_slide_desc')
                {
                    item['item_slide_desc'] = item_slide_desc;
                }
                else{
                    item[name] = value.value;
                }
            });
            data.push(item)
        }
    }*/
    
})
$('#product').select2({
    placeHolder : 'Chọn'
})
$('#gallery').select2({
    placeHolder : 'Chọn'
})
$('#form-module').submit(function () {
    let startItem = $('.card').length;
    let result = [];
    var module_name = $('input[name="module_name"]').val();
    if(module_name == '')
    {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }
    // Add loading icon
    $(this).addClass('kt-spinner');
    
    if (layout == 'slides' || layout == 'domain'){
        if (isType){
            let data = $('.dd').nestable('serialize');
            if (data.length > 0){
                data.forEach(item => {
                    let id = item.id;
                    let form  = $(`#form-block-item-${id}`).serializeArray();
                    let listBadget = [];
                    form.forEach(_item => {
                        let checkBox = _item.value;
                        listBadget.push(checkBox);
                    })
                    item.badge = listBadget.toString()
                });
                result.push(data)
            }else{
                if (type == 'category'){
                    for (let i = 1;i <= startItem;i++){
                        let dataRaw = $(`#form-item-${i}`).serializeArray();
                        if (dataRaw.length > 0){
                            let item = {};
                            dataRaw.forEach(value => {
                                let name = value.name;
                                item[name] = value.value;
                            });
                            result.push(item)
                        }
                    }
                }
            }

        }else{
            let mediaData, imagecorner;
            let data = [];
            mediaData = getAllImage('image');
            imagecorner = getAllImageCorner();

            for (let i = 1;i <= startItem;i++){
                let dataRaw = $(`#form-item-${i}`).serializeArray();
                
                if (dataRaw.length > 0){
                    let item = {};
                    let item_slide_desc = '';
                    
                    if($('#item_slide_desc_'+i).length > 0)
                    {
                        item_slide_desc = CKEDITOR.instances['item_slide_desc_'+i].getData();
                    }
                    
                    dataRaw.forEach(value => {
                        let name = value.name;
                        item[name] = value.value;
                        if($('#item_slide_desc_'+i).length > 0 && name == 'item_slide_desc')
                        {
                            item['item_slide_desc'] = item_slide_desc;
                        }
                        else{
                            item[name] = value.value;
                        }
                    });
                    data.push(item)
                }
            }
            
            let dataForm = {
                'content_data' : data,
                'media_data' : mediaData,
                'imagecorner' : imagecorner
            };
            result = dataForm;
        }
    }
    else
    {
        if(layout === "intro" || layout === "intro_editor"){
            
            let mediaData = {};
            let mediaType = null;
            let contentType = null;
            let contentData = null;
            
            mediaType = $('input[name ="media_type"]:checked').val();
            contentType = $('input[name ="content_type"]:checked').val();
            if (mediaType == 'image'){
                mediaData = {
                    image: getAllImage('image'),
                    video_url: $('input[name ="video_img"]').val(),
                }
            }else if (mediaType == 'video'){
                mediaData = {
                    video: $('#video_embeded').val(),
                    video_title: $('input[name="video_title"]').val(),
                    video_avatar: $('#video_avatar').val()
                }
            }
            
            if(layout == "intro_editor"){
                contentType = 'editor';
                contentData = $('#content_intro').val();
            }else{
                contentType = 'template';
                contentData = getAllContent();
            }

            let arr_per = [];
            let arr_text = [];

            
            
            let dataForm = {
                'content_position' : $('#content_position').val(),
                'content_data' : CKEDITOR.instances.content.getData(),
                'content_type' : contentType,
                'media_type' : mediaType,
                'media_data' : mediaData
            };
            result = dataForm;
            
            /*console.log(result);
            return false;*/
        }
        else
        {
            if(layout == 'cta_form'){
                let mediaData = getAllImage('image')
                result = {
                    'show_name': $('input[name="show_name"]').is(":checked"),
                    'show_phone': $('input[name="show_phone"]').is(":checked"),
                    'show_guests': $('input[name="show_guests"]').is(":checked"),
                    'show_date': $('input[name="show_date"]').is(":checked"),
                    'show_time': $('input[name="show_time"]').is(":checked"),
                    'is_required_name': $('input[name="is_required_name"]').is(":checked"),
                    'is_required_phone': $('input[name="is_required_phone"]').is(":checked"),
                    'is_required_guests': $('input[name="is_required_guests"]').is(":checked"),
                    'is_required_date': $('input[name="is_required_date"]').is(":checked"),
                    'is_required_time': $('input[name="is_required_time"]').is(":checked"),
                    'media_data': mediaData
                }
            }else if (layout == 'cta'){
                let mediaData;
                mediaType = $('input[name ="media_type"]:checked').val();
                if (mediaType == 'image'){
                    mediaData = getAllImage('image')
                }else if (mediaType == 'gallery'){
                    mediaData = $('#gallery').val();
                }else if (mediaType == 'product'){
                    mediaData = $('#product').val();
                }
                let dataCta = {
                    'cta_title' : $('#cta_title').val(),
                    'cta_description' : CKEDITOR.instances['cta_description'].getData(),
                    'cta_price' : $('#cta_price').val(),
                    'cta_price_sale' : $('#cta_price_sale').val(),
                    'cta_product_rest' : $('#cta_product_rest').val(),
                    'cta_price_sold' : $('#cta_price_sold').val(),
                    'cta_day' : $('#cta_day').val(),
                    'cta_hour' : $('#cta_hour').val(),
                    'cta_minute' : $('#cta_minute').val(),
                    'cta_second' : $('#cta_second').val(),
                    'cta_note' : CKEDITOR.instances['cta_note'].getData(),
                    'cta_media' : mediaData,
                    'cta_media_type' : mediaType,
                    'cta_rate' : $('#cta_rate').val(),
                    'cta_name_product' : $('#cta_name_product').val(),
                    'import_from_product' : $("#import_from_product option:selected" ).val()
                }
                result = dataCta
            }else if (layout == 'price'){
                result = getPrice();
            }else if (layout == 'commit'){
                let content = CKEDITOR.instances['content'].getData();
                let image = $('#image').val();
                let image_alt = $('#image_alt').val();
                let image_title = $('#image_title').val();
                let date = $('#date').val();
                let name = $('#name').val();
                
                let dataForm = {
                    'name' : name,
                    'date' : date,
                    'content' : content,
                    'image' : image,
                    'image_alt' : image_alt,
                    'image_title' : image_title
                };
                result = dataForm;
            }
            else if(layout === "mission"){
                let mediaData;
                let data = [];
                mediaData = getAllImage('image');
    
                for (let i = 1;i <= startItem;i++){
                    let dataRaw = $(`#form-item-${i}`).serializeArray();
                    if (dataRaw.length > 0){
                        let item = {};
                        dataRaw.forEach(value => {
                            let name = value.name;
                            item[name] = value.value;
                        });
                        data.push(item)
                    }
                }
                
                let dataForm = {
                    'content_data' : data,
                    'media_data' : mediaData
                };
                result = dataForm;
            }
        }
    }
    // return false;
    if($('input[name="item_slide_sort"]').length > 0)
    {
        result.content_data = sortArr(result.content_data);
    }
    
    $('#dataRaw').val(JSON.stringify(result));
    $(this).submit();
});

function getAllContent() {
    let length = $('.item-content-template').length;
    let result = [];
    for (let i = 1; i <= length; i++) {
        var obj;
        let title = $(`#item-template-title-${i}`).val();
        let icon = $(`#item-template-icon-${i}`).val();
        let icon_height = $(`#item-template-icon_height-${i}`).val();
        let icon_width = $(`#item-template-icon_width-${i}`).val();
        let icon_color = $(`#item-template-icon_color-${i}`).val();
        let desc = $(`#item-template-desc-${i}`).val();
        obj = {
            title : title,
            icon : icon,
            icon_height : icon_height,
            icon_width : icon_width,
            icon_color : icon_color,
            desc : desc
        }
        result.push(obj);
    }
    return JSON.stringify(result);
}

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

function getAllImageCorner() {
    let length = $('.item-image-concern').length;
    
    if(length > 0)
    {
        let result = [];
        for (let i = 1; i <= length; i++) {
            var obj;
            let urlImage = $(`#image-corner-${i}`).val();
            let altImage = $(`#image-alt-corner-${i}`).val();
            let titleImage = $(`#image-title-corner-${i}`).val();
            obj = {
                'image': urlImage,
                'alt': altImage,
                'title' : titleImage
            }
            result[i-1] = obj;
        }
        return JSON.stringify(result);
    }
}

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
        let html = `
        <div class="col-md-4 item-image-block" datd-id="${i}">
            <div class="border p-2">
            <div class="close remove-item-list-image" data-id="${i}">
                                                            <i class="fas fa-times"></i>
                                                        </div>
                <div class="form-group">
                    <div id="image-${i}-preview" class="text-center preview-image">
                    <img src="${item}" alt=""></div>

                    <div class="input-group">
                           <span class="input-group-btn">
                              <a data-input="image-${i}" data-preview="image-${i}-preview"
                                 class="btn lfm-upload-image btn-primary">
                                    <i class="flaticon-upload"></i>
                              </a>
                           </span>
                        <input id="image-${i}" class="form-control" type="text" name="image"
                               placeholder="Ảnh" value="${item}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alt</label>
                    <input type="text" id="image-alt-${i}" name="image_alt" class="form-control" placeholder="Alt ảnh">
                </div>
                 <div class="form-group">
                    <label>Title</label>
                    <input
                     type="text" id="image-title-${i}" name="image_title" class="form-control" placeholder="Title ảnh">
                </div>
                <div class="form-group">
                    <label>Url</label>
                    <input type="text" id="image-url-${i}" name="image_url" class="form-control" placeholder="Đường dẫn">
                </div>
            </div>
        </div>
    `;
        $('.list-image').append(html)
    })
});
/*
$(".add-block-template").click(function () {
    startItemTemplate++;
    let html = `
        <div class="js-root-item item item-content-template border mb-3 p-2" id="item-${startItemTemplate}">
            <div class="close remove-item cursorPointer" data-id="1">
                <i class="fas fa-times"></i>
            </div>
            <div class="form-group">
                <label class="">Tiêu đề ${startItemTemplate}</label>
                <input type="text" class="form-control form-control-sm" id="item-template-title-${startItemTemplate}" placeholder="Tiêu đề">
            </div>
            <div class="row box-svg" data-key="${startItemTemplate}">
                <div class="col-lg-12 mb-3">
                    <label>Icon ${startItemTemplate}</label>
                    <input type="text" class="form-control form-control-sm item-template-icon item_slide_svg"
                           id="item-template-icon-${startItemTemplate}" name='item_slide_svg' value=""
                           placeholder="Icon">
                </div>
                <div class="col-lg-3">
                    <label>Height</label>
                    <input type="text" class="form-control form-control-sm item_slide_svg_height"
                           id="item-template-icon_height-${startItemTemplate}" name='item_slide_svg_height' value=""
                           placeholder="Icon">
                </div>
                <div class="col-lg-3">
                    <label>Width</label>
                    <input type="text" class="form-control form-control-sm item_slide_svg_width"
                           id="item-template-icon_width-${startItemTemplate}" name='item_slide_svg_width' value=""
                           placeholder="Icon">
                </div>
                <div class="col-lg-3">
                    <label>Màu</label>
                    <div class="row box-color">
                        <div class="col-lg-6">
                            <input type="text" class="form-control form-control-sm item_slide_svg_color"
                               id="item-template-icon_color-${startItemTemplate}" name='item_slide_svg_color' value=""
                               placeholder="Icon">
                        </div>
                        <div class="col-lg-6">
                            <input type="color" class="form-control form-control-sm item_slide_svg_color"
                               id="item-template-icon_color-${startItemTemplate}" name='item_slide_svg_color' value=""
                               placeholder="Color Icon">
                        </div>
                   </div>
                </div>
                <div class="col-lg-3">
                    <label></label>
                    <div class="load-svg"></div>
                </div>
            </div>
            <div class="form-group mt-3">
                <label>Mô tả ngắn ${startItemTemplate}</label>
                <textarea class="form-control form-control-sm" id="item-template-desc-${startItemTemplate}" placeholder="Mô tả ngắn"></textarea>
            </div>
        </div>
    `;
    $(this).before(html)
});
*/

$('body').on('click', ".add-template-percent", function () {
    var temp = $('#temp_percent').html();
    let length_item = $('.box-percent .item-content-template').length;
    temp = temp.replace(/_KEY_/g, (length_item+1));
    $(this).before(temp);
});

$('body').on('click', ".add-template-text", function () {
    var temp = $('#temp_text').html();
    let length_item = $('.box-text .item-content-template').length;
    temp = temp.replace(/_KEY_/g, (length_item+1));
    $(this).before(temp);
});

$('body').on('click', ".add-block-template", function () {
    var temp = $('#temp_intro').html();
    let length_item = $('.item-content-template').length;
    temp = temp.replace(/_KEY_/g, (length_item+1));
    $(this).before(temp);
});

$('body').on('click', ".remove-item", function () {
    $(this).parents('.js-root-item').remove();
})

$('.add-image-intro').click(function (){
    $('.lfm-upload-image').trigger('click')
})

function getPrice() {
    let length_column = $('.column-item').length;
    let result = [];

    for (let i = 1; i <= length_column; i++) {
        let item_arr = [];
        var obj_column;
        var parent = $(`.column-item-${i}`);

        let price_avatar = parent.find('.preview-image img').attr('src');
        let name = parent.find(`input[name="name"]`).val();
        let size_name = parent.find('input[name="size_name"]').val();
        let color_name = parent.find('input[name="color_name"]').val();
        let price = parent.find(`input[name="price"]`).val();
        let size_price = parent.find(`input[name="size_price"]`).val();
        let color_price = parent.find(`input[name="color_price"]`).val();
        let icon_price = parent.find(`input[name="icon_price"]`).val();
        let size_icon_price = parent.find(`input[name="size_icon_price"]`).val();
        let color_icon_price = parent.find(`input[name="color_icon_price"]`).val();
        let background = parent.find(`input[name="background"]`).val();
        let price_sale = parent.find(`input[name="price_sale"]`).val();
        let size_price_sale = parent.find(`input[name="size_price_sale"]`).val();
        let color_price_sale = parent.find(`input[name="color_price_sale"]`).val();

        let url_alt = parent.find(`#url-title`).val();
        let url_title = parent.find(`#url-alt`).val();
        let url_link = parent.find(`#url-link`).val();

        let show_btn = parent.find(`input[name="show_btn"]`).val();
        let btn_buy_text = parent.find(`input[name="btn_buy_text"]`).val();
        let btn_buy_color = parent.find(`input[name="btn_buy_color"]`).val();
        let btn_buy_border = parent.find(`input[name="btn_buy_border"]`).val();
        let btn_buy_background = parent.find(`input[name="btn_buy_background"]`).val();
        let type_price = parent.find(`input[name="type_price"]:checked`).val();
        let url_cart = parent.find(`input[name="url_cart"]`).val();

        let length_column = parent.find('.item-add').length;

        for (let j = 1; j <= length_column; j++) {
            var obj_item_column;
            let value = parent.find(`#value-${j}`).val();
            let icon = parent.find(`#icon-${j}`).val();
            let color_icon = parent.find(`#color_icon-${j}`).val();
            let size_icon = parent.find(`#size_icon-${j}`).val();
            let text = parent.find(`#text-${j}`).val();
            let color_text = parent.find(`#color_text-${j}`).val();
            let size_text = parent.find(`#size_text-${j}`).val();
            let background_row = parent.find(`#background_row-${j}`).val();
            let background = parent.find(`#background-${j}`).val();

            let image = parent.find('.item-add-' + j + ' .preview-image img').attr('src');//parent.find('.image-' + j).val();
            let image_alt = parent.find(`#image-alt-` + j).val();
            let image_title = parent.find(`#image-title-` + j).val();
            let image_url = parent.find(`.image-` + j).val();

            if(image == undefined)
            {
                image = '';
            }

            obj_item_column = {
                value : value,
                icon : icon,
                color_icon : color_icon,
                size_icon : size_icon,
                text : text,
                color_text : color_text,
                size_text : size_text,
                background_row : background_row,
                image : image,
                image_alt : image_alt,
                image_title : image_title
            }
            item_arr.push(obj_item_column);
        }

        obj_column = {
            price_avatar : price_avatar,
            name : name,
            size_name : size_name,
            color_name : color_name,
            price : price,
            size_price : size_price,
            color_price : color_price,
            icon_price : icon_price,
            size_icon_price : size_icon_price,
            color_icon_price : color_icon_price,
            background : background,
            price_sale : price_sale,
            size_price_sale : size_price_sale,
            color_price_sale : color_price_sale,
            url_alt : url_alt,
            url_title : url_title,
            url_link : url_link,
            show_btn : show_btn,
            btn_buy_text : btn_buy_text,
            btn_buy_color : btn_buy_color,
            btn_buy_border : btn_buy_border,
            btn_buy_background : btn_buy_background,
            data_column: JSON.stringify(item_arr),
            type_price : type_price,
            url_cart : url_cart
        }
        result.push(obj_column);
    }
    return JSON.stringify(result);
}

function sortArr(result)
{
    for (let i = 0;i < result.length-1; i++){
        for (let j = i+1; j < result.length; j++){
            let $small = result[i];
            let $big = result[j];
            
            if(result[i].item_slide_sort == '')
            {
                result[i].item_slide_sort = result.length;
            }
            
            if(result[j].item_slide_sort == '')
            {
                result[j].item_slide_sort = result.length;
            }
            
            if(parseInt(result[i].item_slide_sort) > parseInt(result[j].item_slide_sort))
            {
                $big = result[i];
                $small = result[j];
            }
            result[i] = $small;
            result[j] = $big;
        }
    }
    
    return result;
}

$('body').on('click', "input[name='type_price']", function () {
    let parent = $(this).parents('.box-type_price');
    parent.find("input[name='type_price']").prop('checked', false);
    $(this).prop('checked', true);
    /*let val = $(this).val();
    if(val == 'product')
    {
        $('.box-url-cart').fadeIn();
    }else{
        $('.box-url-cart').fadeOut();
    }*/
})

$('body').on('click', ".remove-column-item", function () {
    $(this).parents('.column-item').remove();
})

$('body').on('click', ".remove-image-preview", function () {
    $(this).parents('.preview-image').remove();
})

$('body').on('click', ".remove-item-add", function () {
    $(this).parent().remove();
})

$('body').on('click', ".add-item-template", function () {
    var temp = $('#temp_price').html();
    var parent = $(this).parents('.column-item');
    let length_item = parent.find('.item-add').length;
    let keyColumn = parseInt(parent.data('key')) + 1;
    temp = temp.replace(/_KEYCOLUMN_/g, keyColumn);
    temp = temp.replace(/_KEY_/g, (length_item+1));
    $(this).parent().parent().before(temp);
    // $('#feature-' + keyColumn + '-image-' + (length_item+1) + '-preview').filemanager('image');
    $('.lfm-upload-image').filemanager('image');
})

$('body').on('click', ".add-feature-template", function () {
    var key = $('.column-item').length;
    temp = '<div class="col-md-12">';
    temp += '<div class="border p-2 column-item column-item-' + (key+1) + ' mt-3" data-key="' + (key+1) + '" style="background: #f9f9f9;">';
    temp += $('.column-item-'+key).html();
    temp += '</div>';
    temp += '</div>';
    
    $(this).before(temp);
    var parent = $(`.column-item-${key}`);
    let price_avatar = parent.find(`input[name="price_avatar"]`).val();
    let name = parent.find(`input[name="name"]`).val();
    let size_name = parent.find(`input[name="size_name"]`).val();
    let color_name = parent.find(`input[name="color_name"]`).val();
    let price = parent.find(`input[name="price"]`).val();
    let size_price = parent.find(`input[name="size_price"]`).val();
    let color_price = parent.find(`input[name="color_price"]`).val();
    let icon_price = parent.find(`input[name="icon_price"]`).val();
    let size_icon_price = parent.find(`input[name="size_icon_price"]`).val();
    let color_icon_price = parent.find(`input[name="color_icon_price"]`).val();
    let background = parent.find(`input[name="background"]`).val();
    let price_sale = parent.find(`input[name="price_sale"]`).val();
    let size_price_sale = parent.find(`input[name="size_price_sale"]`).val();
    let color_price_sale = parent.find(`input[name="color_price_sale"]`).val();

    let url_alt = parent.find(`#url-title`).val();
    let url_title = parent.find(`#url-alt`).val();
    let url_url = parent.find(`#url-link`).val();

    let btn_buy_text = parent.find(`input[name="btn_buy_text"]`).val();
    let btn_buy_color = parent.find(`input[name="btn_buy_color"]`).val();
    let btn_buy_border = parent.find(`input[name="btn_buy_border"]`).val();
    let btn_buy_background = parent.find(`input[name="btn_buy_background"]`).val();

    let length_column = parent.find('.item-add').length;

    var parent_isAdd = $('.column-item-'+(key+1));

    for (let j = 1; j <= length_column; j++) {
        var obj_column;
        let value = $(`#value-${j}`).val();
        let icon = $(`#icon-${j}`).val();
        let color_icon = $(`#color_icon-${j}`).val();
        let size_icon = $(`#size_icon-${j}`).val();
        let text = $(`#text-${j}`).val();
        let background = $(`#background-${j}`).val();

        let image = parent.find(`.image-` + j).val();
        let image_alt = parent.find(`#image-alt-` + j).val();
        let image_title = parent.find(`#image-title-` + j).val();
        // let image_url = parent.find(`#image-url` + j).val();

        parent_isAdd.find(`#value-${j}`).val(value);
        parent_isAdd.find(`#icon-${j}`).val(icon);
        parent_isAdd.find(`#color_icon-${j}`).val(color_icon);
        parent_isAdd.find(`#size_icon-${j}`).val(size_icon);
        parent_isAdd.find(`#text-${j}`).val(text);
        parent_isAdd.find(`#background-${j}`).val(background);

        let id_featureImg = 'feature-' + (key+1) + '-image-' + j;
        parent_isAdd.find('.item-add-' + j + ' input[name="image"]').val(image);
        // parent_isAdd.find('.item-add-' + j + ' input[name="image"]').attr('id', 'feature-' + (key+1) + '-image-1');
        // parent_isAdd.find('.item-add-' + j + ' .preview-image').attr('id', 'feature-' + (key+1) + '-image-1-preview');
        parent_isAdd.find('.item-add-' + j + ' input[name="image_alt"]').val(image_alt);
        parent_isAdd.find('.item-add-' + j + ' input[name="image_title"]').val(image_title);
        // parent_isAdd.find('.item-add-' + j + ' input[name="image_url"]').val(image_url);
        // parent_isAdd.find('.lfm-upload-image').filemanager('image');
        parent_isAdd.find('.item-add-' + j + ' .preview-image').attr('id', id_featureImg + '-preview');
        parent_isAdd.find('.item-add-' + j + ' input[name="image"]').attr('id', id_featureImg);
        parent_isAdd.find('.item-add-' + j + ' .lfm-upload-image').attr({'data-input': id_featureImg, 'id' : id_featureImg}).attr('data-preview', id_featureImg + '-preview').filemanager('image');//.trigger('click');
    }

    parent_isAdd.find('input[name="price_avatar"]').val(price_avatar);
    parent_isAdd.find('input[name="name"]').val(name);
    parent_isAdd.find('input[name="size_name"]').val(size_name);
    parent_isAdd.find('input[name="color_name"]').val(color_name);
    parent_isAdd.find('input[name="price"]').val(price);
    parent_isAdd.find('input[name="size_price"]').val(size_price);
    parent_isAdd.find('input[name="color_price"]').val(color_price);
    parent_isAdd.find('input[name="icon_price"]').val(icon_price);
    parent_isAdd.find('input[name="size_icon_price"]').val(size_icon_price);
    parent_isAdd.find('input[name="color_icon_price"]').val(color_icon_price);
    parent_isAdd.find('input[name="background"]').val(background);
    parent_isAdd.find('input[name="price_sale"]').val(price_sale);
    parent_isAdd.find('input[name="size_price_sale"]').val(size_price_sale);
    parent_isAdd.find('input[name="color_price_sale"]').val(color_price_sale);

    parent_isAdd.find('input[name="url_alt"]').val(url_alt);
    parent_isAdd.find('input[name="url_title"]').val(url_title);
    parent_isAdd.find('input[name="url_url"]').val(url_url);
    
    parent_isAdd.find('input[name="btn_buy_text"]').val(btn_buy_text);
    parent_isAdd.find('input[name="btn_buy_color"]').val(btn_buy_color);
    parent_isAdd.find('input[name="btn_buy_border"]').val(btn_buy_border);
    parent_isAdd.find('input[name="btn_buy_background"]').val(btn_buy_background);
})

$('body').on('click', '.imgorsvg', function(){
    let type_  = $(this).val();
    if(type_ == 'image')
    {
        $(this).parents('.card-body').find('.box-image').fadeIn();
        $(this).parents('.card-body').find('.box-svg').fadeOut();
    }
    else{
        if(type_ == 'svg')
        {
            $(this).parents('.card-body').find('.box-svg').fadeIn();
            $(this).parents('.card-body').find('.box-image').fadeOut();
        }
    }
});

function removeIdSvg(e){
    var pastedData = e.originalEvent.clipboardData.getData('text');
    let isSvg = pastedData.includes('svg');
    if(isSvg == true)
    {
        pastedData = pastedData.replace(/ id="/g, ' data-key="');
        pastedData = pastedData.replace(/xmlns="https/g, 'xmlns="http');
        pastedData = pastedData.replace(/xmlns:xlink="https/g, 'xmlns:xlink="http');
    }
    e.preventDefault();
    return pastedData;
}

$('input[name="module_icon_button"]').bind("paste", function(e){
    var svg = removeIdSvg(e);
    $(this).val(svg);
});

$('body').on('click', 'input[name="item_slide_icon"]', function(){
    let key = $(this).parents('form').find('.box-svg').data('key');
    $('#item-'+key).find('input[name="item_slide_icon"]').bind("paste", function(e){
        var svg = removeIdSvg(e);
        $(this).val(svg);
    });
});

$('body').on('click', '.item_slide_svg', function(){
    let key = $(this).parents('.box-svg').data('key');
    $('#item-'+key).find('input[name="item_slide_svg"]').bind("paste", function(e){
        var svg = removeIdSvg(e);
        $(this).val(svg);
        $(this).parents('.box-svg').find('.load-svg').html(svg);
        $(this).parents('.box-svg').find('.item_slide_svg_width').val('');
        $(this).parents('.box-svg').find('.item_slide_svg_height').val('');
    });
});

$('body').on('keyup', 'input[name="module_url_button"], input[name="item_slide_url"]', function(){
    let str = $(this).val();
    let err = 'Đường dẫn không hợp lệ';
    if(str.length > 0 && validURL(str) == false)
    {
        $(this).css({'border-color': 'red', 'color': 'red'});
        $(this).next('.error').text(err);
    }
    else{
        $(this).removeAttr('style');
        $(this).next('.error').text('');
    }
});

var idImg = '';

$('body').on('keyup change', 'input[name="item_slide_image"]', function(){
   checkUrlImg($(this));
});

function checkUrlImg(el){
    let str = el.val();
    let err = 'Đường dẫn không chuẩn SEO (Tên ảnh không nên chứa khoảng trắng)';
    if(validURL(str) == false)
    {
        el.css({'border-color': 'red', 'color': 'red'});
        el.parents('.box-image').find('.error').text(err);
    }
    else{
        el.removeAttr('style');
        el.parents('.box-image').find('.error').text('');
    }
}

$('body').on('change', '.item_slide_template', function(){
    //let template = parseInt($(this).find('option:selected').data('img'));
    let img = $(this).find('option:selected').data('img');
    //$(this).next('.temp-slider').attr('src', '/' + img);
    if(img != undefined)
    {
        $(this).parents('form').find('.temp-slider').attr('src', '/' + img).fadeIn();
        $('.kt-option').fadeOut();
    }
    else{
        $(this).parents('form').find('.temp-slider').fadeOut();
        $('.kt-option').fadeIn();
    }
});

$(document).ready(function(){
    if($('.banner-page').length > 0)
    {
        $('.card-title').click(function(){
            let template = parseInt($(this).parents('.card').find('.item_slide_template').data('img'));
            if(template == '' || template == undefined)
            {
                $(this).parents('.card').find('.kt-option').fadeOut();
            }
        });
    }
})