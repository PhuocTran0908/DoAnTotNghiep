if ($("#content_intro_ck").length > 0) {
    CKEDITOR.instances.content_intro_ck.on("change", function () {
        let data = CKEDITOR.instances.content_intro_ck.getData();
        $("#content_intro").val(data);
    });
}

$(document).on("click", ".remove-item-list-image", function () {
    let id = $(this).data("id");
    $(this).parent().parent().remove();

    $(".item-image-block").each(function (k, item) {
        k++;
        $(this).attr("datd-id", k);
        $(this).find(".remove-item-list-image").attr("data-id", k);
        $(this)
            .find(".preview-image")
            .attr("id", "image-" + k + "-preview");
        $(this)
            .find(".lfm-upload-image")
            .attr("data-input", "image-" + k)
            .attr("data-preview", "image-" + k + "-preview");
        $(this)
            .find('input[name="image"]')
            .attr("id", "image-" + k);
        $(this)
            .find('input[name="image_alt"]')
            .attr("id", "image-alt-" + k);
        $(this)
            .find('input[name="image_title"]')
            .attr("id", "image-title-" + k);
        $(this)
            .find('input[name="image_url"]')
            .attr("id", "image-url-" + k);
    });
});
$(".button-submit").click(function () {
    let isSaveOut = "default";
    isSaveOut = $(this).data("event");
    $("#eventInput").val(isSaveOut);
    // Add loading icon
    $(this).addClass("kt-spinner");
});

$("body").on("click", ".btn-test", function () {
    // getFeature();
    // Add loading icon
    /*let startItem = $('.card').length;
    let result = [];
    let mediaData, imagecorner;
    let data = [];
    mediaData = getAllImage('image');
    imagecorner = getAllImageCorner();

    for (let i = 1;i <= startItem;i++){
        let dataRaw = $(`#form-item-${i}`).serializeArray();
        if (dataRaw.length > 0){
            
            if($('#item_slide_desc_'+i).length > 0)
            {
                let item_slide_desc = CKEDITOR.instances['item_slide_desc_'+i].getData();
            }
            
            let item = {};
            dataRaw.forEach(value => {
                let name = value.name;
                item[name] = value.value;
                if($('#item_slide_desc_'+i).length > 0 && name == 'item_slide_desc')
                {
                    item['item_slide_desc'] = item_slide_desc;
                }
                else{
                    item[name] = value.value;
                }
            });
            data.push(item)
        }
    }*/

    let result = getPrice();
    console.log(result);
});

