$('body').on('click', ".remove-item", function () {
    $(this).parents('.js-root-item').remove();
})


$('.button-submit').click(function () {
    let _this = $(this);
    let status = _this.data('status');
    let type = _this.data('type');
    let event = _this.data('event');
    let url;

    let name = $('input[name="name"]').val();
    let image = $('input[name="image"]').val();
    if (name == '') {
        swal.fire("Bạn chưa nhập Ngôn ngữ", "", "error");
        return false;
    } else {
        if (name.length > 255) {
            swal.fire("Ngôn ngữ không được nhập quá 255 ký tự", "", "error");
            return false;
        }
    }

    _this.addClass('kt-spinner');
    if (type === "edit") {
        url = urlEdit;
    } else {
        url = urlCreate;
    }

    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: {
            name: name,
            image: image,
        },
        success: function (response) {
            if (response.success) {
                toastr.success('Lưu thành công')
                if(event == 'save-out')
                {
                    window.location.href = urlList;
                }
                else{
                    location.reload();
                }
                
            } else {
                toastr.error('Đã có lỗi xảy ra');
            }
        }
    })
});

$('body').on('change', '.js-change-status', function () {
    
    let _this = $(this);
    let id = _this.parents('.item-tr').attr('data-id');
    let url = _this.attr('data-url');
    
    let data = {id: id};
    
    $.ajax({
        url: url,
        data: data,
        dataType: 'json',
        method: 'post',
        success: function(result){
            if(result.success == true){
                toastr.success('Thành công');
            }
            else{
                toastr.error('Thất bại');
            }
        }
    });
});

$('input[name="language_primary"]').change(function () {
    
    let _this = $(this);
    let id = _this.parents('.item-tr').attr('data-id');
    let url = _this.attr('data-url');
    
    let data = {id: id, primary: 1};
    
    $.ajax({
        url: url,
        data: data,
        dataType: 'json',
        method: 'post',
        success: function(result){
            if(result.success == true){
                toastr.success('Thành công');
            }
            else{
                toastr.error('Thất bại');
            }
        }
    });
});

$('.js-delete').click(function () {
    let $this = $(this)
    swal.fire({
        title: 'Bạn có chắc khi xoá bản ghi này?',
        text: "Mọi dữ liệu sẽ không thể khôi phục",
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xoá bản ghi',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function (result) {
        if (result.value) {
            let url = $this.data('url');
            let id = $this.data('id');
            $.ajax({
                url: url,
                data: {id: id},
                dataType: 'json',
                method: 'Post',
                success: function (response) {
                    if (response.success) {
                        window.location.reload();
                    }else
                    {
                        if (response.message != '') {
                            swal.fire(response.message, "", "error");
                        } else {
                            toastr.error('Đã có lỗi xảy ra');
                        }
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    toastr.error('Đã có lỗi xảy ra');
                    console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
                }, complete: function () {
                    $this.removeClass('kt-spinner');
                }
            });
        } else if (result.dismiss === 'cancel') {
        }
    });
});