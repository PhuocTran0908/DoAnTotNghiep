function checkCmnd(cmnd) {
    let result = false;

    if (/\D/.test(cmnd) == true) {
    } else {
        if (
            /\d/.test(cmnd) == true &&
            (cmnd.length == 9 || cmnd.length == 12)
        ) {
            result = true;
        }
    }

    return result;
}

function checkEmail(email) {
    var str = /^[a-zA-Z0-9.]+@[a-zA-Z0-9]+\.[a-zA-Z0-9]/;
    return str.test(email);
}

function checkPhone(phone) {
    let arrPhone = [
        "089",
        "090",
        "093",
        "070",
        "076",
        "077",
        "078",
        "079",
        "098",
        "097",
        "096",
        "086",
        "032",
        "033",
        "034",
        "035",
        "036",
        "037",
        "038",
        "039",
        "091",
        "094",
        "088",
        "081",
        "082",
        "083",
        "084",
        "085",
        "092",
        "056",
        "058",
        "099",
        "059",
    ];
    let result = false;

    if (/\D/.test(phone) == true) {
    } else {
        $(arrPhone).each(function (keyD, itemDauso) {
            if (phone.indexOf(itemDauso) == 0) {
                if (phone.length == 10) {
                    result = true;
                }
            }
        });
    }

    return result;
}

var btnAddToCart = $(".add-to-cart");
function toogleTOC(status) {
    if (status) {
        $(".toc-block").addClass("toc-hide");
    } else {
        $(".toc-block").removeClass("toc-hide");
    }
}
$(".btn-hide-toc").click(function () {
    let $this = $(this);
    if ($this.hasClass("is-hide")) {
        toogleTOC(false);
        $this.text("ẩn");
        $this.removeClass("is-hide");
    } else {
        toogleTOC(true);
        $this.text("hiện");
        $this.addClass("is-hide");
    }
});
function loadCart() {
    $(".hover-cart").load(urlGetCartComponent);
}

function loadCartUpdate() {
    $("body").load(urlGetCartComponent);
}
function sendAjax(id, qty, type, isChild = false) {
    let url;
    if (type === "add") {
        url = urlAddToCart;
    }
    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: url,
        type: "post",
        dataType: "json",
        data: {
            id: id,
            qty: qty,
            isChild: isChild,
        },
        error: function () {
            alert("Đã có lỗi xảy ra.");
        },
        success: function (response) {
            if (response.success) {
                loadCart();
                document.querySelector(".cart-number").innerHTML =
                    response.numberTotal;
            } else {
                alert("Đã có lỗi xảy ra.");
            }
        },
    });
}

