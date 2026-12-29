// Schemalet arrows;

let arrows = {
    leftArrow: '<i class="la la-angle-right"></i>',
    rightArrow: '<i class="la la-angle-left"></i>',
};

function to_schema_script(schema) {
    var schema_json = JSON.stringify(schema, null, 2);
    var schema_script = [
        '<script type="application/ld+json">',
        schema_json,
        "</script>",
    ].join("\n");

    return schema_script;
}

// function loadCodeMirror(e) {
// 	return CodeMirror.fromTextArea(e, {
// 		readOnly: true,
// 		mode: 'javascript',
// 		viewportMargin: Infinity,
// 		lineNumbers: true
// 	});
// }

// var editor_product = loadCodeMirror(document.querySelector('.box-product textarea.schema'));
// var editor_faq = loadCodeMirror(document.querySelector('.box-faq textarea.schema'));

function loadSchema(type) {
    let data = {};

    if (type == "product") {
        let name = $("#product_name").val();
        let sku = $("#product_sku").val();
        let image_url = $("#thumbnail_pc").val();
        let description = CKEDITOR.instances["product_brief"].getData();
        let price = $("#product_price_raw").val();
        let url = base_url + "/" + $("#product_slug").val();

        let meta_title = $("#meta_title").val();
        let meta_description = $("#meta_description").val();

        if (meta_title != undefined && meta_title != "") {
            name = meta_title;
        }

        if (meta_description != "") {
            description = meta_description;
        }

        $(".template-product").find("#sku").val(sku);
        $(".template-product").find("#price").val(price);
        $(".template-product").find("#url").val(url);

        $("#name").val(name);
        $("#description").val(description);
        $("#image_url").val(image_url);

        data = {
            name: $("#name").val(),
            image_url: $("#image_url").val(),
            brand: $("#brand").val(),
            description: $("#description").val(),
            sku: $("#sku").val(),
            gtin8: $("#gtin8").val(),
            gtin13: $("#gtin13").val(),
            gtin14: $("#gtin14").val(),
            mpn: $("#mpn").val(),
            rating_value: $("#rating_value").val(),
            rating_number: $("#rating_number").val(),
            allowed_highest: $("#allowed_highest").val(),
            allowed_lowest: $("#allowed_lowest").val(),
            offer_type: $("#offer_type").val(),

            date_published: $("#date_published").val(),
            url: url,
            currency_code: $("#currency_code").val(),
            price: price,
            condition: $("#condition").val(),
            availability: $("#availability").val(),

            low_price: $("#low_price").val(),
            high_price: $("#high_price").val(),
            offer_count: $("#offer_count").val(),
        };

        var schema = {
            "@context": "https://schema.org/",
            "@type": "Product",
            name: data.name,
            image: data.image_url,
        };

        if (data.description) {
            schema.description = data.description;
        }

        if (data.brand) {
            schema.brand = data.brand;
        }

        if (data.rating_value) {
            schema.aggregateRating = {
                "@type": "AggregateRating",
                ratingValue: data.rating_value,
                bestRating: data.allowed_highest,
                worstRating: data.allowed_lowest,
                ratingCount: data.rating_number,
            };
        }

        if (data.sku != "") {
            schema.sku = data.sku;
        } else {
            delete schema.sku;
        }

        if (data.gtin8 != "") {
            schema.gtin8 = data.gtin8;
        } else {
            delete schema.gtin8;
        }

        if (data.gtin13 != "") {
            schema.gtin13 = data.gtin13;
        } else {
            delete schema.gtin13;
        }

        if (data.gtin14 != "") {
            schema.gtin14 = data.gtin14;
        } else {
            delete schema.gtin14;
        }

        if (data.mpn != "") {
            schema.mpn = data.mpn;
        } else {
            delete schema.mpn;
        }

        let offer_type = $("#offer_type").val();

        if (data.offer_type === "Offer") {
            schema.offers = {
                "@type": "Offer",
                url: data.url,
                priceCurrency: data.currency_code,
                price: data.price,
            };

            if (data.date_published) {
                schema.offers.priceValidUntil = data.date_published;
            }

            if (data.availability) {
                schema.offers.availability = data.availability;
            }

            if (data.condition) {
                schema.offers.itemCondition = data.condition;
            }
        }

        if (offer_type === "AggregateOffer") {
            schema.offers = {
                "@type": "AggregateOffer",
                url: data.url,
                priceCurrency: data.currency_code,
                lowPrice: data.low_price,
            };

            if (data.high_price) {
                schema.offers.highPrice = data.high_price;
            }

            if (data.offer_count) {
                schema.offers.offerCount = data.offer_count;
            }
        }

        let reviews = [];

        $(".item-review").each(function () {
            let item = {
                "@type": "Review",
                reviewBody: "",
                author: { "@type": "Person", name: "" },
                name: "",
                datePublished: "",
                reviewRating: { "@type": "Rating", ratingValue: "" },
                publisher: { "@type": "Organization", name: "" },
            };

            $(this)
                .find("input")
                .each(function (key, value) {
                    let field = $(this).attr("name");

                    if (field == "name") {
                        item.name = value.value;
                    } else if (field == "author") {
                        item.author.name = value.value;
                    } else {
                        if (field == "rating" || field == "publisher") {
                            if (field == "rating") {
                                item.reviewRating.ratingValue = value.value;
                            }
                            if (field == "publisher") {
                                item.publisher.name = value.value;
                            }
                        } else {
                            if (field == "date_published" || field == "body") {
                                if (field == "date_published") {
                                    item.datePublished = value.value;
                                }
                                if (field == "body") {
                                    item.reviewBody = value.value;
                                }
                            }
                        }
                    }
                });
            reviews.push(item);
        });

        var schema_script = to_schema_script(schema);
        $(".box-product #schema").val(schema_script);
    } else {
        if (type == "faq") {
            data = {
                id_item: "",
            };

            data.id_item = $("#id_item").val();

            var schema = {
                "@context": "https://schema.org/",
                "@type": "FAQPage",
                mainEntity: [],
            };

            //schema['headline'] = $('#name_call').val().trim;

            let faqs = [];

            $(".item-faq").each(function () {
                let item = {
                    "@type": "Question",
                    name: "",
                    acceptedAnswer: {
                        "@type": "Answer",
                        text: "",
                    },
                };
                $(this)
                    .find("input")
                    .each(function (key, value) {
                        let field = $(this).attr("name");

                        if (field == "question") {
                            item.name = value.value;
                        }

                        if (field == "answer") {
                            item.acceptedAnswer.text = value.value;
                        }
                    });

                faqs.push(item);
            });

            if (faqs.length) {
                $("#faq").val(JSON.stringify(faqs));
                schema.mainEntity = faqs;
            }
        }

        var schema_script = to_schema_script(schema);
        $(".box-faq #schema").val(schema_script);

        //  editor_faq.setValue(schema_script);
    }
}

