// Ask user when leave page
$(window).bind('beforeunload', function(){
    return 'Are you sure you want to leave?';
});
$('#tag_title').keyup(function () {
    let title = $(this).val();
    $('#tag_slug').val(ChangeToSlug(title));
});
$('.button-submit').click(function () {
    let type = $(this).data('type');
    let $this = $(this);
    let url;
    $this.addClass('kt-spinner');
    if(type === "edit"){
        url = urlEditTag;
    }else{
        url = urlCreateTag;
    }
    let datatag = {
        'tag_title': $('#tag_title').val(),
        'tag_slug': $('#tag_slug').val(),
        'tag_content': CKEDITOR.instances['tag_content'].getData()
    }
    let dataMeta = {
        'meta_title': $('#meta_title').val(),
        'meta_key': $('#meta_key').val(),
        'meta_description': $('#meta_description').val(),
        'banner_pc' : $('#banner_pc').val(),
        'banner_mobile' : $('#banner_mobile').val()
    }
    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: {
            'tag': datatag,
            'meta': dataMeta
        }, success: function (response) {
            if(response.success){
                if(type === 'edit'){
                    toastr.success('Cập nhật thành công')
                }else{
                    toastr.success('Đăng thành công');
                }
            }else{
                if(type === 'edit'){
                    toastr.error('Không có gì thay đổi để cập nhật');
                }else{
                    toastr.error('Đã có lỗi xảy ra');
                }
            }
        },complete: function () {
            $this.removeClass('kt-spinner');
            if('edit' === !type){
                $this.addClass('disabled');
                $this.attr('disabled',true);
            }
        }
    })
})
