$('button.add-block-seeding').click(function() {
    counterItem++;
    var html = null;
    html = `
        <div class="col-md-4 item-image-block" data-id="${counterItem}">
            <div class="border p-2">

                <div class="form-group">
                    <label>Tên</label>
                    <input type="text" id="name-${counterItem}" name="image_alt" class="form-control" placeholder="Tên">
                </div>
                <div class="form-group">
                    <div id="image-${counterItem}-preview" class="text-center preview-image"></div>
                    <div class="input-group">
                           <span class="input-group-btn">
                              <a data-input="image-${counterItem}" data-preview="image-${counterItem}-preview"
                                 class="btn lfm-upload-image btn-primary">
                                    <i class="flaticon-upload"></i>
                              </a>
                           </span>
                        <input id="image-${counterItem}" class="form-control" type="text" name="image"
                               placeholder="Hình ảnh đại diện">
                    </div>
                </div>
                <div class="form-group">
                    <label>Tiêu đề ảnh đại diện</label>
                    <input type="text" id="title-image-${counterItem}" name="image_alt" class="form-control" placeholder="Tiêu đề ảnh đại diện">
                </div>
                <div class="form-group">
                    <label>Alt ảnh đại diện</label>
                    <input type="text" id="image-alt-${counterItem}" name="image_alt" class="form-control" placeholder="Alt ảnh đại diện">
                </div>
                <div class="form-group">
                    <label>Họ tên khách hàng</label>
                    <input type="text" id="fullname-${counterItem}" name="image_alt" class="form-control" placeholder="Alt ảnh đại diện">
                </div>
                <div class="form-group">
                    <label>Thông tin khách hàng</label>
                    <input type="text" id="info-${counterItem}" name="image_alt" class="form-control" placeholder="Alt ảnh đại diện">
                </div>


                <div class="form-group">
                    <label>Nội dung mua hàng</label>
                    <input type="text" id="content-${counterItem}" name="image_alt" class="form-control" placeholder="Nội dung">
                </div>

                 <div class="form-group">
                    <label>Thời gian mua</label>
                    <input type="text" id="time-buy-${counterItem}" name="image_title" class="form-control" placeholder="Thời gian">
                </div>
            </div>
        </div>
    `;
    $(this).parent().before(html);
    $('.lfm-upload-image').filemanager('image');
});

function getAllData() {
    let length = $('.item-image-block').length;
    let result = [];

    for (let i = 1; i <= length; i++) {
        var obj;

        let name = $(`#name-${i}`).val();
        let image = $(`#image-${i}`).val();
        let titleImage = $(`#title-image-${i}`).val();
        let altImage = $(`#image-alt-${i}`).val();
        let fullName = $(`#fullname-${i}`).val();
        let info = $(`#info-${i}`).val();
        let content = $(`#content-${i}`).val();
        let timeBuy = $(`#time-buy-${i}`).val();
        obj = {
            'name': name,
            'image': image,
            'titleImage': titleImage,
            'altImage': altImage,
            'fullName': fullName,
            'info': info,
            'content': content,
            'timeBuy': timeBuy
        }

        result.push(obj);
    }
    return JSON.stringify(result);
}
$('.button-submit').click(function(e) {
    e.preventDefault();
    let $this = $(this);
    let type = $this.data('type')
    let event = $this.data('event');
    let status = $this.data('status')
    let url;
    if (type === 'edit') {
        url = urlEditSeeding
    } else {
        url = urlCreateSeeding
    }
    let dataSeeding = {
            'seeding_title': $("#seeding_title").val(),
            'seeding_type' : 'default',
            'seeding_content': getAllData(),
            'seeding_status' : status
        }
        // Add loading icon
    $this.addClass('kt-spinner');
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        data: dataSeeding,
        error: function() {
            toastr.error('Đã có lỗi xảy ra')
        },
        success: function(response) {
            if (response.success) {
                if (type === 'edit') {
                    toastr.success('Cập nhật thành công');
                } else {
                    if (status == 'published') {
                        toastr.success('Đăng thành công');
                    } else if (status == 'draft') {
                        toastr.success('Lưu nháp thành công');
                    }
                }
                if (event === "save-out") {
                    setTimeout(function() {
                        window.location.href = urlListSeeding;
                    }, 1000)
                }
            } else {
                toastr.error('Đã có lỗi xảy ra')
            }
        },
        complete: function() {
            //Remove loading icon
            $this.removeClass('kt-spinner');
            // if(type !== "edit") {
            //     $this.addClass('disabled');
            //     $this.attr('disabled', true);
            // }
        }
    })

})
