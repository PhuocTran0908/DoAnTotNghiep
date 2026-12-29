function generatePassword() {
    var length = 16,
        charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()",
        retVal = "";
    for (var i = 0, n = charset.length; i < length; ++i) {
        retVal += charset.charAt(Math.floor(Math.random() * n));
    }
    return retVal;
}

function checkEmail(email) {
    var str = /^[a-zA-Z0-9.]+@[a-zA-Z0-9]+\.[a-zA-Z0-9]/;
    // var findDot =
    return str.test(email);
}

$('.generate-password').click(function () {
    let password = generatePassword();
    $('#password').val(password)
})

$('.button-submit-reset').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    
    let password = $('#password').val();
    let repassword = $('#confirm_password').val();
    
    if (password == '') {
        swal.fire("Bạn chưa nhập mật khẩu", "", "error");
        return false;
    } else {
        if (password.length < 6) {
            swal.fire("Mật khẩu tối thiểu 6 ký tự", "", "error");
            return false;
        }
        if (password.length > 255) {
            swal.fire("Mật khẩu không được nhập quá 255 ký tự", "", "error");
            return false;
        }
    }

    if (repassword == '' || repassword != password) {
        swal.fire("Mật khẩu xác nhận không hợp lệ", "", "error");
        return false;
    }

    $this.addClass('kt-spinner');

    let data = {
        'password': password
    }

    $.ajax({
        url: urlReset,
        dataType: 'json',
        method: 'POST',
        data: data,
        success: function (response) {
            if (response.success) {
                toastr.success('Đổi mật khẩu thành công')
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListAdmin;
                    }, 1000)
                }
                else{
                    location.reload();
                }
            } else {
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
    })
});

$('.button-submit').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let url;

    let name = $('#name').val();
    let email = $('#email').val();
    let avatar = $('#image').val();
    let department = $('.select-department option:selected').val();
    let password = $('#password').val();
    let repassword = $('#confirm_password').val();

    if (name == '') {
        swal.fire("Bạn chưa nhập Họ tên", "", "error");
        return false;
    } else {
        if (name.length > 255) {
            swal.fire("Họ tên không được nhập quá 255 ký tự", "", "error");
            return false;
        }
    }

    if (email == '') {
        swal.fire("Bạn chưa nhập Email", "", "error");
        return false;
    } else {
        if (!checkEmail(email)) {
            swal.fire("Email không hợp lệ", "", "error");
            return false;
        } else {
            if (email.length > 255) {
                swal.fire("Email không được nhập quá 255 ký tự", "", "error");
                return false;
            }
        }
    }

    if (password != '' && (repassword == '' || repassword != password)) {
        swal.fire("Mật khẩu xác nhận không hợp lệ", "", "error");
        return false;
    }

    if (type != 'edit') {
        if (password == '') {
            swal.fire("Bạn chưa nhập mật khẩu", "", "error");
            return false;
        } else {
            if (password.length > 255) {
                swal.fire("Mật khẩu không được nhập quá 255 ký tự", "", "error");
                return false;
            }
        }

        if (repassword == '' || repassword != password) {
            swal.fire("Mật khẩu xác nhận không hợp lệ", "", "error");
            return false;
        }
    }

    $this.addClass('kt-spinner');
    if (type === "edit") {
        url = urlEditAdmin;
    } else {
        url = urlCreateAdmin;
    }

    let data = {
        'name': name,
        'email': email,
        'avatar': avatar,
        'department': department,
        'password': password
    }

    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: data,
        success: function (response) {
            if (response.success) {
                if (type === 'edit') {
                    toastr.success('Cập nhật thành công')
                } else {
                    if (status == 'published') {
                        toastr.success('Đăng thành công');
                    } else if (status == 'draft') {
                        toastr.success('Lưu nháp thành công');
                    }
                }
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListAdmin;
                    }, 1000)
                }
            } else {
                // if(type === 'edit'){
                //     toastr.error('Không có gì thay đổi để cập nhật');
                // }else{

                if (response.message != '') {
                    swal.fire(response.message, "", "error");
                } else {
                    toastr.error('Đã có lỗi xảy ra');
                }
                // }
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            toastr.error('Đã có lỗi xảy ra');
            console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
        }, complete: function () {
            $this.removeClass('kt-spinner');
        }
    })
});

