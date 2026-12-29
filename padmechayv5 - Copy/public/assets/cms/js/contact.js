$('.button-submit').click(function (e) {
    e.preventDefault();
    let $this = $(this);
    let event = $this.data('event');
    let url = urlEditContact;
    let note = $('#note_admin').val();
    // Add loading icon
    $this.addClass('kt-spinner');
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        data: {
            'note_admin' : note
        },
        error: function () {
            toastr.error('Đã có lỗi xảy ra')
        }, success: function (response) {
            if (response.success) {
                toastr.success('Cập nhật thành công');
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListContact;
                    }, 1000)
                }
            } else {
                toastr.error('Đã có lỗi xảy ra')
            }
        }, complete: function () {
            $this.removeClass('kt-spinner');
        }
    })
})
