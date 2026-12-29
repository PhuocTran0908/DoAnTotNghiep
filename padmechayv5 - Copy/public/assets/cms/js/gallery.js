let arrows = {
    leftArrow: '<i class="la la-angle-right"></i>',
    rightArrow: '<i class="la la-angle-left"></i>'
}

if($('#date_publish').length > 0)
{
    $('#date_publish').datetimepicker({
        rtl: KTUtil.isRTL(),
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        templates: arrows,
        format: 'yyyy-mm-dd hh:ii:ss',
        startDate: 'today'
    });
}
    
$('.datepicker').datepicker({
    rtl: KTUtil.isRTL(),
    todayBtn: "linked",
    clearBtn: true,
    todayHighlight: true,
    templates: arrows,
    format: 'yyyy-mm-dd',
    // startDate: 'today'
});

function to_schema_script(schema) {
	var schema_json = JSON.stringify(schema, null, 2);
	var schema_script = ['<script type="application/ld+json">', schema_json, '<\/script>'].join('\n');
	return schema_script;
}

function loadCodeMirror(e) {
	return CodeMirror.fromTextArea(e, {
		readOnly: true,
		mode: 'javascript',
		viewportMargin: Infinity,
		lineNumbers: true
	});
}

var editor_video = '';
var arrdata_video = [];

if($('.box-video textarea.schema').length > 0)
{
    //var editor_video = loadCodeMirror(document.querySelector('.box-video textarea.schema'));
}

