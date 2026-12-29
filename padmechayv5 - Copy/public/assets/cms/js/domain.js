$('body').on('click', ".remove-item", function () {
    $(this).parents('.js-root-item').remove();
})


$('.button-submit').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let url;

    let domain = $('input[name="domain"]').val();
    let price = $('input[name="price"]').val();
    let sale_off = $('input[name="sale_off"]').val();
    let phobien = $('input[name="phobien"]:checked').val();
    let vietnam = $('input[name="vietnam"]:checked').val();
    let quocte = $('input[name="quocte"]:checked').val();

    if (domain == '') {
        swal.fire("Bạn chưa nhập Đuôi Domain", "", "error");
        return false;
    } else {
        if (domain.length > 255) {
            swal.fire("Đuôi Domain không được nhập quá 255 ký tự", "", "error");
            return false;
        }
    }

    if (price == '') {
        swal.fire("Bạn chưa nhập Giá", "", "error");
        return false;
    }
    
    if(phobien == undefined)
    {
        phobien = 0;
    }
    
    if(vietnam == undefined)
    {
        vietnam = 0;
    }
    
    if(quocte == undefined)
    {
        quocte = 0;
    }
    /*
    if($('.item-root').length > 0)
    {
        $('.item-root').each(function(){
            let item = {};
            $(this).find('input').each(function(key, value){
                let field = $(this).attr('name');
                item[field] = value.value;
            });
            dataItem.push(item);
        });
    }
    */
    
    //return false;

    $this.addClass('kt-spinner');
    if (type === "edit") {
        url = urlEdit;
    } else {
        url = urlCreate;
    }
    /*
    let item = {};
    form_item.forEach(value => {
        let name = value.name;
        if(name != '_token')
        {
            item[name] = value.value;
        }
    });
    data.push(item);
    */
    let data = {
        domain: domain,
        price: price,
        sale_off: sale_off,
        phobien: phobien,
        vietnam: vietnam,
        quocte: quocte
    };

    //console.log(dataItem);

    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: {
            data: data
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

$('body').on('change', '#type', function(){
    let id = $(this).parents('.item-domain').attr('data-id');
    let status = $(this).val();
    let type = $(this).attr('name');
    let data = {id: id};
    
    if($(this).prop('checked') == true)
    {
        status = 1;
    }
    else{
        status = 0;
    }
    
    if(type == 'phobien')
    {
        data.phobien = status;
    }
    
    if(type == 'vietnam')
    {
        data.vietnam = status;
    }
    
    if(type == 'quocte')
    {
        data.quocte = status;
    }
    
    $.ajax({
        url: urlStatus,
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
    })
    
});

$('body').on('click', '.js-change-status', function () {
    
    let _this = $(this);
    let id = _this.parents('.item-domain').attr('data-id');
    let url = _this.attr('data-url');
    let status = _this.attr('data-key');
    let txtStatus = '';
    let class_remove = '';
    
    let data = {id: id};

    if (status == 1) {
        txtStatus = 'Không hoạt động';
        data.status = 0;
        class_remove = 'text-success';
        class_add = 'text-danger';
    } else {
        txtStatus = 'Đang hoạt động';
        data.status = 1;
        class_remove = 'text-danger';
        class_add = 'text-success';
    }
    
    $.ajax({
        url: url,
        data: data,
        dataType: 'json',
        method: 'post',
        success: function(result){
            if(result.success == true){
                toastr.success('Thành công');
                _this.text(txtStatus).removeClass(class_remove).addClass(class_add);
            }
            else{
                toastr.error('Thất bại');
            }
        }
    })
    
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

$('body').on('click', ".btn-add-domain", function () {
    var startItem = $('.item-domain').length+1;
    var temp = $('#temp-item-domain').html();
    temp = temp.replace(/_STT_/g, startItem);
    //$('.stt').text(startItem);
    $('.row-root').append(temp);
});