function checkVal() {
    /*if(type_template == 'product')
    {*/
    let data = {
        name: $("#name").val(),
        image_url: $("#image_url").val(),
        brand: $("#brand").val(),
        description: $("#description").val(),
        sku: $("#sku").val(),
        gtin8: $("#gtin8").val(),
        gtin13: $("#gtin13").val(),
        gtin14: $("#gtin14").val(),
        mpn: $("#mpn").val(),
        rating_value: parseInt($("#rating_value").val()),
        rating_number: parseInt($("#rating_number").val()),
        allowed_highest: parseInt($("#allowed_highest").val()),
        allowed_lowest: parseInt($("#allowed_lowest").val()),
        offer_type: $("#offer_type").val(),

        date_published: $("#date_published").val(),
        url: $("#url").val(),
        currency_code: $("#currency_code").val(),
        price: $("#price").val(),
        condition: $("#condition").val(),
        availability: $("#availability").val(),

        low_price: $("#low_price").val(),
        high_price: $("#high_price").val(),
        offer_count: $("#offer_count").val(),
    };

    if (data.brand == "") {
        $("#brand").addClass("error_border");
        return false;
    } else {
        $("#brand").removeClass("error_border");
    }

    if (data.sku == "") {
        $("#sku").addClass("error_border");
        return false;
    } else {
        $("#sku").removeClass("error_border");
        $("#sku").next().fadeOut();
    }

    if (data.gtin8 == "") {
        $("#gtin8").addClass("error_border");
        return false;
    } else {
        $("#gtin8").removeClass("error_border");
        $("#gtin8").next().fadeOut();
    }

    if (data.gtin13 == "") {
        $("#gtin13").addClass("error_border");
        return false;
    } else {
        $("#gtin13").removeClass("error_border");
        $("#gtin13").next().fadeOut();
    }

    if (data.gtin14 == "") {
        $("#gtin14").addClass("error_border");
        return false;
    } else {
        $("#gtin14").removeClass("error_border");
        $("#gtin14").next().fadeOut();
    }

    if (
        data.rating_value == "" ||
        data.rating_value <= 0 ||
        data.rating_value > 5
    ) {
        if (data.rating_value == 0) {
            $("#rating_value").val(1);
        }

        if (data.rating_value < data.allowed_highest) {
            $("#allowed_highest").val(data.rating_value);
        }

        $("#rating_value").addClass("error_border");
        return false;
    } else {
        $("#rating_value").removeClass("error_border");
    }

    if (
        data.rating_number == "" ||
        data.rating_number <= 0 ||
        data.rating_number > 5
    ) {
        if (data.rating_number == 0) {
            $("#rating_number").val(1);
        }
    } else {
        $("#rating_number").removeClass("error_border");
        $("#rating_number").next().fadeOut();
    }

    if (data.allowed_highest > data.rating_value) {
        $("#allowed_highest").val(data.rating_value);
    }

    if (isNaN(data.allowed_lowest) || data.allowed_lowest > data.rating_value) {
        if (isNaN(data.allowed_lowest)) {
            $("#allowed_lowest").val(0);
        }

        if (data.allowed_lowest > data.rating_value) {
            $("#allowed_lowest").val(data.rating_value);
        }
    }

    if (data.offer_type != "") {
        if (data.offer_type == "Offer") {
            if ($(".box-offer #url").val() == "") {
                $(".box-offer #url").addClass("error_border");
                return false;
            } else {
                $(".box-offer #url").removeClass("error_border");
            }

            if ($(".box-offer #currency_code").val() == "") {
                $(".box-offer #currency_code").addClass("error_border");
                return false;
            } else {
                $(".box-offer #currency_code").removeClass("error_border");
            }

            if (data.currency_code == "") {
                $("#price").addClass("error_border");
                return false;
            } else {
                $("#price").removeClass("error_border");
            }

            if (data.price == "") {
                $("#price").addClass("error_border");
                return false;
            } else {
                $("#price").removeClass("error_border");
            }

            if (data.date_published == "") {
                $("#date_published").addClass("error_border");
                return false;
            } else {
                $("#date_published").removeClass("error_border");
            }
        } else {
            if ($(".box-aggregate_offer #url").val() == "") {
                $(".box-aggregate_offer #url").addClass("error_border");
                return false;
            } else {
                $(".box-aggregate_offer #url").removeClass("error_border");
            }

            if ($(".box-aggregate_offer #currency_code").val() == "") {
                $(".box-aggregate_offer #currency_code").addClass(
                    "error_border"
                );
                return false;
            } else {
                $(".box-aggregate_offer #currency_code").removeClass(
                    "error_border"
                );
            }

            if ($(".box-aggregate_offer #low_price").val() == "") {
                $(".box-aggregate_offer #low_price").addClass("error_border");
                return false;
            } else {
                $(".box-aggregate_offer #low_price").removeClass(
                    "error_border"
                );
            }

            if ($(".box-aggregate_offer #high_price").val() == "") {
                $(".box-aggregate_offer #high_price").addClass("error_border");
                return false;
            } else {
                $(".box-aggregate_offer #high_price").removeClass(
                    "error_border"
                );
            }

            if ($(".box-aggregate_offer #offer_count").val() == "") {
                $(".box-aggregate_offer #offer_count").addClass("error_border");
                return false;
            } else {
                $(".box-aggregate_offer #offer_count").removeClass(
                    "error_border"
                );
            }
        }
    }

    if ($(".item-review").length > 0) {
        $(".item-review").each(function () {
            let item_view = $(this);
            $(this)
                .find("input")
                .each(function (key, value) {
                    let field = $(this).attr("name");
                    let item_value = value.value;

                    if (field == "rating") {
                        let rating = item_view.find("#rating");
                        if (
                            item_value == "" ||
                            item_value <= 0 ||
                            item_value > 5
                        ) {
                            if (item_value == 0) {
                                rating.val(1);
                            }
                            rating.addClass("error_border");
                            return false;
                        } else {
                            rating.removeClass("error_border");
                            rating.next().fadeOut();
                        }
                    }
                });
        });
    }
    // }
}