$('.js-change-status').click(function () {
    let $this = $(this)
    let status = $this.data('key');

    if (status == 1) {
        txtStatus = 'Tắt kích hoạt';
    } else {
        txtStatus = 'Kích hoạt';
    }

    swal.fire("Mật khẩu không được nhập quá 255 ký tự", "", "error");

    swal.fire({
        title: 'Bạn muốn chuyển sang trạng thái ' + txtStatus,
        text: "",
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xác nhận',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function (result) {
            if (result.value) {

                let url = $this.data('url');
                let id = $this.data('id');

                $.ajax({
                    url: url,
                    dataType: 'json',
                    method: 'POST',
                    data: {id: id},
                    success: function (response) {
                        if (response.success) {
                            if (response.status == 1) {
                                txt = 'Hoạt động';
                                $this.removeClass('text-danger');
                            } else {
                                txt = 'Không hoạt động';
                                $this.addClass('text-danger');
                            }

                            $this.text(txt);
                        } else {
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
                })
            } else if (result.dismiss === 'cancel') {

            }
        }
    );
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
            let is_role = $this.parents('tr').find('.is-name').text();
            $.ajax({
                url: url,
                data: {id: id, role_current: is_role},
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

$('.js-setRole').change(function () {
    let $this = $(this)
    swal.fire({
        title: 'Bạn có chắc chắn?',
        text: "",
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xác nhận',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function (result) {
        if (result.value) {
            let url = $this.data('url');
            let id = $this.val();
            let is_role = $this.parents('tr').find('.is-name').text();
            let is_role_current = $this.parents('tr').find('.is-name').data('id');
            $.ajax({
                url: url,
                data: {id: id, role_current: is_role},
                dataType: 'json',
                method: 'Post',
                success: function (response) {
                    if (response.success) {
                        window.location.reload();
                    }else
                    {
                        if (response.message != '') {
                            swal.fire(response.message, "", "error");
                            if(response.status_per == false)
                            {
                                if(!is_role_current)
                                {
                                    is_role_current = 0;
                                }

                                $this.find('option[value='+is_role_current+']').prop('selected', true);
                            }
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
            // $this.select();
        }
    });
});

//pêr
function clickOutside(parent, isHide) {
    var $win = $(window); // or $box parent container
    var $box = $(parent);
    $win.on("click.Bst", function (event) {
        if ($box.has(event.target).length == 0 && !$box.is(event.target)) {
            $(isHide).slideUp();
        } else {
        }
    });
}

let arrRole = {};

$('.show-roles').click(function () {
    var htmlRole = $('#role-list').html();
    $('.roles').html('');
    $(this).parent().find('.roles').html(htmlRole).slideDown();
});

clickOutside('.show-roles', '.roles');

$('body').on('click', '.select-role', function (k, value) {
    let title = $(this).parents('.select-per').data('title');
    let name = $(this).parents('.select-per').data('name');
    let role = $(this).data('id');

    var htmlAddPer = $('#temp-addPer').html();
    var isAppend = false;
    var indexRole = 0;

    if ($('.js-addPer .js-box-addPer').length == 0) {
        $('.js-addPer').html(htmlAddPer);
        $('.js-name-role').append(role);
    } else {
        var checkArrRole = [];
        $('.js-addPer .js-box-addPer').each(function (e) {
            var checkRole = $(this).find('.js-name-role').text();
            checkArrRole.push(checkRole);
        });

        if ($.inArray(role, checkArrRole) !== -1) {
            isAppend = false;
            indexRole = $(this).index();
        } else {
            $('.js-addPer').append(htmlAddPer);
            indexRole = $('.js-addPer .js-box-addPer').length - 1;
            $('.js-box-addPer').eq(indexRole).find('.js-name-role').append(role);
        }
    }

    let htmlLi = '<li class="select2-selection__choice per-item" title="" data-select2-id="">';
    htmlLi += '<span class="select2-selection__choice__remove js-remove-per" data-id="" role="presentation">×</span>';
    htmlLi += '<span class="name-permision">' + title + '</span>';
    htmlLi += '</li>';
    if (arrRole[role] != undefined) {
        if (arrRole[role].indexOf(name) == -1) {
            arrRole[role].push(name);
            $('.js-box-addPer').eq(indexRole).find('.js-root-permission').append(htmlLi);
        }
    } else {
        arrRole[role] = [name];
        $('.js-box-addPer').eq(indexRole).find('.js-root-permission').append(htmlLi);
    }

    $('.js-addPer').removeClass('hidden');
});

$('.perbutton-submit').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let url;

    $.ajax({
        url: urlCreateAdmin,
        dataType: 'json',
        method: 'POST',
        data: {arrPer: arrRole},
        success: function (response) {
            if (response.success) {
                if (type === 'edit') {
                    toastr.success('Cập nhật thành công');
                    location.reload();
                } else {
                    if (status == 'published') {
                        toastr.success('Đăng thành công');
                    } else if (status == 'draft') {
                        toastr.success('Lưu nháp thành công');
                    }
                }
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListAdmin;
                    }, 1000)
                }
            } else {
                // if(type === 'edit'){
                //     toastr.error('Không có gì thay đổi để cập nhật');
                // }else{

                if (response.message != '') {
                    swal.fire(response.message, "", "error");
                } else {
                    toastr.error('Đã có lỗi xảy ra');
                }
                // }
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            toastr.error('Đã có lỗi xảy ra');
            console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
        }, complete: function () {
            $this.removeClass('kt-spinner');
        }
    })
});

$('body').on('click', '.js-remove-per', function (k, value) {
    let $this = $(this);
    let role = $this.parents('.root-role').data('role');
    let url = $this.parents('.root-role').data('url');
    let id = $this.data('id');
    if (id != '') {
        $.ajax({
            url: url,
            dataType: 'json',
            method: 'POST',
            data: {role: role, id: id},
            success: function (response) {
                if (response.success) {
                    toastr.success('Xóa quyền thành công');
                    $this.parent('.per-item').remove();
                } else {
                    // if(type === 'edit'){
                    //     toastr.error('Không có gì thay đổi để cập nhật');
                    // }else{

                    if (response.message != '') {
                        swal.fire(response.message, "", "error");
                    } else {
                        toastr.error('Đã có lỗi xảy ra');
                    }
                    // }
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error('Đã có lỗi xảy ra');
                console.log(textStatus + ": " + jqXHR.status + " " + errorThrown);
            }, complete: function () {
                $this.removeClass('kt-spinner');
            }
        });
    } else {
        let getRole = $this.parents('.js-box-addPer').find('.js-name-role').text();
        let getIndex = $this.parent('.per-item').index();
        arrRole[getRole].splice(getIndex, 1);
        $this.parent('.per-item').remove();

    }
});

$('.btn-submit-role').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let url;

    let name = $('#name').val();

    if (name == '') {
        swal.fire("Bạn chưa nhập Chức vụ", "", "error");
        return false;
    } else {
        if (name.length > 255) {
            swal.fire("Chức vụ không được nhập quá 255 ký tự", "", "error");
            return false;
        }
    }

    $this.addClass('kt-spinner');
    if (type === "edit") {
        url = urlEditAdmin;
    } else {
        url = urlCreateAdmin;
    }

    let data = {
        'name': name
    }

    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: data,
        success: function (response) {
            if (response.success) {
                if (type === 'edit') {
                    toastr.success('Cập nhật thành công')
                } else {
                    if (status == 'published') {
                        toastr.success('Đăng thành công');
                    } else if (status == 'draft') {
                        toastr.success('Lưu nháp thành công');
                    }
                }

                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListAdmin;
                    }, 1000)
                }
            } else {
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
    })
});

$('.js-delete-role').click(function () {
    let $this = $(this)
    swal.fire({
        title: 'Khi bạn xóa chức vụ này, những người giữ quyền thuộc về chức vụ này sẽ không thể thao tác (mất quyền). Bạn có chắc chắn?',
        text: "",
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xác nhận',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function (result) {
        if (result.value) {
            let url = $this.data('url');
            let id = $this.data('id');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: url,
                data: {id: id},
                dataType: 'json',
                method: 'post',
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

$('.btn-submit-department').click(function () {
    let status = $(this).data('status');
    let type = $(this).data('type');
    let event = $(this).data('event');
    let $this = $(this);
    let url;

    let name = $('#name').val();

    if (name == '') {
        swal.fire("Bạn chưa nhập tên", "", "error");
        return false;
    } else {
        if (name.length > 255) {
            swal.fire("Tên không được nhập quá 255 ký tự", "", "error");
            return false;
        }
    }

    $this.addClass('kt-spinner');

    if (type === "edit") {
        url = urlEditAdmin;
    } else {
        url = urlCreateAdmin;
    }

    let data = {
        'name': name
    }

    $.ajax({
        url: url,
        dataType: 'json',
        method: 'POST',
        data: data,
        success: function (response) {
            if (response.success) {
                if (type === 'edit') {
                    toastr.success('Cập nhật thành công')
                } else {
                    if (status == 'published') {
                        toastr.success('Đăng thành công');
                    } else if (status == 'draft') {
                        toastr.success('Lưu nháp thành công');
                    }
                }

                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListAdmin;
                    }, 1000)
                }
            } else {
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
    })
});

$('.js-delete-department').click(function () {
    let $this = $(this)
    swal.fire({
        title: 'Bạn có chắc muốn xóa dữ liệu này?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xác nhận',
        cancelButtonText: 'Huỷ',
        reverseButtons: true
    }).then(function (result) {
        if (result.value) {
            let url = $this.data('url');
            let id = $this.data('id');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: url,
                data: {id: id},
                dataType: 'json',
                method: 'post',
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
