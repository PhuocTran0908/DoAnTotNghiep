// $(".item-title").on('keyup',function () {
//     let val = $(this).val();
//     if (val.length > 0){
//         $(this).closest('.card').find('.item-block-text').text(val)
//     }else{
//         $(this).closest('.card').find('.item-block-text').text("Không có tiêu đề")
//     }
// })
$('.remove-item-slide').click(function (e) {
    e.preventDefault()
    $(this).closest('.item-slide-block').remove()
})
$('.btn-add-item').click(function () {
    let length = $('.card').length + 1;
    let temp = $('#temp_slides').html();
    temp = temp.replace(/_KEY_/g, length);
    temp = temp.replace(/_SORT_/g, length);
    $('#slides-block').append(temp);
    $('.lfm-upload-image').filemanager('image');
    
    if($('#item_slide_desc_1').length > 0)
    {
        CKEDITOR.replace('item_slide_desc_'+length, options);
    }
});
$('#data_id').select2({
    placeholder: "Chọn.."
});
$('.dd').nestable({
    maxDepth: 1
});
$('.dd').on('change', function () {
    // let data = $('.dd').nestable('serialize');
    // console.log(data)
});
$('#data_id').on('select2:select', function (e) {
    var data = e.params.data;
    let html = `
       <li class="dd-item dd3-item position-relative" data-id="${data.id}">
            <div class="dd-handle dd3-handle">Drag</div>
            <div class="dd3-content">${data.text}</div>
            <div class="close-dd position-absolute" data-id="${data.id}"><i class="fas fa-times"></i></div>
        </li>
    `;
    let htmlItem;
    if (type == 'product') {
        htmlItem = `
            <div class="col-md-3 mt-2">
                <div class="block-item-${data.id} border p-3" data-id="${data.id}">
                    <form id="form-block-item-${data.id}">
                          <div class="form-group">
                                <label>Gắn nút cho sản phẩm <strong>${data.text}</strong></label>
                                <div class="kt-checkbox-list">
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="new">Mới
                                        <span></span>
                                    </label>
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="hot">Hot
                                        <span></span>
                                    </label>
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="selling">Bán chạy
                                        <span></span>
                                    </label>
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="highlight">Nổi bật
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        `;
    }else if (type == 'post'){
        htmlItem = `
            <div class="col-md-3 mt-2">
                <div class="block-item-${data.id} border p-3" data-id="${data.id}">
                    <form id="form-block-item-${data.id}">
                          <div class="form-group">
                                <label>Gắn nút cho bài viết <strong>${data.text}</strong></label>
                                <div class="kt-checkbox-list">
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="new">Mới
                                        <span></span>
                                    </label>
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="hot">Xem nhiều
                                        <span></span>
                                    </label>
                                    <label class="kt-checkbox kt-checkbox--brand">
                                        <input type="checkbox" name="badgeItem" value="highlight">Nổi bật
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        `;
    }
    $('.list-item-block').append(htmlItem)
    $('.dd-list').first().append(html);

});
$('#data_id').on('select2:unselect', function (e) {
    var data = e.params.data;
    $(`.dd-item*[data-id="${data.id}"]`).remove()
});
$('.close-dd').click(function () {
    let $this = $(this);
    let id = $this.data('id');
    $(`.dd-item*[data-id="${id}"]`).remove()
    $(`.block-item-${id}`).parent().fadeOut().remove()
    let selectValue = $('#data_id').val();
    let key = selectValue.indexOf(id.toString())
    delete selectValue[key];
    $('#data_id').val(selectValue);
    $('#data_id').trigger('change.select2');
})
