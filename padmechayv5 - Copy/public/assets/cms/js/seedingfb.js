$('button.add-block-fbcmt').click(function () {
    counterItem++;
    var html = null;
    html = `
        <div class="col-md-4 item-image-block" data-id="${counterItem}">
            <div class="border p-2">
                <div class="form-group">
                    <label>Tên fb</label>
                    <input type="text" id="name-fb-${counterItem}" name="image_alt" class="form-control" placeholder="Tên facebook">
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
                    <label>Nội dung</label>
                    <input type="text" id="content-${counterItem}" name="image_alt" class="form-control" placeholder="Nội dung">
                </div>
                <div class="form-group">
                    <label>Like</label>
                    <input type="number" id="like-${counterItem}" name="image_alt" class="form-control" placeholder="Lượt thích">
                </div>

                <div class="form-group">
                    <label>Thời gian</label>
                    <input type="text" id="time-${counterItem}" name="image_title" class="form-control" placeholder="Thời gian">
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
        let name = $(`#name-fb-${i}`).val();
        let image = $(`#image-${i}`).val();
        let content = $(`#content-${i}`).val();
        let like = $(`#like-${i}`).val();
        let time = $(`#time-${i}`).val();
        obj = {
            'name': name,
            'image': image,
            'content': content,
            'like': like,
            'time': time
        }
        result.push(obj);
    }
    return JSON.stringify(result);
}

$('.button-submit').click(function (e) {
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
    let seedingContent = {
        'total_like' : $('#seeding_count_like').val(),
        'total_comment': $('#seeding_count_comment').val(),
        'data' : getAllData()
    }
    let dataSeeding = {
        'seeding_title': $("#seeding_title").val(),
        'post_content': $('#post_content').val(),
        'post_member': $('#post_member').val(),
        'seeding_content': JSON.stringify(seedingContent)
    }
    // Add loading icon
    $this.addClass('kt-spinner');
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        data: dataSeeding,
        error: function () {
            toastr.error('Đã có lỗi xảy ra')
        },
        success: function (response) {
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
                    setTimeout(function () {
                        window.location.href = urlListSeeding;
                    }, 1000)
                }
            } else {
                toastr.error('Đã có lỗi xảy ra')
            }
        },
        complete: function () {
            //Remove loading icon
            $this.removeClass('kt-spinner');
        }
    })

})