if ($(".template-schema").length > 0) {
    let class_schema = $(".template-schema");
    let temp_schema_product = (temp_schema_faq = "");

    if (class_schema.hasClass("template-product")) {
        temp_schema_product = $("#temp-schema-product").html();
    }

    if (class_schema.hasClass("template-faq")) {
        temp_schema_faq = $("#temp-schema-faq").html();
    }

    $(".template-product").html(temp_schema_product);
    $(".template-faq").html(temp_schema_faq);
}

if ($(".box-product #schema").val() == "") {
    loadSchema("product");
}

if ($(".box-faq #schema").val() == "") {
    loadSchema("faq");
}

$("body").on("click change keyup", "input", function () {
    checkVal();
});

$("#product_brief").keyup(function () {
    loadSchema("product");
});

//Schema Product

$("body").on("change", "#offer_type", function () {
    let val = $(this).val();

    if (val != "") {
        if (val == "Offer") {
            $(".box-offer").fadeIn();
            $(".box-aggregate_offer").fadeOut();
        } else {
            $(".box-aggregate_offer").fadeIn();
            $(".box-offer").fadeOut();
        }
    } else {
        $(".box-offer").fadeOut();
        $(".box-aggregate_offer").fadeOut();
    }
});

$("body").on(
    "keyup change",
    "#form-product input, #form-product select, #form-category input, #form-category select",
    function () {
        loadSchema("product");
    }
);

$("body").on("click", ".template-product .remove-item", function () {
    $(this).parents(".js-root").remove();
    loadSchema("product");
});

$(".num-sort").on("keypress", function (event) {
    let _this = $(this);
    let id = $(this).parent().data("id");
    var keycode = event.keyCode ? event.keyCode : event.which;

    if (keycode == 13) {
        let sort = _this.val();
        updateSort(id, sort, urlEditProductSort);
    }
    event.stopPropagation();
});

function updateSort(id, sort, url) {
    $.ajax({
        url: url,
        type: "post",
        data: {
            id: id,
            data: sort,
        },
        dataType: "json",
        success: function (response) {
            if (response.success) {
                toastr.success("Cập nhật thành công");
            } else {
                toastr.error("Đã có lỗi xảy ra");
            }
        },
    });
}
var childProducts = [];
if (urlGetChildProduct.length > 0) {
    $.ajax({
        url: urlGetChildProduct,
        type: "get",
        dataType: "json",
        success: function (response) {
            response.forEach((item) => {
                let dataImage = JSON.parse(item.product_image);
                let dataChildProduct = {
                    product_name: item.product_name,
                    product_sku: item.product_sku,
                    product_price: item.product_price,
                    product_price_sale: item.product_price_sale,
                    start_date_sale: item.start_date_sale,
                    end_date_sale: item.end_date_sale,
                    product_image: dataImage,
                    product_status: "published",
                    product_quantity: item.product_quantity,
                    product_attribute: {
                        attribute_id: item.attribute_id,
                        attribute_name: item.attribute_name,
                        attribute_value: item.attribute_value,
                    },
                };
                childProducts.push(dataChildProduct);
            });
        },
    });
}
$("#category_id").select2({
    placeholder: "Chọn danh mục",
});
$("#tag_id").select2({
    placeholder: "Chọn thẻ",
});
$("#related_post").select2({
    placeholder: "Chọn bài viết liên quan",
});
$("#related_product").select2({
    placeholder: "Chọn sản phẩm liên quan",
});
$("#related_image_gallery").select2({
    placeholder: "Chọn bộ sưu tập Ảnh liên quan",
});
$("#related_video_gallery").select2({
    placeholder: "Chọn bộ sưu tập Video liên quan",
});

function getAllImage() {
    let length = $(".item-image-block").length;
    let result = [];
    for (let i = 1; i <= length; i++) {
        let urlImage = $(`#image-${i}`).val();
        let altImage = $(`#image-alt-${i}`).val();
        let titleImage = $(`#image-title-${i}`).val();
        if (urlImage) {
            let obj = {
                image: urlImage,
                alt: altImage,
                title: titleImage,
            };
            result.push(obj);
        }
    }
    return result;
}

function getAllImage360() {
    let length = $(".img-360").length;
    let resultImg360 = [];
    for (let i = 0; i <= length; i++) {
        let urlImage360 = $('input[name="image360"]').eq(i).val();
        // let altImage = $(`#image-alt-${i}`).val();
        // let titleImage = $(`#image-title-${i}`).val();
        if (urlImage360) {
            let obj = {
                image: urlImage360,
                // 'alt': altImage,
                // 'title' : titleImage
            };
            resultImg360.push(obj);
        }
    }
    return resultImg360;
}

