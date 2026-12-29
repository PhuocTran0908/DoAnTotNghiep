let arrows = {
    leftArrow: '<i class="la la-angle-right"></i>',
    rightArrow: '<i class="la la-angle-left"></i>',
};
$("#date_publish").datetimepicker({
    rtl: KTUtil.isRTL(),
    todayBtn: "linked",
    clearBtn: true,
    todayHighlight: true,
    templates: arrows,
    format: "yyyy-mm-dd hh:ii:ss",
    startDate: "today",
});

function to_schema_script(schema) {
    var schema_json = JSON.stringify(schema, null, 2);
    var schema_script = [
        '<script type="application/ld+json">',
        schema_json,
        "</script>",
    ].join("\n");

    return schema_script;
}

function loadCodeMirror(e) {
    return CodeMirror.fromTextArea(e, {
        readOnly: true,
        mode: "javascript",
        viewportMargin: Infinity,
        lineNumbers: true,
    });
}

var editor_article = loadCodeMirror(
    document.querySelector(".box-article textarea.schema")
);
var editor_faq = loadCodeMirror(
    document.querySelector(".box-faq textarea.schema")
);

function loadSchema(type) {
    let data = {};

    if (type == "article") {
        let headline = $("#post_title").val();
        let description = CKEDITOR.instances["post_brief"].getData();

        let meta_title = $("#meta_title").val();
        let meta_description = $("#meta_description").val();
        let url = base_url + "/" + $("#post_slug").val();
        let image_url = $("#post_thumbnail").val();
        let date_published = $("#date_publish").val();
        let article_type = $("#article_type").val();

        if (meta_title != "") {
            headline = meta_title;
        }

        if (meta_description != "" && meta_description != undefined) {
            description = meta_description;
        }

        if (article_type == undefined) {
            article_type = "Article";
        }

        $("#url").val(url);
        $("#headline").val(headline);
        $("#description").val(description);
        $("#image_url").val(image_url);
        $("#date_published").val(date_published);

        data = {
            url: url,
            headline: $("#headline").val(),
            description: $("#description").val(),
            image_url: $("#image_url").val(),
            image_width: $("#image_width").val(),
            image_height: $("#image_height").val(),
            author_name: $("#author_name").val(),
            publisher_name: $("#publisher_name").val(),
            publisher_logo_url: $("#publisher_logo_url").val(),
            publisher_logo_width: $("#publisher_logo_width").val(),
            publisher_logo_height: $("#publisher_logo_height").val(),
            date_published: $("#date_published").val(), // date_picker
            date_modified: $("#date_modified").val(), // date_picker
            article_type: article_type,
            author_type: $("#author").val(),
        };

        //$('#article').hide();

        var $published_datepicker_btn = $("#date_published");
        var $published_datepicker_btn = $("#date_modified");
        var schema = {
            "@context": "https://schema.org/",
            "@type": data["article_type"],
        };

        if (data["url"]) {
            schema.mainEntityOfPage = {
                "@type": "WebPage",
                "@id": data["url"],
            };
        }

        schema["headline"] = data["headline"];

        if (data["description"]) {
            schema["description"] = data["description"];
        }

        schema["image"] = {
            "@type": "ImageObject",
            url: data["image_url"],
            width: data["image_width"],
            height: data["image_height"],
        };

        schema["author"] = {
            "@type": data["author_type"],
            name: data["author_name"],
        };

        schema["publisher"] = {
            "@type": "Organization",
            name: data["publisher_name"],
            logo: {
                "@type": "ImageObject",
                url: data["publisher_logo_url"],
                width: data["publisher_logo_width"],
                height: data["publisher_logo_height"],
            },
        };

        schema["datePublished"] = data["date_published"];

        if (data["date_modified"] != "") {
            schema["dateModified"] = data["date_modified"];
        }

        var schema_script = to_schema_script(schema);
        $(".box-article #schema").val(schema_script);

        editor_article.setValue(schema_script);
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

        editor_faq.setValue(schema_script);
    }
}