function loadSchema(parent, type){
    
    let data = {};
    
    if(type == 'video')
    {
        
        let meta_title = $('#meta_title').val();
        let description = $('#description').val();
        let meta_description = $('#meta_description').val();
        let url = base_url + '/' + $('#galery_slug').val();
        let image_url = $('#galery_thumbnail').val();
        let date_published = $('#date_published').val();
        let idvideo = '';
        let embed_url = 'http://www.youtube.com/embed/' + idvideo;
        
        if(meta_title != ''){
            headline = meta_title;
        }
        
        if(meta_description != '' && meta_description != undefined)
        {
            description = meta_description;
        }
        
        $('#description').val(description);
        $('#date_published').val(date_published);
        $('#embed_url').val();
        
        data = {
    		name: parent.find('#name').val().trim(),
    		content_url: parent.find('#content_url').val().trim(),
    		date_published: parent.find('#date_published').val().trim(),
    		description: parent.find('#description').val().trim(),
    		minutes: parent.find('#minutes').val().trim(),
    		second: parent.find('#second').val().trim(),
    		embed_url: parent.find('#embed_url').val().trim(),
    		publisher_name: parent.find('#publisher_name').val().trim(),
    		publisher_logo_url: parent.find('#publisher_logo_url').val().trim(),
    		publisher_logo_width: parent.find('#publisher_logo_width').val().trim(),
    		publisher_logo_height: parent.find('#publisher_logo_height').val().trim(),
    	};
    	
    	var schema = {
			"@context": "https://schema.org",
            "@type": "VideoObject",
            "name": "",
            "description": "",
            "thumbnailUrl": [],
            "uploadDate": ""
		};
        if(data.name != '')
        {
            schema.name = data.name;
        }
        
        if(data.description != '')
        {
            schema.description = data.description;
        }
        
        if(data.minutes == '')
        {
            data.minutes = 0;
        }
        
        if(data.second == '')
        {
            data.second = 0;
        }
        
        if(data.minutes != '' || data.second != '')
        {
            schema.duration = 'PT' + data.minutes + 'M' + data.second + 'S';
        }
		
        let thumbnail = [];
        
        parent.find('.item-thumbnail').each(function(){
            $(this).find('input').each(function(key, value){
                let field = $(this).attr('name');
                thumbnail.push(value.value);
            });
        });
        
        if(thumbnail.length)
        {
            schema.thumbnailUrl = thumbnail;
            parent.find('#thumbnail').val(JSON.stringify(thumbnail));
            data.thumbnail = JSON.stringify(thumbnail);
        }
        
        if(data.content_url != '')
        {
            schema.contentUrl = data.content_url;
        }
        
        if(data.date_published != '')
        {
            schema.uploadDate = data.date_published;
        }
        
        if(data.embed_url != '')
        {
            schema.embedUrl = data.embed_url;
        }
        
        if(data.publisher_name != '')
        {
            schema.publisher = {
                "@type": "Organization",
                "name": "publisher_name",
                "logo": {
                  "@type": "ImageObject",
                  "url": "",
                  "width": "",
                  "height": ""
                }
            };
        
            if(data.publisher_logo_url != '')
            {
                schema.publisher.logo.url = data.publisher_logo_url;
            }
        
            if(data.publisher_logo_width != '')
            {
                schema.publisher.logo.width = data.publisher_logo_width;
            }
        
            if(data.publisher_logo_height != '')
            {
                schema.publisher.logo.height = data.publisher_logo_height;
            }
        }

    	var schema_script = to_schema_script(schema);
        parent.find('#schema').val(schema_script);
    	
        editor_video.setValue(schema_script);
        
        /*let data_video = {
            data: schema_script,
            metadata: data,
        }*/
        
        parent.find('#metadata').val(JSON.stringify(data));
        parent.find('#data').val(schema_script);
        
        //arrdata_video.push(data_video);
	}
    /*else
    {
        if(type == 'faq')
        {
            data = {
                'id_item' : ''
            };
            
            data.id_item = $('#id_item').val();
            
            var schema = {
				"@context": "https://schema.org/",
				"@type": "FAQPage",
				"mainEntity": []
			};
			
			//schema['headline'] = $('#name_call').val().trim;
			
            let faqs = [];
            
            $('.item-faq').each(function(){
                let item = {
                    '@type' : 'Question',
                    'name' : '',
                    'acceptedAnswer': {
                        '@type' : 'Answer',
                        'text' : ''
                    }
                };
                $(this).find('input').each(function(key, value){
                    
                    let field = $(this).attr('name');
                    
                    if(field == 'question')
                    {
                        item.name = value.value;
                    }
                    
                    if(field == 'answer')
                    {
                        item.acceptedAnswer.text = value.value;
                    }
                });
                
                faqs.push(item);
            });
            
            if (faqs.length) {
			    $('#faq').val(JSON.stringify(faqs));
				schema.mainEntity = faqs;
			}
        }

    	var schema_script = to_schema_script(schema);
        $('.box-faq #schema').val(schema_script);
    	
        editor_faq.setValue(schema_script);
    }*/
}