$("#product").select2({
    placeHolder: "Chọn",
});
$("#gallery").select2({
    placeHolder: "Chọn",
});
$("#form-module").submit(function () {
    let startItem = $(".card").length;
    let result = [];
    var module_name = $('input[name="module_name"]').val();
    if (module_name == "") {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }
    // Add loading icon
    $(this).addClass("kt-spinner");

    if (
        layout == "slides" ||
        layout == "domain" ||
        layout == "convert" ||
        layout == "tab_input"
    ) {
        if (isType) {
            let data = $(".dd").nestable("serialize");
            if (data.length > 0) {
                data.forEach((item) => {
                    let id = item.id;
                    let form = $(`#form-block-item-${id}`).serializeArray();
                    let listBadget = [];
                    form.forEach((_item) => {
                        let checkBox = _item.value;
                        listBadget.push(checkBox);
                    });
                    item.badge = listBadget.toString();
                });
                result.push(data);
            } else {
                if (type == "category") {
                    for (let i = 1; i <= startItem; i++) {
                        let dataRaw = $(`#form-item-${i}`).serializeArray();
                        if (dataRaw.length > 0) {
                            let item = {};
                            dataRaw.forEach((value) => {
                                let name = value.name;
                                item[name] = value.value;
                            });
                            result.push(item);
                        }
                    }
                }
            }
        } else {
            let mediaData, imagecorner;
            let data = [];
            mediaData = getAllImage("image");
            imagecorner = getAllImageCorner();

            if (layout == "convert") {
                let dataRaw = $(`#form-item`).serializeArray();

                if (dataRaw.length > 0) {
                    let item = {};
                    let item_slide_desc = "";

                    dataRaw.forEach((value) => {
                        let name = value.name;
                        item[name] = value.value;
                    });
                    data.push(item);
                }
            } else {
                if (layout == "tab_input") {
                    $(".item-tab").each(function (key, item) {
                        let tab_key = key + 1;
                        let tab_title = $(this)
                            .find('input[name="tab_title"]')
                            .val();
                        //let dataItem = [];
                        let dataItem = {
                            items: [],
                            tab_title: tab_title,
                        };
                        dataItem["tab_title"] = tab_title;

                        startItem = $(this).find(".card").length;

                        for (let i = 1; i <= startItem; i++) {
                            let dataRaw = $(
                                `#tab-${tab_key}-form-item-${i}`
                            ).serializeArray();

                            if (dataRaw.length > 0) {
                                let item = {};

                                dataRaw.forEach((value) => {
                                    let name = value.name;
                                    item[name] = value.value;
                                });
                                dataItem.items.push(item);
                            }
                        }
                        data.push(dataItem);
                    });
                } else {
                    for (let i = 1; i <= startItem; i++) {
                        let dataRaw = $(`#form-item-${i}`).serializeArray();

                        if (dataRaw.length > 0) {
                            let item = {};
                            let item_slide_desc = "";

                            if ($("#item_slide_desc_" + i).length > 0) {
                                item_slide_desc =
                                    CKEDITOR.instances[
                                        "item_slide_desc_" + i
                                    ].getData();
                            }

                            dataRaw.forEach((value) => {
                                let name = value.name;
                                item[name] = value.value;
                                if (
                                    $("#item_slide_desc_" + i).length > 0 &&
                                    name == "item_slide_desc"
                                ) {
                                    item["item_slide_desc"] = item_slide_desc;
                                } else {
                                    item[name] = value.value;
                                }
                            });
                            data.push(item);
                        }
                    }
                }
            }

            let dataForm = {
                content_data: data,
                media_data: mediaData,
                imagecorner: imagecorner,
            };

            if ($(".txtStart").length > 0) {
                dataForm.txtStart = $(".txtStart").val();
            }
            result = dataForm;
        }
    } else {
        if (
            layout === "intro" ||
            layout === "intro_content" ||
            layout === "intro_editor" ||
            layout === "intro_editor-percent"
        ) {
            let mediaData = null;
            let mediaType = null;
            let contentType = null;
            let contentData = null;
            let author = null;
            let authorName = null;
            let authorRole = null;
            let signature = null;
            let note = null;

            mediaType = $('input[name ="media_type"]:checked').val();
            contentType = $('input[name ="content_type"]:checked').val();
            if (mediaType == "image") {
                mediaData = {
                    image: getAllImage("image"),
                    video_url: $('input[name ="video_img"]').val(),
                };
            } else if (mediaType == "video") {
                mediaData = {
                    video: $("#video_embeded").val(),
                    video_avatar: $("#video_avatar").val(),
                };
            }

            if ($("#author").length > 0) {
                author = $("#author").val();
            }

            if ($("#authorName").length > 0) {
                authorName = $("#authorName").val();
            }

            if ($("#authorRole").length > 0) {
                authorRole = $("#authorRole").val();
            }

            if ($("#signature").length > 0) {
                signature = $("#signature").val();
            }

            if ($("#note").length > 0) {
                note = $("#note").val();
            }
            if (layout == "intro_editor" || layout == "intro_content") {
                contentType = "editor";
                contentData = CKEDITOR.instances["content"].getData();                
            } else {
                if (layout == "intro_editor-percent") {
                    let arr_per = [];
                    let arr_text = [];

                    $(".box-percent .item").each(function () {
                        let obj = {};
                        $(this)
                            .find("input")
                            .each(function () {
                                let name = $(this).attr("name");
                                obj[name] = $(this).val();
                            });
                        arr_per.push(obj);
                    });

                    $(".box-text input").each(function () {
                        let val = $(this).val();
                        if (val != "") {
                            arr_text.push(val);
                        }
                    });

                    contentData = {
                        data_percent: arr_per,
                        data_text: arr_text,
                    };
                } else {
                    contentType = "template";
                    contentData = getAllContent();
                }
            }

            let dataForm = {
                content_position: $("#content_position").val(),
                content_data: contentData,
                content_type: contentType,
                media_type: mediaType,
                media_data: mediaData,
                author: author,
                authorName: authorName,
                authorRole: authorRole,
                signature: signature,
                note: note,
            };
            result = dataForm;
        } else {
            if (layout == "cta_form") {
                let mediaData = getAllImage("image");
                let is_popup = 0;
                let type = $(".typeCTA").val();

                if ($('input[name="is_popup"]').prop("checked") == true) {
                    is_popup = 1;
                }

                result = {
                    is_popup: is_popup,
                    content_position: $("#content_position").val(),
                    show_name: $('input[name="show_name"]').is(":checked"),
                    show_phone: $('input[name="show_phone"]').is(":checked"),
                    show_email: $('input[name="show_email"]').is(":checked"),
                    show_address: $('input[name="show_address"]').is(
                        ":checked"
                    ),
                    show_note: $('input[name="show_note"]').is(":checked"),
                    is_required_name: $('input[name="is_required_name"]').is(
                        ":checked"
                    ),
                    is_required_phone: $('input[name="is_required_phone"]').is(
                        ":checked"
                    ),
                    is_required_email: $('input[name="is_required_email"]').is(
                        ":checked"
                    ),
                    is_required_address: $(
                        'input[name="is_required_address"]'
                    ).is(":checked"),
                    is_required_note: $('input[name="is_required_note"]').is(
                        ":checked"
                    ),

                    is_placeholder_name: $(
                        'input[name="is_placeholder_name"]'
                    ).val(),
                    is_placeholder_phone: $(
                        'input[name="is_placeholder_phone"]'
                    ).val(),
                    is_placeholder_guests: $(
                        'input[name="is_placeholder_guests"]'
                    ).val(),
                    is_placeholder_date: $(
                        'input[name="is_placeholder_date"]'
                    ).val(),
                    is_placeholder_time: $(
                        'input[name="is_placeholder_time"]'
                    ).val(),

                    show_company: $('input[name="show_company"]').is(
                        ":checked"
                    ),
                    is_required_company: $(
                        'input[name="is_required_company"]'
                    ).is(":checked"),
                    show_guests: $('input[name="show_guests"]').is(":checked"),
                    is_required_guests: $(
                        'input[name="is_required_guests"]'
                    ).is(":checked"),
                    show_date: $('input[name="show_date"]').is(":checked"),
                    is_required_date: $('input[name="is_required_date"]').is(
                        ":checked"
                    ),
                    show_time: $('input[name="show_time"]').is(":checked"),
                    is_required_time: $('input[name="is_required_time"]').is(
                        ":checked"
                    ),

                    /*'show_couple': showCouple,
                    'price_couple': priceCouple,
                    'quantity_couple': quantityCouple,
                    'valueSaleOff': valueSaleOff,
                    'unitSaleOff': unitSaleOff,
                    'begindate': begindate,
                    'enddate': enddate,

                    'saleAffiliate': saleAffiliate,
                    'dataAffiliate': dataAffiliate,*/

                    media_data: mediaData,
                };

                if ($('input[name="show_couple"]').length > 0) {
                    let showCouple = $('input[name="show_couple"]').is(
                        ":checked"
                    );
                    let quantityCouple = $(
                        'input[name="quantity_couple"]'
                    ).val();
                    let unitSaleOff = $('select[name="unitSaleOff"]').val();
                    let begindate = $('input[name="begindate"]').val();
                    let enddate = $('input[name="enddate"]').val();

                    let priceCouple = $('input[name="price_couple"]').val();
                    let valueSaleOff = $('input[name="valueSaleOff"]').val();
                    let chkPercent = 100;
                    let priceFn = 0;

                    if (priceCouple != "") {
                        priceCouple = priceCouple.replace(/\,/g, "");
                        priceFn = priceCouple;
                    }

                    if (valueSaleOff != "") {
                        valueSaleOff = valueSaleOff.replace(/\,/g, "");
                    }

                    if (showCouple) {
                        if (priceCouple == "") {
                            $(".button-submit").removeClass("kt-spinner");
                            swal.fire(
                                "Bạn vui lòng nhập Đơn giá vé",
                                "",
                                "error"
                            );
                            return false;
                        }

                        if (quantityCouple == "") {
                            $(".button-submit").removeClass("kt-spinner");
                            swal.fire(
                                "Bạn vui lòng nhập Số lượng vé",
                                "",
                                "error"
                            );
                            return false;
                        } else if (Number(quantityCouple) < 1) {
                            $(".button-submit").removeClass("kt-spinner");
                            swal.fire(
                                "Số lượng vé phải lớn hơn 1",
                                "",
                                "error"
                            );
                            return false;
                        }

                        if (valueSaleOff != "") {
                            if (unitSaleOff == "percent") {
                                if (Number(valueSaleOff) > 100) {
                                    $(".button-submit").removeClass(
                                        "kt-spinner"
                                    );
                                    swal.fire(
                                        "Giá trị giảm Khuyến mãi không được lớn hơn 100%",
                                        "",
                                        "error"
                                    );
                                    return false;
                                }
                                chkPercent = Number(valueSaleOff);
                                priceFn = priceFn * (1 - chkPercent / 100);
                            } else {
                                if (
                                    Number(priceCouple) < Number(valueSaleOff)
                                ) {
                                    $(".button-submit").removeClass(
                                        "kt-spinner"
                                    );
                                    swal.fire(
                                        "Giá trị giảm khuyến mãi không được lớn hơn Đơn giá",
                                        "",
                                        "error"
                                    );
                                    return false;
                                }
                                priceFn = priceFn - valueSaleOff;
                            }
                            if (begindate == "" || enddate == "") {
                                /*$('.button-submit').removeClass('kt-spinner');
                                swal.fire('Bạn vui lòng nhập thời hạn bắt đầu và kết thúc khuyến mãi', '', 'error');
                                return false;*/
                            } else {
                                let intBegin = Date.parse(begindate);
                                let intEnd = new Date(enddate).getTime();

                                if (
                                    intBegin != NaN &&
                                    intEnd != NaN &&
                                    intBegin > intEnd
                                ) {
                                    $(".button-submit").removeClass(
                                        "kt-spinner"
                                    );
                                    swal.fire(
                                        "Ngày bắt đầu phải nhỏ hơn ngày kết thúc khuyến mãi",
                                        "",
                                        "error"
                                    );
                                    return false;
                                }
                            }
                        }
                    }

                    //Ưu đãi khi mua qua ctv

                    let mb_saleOff = $(
                        '.js-memberAff input[name="saleOff"]'
                    ).val();
                    let mb_unit = $('.js-memberAff select[name="unit"]').val();
                    let mb_gift = $('.js-memberAff input[name="gift"]').val();
                    let cus_saleOff = $(
                        '.js-customerAff input[name="saleOff"]'
                    ).val();
                    let cus_unit = $(
                        '.js-customerAff select[name="unit"]'
                    ).val();
                    let cus_gift = $(
                        '.js-customerAff input[name="gift"]'
                    ).val();
                    let saleAffiliate = null;
                    let affiliate = {};
                    let dataAffiliate = $('input[name="dataAffiliate"]').val();

                    if ($('input[name="saleAffiliate"]').prop("checked")) {
                        saleAffiliate = 1;

                        if (mb_saleOff != "") {
                            if (mb_unit == "percent") {
                                mb_saleOff = Number(mb_saleOff);
                                if (mb_saleOff > chkPercent) {
                                    swal.fire(
                                        "Phần trăm Ưu đãi thành viên phải <= " +
                                            chkPercent +
                                            "%",
                                        "",
                                        "error"
                                    );
                                    return false;
                                }
                                chkPercent = chkPercent - mb_saleOff;
                                priceFn = priceFn * (1 - mb_saleOff / 100);
                            } else {
                                mb_saleOff = Number(
                                    mb_saleOff.replace(/\,/g, "")
                                );

                                if (priceFn == 0) {
                                    $(
                                        '.js-memberAff input[name="saleOff"]'
                                    ).val(0);
                                    swal.fire(
                                        "Giá bán hiện tại là 0đ. Không thể Ưu đãi thêm",
                                        "",
                                        "error"
                                    );
                                    return false;
                                } else {
                                    if (priceFn > 0 && mb_saleOff > priceFn) {
                                        swal.fire(
                                            "Số tiền Ưu đãi Thành viên không được lớn hơn giá bán (" +
                                                priceFn.toLocaleString() +
                                                "đ)",
                                            "",
                                            "error"
                                        );
                                        return false;
                                    }
                                    priceFn = priceFn - mb_saleOff;
                                }
                            }
                            affiliate.member = {
                                saleOff: mb_saleOff,
                                unit: mb_unit,
                            };
                        }

                        affiliate.member.gift = mb_gift;

                        if (cus_saleOff != "") {
                            if (cus_unit == "percent") {
                                cus_saleOff = Number(cus_saleOff);

                                if (cus_saleOff > chkPercent) {
                                    swal.fire(
                                        "Phần trăm Ưu đãi Khách hàng phải <= " +
                                            chkPercent +
                                            "%",
                                        "",
                                        "error"
                                    );
                                    return false;
                                }
                            } else {
                                cus_saleOff = Number(
                                    cus_saleOff.replace(/\,/g, "")
                                );

                                if (priceFn == 0) {
                                    $(
                                        '.js-customerAff input[name="saleOff"]'
                                    ).val(0);
                                    swal.fire(
                                        "Giá bán hiện tại là 0đ. Không thể Ưu đãi thêm",
                                        "",
                                        "error"
                                    );
                                    return false;
                                } else {
                                    if (priceFn > 0 && cus_saleOff > priceFn) {
                                        swal.fire(
                                            "Số tiền Ưu đãi Khách hàng không được lớn hơn giá bán (" +
                                                priceFn.toLocaleString() +
                                                "đ)",
                                            "",
                                            "error"
                                        );
                                        return false;
                                    }
                                }
                            }
                            affiliate.customer = {
                                saleOff: cus_saleOff,
                                unit: cus_unit,
                            };
                        }

                        affiliate.customer.gift = cus_gift;

                        dataAffiliate = JSON.stringify(affiliate);
                    }

                    result["show_couple"] = showCouple;
                    result["price_couple"] = priceCouple;
                    result["quantity_couple"] = quantityCouple;
                    result["valueSaleOff"] = valueSaleOff;
                    result["unitSaleOff"] = unitSaleOff;
                    result["begindate"] = begindate;
                    result["enddate"] = enddate;
                }

                if (type == "tour") {
                    result["show_room"] = $('input[name="show_room"]').is(
                        ":checked"
                    );
                    result["is_required_room"] = $(
                        'input[name="is_required_room"]'
                    ).is(":checked");

                    result["show_date"] = $('input[name="show_date"]').is(
                        ":checked"
                    );
                    result["is_required_date"] = $(
                        'input[name="is_required_date"]'
                    ).is(":checked");

                    result["show_adult"] = $('input[name="show_adult"]').is(
                        ":checked"
                    );
                    result["is_required_adult"] = $(
                        'input[name="is_required_adult"]'
                    ).is(":checked");

                    result["show_childAge5"] = $(
                        'input[name="show_childAge5"]'
                    ).is(":checked");
                    result["is_required_childAge5"] = $(
                        'input[name="is_required_childAge5"]'
                    ).is(":checked");

                    result["show_childAge10"] = $(
                        'input[name="show_childAge10"]'
                    ).is(":checked");
                    result["is_required_childAge10"] = $(
                        'input[name="is_required_childAge10"]'
                    ).is(":checked");
                }
            } else if (layout == "cta") {
                let mediaData;
                mediaType = $('input[name ="media_type"]:checked').val();
                if (mediaType == "image") {
                    mediaData = getAllImage("image");
                } else if (mediaType == "gallery") {
                    mediaData = $("#gallery").val();
                } else if (mediaType == "product") {
                    mediaData = $("#product").val();
                }
                let dataCta = {
                    cta_title: $("#cta_title").val(),
                    cta_description:
                        CKEDITOR.instances["cta_description"].getData(),
                    cta_price: $("#cta_price").val(),
                    cta_price_sale: $("#cta_price_sale").val(),
                    cta_product_rest: $("#cta_product_rest").val(),
                    cta_price_sold: $("#cta_price_sold").val(),
                    cta_day: $("#cta_day").val(),
                    cta_hour: $("#cta_hour").val(),
                    cta_minute: $("#cta_minute").val(),
                    cta_second: $("#cta_second").val(),
                    cta_note: CKEDITOR.instances["cta_note"].getData(),
                    cta_media: mediaData,
                    cta_media_type: mediaType,
                    cta_rate: $("#cta_rate").val(),
                    cta_name_product: $("#cta_name_product").val(),
                    import_from_product: $(
                        "#import_from_product option:selected"
                    ).val(),
                };
                result = dataCta;
            } else if (layout == "price") {
                result = getPrice();
            } else if (layout == "commit") {
                let content = CKEDITOR.instances["content"].getData();
                let image = $("#image").val();
                let image_alt = $("#image_alt").val();
                let image_title = $("#image_title").val();
                let date = $("#date").val();
                let name = $("#name").val();

                let dataForm = {
                    name: name,
                    date: date,
                    content_data: content,
                    image: image,
                    image_alt: image_alt,
                    image_title: image_title,
                };
                result = dataForm;
            } else if (layout === "mission") {
                let mediaData;
                let data = [];
                mediaData = getAllImage("image");

                for (let i = 1; i <= startItem; i++) {
                    let dataRaw = $(`#form-item-${i}`).serializeArray();
                    if (dataRaw.length > 0) {
                        let item = {};
                        dataRaw.forEach((value) => {
                            let name = value.name;
                            item[name] = value.value;
                        });
                        data.push(item);
                    }
                }

                let dataForm = {
                    content_data: data,
                    media_data: mediaData,
                };
                result = dataForm;
            } else if (layout === "content") {
                let content = CKEDITOR.instances["content"].getData();
                let dataForm = {
                    content_data: content,
                    media_data: null,
                };
                result = dataForm;
            } else if (layout === "faq") {
                let data = [];

                let data_percent = [];

                $(".box-percent .item").each(function () {
                    let obj = {};
                    $(this)
                        .find("input")
                        .each(function () {
                            let name = $(this).attr("name");

                            if ($(this).val() != "") {
                                obj[name] = $(this).val();
                            }
                        });
                    data_percent.push(obj);
                });

                $(".card").each(function () {
                    let itemAlia = {
                        question: $(this).find('input[name="question"]').val(),
                    };
                    let dataItem = [];

                    if ($(this).find(".item-answer").length > 0) {
                        $(this)
                            .find(".item-answer")
                            .each(function () {
                                let item = {};

                                $(this)
                                    .find("input")
                                    .each(function (key, value) {
                                        let field = $(this).attr("name");
                                        item[field] = value.value;
                                    });
                                dataItem.push(item);
                            });
                    }

                    itemAlia["anwers"] = dataItem;
                    data.push(itemAlia);
                });

                let dataForm = {
                    content_data: data,
                    percent_data: data_percent,
                    content_position: $("#content_position").val(),
                    content_width: $("#content_width").val(),
                };
                result = dataForm;
            }
        }
    }
    if ($('input[name="item_slide_sort"]').length > 0) {
        result.content_data = sortArr(result.content_data);
    }

    $("#dataRaw").val(JSON.stringify(result));
    $(this).submit();
});

