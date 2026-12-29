$('#import_from_product').select2({

})


$('#import_from_product').on('select2:select', function (e) {
    let data = e.params.data;
    let id = data.id;
    if (id != -1){
        $.ajax({
            url: urlGetProduct,
            type: "post",
            dataType: "json",
            data : {
                id : id
            },error: function () {
                toastr.error('Đã có lỗi xảy ra')
            },success : function (response) {
                if (response.success){
                    let data = response.data;
                    let name = data.product_name;
                    let price = data.product_price;
                    let price_sale = data.product_price_sale;
                    let quantity = data.product_quantity;
                    let rate = data.product_rate;
                    let sold = data.product_sold;
                    let images = JSON.parse(data.product_image);
                    $('#cta_price').val(price)
                    $('#cta_price_sale').val(price_sale)
                    $('#cta_product_rest').val(quantity)
                    $('#cta_price_sold').val(sold);
                    $('#cta_rate').val(rate);
                    $('#cta_name_product').val(name);
                    let strImage = "";
                    images.forEach(item => {
                        if (item.image !== undefined){
                            strImage+= item.image+",";
                        }
                    })
                    $('#gallery_content').val(strImage)
                    $("#gallery_content").trigger("change");
                    toastr.success('Lấy dữ liệu thành công')
                }
            }
        })
    }
});
