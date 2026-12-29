$('.button-submit').click(function (e) {

    e.preventDefault();

    if ($('#footer_title').val().length == 0){

        toastr.error('Hãy nhập đầy đủ thông tin')

        return false;

    }

    let isMain = 0

    if ($('#is_main_footer:checked').val()){

        isMain = $('#is_main_footer:checked').val()

    }

    let $this = $(this);

    let type = $this.data('type')

    let event = $this.data('event');

    let url;

    if(type === 'edit'){

        url = urlEditFooter

    }else{

        url = urlCreateFooter;

    }

    let status = $(this).data('status');

    let dataFooter = {

        'column_1' : {

            'title_col_1' : $('#title_col_1').val(),

            // 'content_col_1' : CKEDITOR.instances['content_col_1'].getData()

        },

        'column_2' : {

            'title_col_2' : $('#title_col_2').val(),

            'address_col_2' : $('#address_col_2').val(),

            'address2_col_2' : $('#address2_col_2').val(),

            'hotline_col_2' : $('#hotline_col_2').val(),

            'phone_col_2' : $('#phone_col_2').val(),

            'zalo_col_2' : $('#zalo_col_2').val(),

            'email_address_col_2' : $('#email_address_col_2').val(),

            'time_work_col_2' : $('#time_work_col_2').val(),

            'tax_code_col_2' : $('#tax_code_col_2').val(),

            'fax_col_2' : $('#fax_col_2').val(),

            // 'content_col_2' : CKEDITOR.instances['content_col_2'].getData()

        },

        'column_3' : {

            'title_col_3' : $('#title_col_3').val(),

            // 'content_col_3' : CKEDITOR.instances['content_col_3'].getData()

        },

        'column_4' : {

            'title_col_4' : $('#title_col_4').val(),

            // 'content_col_4' : CKEDITOR.instances['content_col_4'].getData()

        },
        'social' : {

            'check_facebook' : $('#check_facebook').prop("checked"),

            'check_messenger' : $('#check_messenger').prop("checked"),

            'check_zalo' : $('#check_zalo').prop("checked"),

            'check_youtube' : $('#check_youtube').prop("checked"),

            'check_instagram' : $('#check_instagram').prop("checked"),

            'check_tiktok' : $('#check_tiktok').prop("checked"),

        },

        'copyright' : CKEDITOR.instances['copyright'].getData()

    }
    // Add loading icon

    $this.addClass('kt-spinner');

    $.ajax({

        url: url ,

        method : 'POST',

        dataType: 'json',

        data : {

            'footer_status' : status,

            'footer_title' : $('#footer_title').val(),

            'footer_background' : $('#footer_background').val(),

            'is_main_footer' : isMain,

            'footer_data'  : JSON.stringify(dataFooter)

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

                        window.location.href = urlListFooter;

                    },1000)

                }

            }else{

                toastr.error('Đã có lỗi xảy ra')

            }

        },complete : function (){

            $this.removeClass('kt-spinner');

        }

    })



})