// Handle
$(".button-submit").click(function () {
    let $this = $(this);
    let status = $(this).data("status");
    let type = $(this).data("type");
    let categories = $("#category_id").val();
    let tags = $("#tag_id").val();
    let event = $(this).data("event");
    let url;
    let position;
    if ($("#is_top_position:checked").val() == 1) {
        position = $("#is_top_position:checked").val();
    } else {
        position = 0;
    }
    if (type === "edit") {
        url = urlEditProduct;
    } else {
        url = urlCreateProduct;
    }

    let product_name = $("#product_name").val();
    let product_sku = $("#product_sku").val();
    let product_slug = $("#product_slug").val();
    let product_quantity = $("#product_quantity").val();
    let product_lang = $("#language").val();
    var has_SaleOff = $(".sale-block").attr("style");
    var product_price = parseInt($("#product_price_raw").val());
    var product_price_show = $("#product_price").val();
    var product_price_sale = parseInt($("#product_price_sale_raw").val());
    var product_price_sale_show = $("#product_price_sale").val();
    var start_date_sale = $("#start_date_sale").val();
    var end_date_sale = $("#end_date_sale").val();

    let thumbnail_pc = $("#thumbnail_pc").val();
    let thumbnail_mb = $("#thumbnail_mb").val();
    let product_image = getAllImage();

    let product_content = CKEDITOR.instances["product_content"].getData();

    let product_brief = CKEDITOR.instances["product_brief"].getData();
    let product_view = 0;
    let product_sold = 0;
    let product_rate = 0;

    if ($("#product_view").val() != "") {
        product_view = $("#product_view").val();
    }
    if ($("#product_sold").val() != "") {
        product_sold = $("#product_sold").val();
    }
    if ($("#product_rate").val() != "") {
        product_rate = $("#product_rate").val();
    }

    if (
        product_name == "" ||
        product_slug == "" ||
        $("#product_price_raw").val() == "" ||
        categories.length == 0
    ) {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }

    if (product_quantity !== "" && product_quantity == 0) {
        swal.fire("Số lượng sản phẩm phải lớn hơn 0", "", "error");
        return false;
    }

    if (product_price_sale) {
        if (product_price_sale >= product_price) {
            swal.fire("Giá khuyến mãi phải nhỏ hơn giá bán", "", "error");
            return false;
        }
    }
    if (start_date_sale != "" && start_date_sale != undefined) {
        var start_dateTimeParts = start_date_sale.split(" ");
        var start_timeParts = start_dateTimeParts[1].split(":");
        var start_dateParts = start_dateTimeParts[0].split("-");

        start_date = new Date(
            start_dateParts[0],
            parseInt(start_dateParts[1], 10) - 1,
            start_dateParts[2],
            start_timeParts[0],
            start_timeParts[1]
        );

        var end_dateTimeParts = end_date_sale.split(" ");
        var end_timeParts = end_dateTimeParts[1].split(":");
        var end_dateParts = end_dateTimeParts[0].split("-");

        end_date = new Date(
            end_dateParts[0],
            parseInt(end_dateParts[1], 10) - 1,
            end_dateParts[2],
            end_timeParts[0],
            end_timeParts[1]
        );

        if (start_date.getTime() >= end_date.getTime()) {
            swal.fire(
                "Thời gian bắt đầu khuyến mãi phải nhỏ hơn thời gian kết thúc khuyến mãi",
                "",
                "error"
            );
            return false;
        }
    }

    if (thumbnail_pc == "" || thumbnail_mb == "") {
        swal.fire("Bạn chưa tải ảnh thumbnail cho pc, mobile", "", "error");
        return false;
    }

    if (product_image.length == 0) {
        swal.fire("Bạn chưa tải ảnh cho sản phẩm", "", "error");
        return false;
    }

    // Add loading icon
    $this.addClass("kt-spinner");

    $this.find("i").addClass("d-none");

    let dataThumbnail = [
        {
            thumbnail_pc: product_image[0].image,
            alt: product_image[0].alt,
            title: product_image[0].title,
        },
        {
            thumbnail_mb: product_image[0].image,
            alt: product_image[0].alt,
            title: product_image[0].title,
        },
    ];
    let dataImage = JSON.stringify(getAllImage());
    let dataImage360 = JSON.stringify(getAllImage360());

    let dataProduct = {
        product_name: product_name,
        product_sku: product_sku,
        product_slug: product_slug,
        product_brief: product_brief,
        product_sapo: CKEDITOR.instances["product_sapo"].getData(),
        product_content: product_content,
        // product_specification:
        //     CKEDITOR.instances["product_specification"].getData(),
        product_price: product_price,
        product_price_sale: $("#product_price_sale_raw").val()
            ? product_price_sale
            : "",
        product_quantity: product_quantity,
        product_thumbnail: JSON.stringify(dataThumbnail),
        product_image: dataImage,
        product_image360: dataImage360,
        product_status: status,
        product_modules: $("#page_module").val().toString(),
        is_top_position: position,
        isNew: $("#isNew").is(":checked") ? "1" : "0",
        isOrder: $("#isOrder").is(":checked") ? "1" : "0",
        isTry: $("#isTry").is(":checked") ? "1" : "0",
        isSignature: $("#isSignature").is(":checked") ? "1" : "0",
        language: product_lang,
    };

    let metaValue = {
        meta_title: $("#meta_title").val(),
        meta_key: $("#meta_key").val(),
        meta_description: $("#meta_description").val(),
        meta_image: $("#meta_image").val(),
        schema: JSON.stringify($("#json_schema").val()),
    };

    let dataMeta = {
        product_price_sale: $("#product_price_sale_raw").val()
            ? product_price_sale
            : "",
        start_date_sale: start_date_sale,
        end_date_sale: end_date_sale,
        product_type: 0,
        product_rate: product_rate ? product_rate : 5,
        product_view: product_view ? product_view : 168,
        product_sold: product_sold ? product_sold : 36,
        product_related_image: $("#related_image_gallery").val()
            ? $("#related_image_gallery").val().toString()
            : "",
        product_related_video: $("#related_video_gallery").val()
            ? $("#related_video_gallery").val().toString()
            : "",
        product_related_post: $("#related_post").val().toString(),
        product_related: $("#related_product").val().toString(),
        meta_value: JSON.stringify(metaValue),
    };

    //Schema

    let datametaSchema_product = {
        name: $("#name").val(),
        image_url: $("#image_url").val(),
        brand: $("#brand").val(),
        description: $("#description").val(),
        sku: $("#sku").val(),
        gtin8: $("#gtin8").val(),
        gtin13: $("#gtin13").val(),
        gtin14: $("#gtin14").val(),
        mpn: $("#mpn").val(),
        rating_value: $("#rating_value").val(),
        rating_number: $("#rating_number").val(),
        allowed_highest: $("#allowed_highest").val(),
        allowed_lowest: $("#allowed_lowest").val(),
        offer_type: $("#offer_type").val(),

        date_published: $("#date_published").val(),
        url: $("#url").val(),
        currency_code: $("#currency_code").val(),
        price: $("#price").val(),
        condition: $("#condition").val(),
        availability: $("#availability").val(),

        low_price: $("#low_price").val(),
        high_price: $("#high_price").val(),
        offer_count: $("#offer_count").val(),
        reviews: $("#reviews").val(),
    };

    //Schema Breadrum

    var schema_breadrum = {
        "@context": "https://schema.org/",
        "@type": "BreadcrumbList",
        itemListElement: [
            {
                "@type": "ListItem",
                position: 1,
                name: "Trang chủ",
                item: base_url,
            },
            {
                "@type": "ListItem",
                position: 2,
                name: product_name,
                item: base_url + "/" + product_slug,
            },
        ],
    };

    var schema_script = to_schema_script(schema_breadrum);

    let datametaSchema_breadrum = {
        name: product_name,
        item: base_url + "/" + product_slug,
    };

    datametaSchema_breadrum = JSON.stringify(datametaSchema_breadrum);

    let dataSchema_breadrum = {
        data: schema_script,
        metadata: datametaSchema_breadrum,
    };

    //Schema Product

    datametaSchema_product = JSON.stringify(datametaSchema_product);

    let dataSchema_product = {
        data: $(".box-product #schema").val(),
        metadata: datametaSchema_product,
    };

    //Schema FAQ

    let dataSchema_faq = {
        data: $(".box-faq #schema").val(),
        metadata: $("#faq").val(),
    };

    // Send data
    $.ajax({
        url: url,
        method: "POST",
        dataType: "json",
        data: {
            dataProduct: dataProduct,
            dataMeta: dataMeta,
            dataChildProduct: childProducts,
            categories: categories,
            tags: tags,
            dataSchema_product: dataSchema_product,
            dataSchema_faq: dataSchema_faq,
            dataSchema_breadrum: dataSchema_breadrum,
        },
        error: function () {
            toastr.error("Đã có lỗi xảy ra");
        },
        success: function (response) {
            if (response.success) {
                if (type === "edit") {
                    toastr.success("Cập nhật thành công");
                } else {
                    if (status == "published") {
                        toastr.success("Đăng thành công");
                    } else if (status == "draft") {
                        toastr.success("Lưu nháp thành công");
                    }
                    setTimeout(function () {
                        window.location.href = response.callback_url;
                    }, 1000);
                }
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListProduct;
                    }, 1000);
                }
            } else {
                toastr.error("Đã có lỗi xảy ra");
            }
        },
        complete: function () {
            //Remove loading icon
            $this.removeClass("kt-spinner");
            $this.find("i").removeClass("d-none");
            if (type !== "edit") {
                $this.addClass("disabled");
                $this.attr("disabled", true);
            }
        },
    });
});
// Create atrribute
$(".button-create-attribute").click(function () {
    let $this = $(this);
    let name = $("#name_attribute").val();
    if (name.length > 0) {
        // Add loading icon
        $this.addClass("kt-spinner");
        $.ajax({
            url: urlCreateAttribute,
            method: "post",
            dataType: "json",
            data: {
                attribute_name: name,
            },
            success: function (response) {
                if (response.success) {
                    let opt = {
                        id: response.data.id,
                        text: response.data.attribute_name,
                    };
                    var newOpt = new Option(opt.text, opt.id, false, true);
                    $("#select_name_attribute")
                        .append(newOpt)
                        .trigger("change");
                    $("#modal_attribute").modal("hide");
                    toastr.success("Tạo thuộc tính thành công");
                }
            },
        });
    } else {
        toastr.warning("Hãy nhập tên thuộc tính");
    }
});
// Delete child product
$(".btn-delete-child-product").click(function () {
    let $this = $(this);
    swal.fire({
        title: "Bạn có chắc khi xoá bản ghi này?",
        text: "Mọi dữ liệu sẽ không thể khôi phục",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Xoá bản ghi",
        cancelButtonText: "Huỷ",
        reverseButtons: true,
    }).then(function (result) {
        if (result.value) {
            let url = urlDeleteChildProduct;
            let id = $this.data("id");
            $.ajax({
                url: url,
                method: "POST",
                dataType: "json",
                data: {
                    id: id,
                },
                success: function (response) {
                    if (response.success) {
                        // delete row html
                        $this.closest(".item").fadeOut().remove();
                        swal.fire("Xoá thành công", "", "success");
                    } else {
                        swal.fire("Đã có lỗi xảy ra", "", "error");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    toastr.error("Đã có lỗi xảy ra");
                    console.log(
                        textStatus + ": " + jqXHR.status + " " + errorThrown
                    );
                },
            });
        }
    });
});
// Effect
$("#select_name_attribute").select2({
    placeholder: "Chọn",
    width: "resolve",
});
$("#product_price_sale").keyup(function () {
    let val = Number($(this).val().replace(/\,/g, ""));
    $("#product_price_sale_raw").val(val);
});
$("#product_price").keyup(function () {
    let val = Number($(this).val().replace(/\,/g, ""));
    $("#product_price_raw").val(val);
});
// Price Child
$("#product_child_price").keyup(function () {
    let val = Number($(this).val().replace(/\,/g, ""));
    $("#product_child_price_raw").val(val);
});
$("#product_child_price_sale").keyup(function () {
    let val = Number($(this).val().replace(/\,/g, ""));
    $("#product_child_price_sale_raw").val(val);
});

// Format price
$("input[data-type='currency']").on({
    keyup: function () {
        formatCurrency($(this));
    },
    blur: function () {
        formatCurrency($(this), "blur");
    },
});

function formatNumber(n) {
    return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function formatCurrency(input, blur) {
    var input_val = input.val();
    // don't validate empty input
    if (input_val === "") {
        return;
    }
    // original length
    var original_len = input_val.length;
    // initial caret position
    var caret_pos = input.prop("selectionStart");
    // check for decimal
    if (input_val.indexOf(".") >= 0) {
        // get position of first decimal
        // this prevents multiple decimals from
        // being entered
        var decimal_pos = input_val.indexOf(".");

        // split number by decimal point
        var left_side = input_val.substring(0, decimal_pos);
        var right_side = input_val.substring(decimal_pos);

        // add commas to left side of number
        left_side = formatNumber(left_side);

        // validate right side
        right_side = formatNumber(right_side);
        // Limit decimal to only 2 digits
        right_side = right_side.substring(0, 2);

        // join number by .
        input_val = left_side + "." + right_side;
    } else {
        input_val = formatNumber(input_val);
    }

    // send updated string to input
    input.val(input_val);

    // put caret back in the right position
    var updated_len = input_val.length;
    caret_pos = updated_len - original_len + caret_pos;
    input[0].setSelectionRange(caret_pos, caret_pos);
}
//Child product handle
$("#select_name_attribute").on("select2:selecting", function (e) {
    let value = e.params.args.data.id;
    if (value === "create") {
        $("#modal_attribute").modal("show");
    }
});
$(".btn-create-child-product").click(function () {
    let modal = $("#modal_child_product");

    let product_child_name = modal.find("#product_child_name").val();
    let product_child_sku = modal.find("#product_child_sku").val();
    let product_child_quantity = modal.find("#product_child_quantity").val();

    let child_has_SaleOff = modal.find(".sale-child-block").attr("style");
    let product_child_price = parseInt(
        modal.find("#product_child_price_raw").val()
    );
    let product_child_price_show = modal.find("#product_child_price").val();
    let product_child_price_sale = parseInt(
        modal.find("#product_child_price_sale_raw").val()
    );
    let product_child_price_sale_show = modal
        .find("#product_child_price_sale")
        .val();

    let start_date_sale = modal.find("#child_start_date_sale").val();
    let end_date_sale = modal.find("#child_end_date_sale").val();

    let product_child_image = modal.find("#image-child").val();
    let select_name_attribute = modal.find("#select_name_attribute").val();
    let value_attribute = modal.find("#value_attribute").val();

    if (
        product_child_name == "" ||
        select_name_attribute == "" ||
        value_attribute == ""
    ) {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }

    if (product_child_quantity == 0) {
        swal.fire("Số lượng sản phẩm con phải lớn hơn 0", "", "error");
        return false;
    }

    if (child_has_SaleOff == "" || child_has_SaleOff == undefined) {
        if (product_child_price_sale_show == "") {
            swal.fire("Bạn chưa nhập giá khuyến mãi cho sp con", "", "error");
            return false;
        }
        if (
            parseInt(product_child_price_sale) >= parseInt(product_child_price)
        ) {
            swal.fire(
                "Giá khuyến mãi sản phẩm con phải nhỏ hơn giá bán",
                "",
                "error"
            );
            return false;
        }

        if (start_date_sale != "") {
            var start_dateTimeParts = start_date_sale.split(" ");
            var start_timeParts = start_dateTimeParts[1].split(":");
            var start_dateParts = start_dateTimeParts[0].split("-");

            start_date = new Date(
                start_dateParts[0],
                parseInt(start_dateParts[1], 10) - 1,
                start_dateParts[2],
                start_timeParts[0],
                start_timeParts[1]
            );

            var end_dateTimeParts = end_date_sale.split(" ");
            var end_timeParts = end_dateTimeParts[1].split(":");
            var end_dateParts = end_dateTimeParts[0].split("-");

            end_date = new Date(
                end_dateParts[0],
                parseInt(end_dateParts[1], 10) - 1,
                end_dateParts[2],
                end_timeParts[0],
                end_timeParts[1]
            );

            if (start_date.getTime() >= end_date.getTime()) {
                swal.fire(
                    "Thời gian bắt đầu khuyến mãi phải nhỏ hơn thời gian kết thúc khuyến mãi",
                    "",
                    "error"
                );
                return false;
            }
        }
    } else {
        product_child_price_sale = start_date_sale = end_date_sale = null;
    }

    if (product_child_image == "") {
        swal.fire("Bạn chưa tải ảnh cho sản phẩm con", "", "error");
        return false;
    }

    let dataImage = {
        image: product_child_image,
        alt: modal.find("#image-child-alt").val(),
        title: modal.find("#image-child-title").val(),
    };
    let dataAttribute = {
        attribute_id: modal.find("#select_name_attribute").val(),
        attribute_value: modal.find("#value_attribute").val(),
        attribute_name: $("#select_name_attribute option:selected").text(),
    };
    let dataChildProduct = {
        product_name: product_child_name,
        product_sku: product_child_sku,
        product_price: product_child_price,
        product_price_sale: product_child_price_sale,
        start_date_sale: start_date_sale,
        end_date_sale: end_date_sale,
        product_image: dataImage,
        product_status: "published",
        product_quantity: product_child_quantity,
        product_attribute: dataAttribute,
    };

    childProducts.push(dataChildProduct);
    $("#modal_child_product").modal("hide");
});
$(".btn-edit-child-product").click(function () {
    let id = $(this).data("id");
    let modal = $("#modal_child_product__edit");

    let product_child_name = modal.find("#product_child_name").val();
    let product_child_sku = modal.find("#product_child_sku").val();
    let product_child_quantity = modal.find("#product_child_quantity").val();

    let child_has_SaleOff = modal.find(".sale-child-block-edit").attr("style");
    let product_child_price = modal
        .find("#product_child_price_raw__edit")
        .val();
    let product_child_price_sale = modal
        .find("#product_child_price_sale_raw__edit")
        .val();
    let start_date_sale = modal.find("#child_start_date_sale__edit").val();
    let end_date_sale = modal.find("#child_end_date_sale__edit").val();

    let product_child_image = modal.find("#image-child__edit").val();
    let select_name_attribute = modal.find("#select_name_attribute").val();
    let value_attribute = modal.find("#value_attribute").val();

    if (
        product_child_name == "" ||
        product_child_sku == "" ||
        product_child_quantity == "" ||
        product_child_price == "" ||
        select_name_attribute == "" ||
        value_attribute == ""
    ) {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }

    if (product_child_quantity == 0) {
        swal.fire("Số lượng sản phẩm con phải lớn hơn 0", "", "error");
        return false;
    }

    if (child_has_SaleOff == "" || child_has_SaleOff == undefined) {
        if (
            parseInt(product_child_price_sale) >= parseInt(product_child_price)
        ) {
            swal.fire(
                "Giá khuyến mãi sp con phải nhỏ hơn giá bán",
                "",
                "error"
            );
            return false;
        }

        if (start_date_sale != "") {
            var start_dateTimeParts = start_date_sale.split(" ");
            var start_timeParts = start_dateTimeParts[1].split(":");
            var start_dateParts = start_dateTimeParts[0].split("-");

            start_date = new Date(
                start_dateParts[0],
                parseInt(start_dateParts[1], 10) - 1,
                start_dateParts[2],
                start_timeParts[0],
                start_timeParts[1]
            );

            var end_dateTimeParts = end_date_sale.split(" ");
            var end_timeParts = end_dateTimeParts[1].split(":");
            var end_dateParts = end_dateTimeParts[0].split("-");

            end_date = new Date(
                end_dateParts[0],
                parseInt(end_dateParts[1], 10) - 1,
                end_dateParts[2],
                end_timeParts[0],
                end_timeParts[1]
            );

            if (start_date.getTime() >= end_date.getTime()) {
                swal.fire(
                    "Thời gian bắt đầu khuyến mãi phải nhỏ hơn thời gian kết thúc khuyến mãi",
                    "",
                    "error"
                );
                return false;
            }
        }
    } else {
        product_child_price_sale = start_date_sale = end_date_sale = null;
    }

    if (product_child_image == "") {
        swal.fire("Bạn chưa tải ảnh cho sản phẩm con", "", "error");
        return false;
    }

    let dataImage = {
        image: product_child_image,
        alt: modal.find("#image-child-alt").val(),
        title: modal.find("#image-child-title").val(),
    };

    let dataAttribute = {
        attribute_id: modal.find("#select_name_attribute__edit").val(),
        attribute_value: modal.find("#value_attribute").val(),
        attribute_name: $(
            "#select_name_attribute__edit option:selected"
        ).text(),
    };

    let dataChildProduct = {
        product_name: product_child_name,
        product_sku: product_child_sku,
        product_price: product_child_price,
        product_price_sale: product_child_price_sale,
        start_date_sale: start_date_sale,
        end_date_sale: end_date_sale,
        product_image: dataImage,
        product_status: "published",
        product_quantity: product_child_quantity,
        product_attribute: dataAttribute,
    };

    childProducts[id] = dataChildProduct;
    $("#modal_child_product__edit").modal("hide");
    toastr.success("Cập nhật sản phẩm con thành công");
});
$("#product_child_price_sale__edit").keyup(function () {
    let val = Number($(this).val().replace(/\,/g, ""));
    $("#product_child_price_sale_raw__edit").val(val);
});
$("#product_child_price__edit").keyup(function () {
    let val = Number($(this).val().replace(/\,/g, ""));
    $("#product_child_price_raw__edit").val(val);
});
// Watch Array change value
_.observe(childProducts, function () {
    let count = childProducts.length;
    let html = "";
    if (count > 0) {
        childProducts.forEach((value, key) => {
            html += `
                <div class="item pb-3 pt-2 border-bottom">
                    <div class="row">
                        <div class="col-md-1">
                            <div class="stt h-100 text-center align-items-center d-flex">${
                                key + 1
                            }</div>
                        </div>
                        <div class="col-md-2">
                            <img src="${
                                value.product_image.image
                            }" class="w-50 rounded" alt="${
                value.product_image.alt
            }">
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <div class="info">
                                <div class="name font-weight-bold">${
                                    value.product_name
                                }</div>
                                <div class="sku">${value.product_sku}</div>
                                <div class="quantity">Kho: ${
                                    value.product_quantity
                                }</div>
                                <div class="attribute">${
                                    value.product_attribute.attribute_name
                                }: ${
                value.product_attribute.attribute_value
            }</div>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            Giá: <strong>${parseInt(
                                value.product_price
                            ).toLocaleString()}vnđ</strong>
                        </div>`;

            html += `<div class="col-md-2 price-sale-off d-flex align-items-center">
                                Giá KM: <strong>${parseInt(
                                    value.product_price_sale
                                ).toLocaleString()}vnđ</strong>
                            </div>`;

            html += `<div class="col-md-3 d-flex align-items-center">
                            <button class="btn btn-danger mr-3" data-key="${key}" onclick="actionChildProduct(${key},'delete')" data-method="delete" type="button">Xoá</button>
                            <button class="btn btn-secondary" data-key="${key}" onclick="actionChildProduct(${key},'edit')" data-medthod="edit" type="button">Chỉnh sửa</button>
                        </div>
                    </div>
                </div>
            `;
        });
        $(".list-child-product .kt-section").html(html);
    } else {
        $(".list-child-product .kt-section").html(html);
    }
});
function actionChildProduct(key, method) {
    if (method == "delete") {
        swal.fire({
            title: "Bạn có chắc khi xoá bản ghi này?",
            text: "Mọi dữ liệu sẽ không thể khôi phục",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Xoá bản ghi",
            cancelButtonText: "Huỷ",
            reverseButtons: true,
        }).then(function (result) {
            if (result.value) {
                childProducts.splice(key, 1);
                toastr.success("Xoá sản phẩm con thành công");
            }
        });
    } else if (method == "edit") {
        let data = childProducts[key];
        let modal = $("#modal_child_product__edit");
        modal.find("#product_child_name").val(data.product_name);
        modal.find("#product_child_sku").val(data.product_sku);
        modal.find("#product_child_quantity").val(data.product_quantity);
        modal
            .find("#value_attribute")
            .val(data.product_attribute.attribute_value);
        $("#select_name_attribute__edit")
            .val(data.product_attribute.attribute_id)
            .trigger("change");
        // price
        modal
            .find("#product_child_price__edit")
            .val(data.product_price.toLocaleString());
        modal.find("#product_child_price_raw__edit").val(data.product_price);

        if (data.product_price_sale != null && data.product_price_sale != "") {
            modal.find(".sale-child-block-edit").fadeIn();
            modal.find("#checkSale_child_edit").prop("checked", true);
            modal
                .find("#child_start_date_sale__edit")
                .val(data.start_date_sale);
            modal.find("#child_end_date_sale__edit").val(data.end_date_sale);
            modal
                .find("#product_child_price_sale__edit")
                .val(data.product_price_sale.toLocaleString());
            modal
                .find("#product_child_price_sale_raw__edit")
                .val(data.product_price_sale);
        } else {
            modal.find("#checkSale_child_edit").prop("checked", false);
            modal.find(".sale-child-block-edit").fadeOut();
        }

        // end price
        modal
            .find("#image-child-preview__edit")
            .html(
                '<img src="' +
                    data.product_image.image +
                    '" style="height: 5rem;">'
            );
        modal.find("#image-child__edit").val(data.product_image.image);
        modal.find("#image-child-alt").val(data.product_image.alt);
        modal.find("#image-child-title").val(data.product_image.title);
        modal.find(".btn-edit-child-product").attr("data-id", key);
        modal.modal("show");
    }
}
// End
$("#product_name").keyup(function () {
    let title = $(this).val();
    $("#product_slug").val(ChangeToSlug(title));
});
$("#checkSale_child").change(function () {
    if (this.checked) {
        $(".sale-child-block").fadeIn();
    } else {
        $(".sale-child-block").fadeOut();
    }
});
$("#checkSale_child_edit").change(function () {
    if (this.checked) {
        $(".sale-child-block-edit").fadeIn();
    } else {
        $(".sale-child-block-edit").fadeOut();
    }
});

$("#checkSale").change(function () {
    if (this.checked) {
        $(".sale-block").fadeIn();

        var tdate = new Date();
        var dd = tdate.getDate();
        var MM = tdate.getMonth();
        var yyyy = tdate.getFullYear();
        var hours = tdate.getHours();
        var minutes = tdate.getMinutes();
        var seconds = tdate.getSeconds();
        var start_date_sale =
            yyyy +
            "-" +
            (MM + 1) +
            "-" +
            dd +
            " " +
            hours +
            ":" +
            minutes +
            ":" +
            seconds;
        var end_date_sale =
            yyyy +
            "-" +
            (MM + 1) +
            "-" +
            dd +
            " " +
            hours +
            ":" +
            minutes +
            ":" +
            seconds;

        $("#start_date_sale").val(start_date_sale);
        $("#end_date_sale").val("");

        if ($("#child_start_date_sale").length > 0) {
            $("#child_start_date_sale").val(start_date_sale);
            $("#child_end_date_sale").val("");
        }
    } else {
        $(".sale-block").fadeOut();
    }
});
$("button.add-block-image").click(function () {
    countImage++;
    let html = `
        <div class="col-md-4 item-image-block" data-id="${countImage}">
            <div class="border p-2">
                <div class="form-group box-image">
                    <div id="image-${countImage}-preview" class="text-center preview-image"></div>
                    <div class="input-group">
                           <span class="input-group-btn">
                              <a data-input="image-${countImage}" data-preview="image-${countImage}-preview"
                                 class="btn lfm-upload-image btn-primary">
                                    <i class="flaticon-upload"></i>
                              </a>
                           </span>
                        <input id="image-${countImage}" class="form-control" type="text" name="image"
                               placeholder="Ảnh sản phẩm">
                    </div>
                    <small class="error" style="color: red"></small>
                </div>
                <div class="form-group">
                    <label>Alt</label>
                    <input type="text" id="image-alt-${countImage}" name="image_alt" class="form-control" placeholder="Alt ảnh">
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" id="image-title-${countImage}" name="image_title" class="form-control" placeholder="Title ảnh">
                </div>
            </div>
        </div>
    `;
    $(this).parent().before(html);
    $(".lfm-upload-image").filemanager("image");
});
// let counterItem = 1;
// $('button.add-block-detail').click(function() {
//     counterItem++;
//     let html = null;
//     html = `
//         <div class="col-md-4 item-image-block" data-id="${counterItem}">
//             <div class="border p-2">
//                 <div class="form-group">
//                     <label> Tên chi tiết </label>
//                     <input type="text" id="name_detail"  name="name_detail"
//                                                 class="form-control"
//                                                 placeholder="Tên chi tiết">
//                 </div>
//                 <div class="form-group">
//                     <label> Thông số chi tiết </label>
//                     <input type="text"  id="detail" name="detail"
//                                                 class="form-control"
//                                                 placeholder="Thông số chi tiết">
//                 </div>
//
//             </div>
//         </div>
//     `;
//
//     $(this).parent().before(html)
// });

$("body").on("hidden.bs.modal", "#modal_attribute", function () {
    $("body").addClass("modal-open");
});

$("body").on(
    "hidden.bs.modal",
    "#modal_child_product, #modal_child_product__edit",
    function () {
        $("#checkSale_child").prop("checked", false);
        $(".sale-child-block").fadeOut();
        $("#checkSale_child_edit").prop("checked", false);
        $(".sale-child-block-edit").fadeOut();
    }
);

$("body").on(
    "show.bs.modal",
    "#modal_child_product, #modal_child_product__edit",
    function () {
        var child_start_Date = $("#child_end_date_sale").val();
        // enable clear button
        $(
            "#child_start_date_sale, #child_start_date_sale__edit"
        ).datetimepicker({
            rtl: KTUtil.isRTL(),
            todayBtn: "linked",
            clearBtn: true,
            todayHighlight: true,
            templates: arrows,
            format: "yyyy-mm-dd hh:ii:ss",
            startDate: "today",
        });

        $("body").on(
            "change",
            "#child_start_date_sale, #child_start_date_sale__edit",
            function () {
                child_start_Date = $(this).val();
            }
        );

        $("#child_end_date_sale, #child_end_date_sale__edit").datetimepicker({
            rtl: KTUtil.isRTL(),
            todayBtn: "linked",
            clearBtn: true,
            todayHighlight: true,
            templates: arrows,
            // format: 'yyyy-mm-dd hh:ii:ss'
        });

        $("body").on(
            "click",
            "#child_end_date_sale, #child_end_date_sale__edit",
            function () {
                $("#child_end_date_sale").datetimepicker(
                    "setStartDate",
                    child_start_Date
                );
            }
        );
    }
);

var start_Date = $("#start_date_sale").val();
// enable clear button
$("#start_date_sale").datetimepicker({
    rtl: KTUtil.isRTL(),
    todayBtn: "linked",
    clearBtn: true,
    todayHighlight: true,
    templates: arrows,
    format: "yyyy-mm-dd hh:ii:ss",
    // startDate: 'today'
});

$("body").on("change", "#start_date_sale", function () {
    start_Date = $(this).val();
});

$("#end_date_sale").datetimepicker({
    rtl: KTUtil.isRTL(),
    todayBtn: "linked",
    clearBtn: true,
    todayHighlight: true,
    templates: arrows,
    format: "yyyy-mm-dd hh:ii:ss",
});

$("body").on("click", "#end_date_sale", function () {
    $("#end_date_sale").datetimepicker("setStartDate", start_Date);
});

$("body").on("click", ".btn-add-img360", function () {
    let countImage360 = $(".img-360").length + 1;
    let html = `
        <div class="col-md-2 img-360" data-id="${countImage360}">
            <div class="close remove-item-img-360"><i class="fas fa-times"></i></div>
                <div class="form-group m-all0">
                    <div id="image360-${countImage360}-preview" class="text-center preview-image" style="padding: 0;">
                        <img src="/assets/cms/media/no-image.png" alt="no-image">
                    </div>
                   <span class="input-group-btn color-white">
                      <a data-input="image360-${countImage360}" data-preview="image360-${countImage360}-preview"
                         class="btn lfm-upload-image btn-primary">
                            <i class="flaticon-upload"></i>
                      </a>
                   </span>
                    <div class="input-group">
                    <input id="image360-${countImage360}" class="form-control" type="hidden" name="image360"
                           placeholder="Ảnh sản phẩm">
                </div>
            </div>
        </div>
    `;
    $(this).parent().before(html);
    $(".lfm-upload-image").filemanager("image");
});

$("body").on("click", ".addTo360", function () {
    let checkImg = $(this)
        .parents(".item-image-block")
        .find(".preview-image img").length;
    let id = $(this).parents(".item-image-block").attr("data-id");

    if (checkImg > 0) {
        let getImg = $(this)
            .parents(".item-image-block")
            .find('input[name="image"]')
            .val();
        if ($(this).prop("checked") == true) {
            let htmlImg =
                '<div class="col-md-2 img-360 of-' +
                id +
                '">' +
                '<div class="close remove-item-img-360"><i class="fas fa-times"></i></div>' +
                '<img src="' +
                getImg +
                '">' +
                '<input type="hidden" name="image360" value="' +
                getImg +
                '">' +
                "</div>";
            $(".add-block-image-360").before(htmlImg);
            $(this).prop("checked", true);
        } else {
            $(".img-360.of-" + id).remove();
        }
    } else {
        swal.fire("Bạn chưa tải ảnh", "", "error");
    }
});

$("body").on("click", ".remove-item-img-360", function () {
    let id = $(this).data("id");
    $(this).parent(".img-360").remove();
});

$("body").on("click", ".remove-item-image-product", function () {
    let id = $(this).data("id");
    $(this).parents(".item-image-block").remove();
});