function getAllContent() {
    let length = $(".item-content-template").length;
    let result = [];
    for (let i = 1; i <= length; i++) {
        var obj;
        let title = $(`#item-template-title-${i}`).val();
        let icon = $(`#item-template-icon-${i}`).val();
        let icon_height = $(`#item-template-icon_height-${i}`).val();
        let icon_width = $(`#item-template-icon_width-${i}`).val();
        let icon_color = $(`#item-template-icon_color-${i}`).val();
        let desc = $(`#item-template-desc-${i}`).val();
        obj = {
            title: title,
            icon: icon,
            icon_height: icon_height,
            icon_width: icon_width,
            icon_color: icon_color,
            desc: desc,
        };
        result.push(obj);
    }
    return JSON.stringify(result);
}

function getAllImage(galleryType) {
    let length = $(".item-image-block").length;
    let result = [];

    for (let i = 1; i <= length; i++) {
        var obj;
        if (galleryType == "image") {
            let urlImage = $(`#image-${i}`).val();
            let altImage = $(`#image-alt-${i}`).val();
            let titleImage = $(`#image-title-${i}`).val();
            let linkImage = $(`#image-url-${i}`).val();
            let nameImage = $(`#image-name-${i}`).val();
            let descImage = $(`#image-desc-${i}`).val();
            if (urlImage.length == 0) continue;
            obj = {
                image: urlImage,
                alt: altImage,
                title: titleImage,
                url: linkImage,
                name: nameImage,
                desc: descImage,
            };
        } else {
            if ($(`#video_embeded-${i}`).length > 0) {
                let videoEmbeder = $(`#video_embeded-${i}`).val();
                let titleVideo = $(`#video_title-${i}`).val();
                if (videoEmbeder.length == 0) continue;
                obj = {
                    title: titleVideo,
                    video: videoEmbeder,
                };
            }
        }
        result.push(obj);
    }
    return JSON.stringify(result);
}

