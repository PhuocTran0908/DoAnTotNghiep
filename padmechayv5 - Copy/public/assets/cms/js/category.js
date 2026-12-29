// Ask user when leave page
// $(window).bind('beforeunload', function(){
//     return 'Are you sure you want to leave?';
// });

function to_schema_script(schema) {
	var schema_json = JSON.stringify(schema, null, 2);
	var schema_script = ['<script type="application/ld+json">', schema_json, '<\/script>'].join('\n');

	return schema_script;
}

$('input[name="banner_mb"]').bind("paste", function(e){
    var pastedData = e.originalEvent.clipboardData.getData('text');
    let isSvg = pastedData.includes('svg');
    if(isSvg == true)
    {
        pastedData = pastedData.replace(/id="Capa_1"/g, '');
        pastedData = pastedData.replace(/id="Layer_1"/g, '');
    }
    pastedData = pastedData.replace(/"/g, "'");
    $(this).val(pastedData);
    e.preventDefault();
});

$('#category_title').keyup(function () {
    let title = $(this).val();
    // let link = urlCategory + ChangeToSlug(title);
    $('#meta_title').val(title)
    $('#category_slug').val(ChangeToSlug(title));
    // $('.preview-link').text(link);
    // $('.preview-link').attr('href',link)
});
$('#category_slug').keyup(function () {
    let link = urlCategory + $(this).val();
    $('.preview-link').text(link);
    $('.preview-link').attr('href',link)
})
$('#parent_category').select2({
    placeholder : "Chọn danh mục cha"
})
$('#category_type').select2({
    placeholder : "Chọn loại danh mục"
})
$('#category_type').change(function(){
    let id = $(this).val();
    if(id == 11)
    {
        $('#category_slug').val('lien-he').attr('disabled', true);
        $('.preview-link').attr('href', '/lien-he').text('lien-he');
    }
    else{
        $('#category_slug').attr('disabled', false);
    }
});

$('.button-submit').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let position;
    if ($('#is_top_position:checked').val() == 1){
        position = $('#is_top_position:checked').val()
    }else{
        position = 0;
    }
    let url;
    let category_title = $('#category_title').val();
    let category_slug = $('#category_slug').val();
    if(type === "edit"){
        url = urlEditCategory;
    }else{
        url = urlCreateCategory;
    }

    if(category_title == '' || category_slug == '')
    {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }
    
    $this.addClass('kt-spinner');
    let dataCategory = {
        'category_title': category_title,
        'category_parent': $('#parent_category').val(),
        'category_type' : $('#category_type').val(),
        'category_modules' : $('#page_module').val().toString(),
        'category_slug': category_slug,
        'category_thumbnail' : $('#category_thumbnail').val(),
        'category_thumbnail_alt' : $('#category_thumbnail_alt').val(),
        'category_thumbnail_title' : $('#category_thumbnail_title').val(),
        'category_content': CKEDITOR.instances['category_content'].getData(),
        'is_top_position' : position,
        'category_status': status
    }
    let bannerPc = {
        'image' : $('#banner_pc').val(),
        'alt' : $('#banner_pc_alt').val(),
        'title' : $('#banner_pc_title').val()
    }
    let bannerMb = {
        'image' : $('#banner_mb').val(),
        'alt' : $('#banner_mb_alt').val(),
        'title' : $('#banner_mb_title').val()
    }
    let dataMeta = {
        'meta_title': $('#meta_title').val(),
        'meta_key': $('#meta_key').val(),
        'meta_description': $('#meta_description').val(),
        'meta_image' : $('#meta_image').val(),
        'banner_pc' : bannerPc,
        'banner_mobile' : bannerMb
    }
    
    //Schema Breadrum
    
    let title_page = category_title;
    let url_page = base_url + '/' + category_slug;
    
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
    
    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: {
            'category': dataCategory,
            'meta': dataMeta,
            'dataSchema_breadrum': dataSchema_breadrum
        }, success: function (response) {
            if(response.success){
                if(type === 'edit'){
                    toastr.success('Cập nhật thành công')
                }else{
                    if(status == 'published'){
                        toastr.success('Đăng thành công');
                    } else if(status == 'draft'){
                        toastr.success('Lưu nháp thành công');
                    }
                }
                if (event === "save-out"){
                    setTimeout(function () {
                        window.location.href = urlListCategory;
                    },1000)
                }
            }else{
                if(type === 'edit'){
                    toastr.error('Không có gì thay đổi để cập nhật');
                }else{
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        },
        error: function(jqXHR, textStatus, errorThrown){
            toastr.error('Đã có lỗi xảy ra');
            console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
        },complete: function () {
            $this.removeClass('kt-spinner');
            if('edit' === !type){
                $this.addClass('disabled');
                $this.attr('disabled',true);
            }
        }
    })
});


// Type Category
$('#create .btn-create-type').click(function () {
    let name = $('#type_name').val();
    if (name.length > 0){
        $.ajax({
            url : urlCreateType,
            type : 'post',
            dataType : "json",
            data : {
                'type_name'  : name
            },error: function(){
                toastr.error('Đã có lỗi xảy ra');
            }, success: function(response){
                if (response.success){
                    toastr.success('Đăng thành công');
                    setTimeout(function () {
                        window.location.reload()
                    },500)
                }else {
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        })
    }
})
