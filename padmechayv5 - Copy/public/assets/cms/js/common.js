$(document).ready(function() {
    //Sidebar
    $('.kt-menu__subnav .kt-menu__item--active').closest('.kt-menu-parent').addClass('kt-menu__item--open kt-menu__item--here')
    function show_message(status,text) {
    	switch(status){
    		case "success" :
    		toastr.success(text)
    		break;
    		case "error" :
    		toastr.error(text)
    		break;
    	}
    }
    $('#lfm').filemanager('image');
    $('.lfm-upload-image').filemanager('image');
    $('#lfm-2').filemanager('image');
});

// Delete record
$('.delete-record').click(function () {
    let $this = $(this)
    swal.fire({
        title: 'Bạn có chắc khi xoá bản ghi này?',
        text: "Mọi dữ liệu sẽ không thể khôi phục",
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xoá bản ghi',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function(result){
        if (result.value) {
            let url = $this.data('url');
            let idRecord = $this.data('id');
            $.ajax({
                url: url,
                method : 'GET',
                dataType: 'json',
                success: function (response) {
                    if (response.success){
                        // delete row html
                        $this.closest('tr').remove();
                        swal.fire(
                            'Xoá thành công',
                            '',
                            'success'
                        )
                    }else{
                        swal.fire(
                            'Đã có lỗi xảy ra',
                            '',
                            'error'
                        )
                    }
                }
            })
        } else if (result.dismiss === 'cancel') {

        }
    });
});

// Warning SEO
$('#meta_title').keyup(function () {
    let $this = $(this)
    let length = $(this).val().length
    // let html = "<div class='invalid-feedback'>Shucks, check the formatting of that and try again.</div>"
    let text = `Tiêu đề (${length}/60)`;
    $this.parent().find('label').text(text)
    if (length > 60){
        $this.parent().find('label').addClass('text-danger')
        $this.addClass('is-invalid');
    }else{
        $this.parent().find('label').removeClass('text-danger')
        $this.removeClass('is-invalid')
    }
})
$('#meta_description').keyup(function () {
    let $this = $(this)
    let length = $(this).val().length
    // let html = "<div class='invalid-feedback'>Shucks, check the formatting of that and try again.</div>"
    let text = `Thẻ Meta Description (${length}/160)`;
    $this.parent().find('label').text(text)
    if (length > 160){
        $this.parent().find('label').addClass('text-danger')
        $this.addClass('is-invalid')
    }else{
        $this.parent().find('label').removeClass('text-danger')
        $this.removeClass('is-invalid')
    }
});

$('#schema_type').select2({
    placeholder: 'Chọn loại Schema'
})

$('#schema_type').on('select2:select', function (e) {
    let typeSchema = e.params.data.id;
    let typeItem = $(this).data('item');
    let metaData;
    switch (typeItem) {
        case 'product':
            metaData = {
                'name' : $('#product_name').val(),
                'image' : $('#thumbnail_pc').val()
            }
            break;
        case 'article':
            metaData = {

            }
            break;
    }
    let data = {
        'schema' : typeSchema,
        'item' : typeItem,
        'metadata' : metaData
    }
    $.ajax({
        url : schemaUrl,
        type : "POST",
        dataType: "json",
        data: data,
        error: function () {
            toastr.error('Đã có lỗi xảy ra khi tạo Schema');
            return false;
        },success: function (response) {
            if (response.success){
                let data = response.data;
                $('#json_schema').html(data);
                toastr.success('Tạo Schema thành công')
            }
        }
    })
    console.log(data)
});