function getAllImageCorner() {
    let length = $(".item-image-concern").length;

    if (length > 0) {
        let result = [];
        for (let i = 1; i <= length; i++) {
            var obj;
            let urlImage = $(`#image-corner-${i}`).val();
            let altImage = $(`#image-alt-corner-${i}`).val();
            let titleImage = $(`#image-title-corner-${i}`).val();
            obj = {
                image: urlImage,
                alt: altImage,
                title: titleImage,
            };
            result[i - 1] = obj;
        }
        return JSON.stringify(result);
    }
}

$("#gallery_content").change(function () {
    let data = $(this).val();
    let array = data.split(",");
    $(".list-image").removeClass("d-none");
    let i = 0;
    if (typeof startImage !== "undefined") {
        i = startImage;
    }

    let temp = $("#temp-image").html();
    array.forEach((item) => {
        i = $(".item-image-block").length + 1;

        temp = temp.replace(/_KEY_/g, i);
        temp = temp.replace(/_IMG_/g, item);

        $(".list-image").append(temp);
    });
});

$(".add-block-template").click(function () {
    startItemTemplate++;
    let html = `
        <div class="js-root-item item item-content-template border mb-3 p-2" id="item-${startItemTemplate}">
            <div class="close remove-item cursorPointer" data-id="1">
                <i class="fas fa-times"></i>
            </div>
            <div class="form-group">
                <label class="">Tiêu đề ${startItemTemplate}</label>
                <input type="text" class="form-control form-control-sm" id="item-template-title-${startItemTemplate}" placeholder="Tiêu đề">
            </div>
            <div class="row box-svg" data-key="${startItemTemplate}">
                <div class="col-lg-12 mb-3">
                    <label>Icon ${startItemTemplate}</label>
                    <input type="text" class="form-control form-control-sm item-template-icon item_slide_svg"
                           id="item-template-icon-${startItemTemplate}" name='item_slide_svg' value=""
                           placeholder="Icon">
                </div>
                <div class="col-lg-3">
                    <label>Height</label>
                    <input type="text" class="form-control form-control-sm item_slide_svg_height"
                           id="item-template-icon_height-${startItemTemplate}" name='item_slide_svg_height' value=""
                           placeholder="Icon">
                </div>
                <div class="col-lg-3">
                    <label>Width</label>
                    <input type="text" class="form-control form-control-sm item_slide_svg_width"
                           id="item-template-icon_width-${startItemTemplate}" name='item_slide_svg_width' value=""
                           placeholder="Icon">
                </div>
                <div class="col-lg-3">
                    <label>Màu</label>
                    <div class="row box-color">
                        <div class="col-lg-6">
                            <input type="text" class="form-control form-control-sm item_slide_svg_color"
                               id="item-template-icon_color-${startItemTemplate}" name='item_slide_svg_color' value=""
                               placeholder="Icon">
                        </div>
                        <div class="col-lg-6">
                            <input type="color" class="form-control form-control-sm item_slide_svg_color"
                               id="item-template-icon_color-${startItemTemplate}" name='item_slide_svg_color' value=""
                               placeholder="Color Icon">
                        </div>
                   </div>
                </div>
                <div class="col-lg-3">
                    <label></label>
                    <div class="load-svg"></div>
                </div>
            </div>
            <div class="form-group mt-3">
                <label>Mô tả ngắn ${startItemTemplate}</label>
                <textarea class="form-control form-control-sm" id="item-template-desc-${startItemTemplate}" placeholder="Mô tả ngắn"></textarea>
            </div>
        </div>
    `;
    $(this).before(html);
});