function checkVal() {
    if ($("#image_url").length > 0) {
        if (!isValidURL($("#image_url").val())) {
            let mess = "Url không hợp lệ";
            $(".error_msg").text(mess).insertAfter("#image_url");
            $(".error_msg").prev().attr("class", "form-control error_border");
            return false;
        } else {
            $("#image_url").removeClass("error_border");
            $("#image_url").next().fadeOut();
        }
    }

    if ($("#url").length > 0) {
        if ($("#url").val() == "" || !isValidURL($("#url").val())) {
            let mess = "Url không hợp lệ";
            $(".error_msg").text(mess).insertAfter("#url");
            $(".error_msg").prev().attr("class", "form-control error_border");
            return false;
        } else {
            $("#url").removeClass("error_border");
            $("#url").next().fadeOut();
        }
    }

    if ($("#content_url").length > 0) {
        if (!isValidURL($("#content_url").val())) {
            let mess = "Url không hợp lệ";
            $(".error_msg").text(mess).insertAfter("#content_url");
            $("#content_url").addClass("error_border");
            return false;
        } else {
            $("#content_url").removeClass("error_border");
            $("#content_url").next().fadeOut();
        }
    }

    if ($("#publisher_logo_url").length > 0) {
        let _this = "#publisher_logo_url";

        if (!isValidURL($(_this).val())) {
            let mess = "Url không hợp lệ";
            $(".error_msg").text(mess).insertAfter(_this);
            $(_this).addClass("error_border");
            return false;
        } else {
            $(_this).removeClass("error_border");
            $(_this).next().fadeOut();
        }
    }

    if ($("#publisher_logo_width").length > 0) {
        if (parseInt($("#publisher_logo_width").val()) > 600) {
            $("#publisher_logo_width").addClass("error_border");
            return false;
        } else {
            $("#publisher_logo_width").removeClass("error_border");
        }
    }

    if ($("#publisher_logo_height").length > 0) {
        let _this = "#publisher_logo_height";

        if (parseInt($(_this).val()) > 60) {
            $(_this).addClass("error_border");
            $(".error_msg").text(mess).insertAfter(_this);
            return false;
        } else {
            $(_this).removeClass("error_border");
            $(_this).next().fadeOut();
        }
    }
}

if ($(".template-schema").length > 0) {
    let class_schema = $(".template-schema");
    let temp_schema_article = (temp_schema_faq = "");

    if (class_schema.hasClass("template-article")) {
        temp_schema_article = $("#temp-schema-article").html();
    }

    if (class_schema.hasClass("template-faq")) {
        temp_schema_faq = $("#temp-schema-faq").html();
    }

    $(".template-article").html(temp_schema_article);
    $(".template-faq").html(temp_schema_faq);

    //$('#article_type').trigger('selected');
}

if ($(".box-article #schema").val() == "") {
    loadSchema("article");
}

if ($(".box-faq #schema").val() == "") {
    loadSchema("faq");
}

$("body").on("click change keyup", "input", function () {
    checkVal();
});

//Schema Article

$("body").on(
    "keyup change",
    "#form-article input, #form-article select, #form-post input, #form-post select",
    function () {
        loadSchema("article");
    }
);

$("#article_type").on("change", function () {
    loadSchema("article");
});

$("#author").on("change", function () {
    loadSchema("article");
});

$("body").on(
    "change",
    ".template-article input, .template-article select",
    function () {
        loadSchema("article");
    }
);

// End Acticle

//Schema FAQ

$("body").on("click", ".js-add-faq", function () {
    var startItem =
        $(this).parents(".box-add-faq").find(".item-faq").length + 1;
    var temp = $("#temp-add-faq-js").html();
    temp = temp.replace(/_KEY_/g, startItem);
    $(this).parents(".box-add-faq").append(temp);
});

$("body").on(
    "keyup change",
    ".template-faq input, .template-faq select",
    function () {
        loadSchema("faq");
    }
);

$("body").on("click", ".template-faq .remove-item", function () {
    $(this).parents(".js-root").remove();
    loadSchema("faq");
});

//End FAQ

$("#date_published").datepicker({
    rtl: KTUtil.isRTL(),
    todayBtn: "linked",
    clearBtn: true,
    todayHighlight: true,
    templates: arrows,
    format: "yyyy-mm-dd",
    // startDate: 'today'
});

$("#date_modified").datepicker({
    rtl: KTUtil.isRTL(),
    todayBtn: "linked",
    clearBtn: true,
    todayHighlight: true,
    templates: arrows,
    format: "yyyy-mm-dd",
    // startDate: 'today'
});

// End Schema

