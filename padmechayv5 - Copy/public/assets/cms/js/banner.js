$('#origin_link').keyup(function (event) {
        let value = $(this).val()
       $.ajax({
            url : base_url + '/api/aff_link' ,
            type : 'POST',
            dataType : "json",
            data : {
                link : value,
                utm_source : 'Banner'
            },
            success : function(response) {
                $('#url').val(response.result)
            }
       });
});
//Datatable
var listBannerTableShopee = $('#list_banner_shopee').DataTable({

})

// var listBannerTable = $('#list_banner').DataTable({
//     pageLength: 20
// });

//End datatable
$('.action-select').selectpicker();
$('.type-select').selectpicker();

$('#list_banner_shopee tbody').on( 'click', 'tr', function () {
    $(this).toggleClass('selected');
} );

//Action
$(document).ready(function () {
    $('.btn-action').click(function (e) {
        // e.preventDefault();
        let actionId = $('.action-select  option:selected').val();
        let urlAjax = base_url + "/cms/config/banner/addAjax";
        if(actionId){
            var id_list = $.map(listBannerTableShopee.rows('.selected').nodes(), function (item) {
                let sycn_id = $(item).data('id');
                let src = $(item).data('src');
                let url = $(item).data('url');
                let affLink = $(item).data('aff');
                let title = $(item).data('title');
                let type = $(item).find(".type-select option:selected").val();
                if(type == 0){
                    swal.fire("Hãy chọn kiểu banner", "", "error");
                }else{
                    let data ={
                        'sync_id' : sycn_id,
                        'ecom_id' : 1,
                        'url' : affLink,
                        'origin_link' : url,
                        'src' : src,
                        'alt' : title,
                        'title' : title,
                        'type' : type
                    };
                    $.ajax({
                        url : urlAjax,
                        type : "POST",
                        dataType : "json",
                        data : data,
                        success : function (response) {
                            if(response.success){
                                toastr.success("Thêm thành công banner: " + title)

                            }else{
                                toastr.error("Đã có lỗi xảy ra");
                            }
                        }
                    })
                }
            });

        }else{
            swal.fire("Hãy chọn hành động", "", "error");
        }
    })
})