$("body").on("click", ".remove-item", function () {
    $(this).parents(".js-root-item").remove();
});

$(".add-image-intro").click(function () {
    $(".lfm-upload-image").trigger("click");
});

function getPrice() {
    let length_column = $(".column-item").length;
    let result = [];

    for (let i = 1; i <= length_column; i++) {
        let item_arr = [];
        var obj_column;
        var parent = $(`.column-item-${i}`);

        let price_avatar = parent.find(".preview-image img").attr("src");
        if (price_avatar == undefined) {
            price_avatar = "";
        } else {
            price_avatar = $(
                "#" +
                    parent
                        .find(".preview-image")
                        .attr("id")
                        .split("-preview")[0]
            ).val();
        }

        let name = parent.find(`input[name="name"]`).val();
        let size_name = parent.find('input[name="size_name"]').val();
        let color_name = parent.find('input[name="color_name"]').val();
        let price = parent.find(`input[name="price"]`).val();
        let size_price = parent.find(`input[name="size_price"]`).val();
        let color_price = parent.find(`input[name="color_price"]`).val();
        let icon_price = parent.find(`input[name="icon_price"]`).val();
        let size_icon_price = parent
            .find(`input[name="size_icon_price"]`)
            .val();
        let color_icon_price = parent
            .find(`input[name="color_icon_price"]`)
            .val();
        let background = parent.find(`input[name="background"]`).val();
        let price_sale = parent.find(`input[name="price_sale"]`).val();
        let size_price_sale = parent
            .find(`input[name="size_price_sale"]`)
            .val();
        let color_price_sale = parent
            .find(`input[name="color_price_sale"]`)
            .val();

        let url_alt = parent.find(`#url-title`).val();
        let url_title = parent.find(`#url-alt`).val();
        let url_link = parent.find(`#url-link`).val();

        let show_btn = parent.find(`input[name="show_btn"]`).val();
        let btn_buy_text = parent.find(`input[name="btn_buy_text"]`).val();
        let btn_buy_color = parent.find(`input[name="btn_buy_color"]`).val();
        let btn_buy_border = parent.find(`input[name="btn_buy_border"]`).val();
        let btn_buy_background = parent
            .find(`input[name="btn_buy_background"]`)
            .val();
        let type_price = parent.find(`input[name="type_price"]:checked`).val();
        let url_cart = parent.find(`input[name="url_cart"]`).val();

        let length_column = parent.find(".item-add").length;

        parent.find(".item-add").each(function (key, item) {
            let _this = $(this);
            var obj_item_column;
            let value = _this.find(`input[name="value"]`).val();
            let icon = _this.find(`input[name="icon"]`).val();
            let color_icon = _this.find(`input[name="color_icon"]`).val();
            let size_icon = _this.find(`input[name="size_icon"]`).val();
            let text = _this.find(`input[name="text"]`).val();
            let color_text = _this.find(`input[name="color_text"]`).val();
            let size_text = _this.find(`input[name="size_text"]`).val();
            let background_row = _this
                .find(`input[name="background_row"]`)
                .val();
            let background = _this.find(`input[name="background"]`).val();

            let image = _this.find(".preview-image img").attr("src");
            let image_alt = _this.find(`input[name="image_alt"]`).val();
            let image_title = _this.find(`input[name="image_title"]`).val();
            let image_url = _this.find(`input[name="image_url"]`).val();

            if (image == undefined) {
                image = "";
            } else {
                image = $(
                    "#" +
                        _this
                            .find(".preview-image")
                            .attr("id")
                            .split("-preview")[0]
                ).val();
            }

            if (
                value != "" ||
                icon != "" ||
                color_icon != "" ||
                size_icon != "" ||
                text != "" ||
                color_text != "" ||
                size_text != "" ||
                background_row != "" ||
                image != "" ||
                image_alt != "" ||
                image_title != ""
            ) {
                obj_item_column = {
                    value: value,
                    icon: icon,
                    color_icon: color_icon,
                    size_icon: size_icon,
                    text: text,
                    color_text: color_text,
                    size_text: size_text,
                    background_row: background_row,
                    image: image,
                    image_alt: image_alt,
                    image_title: image_title,
                };
            }

            item_arr.push(obj_item_column);
        });

        obj_column = {
            price_avatar: price_avatar,
            name: name,
            size_name: size_name,
            color_name: color_name,
            price: price,
            size_price: size_price,
            color_price: color_price,
            icon_price: icon_price,
            size_icon_price: size_icon_price,
            color_icon_price: color_icon_price,
            background: background,
            price_sale: price_sale,
            size_price_sale: size_price_sale,
            color_price_sale: color_price_sale,
            url_alt: url_alt,
            url_title: url_title,
            url_link: url_link,
            show_btn: show_btn,
            btn_buy_text: btn_buy_text,
            btn_buy_color: btn_buy_color,
            btn_buy_border: btn_buy_border,
            btn_buy_background: btn_buy_background,
            data_column: JSON.stringify(item_arr),
            type_price: type_price,
            url_cart: url_cart,
        };
        result.push(obj_column);
    }

    return JSON.stringify(result);
}