$(".add_cart").click(function () {
    let $this = $(this);
    let qty = 1;
    let type = $this.data("type");
    let id = $this.data("id");
    let count = parseInt($(".mini-cart__count").text());
    let pro_name = $this.parents(".product-content").find("h4").text();
    count++;
    if (typeof attr !== typeof undefined && attr !== false) {
        sendAjax(attr, qty, "add", true);
        $(".cart-success")
            .addClass("cart-success-active")
            .text(pro_name + " đã được thêm vào giỏ hàng");
        $(".mini-cart__count").html(count);
        // $('.cart-scroll').removeClass('d-none')
        setTimeout(function () {
            $(".cart-success").removeClass("cart-success-active");
        }, 2000);
        if (type == "buynow") {
            setTimeout(function () {
                window.location.replace(base_url + "/gio-hang");
            }, 500);
        }
    } else {
        sendAjax(id, qty, "add", false);
        $(".cart-success")
            .addClass("cart-success-active")
            .text(pro_name + " đã được thêm vào giỏ hàng");
        $(".mini-cart__count").html(count);
        // $('.cart-scroll').removeClass('d-none')
        setTimeout(function () {
            $(".cart-success").removeClass("cart-success-active");
        }, 2000);
        if (type == "buynow") {
            setTimeout(function () {
                window.location.replace(base_url + "/gio-hang");
            }, 500);
        }
    }
});
$(".cart-scroll").click(function () {
    $(".mini-cart__ammount").trigger("click");
});
btnAddToCart.click(function () {
    let $this = $(this);
    let type = $this.data("type");
    let qty =
        document.querySelector(".quantity-input").value > 0 &&
            document.querySelector(".quantity-input").value
            ? document.querySelector(".quantity-input").value
            : 1;
    let id = $this.data("id");
    let attr = $(this).attr("data-attribute-id");
    let pro_name = $this
        .parents(".product-details-content")
        .find(".product-details-name")
        .text();
    let count = parseInt($(".count_cart").val());
    count++;
    let mess = "";
    let quantity = parseInt($(".pro_qty").val()); //sp nhập
    let quantity_stock = parseInt($("#text-quantity").text()); //số sp còn trong kho
    if (typeof attr !== typeof undefined && attr !== false) {
        if (quantity > quantity_stock) {
            //toastr.info(pro_name + ' chỉ còn lại ' + quantity_stock + ' sản phẩm'); return false;
        }
        sendAjax(attr, qty, "add", true);
        $(".mini-cart__count").html(count);
        $(".cart-success")
            .addClass("cart-success-active")
            .text(pro_name + " đã được thêm vào giỏ hàng");
        $(".cart-scroll").removeClass("d-none");
        setTimeout(function () {
            $(".cart-success").removeClass("cart-success-active");
        }, 2000);
        if (type == "buynow") {
            setTimeout(function () {
                window.location.replace("/gio-hang");
            }, 500);
        }
    } else {
        if (quantity > quantity_stock) {
            //toastr.info(pro_name + ' chỉ còn lại ' + quantity_stock + ' sản phẩm'); return false;
        }
        sendAjax(id, qty, "add", false);
        $(".cart-success").show();
        setTimeout(function () {
            $(".cart-success").hide();
        }, 1000);
        if (type == "buynow") {
            setTimeout(function () {
                window.location.replace("/gio-hang");
            }, 500);
        }
    }
});
$(".delete-cart").click(function () {
    let id = $(this).data("id");
    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: urlRemoveCart,
        type: "post",
        data: {},
        error: function () {
            alert("Đã có lỗi xảy ra");
        },
        success(response) {
            if (response.success) {
                window.location.reload();
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
});

function removeHeaderItem(id) {
    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: urlRemoveCartItem,
        type: "post",
        data: {
            id: id,
        },
        error: function () {
            alert("Đã có lỗi xảy ra");
        },
        success(response) {
            if (response.success) {
                loadCart();
                document.querySelector(".cart-number").innerHTML =
                    response.numberTotal;
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
}

$(".delete-item-cart").click(function () {
    let id = $(this).data("id");
    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: urlRemoveCartItem,
        type: "post",
        data: {
            id: id,
        },
        error: function () {
            alert("Đã có lỗi xảy ra");
        },
        success(response) {
            if (response.success) {
                window.location.reload();
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
});
$(".update-cart-btn").click(function () {
    let id = $(this).data("id");
    let type = $(this).data("type");
    let parent = $(this).parents(".quantity");
    let price = parseInt(parent.attr("data-price"));
    let qty = parseInt(parent.find(".quantity-input").val());
    if (type === "minus") {
        if (qty <= 1) return;
        else {
            qty--;
            parent.find(".quantity-input").val(qty);
            parent
                .find(".js-total-price_product")
                .text((qty * price).toLocaleString());
            parent.find(".js-total_bill").text((qty * price).toLocaleString());
        }
    }
    if (type === "plus") {
        qty++;
        parent.find(".quantity-input").val(qty);
        parent
            .find(".js-total-price_product")
            .text((qty * price).toLocaleString());
        parent.find(".js-total_bill").text((qty * price).toLocaleString());
    }

    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: urlUpdateCart,
        type: "post",
        dataType: "json",
        data: {
            id: id,
            type: type,
        },
        success(response) {
            if (response.success) {
                let total_price_domain = price * qty;
                let total_bill = 0;
                let parent = $(".item-cart-" + id);

                parent
                    .find(".js-total-price_product")
                    .text(total_price_domain.toLocaleString());
                parent
                    .find(".js-total_bill")
                    .text(total_price_domain.toLocaleString());
                parent
                    .find("#total_price_product")
                    .attr("data-total_cart", total_price_domain);

                $(".cart-price").each(function () {
                    let cart_price = parseInt($(this).attr("data-total_cart"));
                    total_bill += cart_price;
                });
                $(".js-total_bill").text(response.totalBill.toLocaleString());
                document.getElementById('total_price_form').value = total_bill;
                // window.location.reload();
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
});
$(".mini-cart__content").on("click", ".delete-item-cart", function () {
    let id = $(this).data("id");
    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: urlRemoveCartItem,
        type: "post",
        data: {
            id: id,
        },
        error: function () {
            alert("Đã có lỗi xảy ra");
        },
        success(response) {
            if (response.success) {
                loadCart();
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
});

$('input[name="checkout"]').change(function () {
    let type_checkout = $('input[name="checkout"]:checked').val();
    $(".note-order").remove();
    if (type_checkout == 1) {
        $(".tbl-product").fadeIn();
        $(".tbl-service").fadeOut();
    } else {
        $(".tbl-service").fadeIn();
        $(".tbl-product").fadeOut();
    }
    $("#order_type").val(type_checkout);
});

$('input[name="checkout_type"]').change(function () {
    let type_checkout = $(this).val();
    $("#order_type").val(type_checkout);

    if (type_checkout == 3) {
        $(".customer_domain").fadeIn();
    } else {
        $(".customer_domain").fadeOut();
    }
});

$("#for_customer_domain").change(function () {
    let domain_for = $(this).val();

    if (domain_for == "canhan") {
        $(".cmnd-customer_domain").fadeIn();
        $(".fax-customer_domain").fadeOut();
    } else {
        $(".cmnd-customer_domain").fadeOut();
        $(".fax-customer_domain").fadeIn();
    }
});

$("#checkout-form .btn-submit").click(function () {
    let order_type = $("#order_type").val();
    let order_customer = $("#order_customer").val();
    let order_address = $("#order_address").val();
    let order_phone = $("#order_phone").val();
    let order_note = $("#order_note").val();
    let order_email = $("#order_email").val();

    let province = $(".order-province").css("display");
    let order_province = $("#order_province").val();
    let country = $(".order-country").css("display");
    let order_country = $("#order_country").val();

    if (
        order_customer == "" ||
        order_address == "" ||
        order_phone == "" ||
        ($("#list-pay-method input:checked").val() != "cod" &&
            (order_country == "" ||
                order_province == "" ||
                order_note == "" ||
                order_email == ""))
    ) {
        if ($("#list-pay-method input:checked").val() != "cod") {
            alert(
                "Bạn phải nhập tất cả những trường có dấu (*), email và mục ghi chú"
            );
            return false;
        } else {
            alert("Bạn phải nhập tất cả những trường có dấu (*)");
            return false;
        }
    }

    if (order_type == 3) {
        let domain_for = $("#for_customer_domain").val();
        let cmnd_customer_domain = $("#cmnd_customer_domain").val();
        let fax_customer_domain = $("#fax_customer_domain").val();

        if (domain_for == "canhan") {
            if (cmnd_customer_domain == "") {
                alert("Bạn phải nhập tất cả những trường có dấu (*)");
                return false;
            } else {
                if (checkCmnd(cmnd_customer_domain) == false) {
                    alert("Chứng minh nhân dân không hợp lệ");
                    return false;
                }
            }
        }

        if (domain_for == "congty" && fax_customer_domain == "") {
            alert("Bạn phải nhập tất cả những trường có dấu (*)");
            return false;
        }
    }

    if (checkEmail(order_email) == false) {
        $mess = "Email không hợp lệ";

        if ($("#order_email").next(".error").length > 0) {
            $("#order_email").next(".error").fadeIn();
        } else {
            $(".error").text($mess).insertAfter("#order_email");
            $("#order_email").next(".error").fadeIn();
            return false;
        }
    } else {
        $("#order_email").next(".error").fadeOut();
    }

    let check_phone = checkPhone(order_phone);

    if (check_phone == false) {
        $mess = "Số điện thoại không hợp lệ";

        if ($("#order_phone").next(".error").length > 0) {
            $("#order_phone").next(".error").fadeIn();
        } else {
            $(".error").text($mess).insertAfter("#order_phone");
            $("#order_phone").next(".error").fadeIn();
            return false;
        }
    } else {
        $("#order_phone").next(".error").fadeOut();
    }

    //$(this).attr('type', 'submit');
});

$("#list-pay-method input").click(function () {
    $name = $(this).val();
    if ($name != "cod") {
        $(".order-province, .order-country").css("display", "block");
    } else {
        $(".order-province, .order-country").css("display", "none");
    }
});

// Add cart price

function sendAjaxPrice(id, key) {
    $.ajax({
        url: urlAddPriceToCart,
        type: "post",
        dataType: "json",
        data: {
            id: id,
            key: key,
        },
        error: function () {
            alert("Đã có lỗi xảy ra.");
        },
        success: function (response) {
            if (response.success) {
                loadCart();
            } else {
                alert("Đã có lỗi xảy ra.");
            }
        },
    });
}

$(".btn-select-price").click(function () {
    let $this = $(this);
    let key = $this.data("id");
    let id = $this.parents("section").data("module");
    let attr = $(this).attr("data-attribute-id");
    let count = parseInt($(".mini-cart__count").text());
    let price_name = $this.parents(".price-item").find(".title-price").text();
    count++;
    if (typeof attr !== typeof undefined && attr !== false) {
        sendAjaxPrice(id, key, "add", true);
        $(".mini-cart__count").html(count);
        $(".cart-success")
            .addClass("cart-success-active")
            .text(price_name + " đã được thêm vào giỏ hàng");
        $(".cart-success").addClass("cart-success-active");
        $(".cart-scroll").removeClass("d-none");
        setTimeout(function () {
            $(".cart-success").removeClass("cart-success-active");
        }, 2000);
    } else {
        sendAjaxPrice(id, key, "add", false);
        $(".mini-cart__count").html(count);
        $(".cart-success")
            .addClass("cart-success-active")
            .text(price_name + " đã được thêm vào giỏ hàng");
        $(".cart-success").addClass("cart-success-active");
        $(".cart-scroll").removeClass("d-none");
        setTimeout(function () {
            $(".cart-success").removeClass("cart-success-active");
        }, 2000);
    }
});

$(".delete-item-cartPrice").click(function () {
    let id = $(this).data("id");
    $.ajax({
        url: urlRemoveCartPriceItem,
        type: "post",
        data: {
            id: id,
        },
        error: function () {
            alert("Đã có lỗi xảy ra");
        },
        success(response) {
            if (response.success) {
                window.location.reload();
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
});

// Add cart Domain

function sendAjaxDomain(id, qty, text_domain) {
    $.ajax({
        url: urlAddDomainToCart,
        type: "post",
        dataType: "json",
        data: {
            id: id,
            qty: qty,
            text_domain: text_domain,
        },
        error: function () {
            alert("Đã có lỗi xảy ra.");
        },
        success: function (response) {
            if (response.success) {
                let domain = response.domain;
                let price = domain.price;
                let sale_off = domain.sale_off;

                let val_qty = parseInt($(".val_qty_domain").val());
                let val_total = parseInt($(".val_total_domain").val());

                if (sale_off != undefined) {
                    price = sale_off;
                }

                if (val_qty == 0) {
                    $(".domain_addcart").fadeIn();
                }

                let val_qty_domain = domain.length;
                let val_total_domain = val_total + price;

                $(".val_qty_domain").val(val_qty_domain);
                $(".val_total_domain").val(val_total_domain);

                $(".qty_domain").text(val_qty_domain.toLocaleString());
                $(".total_domain").text(val_total_domain.toLocaleString());

                loadCart();
            } else {
                alert("Đã có lỗi xảy ra.");
            }
        },
    });
}

$(".add-domain-toCart").click(function () {
    let $this = $(this);
    let type = $this.data("type");
    let id = $this.data("id");
    let qty = $this.data("qty");
    let text_domain = $this.data("text_domain");
    let count = parseInt($(".count_cart").val());
    count++;
    let mess = "";

    sendAjaxDomain(id, qty, text_domain, "add", false);

    $(".cart-success")
        .addClass("cart-success-active")
        .text("Thêm vào giỏ hàng thành công");
    $(".cart-scroll").removeClass("d-none");
    $(".mini-cart__count").html(count);
    setTimeout(function () {
        $(".cart-success").removeClass("cart-success-active");
    }, 2000);
    if (type == "buynow") {
        setTimeout(function () {
            window.location.replace(base_url + "/gio-hang");
        }, 500);
    }
});

if ($(".cart-page").length > 0) {
    $(".update-cart-domain-btn").click(function () {
        let id = $(this).data("id");
        let type = $(this).data("type");
        let parent = $(this).parents(".quantity");
        let price = parseInt(parent.attr("data-price"));
        //let qty = parent.attr('data-qty');
        let qty = parseInt(parent.find(".quantity-input").val());

        $.ajax({
            url: urlUpdateCartDomain,
            type: "post",
            dataType: "json",
            data: {
                id: id,
                type: type,
            },
            success(response) {
                if (response.success) {
                    let total_price_domain = price * qty;
                    let total_bill = 0;
                    let parent = $(".item-cart-" + id);

                    parent
                        .find(".js-total-price_domain")
                        .text(total_price_domain.toLocaleString());
                    parent
                        .find(".js-total_bill")
                        .text(total_price_domain.toLocaleString());
                    parent
                        .find("#total_price_domain")
                        .attr("data-total_cart", total_price_domain);
                    parent.find(".year-domain").text(qty);

                    $(".cart-price").each(function () {
                        let cart_price = parseInt(
                            $(this).attr("data-total_cart")
                        );
                        total_bill += cart_price;
                    });
                    $(".js-total_bill").text(total_bill.toLocaleString());
                    //window.location.reload();
                } else {
                    alert("Đã có lỗi xảy ra");
                }
            },
        });
    });
}

$(".delete-item-cartDomain").click(function () {
    let id = $(this).data("id");
    $.ajax({
        url: urlRemoveCartDomainItem,
        type: "post",
        data: {
            id: id,
        },
        error: function () {
            alert("Đã có lỗi xảy ra");
        },
        success(response) {
            if (response.success) {
                window.location.reload();
            } else {
                alert("Đã có lỗi xảy ra");
            }
        },
    });
});