function checkVal()
{
    if($('#image_url').length > 0)
    {
        if(!isValidURL($('#image_url').val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter('#image_url');
    	    $('.error_msg').prev().attr('class', 'form-control error_border');
    	    return false;
    	}
    	else{
    	    $('#image_url').removeClass('error_border');
    	    $('#image_url').next().fadeOut();
        }
    }
    
    if($('#url').length > 0)
    {
        if($('#url').val() == '' || !isValidURL($('#url').val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter('#url');
    	    $('.error_msg').prev().attr('class', 'form-control error_border');
    	    return false;
    	}
    	else{
    	    $('#url').removeClass('error_border');
    	    $('#url').next().fadeOut();
        }
    }
    
    if($('#content_url').length > 0)
    {
        if(!isValidURL($('#content_url').val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter('#content_url');
    	    $('#content_url').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#content_url').removeClass('error_border');
    	    $('#content_url').next().fadeOut();
        }
    }
    
    if($('#publisher_logo_url').length > 0)
    {
        let _this = '#publisher_logo_url';
        
        if(!isValidURL($(_this).val()))
        {
            let mess = 'Url không hợp lệ';
    	    $('.error_msg').text(mess).insertAfter(_this);
    	    $(_this).addClass('error_border');
    	    return false;
    	}
    	else{
    	    $(_this).removeClass('error_border');
    	    $(_this).next().fadeOut();
        }
    }
    
    if($('#publisher_logo_width').length > 0)
    {
        if(parseInt($('#publisher_logo_width').val()) > 600)
        {
    	    $('#publisher_logo_width').addClass('error_border');
    	    return false;
    	}
    	else{
    	    $('#publisher_logo_width').removeClass('error_border');
        }
    }
    
    if($('#publisher_logo_height').length > 0)
    {
        let _this = '#publisher_logo_height';
        
        if(parseInt($(_this).val()) > 60)
        {
            let mess = 'Kích thước hợp lệ <= 60';
    	    $(_this).addClass('error_border');
    	    $('.error_msg').text(mess).insertAfter(_this);
    	    return false;
    	}
    	else{
    	    $(_this).removeClass('error_border');
    	    $(_this).next().fadeOut();
        }
    }
}

if($('.template-schema').length > 0)
{
    let temp_schema_video = $('#temp-schema-video').html();
    //var startItem = $(this).parents('.template-video').find('.box-alia').length+1;
    //temp_schema_video = temp.replace(/_STT_/g, startItem);
    $('.template-video').append(temp_schema_video);
}

if($('.box-faq #schema').val() == '')
{
    loadSchema('faq');
}

$('body').on('click change keyup', 'input', function(){
    checkVal();
});

//Schema VIDEO

$('.kt-portlet__head-group').on('click', function(){
    let parent_key = $(this).parents('.box-alia').attr('data-key');
    editor_video = loadCodeMirror(document.querySelector('.box-alia-' + parent_key + ' textarea.schema'));
    loadSchema($('.box-alia-' + parent_key), 'video');
})

$('body').on('click', ".js-add-box", function () {
    var lengthItem = $('.box-video').find('.box-alia').length;
    var startItem = lengthItem + 1;
    let temp = $('#temp-schema-video').html();
    let box_ = $('.box-video').eq(lengthItem).find('textarea.schema');
    temp = temp.replace(/_STT_/g, startItem);
    // $('.box-video').append(temp);
    $(this).before(temp);
    editor_video = loadCodeMirror(document.querySelector('.box-alia-' + startItem + ' textarea.schema'));
    
    $('.datepicker').datepicker({
        rtl: KTUtil.isRTL(),
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        templates: arrows,
        format: 'yyyy-mm-dd',
        // startDate: 'today'
    });
});

$('body').on('click', ".js-add-thumbnail", function () {
    var startItem = $(this).parents('.box-add-thumbnail').find('.item-thumbnail').length+1;
    var temp = $('#temp-add-thumbnail-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents('.box-add-thumbnail').append(temp);
});

$('body').on('keyup change', '.box-alia input, .box-alia select', function(){
    let parent_key = $(this).parents('.box-alia').attr('data-key');
    loadSchema($('.box-alia-' + parent_key), 'video');
});

$('body').on('click', '.remove-box', function(){
    $(this).parents('.box-alia').remove();
});

// End VIDEO

//Schema FAQ

$('body').on('click', ".js-add-faq", function () {
    var startItem = $(this).parents('.box-add-faq').find('.item-faq').length+1;
    var temp = $('#temp-add-faq-js').html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents('.box-add-faq').append(temp);
});

$('body').on('keyup change', '.template-faq input, .template-faq select', function(){
    loadSchema('faq');
});

$('body').on('click', ".template-faq .remove-item", function () {
    $(this).parents('.js-root').remove();
    loadSchema('faq');
});

//End FAQ

$('#category_id').select2({
    placeholder: 'Chọn'
});
$('#related_post').select2({
    placeholder : "Chọn bài viết liên quan",
})
$('#related_product').select2({
    placeholder : "Chọn sản phẩm liên quan",
});
$('#related_image_gallery').select2({
    placeholder : "Chọn bộ sưu tập Ảnh liên quan",
});
$('#related_video_gallery').select2({
    placeholder : "Chọn bộ sưu tập Video liên quan",
});

var arrImg = {};
$('body').on('click', '.remove-item-list-image', function() {
    let id = $(this).data('id');
   $(this).parent().parent().remove();
   
   $('.item-image-block').each(function(k, item){
       k++;
       $(this).attr('datd-id', k);
       $(this).find('.remove-item-list-image').attr('data-id', k);
       $(this).find('.preview-image').attr('id', 'image-'+k+'-preview');
       $(this).find('.lfm-upload-image').attr('data-input', 'image-'+k).attr('data-preview', 'image-'+k+'-preview');
       $(this).find('input[name="image"]').attr('id', 'image-'+k);
       $(this).find('input[name="video_title"]').attr('id', 'video_title-'+k);
       $(this).find('textarea[name="video_embeded"]').attr('id', 'video_embeded-'+k);
    //   $(this).find('.lfm-upload-image').data('preview') = 'image-'+k+'-preview';
       let preview = 'image-'+k+'-preview';
       $($(this).find('.lfm-upload-image').data('preview')).trigger('change');
       let preview1 = $(this).find('.lfm-upload-image').data('preview');
   });
})
$('#gallery_name').keyup(function () {
    let title = $(this).val();
    $('#gallery_slug').val(ChangeToSlug(title));
    $('#meta_title').val(title)
})
function getAllImage() {
    let length = $('.item-image-block').length;
    let result = [];

    for (let i = 1; i <= length; i++) {
        var obj;
        let urlImage = $(`#image-${i}`).val();
        if (galleryType == 'image'){
            let urlImage = $(`#image-${i}`).val();
            if (urlImage.length == 0) continue;
            let altImage = $(`#image-alt-${i}`).val();
            let titleImage = $(`#image-title-${i}`).val();
             obj = {
                'image': urlImage,
                'alt': altImage,
                'title' : titleImage
            }
        }else{
            let videoEmbeder = $(`#video_embeded-${i}`).val();
            if (videoEmbeder.length == 0) continue;
            let titleVideo = $(`#video_title-${i}`).val();
            obj = {
                'image': urlImage,
                'title' : titleVideo,
                'video' : videoEmbeder
            }
        }
        result.push(obj);
    }
    arrImg = JSON.stringify(result);
    return JSON.stringify(result);
}
function tempappendImg(obj){
    let i = obj.i;
    let item = obj.item;
    let html = `
        <div class="col-md-4 item-image-block" data-id="${i}">
            <div class="border p-2">
                <div class="form-group box-image">
                    <div id="image-${i}-preview" class="text-center preview-image">
                    <img src="${item}" alt="">
                    </div>
                    <div class="input-group">
                           <span class="input-group-btn">
                              <a data-input="image-${i}" data-preview="image-${i}-preview"
                                 class="btn lfm-upload-image btn-primary">
                                    <i class="flaticon-upload"></i>
                              </a>
                           </span>
                        <input id="image-${i}" class="form-control" type="text" name="image"
                               placeholder="Ảnh sản phẩm" value="${item}">
                    </div>
                    <small class="error" style="color: red"></small>
                </div>
                <div class="form-group">
                    <label>Alt</label>
                    <input type="text" id="image-alt-${i}" name="image_alt" class="form-control" placeholder="Alt ảnh">
                </div>
                 <div class="form-group">
                    <label>Title</label>
                    <input type="text" id="image-title-${i}" name="image_title" class="form-control" placeholder="Title ảnh">
                </div>
            </div>
        </div>
    `;
    return html;
}
$('button.add-block-image').click(function () {
    counterItem = $('.item-image-block').length+1;
    var html = null;
    if (galleryType == 'image'){
        let html = '';
        let obj = {
            'i': counterItem,
            'item': ''
        }
        html = tempappendImg(obj);
    }else{
        html = `
            <div class="col-md-4 mt-1 item-image-block" datd-id="${counterItem}">
                <div class="border p-2">
                    <div class="close remove-item-list-image" data-id="${counterItem}">
                        <i class="fas fa-times"></i>
                    </div>
                    <div class="form-group box-image">
                        <div id="image-${counterItem}-preview" class="text-center preview-image"></div>
                        <div class="input-group">
                               <span class="input-group-btn">
                                  <a data-input="image-${counterItem}" data-preview="image-${counterItem}-preview"
                                     class="btn lfm-upload-image btn-primary">
                                        <i class="flaticon-upload"></i>
                                  </a>
                               </span>
                            <input id="image-${counterItem}" class="form-control" type="text" name="image"
                                   placeholder="Ảnh đại diện">
                        </div>
                        <small class="error" style="color: red"></small>
                    </div>
                    <div class="form-group">
                        <label>Tiêu đề</label>
                        <input id="video_title-${counterItem}"
                               name="video_title" class="form-control"
                               placeholder="Tiêu đề Video">
                    </div>
                    <div class="form-group">
                        <label>Mã nhúng Video Youtube</label>
                        <textarea id="video_embeded-${counterItem}" rows="4"
                                  name="video_embeded" class="form-control"
                                  placeholder="Mã nhúng Video Youtube"></textarea>
                    </div>
                </div>
            </div>
        `;
    }
    $(this).parent().before(html);
    $('.lfm-upload-image').filemanager('image');
});

$('#gallery_content').change(function () {
    let data = $(this).val();
    let array = data.split(',');
    $('.list-image').removeClass('d-none');
    let i = $('.item-image-block').length ;
    array.forEach(item => {
        i++
        let html = '';
        let obj = {
            'i': i,
            'item': item
        }
        html = tempappendImg(obj);
        $('.list-image').append(html);
        $('.lfm-upload-image').filemanager('image');
    })
});

$('.button-submit').click(function (e) {
    e.preventDefault();
    let $this = $(this);
    let type = $this.data('type')
    let event = $this.data('event');
    let url;
    let position;
    if ($('#is_top_position:checked').val() == 1){
        position = $('#is_top_position:checked').val()
    }else{
        position = 0;
    }

    if(type === 'edit'){
        url = urlEditGallery
    }else{
        url = urlCreateGallery
    }

    let gallery_name = $('#gallery_name').val();
    let gallery_slug = $('#gallery_slug').val();
    let gallery_thumbnail = $('#gallery_thumbnail').val();
    let gallery_image = getAllImage();

    let gallery_view = 0;
    let gallery_rate = 0;

    if($('#gallery_view').val() != '')
    {
        gallery_view = $('#gallery_view').val();
    }

    if($('#gallery_rate').val() != '')
    {
        gallery_rate = $('#gallery_rate').val();
    }

    if(gallery_name == '' || gallery_slug == '')
    {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }

    if(gallery_thumbnail == '')
    {
        swal.fire("Bạn chưa tải Ảnh đại điện bộ sưu tập", "", "error");
        return false;
    }

    if(gallery_image.length == 0)
    {
        swal.fire("Bạn chưa tải ảnh cho bộ sưu tập", "", "error");
        return false;
    }

    let status = $(this).data('status');
    let categories = $('#category_id').val();
    let dataGallery = {
        'gallery_title' : gallery_name,
        'gallery_sapo' : CKEDITOR.instances['gallery_sapo'].getData(),
        'gallery_description' : CKEDITOR.instances['gallery_description'].getData(),
        'gallery_thumbnail' : gallery_thumbnail,
        'gallery_thumbnail_alt' : $('#gallery_thumbnail_alt').val(),
        'gallery_thumbnail_title' : $('#gallery_thumbnail_title').val(),
        'gallery_slug' : gallery_slug,
        'gallery_status' : status,
        'gallery_content' : gallery_image,
        'gallery_type' : galleryType,
        'gallery_related_image' : $('#related_image_gallery').val().toString(),
        'gallery_related_video' : $('#related_video_gallery').val().toString(),
        'gallery_related_post' : $('#related_post').val().toString(),
        'gallery_related_product' : $('#related_product').val().toString(),
        'gallery_view' : gallery_view,
        'gallery_rate' : gallery_rate,
        'meta_title' : $('#meta_title').val(),
        'meta_key' : $('#meta_key').val(),
        'meta_description' : $('#meta_description').val(),
        'gallery_modules' : $('#page_module').val().toString(),
        'is_top_position' : position
    }
    
    //Schema Video
                
    let datametaSchema_video = {
		name:  $('#name').val().trim(),
		content_url:  $('#content_url').val().trim(),
		date_published:  $('#date_published').val().trim(),
		description:  $('#description').val().trim(),
		minutes:  $('#minutes').val().trim(),
		second:  $('#second').val().trim(),
		embed_url:  $('#embed_url').val().trim(),
		publisher_name:  $('#publisher_name').val().trim(),
		publisher_logo_url:  $('#publisher_logo_url').val().trim(),
		publisher_logo_width:  $('#publisher_logo_width').val().trim(),
		publisher_logo_height:  $('#publisher_logo_height').val().trim(),
		thumbnail: $('#thumbnail').val()
	};
    
    datametaSchema_video = JSON.stringify(datametaSchema_video);
	
	let dataSchema_video = {
        data: $('.box-video #schema').val(),
        metadata: datametaSchema_video
    }
    
    let array_schema_video = [];
    
    $('.box-alia').each(function(){
        let data = $(this).find('#data').val();
        let metadata = $(this).find('#metadata').val();
        let data_video = {
            data: data,
            metadata: metadata,
        }
        array_schema_video.push(data_video);
    });
    
    //Schema Breadrum
    
    let title_page = gallery_name;
    let url_page = base_url + '/' + gallery_slug;
    
	var schema_breadrum = {
		"@context": "https://schema.org/",
		"@type": "BreadcrumbList",
		"itemListElement": [
		    {
		        '@type' : 'ListItem',
                'position' : 1,
                'name' : 'Trang chủ',
                'item' : base_url
		    },
		    {
		        '@type' : 'ListItem',
                'position' : 2,
                'name' : title_page,
                'item' : url_page
		    }
	    ]
	};
	
	var schema_script = to_schema_script(schema_breadrum);
	
	let datametaSchema_breadrum = {
        'name' : title_page,
        'item' : url_page
    };
    
    datametaSchema_breadrum = JSON.stringify(datametaSchema_breadrum);
	
	let dataSchema_breadrum = {
        data: schema_script,
        metadata: datametaSchema_breadrum
    }
    
    //End Breadrum
    
    // Add loading icon
    $this.addClass('kt-spinner');
    $.ajax({
        url: url ,
        method : 'POST',
        dataType: 'json',
        data : {
            gallery : dataGallery,
            categories : categories,
            dataSchema_breadrum : dataSchema_breadrum,
            array_schema_video: array_schema_video
        },
        error : function(){
            toastr.error('Đã có lỗi xảy ra')
        }, success: function (response) {
            if(response.success){
                if(type === 'edit'){
                    toastr.success('Cập nhật thành công');
                }else{
                    if(status == 'published'){
                        toastr.success('Đăng thành công');
                    } else if(status == 'draft'){
                        toastr.success('Lưu nháp thành công');
                    }
                }
                if (event === "save-out"){
                    setTimeout(function () {
                        window.location.href = urlListGallery;
                    },1000)
                }
            }else{
                toastr.error('Đã có lỗi xảy ra')
            }
        },complete : function (){
            //Remove loading icon
            $this.removeClass('kt-spinner');
            // if(type !== "edit") {
            //     $this.addClass('disabled');
            //     $this.attr('disabled', true);
            // }
        }
    })

})