function sortArr(result) {
    for (let i = 0; i < result.length - 1; i++) {
        for (let j = i + 1; j < result.length; j++) {
            let $small = result[i];
            let $big = result[j];

            if (result[i].item_slide_sort == "") {
                result[i].item_slide_sort = result.length;
            }

            if (result[j].item_slide_sort == "") {
                result[j].item_slide_sort = result.length;
            }

            if (
                parseInt(result[i].item_slide_sort) >
                parseInt(result[j].item_slide_sort)
            ) {
                $big = result[i];
                $small = result[j];
            }
            result[i] = $small;
            result[j] = $big;
        }
    }

    return result;
}

$("body").on("click", "input[name='type_price']", function () {
    let parent = $(this).parents(".box-type_price");
    parent.find("input[name='type_price']").prop("checked", false);
    $(this).prop("checked", true);
    /*let val = $(this).val();
    if(val == 'product')
    {
        $('.box-url-cart').fadeIn();
    }else{
        $('.box-url-cart').fadeOut();
    }*/
});

$("body").on("click", 'input[name="show_couple"]', function () {
    if ($(this).prop("checked")) {
        $(".js-dataCouple").fadeIn();
    } else {
        $(".js-dataCouple").fadeOut();
    }
});

$("body").on("click", ".remove-column-item", function () {
    $(this).parents(".column-item").remove();
});

$("body").on("click", ".remove-image-preview", function () {
    $(this).parents(".preview-image").remove();
});

$("body").on("click", ".remove-image-preview-price", function () {
    $(this).next("img").remove();
    // $(this).parents('.preview-image').remove();
});

$("body").on("click", ".remove-item-add", function () {
    $(this).parent().remove();
});

$("body").on("click", ".add-item-template", function () {
    var temp = $("#temp_price").html();
    var parent = $(this).parents(".column-item");
    let length_item = parent.find(".item-add").length;
    let keyColumn = parseInt(parent.data("key")) + 1;
    temp = temp.replace(/_KEYCOLUMN_/g, keyColumn);
    temp = temp.replace(/_KEY_/g, length_item + 1);
    $(this).parent().parent().before(temp);
    // $('#feature-' + keyColumn + '-image-' + (length_item+1) + '-preview').filemanager('image');
    $(".lfm-upload-image").filemanager("image");
});