// Ask user when leave page
// $(window).bind('beforeunload', function(){
//     return 'Are you sure you want to leave?';
// });
function autoSave() {}
$("#post_title").keyup(function () {
    let title = $(this).val();
    $("#post_slug").val(ChangeToSlug(title));
});
$("#category_id").select2({
    placeholder: "Chọn danh mục",
});
$("#tag_id").select2({
    placeholder: "Chọn thẻ",
});
function formatData(data) {
    if (data.id) {
        let result = `
        <div><img src="${data.image}">${data.title}</div>
    `;
        console.log(data);
        return result;
    }
}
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
$(".button-submit").click(function (e) {
    e.preventDefault();
    let $this = $(this);
    let type = $this.data("type");
    let event = $this.data("event");
    let url;
    let position;
    if ($("#is_top_position:checked").val() == 1) {
        position = $("#is_top_position:checked").val();
    } else {
        position = 0;
    }
    if (type === "edit") {
        url = urlEditPost;
    } else {
        url = urlCreatePost;
    }
    let status = $(this).data("status");
    let categories = $("#category_id").val();
    let tags = $("#tag_id").val();

    let post_title = $("#post_title").val();
    let post_slug = $("#post_slug").val();
    let post_thumbnail = $("#post_thumbnail").val();
    let date_publish = $("#date_publish").val();
    let lang = $("#language").val();

    let post_content = CKEDITOR.instances["post_content"].getData();

    let post_brief = CKEDITOR.instances["post_brief"].getData();
    let post_view = 0;
    let post_rate = 0;

    if ($("#view").val() != "") {
        post_view = $("#view").val();
    }

    if ($("#rate").val() != "") {
        post_rate = $("#rate").val();
    }

    if (post_title == "" || post_slug == "" || post_content == "") {
        swal.fire("Bạn phải nhập tất cả những trường có dấu (*)", "", "error");
        return false;
    }

    if (post_thumbnail == "") {
        swal.fire("Bạn chưa tải Ảnh đại điện bài viết", "", "error");
        return false;
    }

    let dataPost = {
        post_title: post_title,
        post_sapo: CKEDITOR.instances["post_sapo"].getData(),
        post_brief: CKEDITOR.instances["post_brief"].getData(),
        post_content: post_content,
        post_thumbnail: post_thumbnail,
        post_thumbnail_alt: $("#post_thumbnail_alt").val(),
        post_thumbnail_title: $("#post_thumbnail_title").val(),
        post_slug: post_slug,
        post_view: post_view,
        post_rate: post_rate,
        post_status: status,
        post_date_publish: date_publish,
        post_modules: $("#page_module").val().toString(),
        is_top_position: position,
        language: lang,
    };
 
    let dataMeta = {
        related_posts: $("#related_post").val(),
        related_products: $("#related_product").val(),
        related_image_gallery: $("#related_image_gallery").val(),
        related_video_gallery: $("#related_video_gallery").val(),
        meta_title: $("#meta_title").val(),
        meta_key: $("#meta_key").val(),
        meta_description: $("#meta_description").val(),
        meta_image: $("#meta_image").val(),
    };

    //Schema Article

    let datametaSchema_article = {
        url: $("#url").val(),
        headline: $("#headline").val(),
        description: $("#description").val(),
        image_url: $("#image_url").val(),
        image_width: $("#image_width").val(),
        image_height: $("#image_height").val(),
        author_name: $("#author_name").val(),
        publisher_name: $("#publisher_name").val(),
        publisher_logo_url: $("#publisher_logo_url").val(),
        publisher_logo_width: $("#publisher_logo_width").val(),
        publisher_logo_height: $("#publisher_logo_height").val(),
        date_published: $("#date_published").val(), // date_picker
        date_modified: $("#date_modified").val(), // date_picker
        article_type: $("#article_type").val(),
        author_type: $("#author").val(),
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
                name: datametaSchema_article.headline,
                item: datametaSchema_article.url,
            },
        ],
    };

    var schema_script = to_schema_script(schema_breadrum);

    let datametaSchema_breadrum = {
        name: datametaSchema_article.headline,
        item: datametaSchema_article.url,
    };

    datametaSchema_breadrum = JSON.stringify(datametaSchema_breadrum);

    let dataSchema_breadrum = {
        data: schema_script,
        metadata: datametaSchema_breadrum,
    };

    //End Breadrum

    //Schema Article

    datametaSchema_article = JSON.stringify(datametaSchema_article);

    let dataSchema_article = {
        data: $(".box-article #schema").val(),
        metadata: datametaSchema_article,
    };

    //Schema FAQ

    let dataSchema_faq = {
        data: $(".box-faq #schema").val(),
        metadata: $("#faq").val(),
    };

    // Add loading icon
    $this.addClass("kt-spinner");
    $.ajax({
        url: url,
        method: "POST",
        dataType: "json",
        data: {
            post: dataPost,
            meta: dataMeta,
            categories: categories,
            tags: tags,
            dataSchema_article: dataSchema_article,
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
                }
                if (event === "save-out") {
                    setTimeout(function () {
                        window.location.href = urlListPost;
                    }, 1000);
                }
            } else {
                toastr.error("Đã có lỗi xảy ra");
            }
        },
        complete: function () {
            //Remove loading icon
            $this.removeClass("kt-spinner");
            // if(type !== "edit") {
            //     $this.addClass('disabled');
            //     $this.attr('disabled', true);
            // }
        },
    });
});
