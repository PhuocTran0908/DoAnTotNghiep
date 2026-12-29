// Tạo thuộc tính mới
$('#create .btn-create-attribute-page').click(function () {
    let $this = $(this);
    let name = $('#name_attribute').val()
    if (name.length > 0) {
        // Add loading icon
        $this.addClass('kt-spinner');
        $.ajax({
            url: urlCreateAttribute,
            method: 'post',
            dataType: 'json',
            data: {
                'attribute_name': name
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Tạo thuộc tính thành công');
                    $('#create').modal('hide')
                    setTimeout(function () {
                        window.location.reload()
                    },1000)
                }
            }
        })
    } else {
        toastr.warning('Hãy nhập tên thuộc tính');
    }
})


$('.btn-edit-attribute').click(function () {
    let url = $(this).data('url');
    let name = $(this).data('name');
    $('#edit').find('#name_attribute_edit').val(name)
    $('#edit').find('.btn-save-attribute').attr('data-url',url);
    $('#edit').modal('show');
})
$('.btn-save-attribute').click(function () {
    let name = $('#name_attribute_edit').val()
    let url = $(this).data('url');
    $.ajax({
        url : url,
        type : 'post',
        dataType  : 'json',
        data : {
            attribute_name : name
        },success : function (response) {
            if (response.success){
                $('#edit').modal('hide');
                toastr.success('Cập nhật thuộc tính thành công')
                setTimeout(function () {
                    window.location.reload()
                },1000);
            }else{
                toastr.error('Đã có lỗi xảy ra')
            }
        },error: function () {
            toastr.error('Đã có lỗi xảy ra')
        }
    })
})