$("body").on("click", ".add-feature-template", function () {
    var key = $(".column-item").length;
    temp = '<div class="col-md-12">';
    temp +=
        '<div class="border p-2 column-item column-item-' +
        (key + 1) +
        ' mt-3" data-key="' +
        (key + 1) +
        '" style="background: #f9f9f9;">';
    temp += $(".column-item-" + key).html();
    temp += "</div>";
    temp += "</div>";

    $(this).before(temp);
    var parent = $(`.column-item-${key}`);
    let price_avatar = parent.find(`input[name="price_avatar"]`).val();
    let name = parent.find(`input[name="name"]`).val();
    let size_name = parent.find(`input[name="size_name"]`).val();
    let color_name = parent.find(`input[name="color_name"]`).val();
    let price = parent.find(`input[name="price"]`).val();
    let size_price = parent.find(`input[name="size_price"]`).val();
    let color_price = parent.find(`input[name="color_price"]`).val();
    let icon_price = parent.find(`input[name="icon_price"]`).val();
    let size_icon_price = parent.find(`input[name="size_icon_price"]`).val();
    let color_icon_price = parent.find(`input[name="color_icon_price"]`).val();
    let background = parent.find(`input[name="background"]`).val();
    let price_sale = parent.find(`input[name="price_sale"]`).val();
    let size_price_sale = parent.find(`input[name="size_price_sale"]`).val();
    let color_price_sale = parent.find(`input[name="color_price_sale"]`).val();

    let url_alt = parent.find(`#url-title`).val();
    let url_title = parent.find(`#url-alt`).val();
    let url_url = parent.find(`#url-link`).val();

    let btn_buy_text = parent.find(`input[name="btn_buy_text"]`).val();
    let btn_buy_color = parent.find(`input[name="btn_buy_color"]`).val();
    let btn_buy_border = parent.find(`input[name="btn_buy_border"]`).val();
    let btn_buy_background = parent
        .find(`input[name="btn_buy_background"]`)
        .val();

    let length_column = parent.find(".item-add").length;

    var parent_isAdd = $(".column-item-" + (key + 1));
    parent_isAdd.find(".remove-column-item").attr("data-id", key + 1);

    let id_PriceImg = "price_avatar-" + (key + 1) + "-image";
    parent_isAdd
        .find("#price_avatar-" + key + "-image")
        .attr({ "data-input": id_PriceImg, id: id_PriceImg })
        .attr("data-preview", id_PriceImg + "-preview")
        .filemanager("image");

    parent_isAdd
        .find("#price_avatar-" + key + "-image")
        .attr("id", id_PriceImg);
    parent_isAdd
        .find("#price_avatar-" + key + "-image-preview")
        .attr("id", "price_avatar-" + (key + 1) + "-image-preview");

    for (let j = 1; j <= length_column; j++) {
        var obj_column;
        let value = $(`#value-${j}`).val();
        let icon = $(`#icon-${j}`).val();
        let color_icon = $(`#color_icon-${j}`).val();
        let size_icon = $(`#size_icon-${j}`).val();
        let text = $(`#text-${j}`).val();
        let background = $(`#background-${j}`).val();

        let image = parent.find(`.image-` + j).val();
        let image_alt = parent.find(`#image-alt-` + j).val();
        let image_title = parent.find(`#image-title-` + j).val();
        // let image_url = parent.find(`#image-url` + j).val();

        parent_isAdd.find(`#value-${j}`).val(value);
        parent_isAdd.find(`#icon-${j}`).val(icon);
        parent_isAdd.find(`#color_icon-${j}`).val(color_icon);
        parent_isAdd.find(`#size_icon-${j}`).val(size_icon);
        parent_isAdd.find(`#text-${j}`).val(text);
        parent_isAdd.find(`#background-${j}`).val(background);

        let id_featureImg = "feature-" + (key + 1) + "-image-" + j;
        parent_isAdd.find(".item-add-" + j + ' input[name="image"]').val(image);
        // parent_isAdd.find('.item-add-' + j + ' input[name="image"]').attr('id', 'feature-' + (key+1) + '-image-1');
        // parent_isAdd.find('.item-add-' + j + ' .preview-image').attr('id', 'feature-' + (key+1) + '-image-1-preview');
        parent_isAdd
            .find(".item-add-" + j + ' input[name="image_alt"]')
            .val(image_alt);
        parent_isAdd
            .find(".item-add-" + j + ' input[name="image_title"]')
            .val(image_title);
        // parent_isAdd.find('.item-add-' + j + ' input[name="image_url"]').val(image_url);
        // parent_isAdd.find('.lfm-upload-image').filemanager('image');
        parent_isAdd
            .find(".item-add-" + j + " .preview-image")
            .attr("id", id_featureImg + "-preview");
        parent_isAdd
            .find(".item-add-" + j + ' input[name="image"]')
            .attr("id", id_featureImg);
        parent_isAdd
            .find(".item-add-" + j + " .lfm-upload-image")
            .attr({ "data-input": id_featureImg, id: id_featureImg })
            .attr("data-preview", id_featureImg + "-preview")
            .filemanager("image"); //.trigger('click');
    }

    parent_isAdd.find('input[name="price_avatar"]').val(price_avatar);
    parent_isAdd.find('input[name="name"]').val(name);
    parent_isAdd.find('input[name="size_name"]').val(size_name);
    parent_isAdd.find('input[name="color_name"]').val(color_name);
    parent_isAdd.find('input[name="price"]').val(price);
    parent_isAdd.find('input[name="size_price"]').val(size_price);
    parent_isAdd.find('input[name="color_price"]').val(color_price);
    parent_isAdd.find('input[name="icon_price"]').val(icon_price);
    parent_isAdd.find('input[name="size_icon_price"]').val(size_icon_price);
    parent_isAdd.find('input[name="color_icon_price"]').val(color_icon_price);
    parent_isAdd.find('input[name="background"]').val(background);
    parent_isAdd.find('input[name="price_sale"]').val(price_sale);
    parent_isAdd.find('input[name="size_price_sale"]').val(size_price_sale);
    parent_isAdd.find('input[name="color_price_sale"]').val(color_price_sale);

    parent_isAdd.find('input[name="url_alt"]').val(url_alt);
    parent_isAdd.find('input[name="url_title"]').val(url_title);
    parent_isAdd.find('input[name="url_url"]').val(url_url);

    parent_isAdd.find('input[name="btn_buy_text"]').val(btn_buy_text);
    parent_isAdd.find('input[name="btn_buy_color"]').val(btn_buy_color);
    parent_isAdd.find('input[name="btn_buy_border"]').val(btn_buy_border);
    parent_isAdd
        .find('input[name="btn_buy_background"]')
        .val(btn_buy_background);
});

