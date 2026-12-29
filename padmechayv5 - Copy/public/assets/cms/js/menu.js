$(".dd").nestable({
    maxDepth: 3,
});

// $('.dd').on('change', function() {
//     var data = $(this).nestable('serialize');
//     console.log(data)
// });
$("#menu_position").select2({
    placeHolder: "Chọn vị trí Menu",
});
$(".checkall").change(function () {
    let $this = $(this);
    if (this.checked) {
        $this
            .parent()
            .parent()
            .parent()
            .find(".kt-checkbox-list")
            .find(":checkbox")
            .prop("checked", true);
    } else {
        $this
            .parent()
            .parent()
            .parent()
            .find(".kt-checkbox-list")
            .find(":checkbox")
            .prop("checked", false);
    }
});

$(".btn-add").click(function () {
    let $this = $(this);
    let list = $(this)
        .parent()
        .parent()
        .find(".kt-checkbox-list")
        .find(":checkbox:checked");
    let typeCustom = $this.data("type");
    if (typeCustom === "custom") {
        let block = $("#custom");
        let link = block.find("#custom_link").val();
        let name = block.find("#name_link").val();
        let html = `
            <li class="dd-item dd3-item" data-id="" data-title="${name}" data-url="${link}" data-type="${typeCustom}">
                <div class="dd-handle dd3-handle">Drag</div>
                <div class="dd3-content">${name}</div>
                <div class="remove-item-menu"><i class="fas fa-times"></i></div>
            </li>
        `;
        $(".dd-list").first().append(html);
        block.find("#custom_link").val("");
        block.find("#name_link").val("");
    }
    if (list.length > 0) {
        for (let i = 0; i < list.length; i++) {
            let checkbox = list[i];
            let id = checkbox.value;
            let url;
            let type = $this.data("type");
            if (type === "category") {
                url = urlGetInfoCategory;
            } else if (type === "post") {
                url = urlGetInfoPost;
            } else if (type === "tag") {
                url = urlGetInfoTag;
            }
            $.ajax({
                url: url,
                method: "post",
                dataType: "json",
                data: {
                    id: id,
                },
                success: function (response) {
                    if (response.success) {
                        let id, title, url;
                        if (type === "category") {
                            id = response.data.category_id;
                            title = response.data.category_title;
                            url = response.data.category_url;
                        } else if (type === "post") {
                            id = response.data.post_id;
                            title = response.data.post_title;
                            url = response.data.post_url;
                        } else if (type === "tag") {
                            id = response.data.tag_id;
                            title = response.data.tag_title;
                            url = response.data.tag_url;
                        }
                        let html = `
                           <li class="dd-item dd3-item" data-id="${id}" data-title="${title}" data-url="${url}" data-type="${type}">
                                <div class="dd-handle dd3-handle">Drag</div>
                                <div class="dd3-content">${title}</div>
                                <div class="remove-item-menu"><i class="fas fa-times"></i></div>
                            </li>
                        `;
                        $(".dd-list").first().append(html);
                    }
                },
            });
        }
        $this
            .parent()
            .parent()
            .parent()
            .find(".kt-checkbox-list")
            .find(":checkbox")
            .prop("checked", false);
        $this.parent().find(":checkbox").prop("checked", false);
    } else {
        return false;
    }
});

$(".btn-save").click(function () {
    let $this = $(this);
    let menuData = $(".dd").nestable("serialize");
    if (menuData.length > 0) {
        // add spiner
        $this.addClass("kt-spinner");
        let type = $this.data("type");
        let menuTitle = $("#menu_title").val();
        let menuLang = $("#language").val();
        let status = $this.data("status");
        let is_main_menu = document.getElementById("is_main_menu").checked ? $("#is_main_menu").val():'0';
        let menu_position = $("#menu_position").val();
        let url;
        if (type === "create") {
            url = urlCreateMenu;
        } else {
            url = urlEditMenu;
        }

        if (menuTitle == "") {
            swal.fire(
                "Bạn phải nhập tất cả những trường có dấu (*)",
                "",
                "error"
            );
            return false;
        }

        let data = {
            menu_title: menuTitle,
            menu_data: JSON.stringify(menuData),
            menu_status: status,
            is_main_menu: is_main_menu,
            menu_position: menu_position,
            language: menuLang,
        };
        $.ajax({
            url: url,
            method: "post",
            dataType: "json",
            data: data,
            success: function (response) {
                if (response.success) {
                    if (type === "edit") {
                        toastr.success("Cập nhật thành công");
                        console.log(menuData);
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                    } else {
                        if (status == "published") {
                            toastr.success("Đăng thành công");
                        } else if (status == "draft") {
                            toastr.success("Lưu nháp thành công");
                        }
                    }
                } else {
                    toastr.error("Đã có lỗi xảy ra");
                }
            },
            complete: function () {
                //Remove loading icon
                $this.removeClass("kt-spinner");
                if (type !== "edit") {
                    $this.addClass("disabled");
                    $this.attr("disabled", true);
                }
            },
        });
    } else {
        toastr.warning("Hãy thêm Menu trước khi lưu");
    }
});

var selectMenu;
// Edit item
$(".dd3-content").click(function () {
    let parent = $(this).closest(".dd-item");
    selectMenu = parent;
    let name = parent.data("title");
    let url = parent.data("url");
    $("#modalEditMenu").find(".name-menu").val(name);
    $("#modalEditMenu").find(".url-menu").val(url);
    $("#modalEditMenu").modal("show");
});

$(".btn-save-item-menu").click(function () {
    let name = $("#modalEditMenu").find(".name-menu").val();
    let url = $("#modalEditMenu").find(".url-menu").val();
    selectMenu.data("url", url);
    selectMenu.data("title", name);
    selectMenu.find(".dd3-content").first().text(name);
    toastr.success("Cập nhật thành công");
    $("#modalEditMenu").modal("hide");
});

$(".btn-delete-item-menu").click(function () {
    selectMenu.remove();
    toastr.success("Xoá thành công");
    $("#modalEditMenu").modal("hide");
});

$(document).on("click", ".remove-item-menu", function () {
    let $this = $(this);
    $(this).parent().remove();
});