$("body").on("click", ".imgorsvg", function () {
    let type_ = $(this).val();
    if (type_ == "image") {
        $(this).parents(".card-body").find(".box-image").fadeIn();
        $(this).parents(".card-body").find(".box-svg").fadeOut();
    } else {
        if (type_ == "svg") {
            $(this).parents(".card-body").find(".box-svg").fadeIn();
            $(this).parents(".card-body").find(".box-image").fadeOut();
        }
    }
});

function removeIdSvg(e) {
    var pastedData = e.originalEvent.clipboardData.getData("text");
    let isSvg = pastedData.includes("svg");
    if (isSvg == true) {
        pastedData = pastedData.replace(/ id="/g, ' data-key="');
        pastedData = pastedData.replace(/xmlns="https/g, 'xmlns="http');
        pastedData = pastedData.replace(
            /xmlns:xlink="https/g,
            'xmlns:xlink="http'
        );
    }
    e.preventDefault();
    return pastedData;
}

$('input[name="module_icon_button"]').bind("paste", function (e) {
    var svg = removeIdSvg(e);
    $(this).val(svg);
});

$("body").on("click", 'input[name="item_slide_icon"]', function () {
    let key = $(this).parents("form").find(".box-svg").data("key");
    $("#item-" + key)
        .find('input[name="item_slide_icon"]')
        .bind("paste", function (e) {
            var svg = removeIdSvg(e);
            $(this).val(svg);
        });
});

$("body").on("click", ".item_slide_svg", function () {
    let key = $(this).parents(".box-svg").data("key");
    $("#item-" + key)
        .find('input[name="item_slide_svg"]')
        .bind("paste", function (e) {
            var svg = removeIdSvg(e);
            $(this).val(svg);
            $(this).parents(".box-svg").find(".load-svg").html(svg);
            $(this).parents(".box-svg").find(".item_slide_svg_width").val("");
            $(this).parents(".box-svg").find(".item_slide_svg_height").val("");
        });
});

$("body").on(
    "keyup",
    'input[name="module_url_button"], input[name="item_slide_url"]',
    function () {
        let str = $(this).val();
        let err = "Đường dẫn không hợp lệ";
        if (str.length > 0 && validURL(str) == false) {
            $(this).css({ "border-color": "red", color: "red" });
            $(this).next(".error").text(err);
        } else {
            $(this).removeAttr("style");
            $(this).next(".error").text("");
        }
    }
);

var idImg = "";

$("body").on("keyup change", 'input[name="item_slide_image"]', function () {
    checkUrlImg($(this));
});

function checkUrlImg(el) {
    let str = el.val();
    let err = "Đường dẫn không chuẩn SEO (Tên ảnh không nên chứa khoảng trắng)";
    if (validURL(str) == false) {
        el.css({ "border-color": "red", color: "red" });
        el.parents(".box-image").find(".error").text(err);
    } else {
        el.removeAttr("style");
        el.parents(".box-image").find(".error").text("");
    }
}

$("body").on("change", ".item_slide_template", function () {
    //let template = parseInt($(this).find('option:selected').data('img'));
    let img = $(this).find("option:selected").data("img");
    //$(this).next('.temp-slider').attr('src', '/' + img);
    if (img != undefined) {
        $(this)
            .parents("form")
            .find(".temp-slider")
            .attr("src", "/" + img)
            .fadeIn();
        $(".kt-option").fadeOut();
    } else {
        $(this).parents("form").find(".temp-slider").fadeOut();
        $(".kt-option").fadeIn();
    }
});

// Check sale Affiliate
$('input[name="saleAffiliate"]').change(function () {
    if ($(this).prop("checked")) {
        $(".js-saleAffiliate").fadeIn();
    } else {
        $(".js-saleAffiliate").fadeOut();
    }
});

$(document).ready(function () {
    if ($(".banner-page").length > 0) {
        $(".card-title").click(function () {
            let template = parseInt(
                $(this)
                    .parents(".card")
                    .find(".item_slide_template")
                    .data("img")
            );
            if (template == "" || template == undefined) {
                $(this).parents(".card").find(".kt-option").fadeOut();
            }
        });
    }

    $("body").on("change", ".js-show_lap", function () {
        let _this = jQuery(this);
        let status = _this.data("key");
        let id = _this.attr("data-id");
        let url = _this.attr("data-url");

        jQuery.ajax({
            url: statusSocialLap,
            type: "POST",
            dataType: "json",
            data: {
                id: id,
            },
            success: function (result) {
                if (result.success == true) {
                    toastr.success("Lưu dữ liệu thành công");
                } else {
                    toastr.error("Lưu dữ liệu thất bại");
                }
            },
            error: function () {
                console.log("Lỗi");
            },
        });
    });

    $("body").on("change", ".js-show_mb", function () {
        let _this = jQuery(this);
        let status = _this.data("key");
        let id = _this.attr("data-id");
        let url = _this.attr("data-url");

        jQuery.ajax({
            url: statusSocialMb,
            type: "POST",
            dataType: "json",
            data: {
                id: id,
            },
            success: function (result) {
                if (result.success == true) {
                    toastr.success("Lưu dữ liệu thành công");
                } else {
                    toastr.error("Lưu dữ liệu thất bại");
                }
            },
            error: function () {
                console.log("Lỗi");
            },
        });
    });
});
