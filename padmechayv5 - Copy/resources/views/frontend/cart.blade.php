@push('mystyle')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>

    <style type="text/css">
        a:hover {
            color: #f44336 !important;
        }

        body {
            background-color: unset !important;
        }

        table *,
        span,
        input {
            font-family: IBM Plex Sans !important;
        }

        input:focus {
            box-shadow: none !important;
        }

        ul.breadcrumb a {
            color: #000000 !important;
            text-decoration: inherit !important;
            text-transform: uppercase !important;
        }

        .tab-content {
            margin-top: 20px;
        }

        .nav-link {
            background: #cdab6b;
            color: #ffff;
        }

        .cta-form_section {
            border-radius: 12px;
        }

        .cart-table::-webkit-scrollbar {
            width: 10px !important;
            height: 10px !important;
        }

        .cart-table::-webkit-scrollbar-track {
            background-color: #eee !important;
            border-radius: 10px !important;
        }

        .cart-table::-webkit-scrollbar-thumb {
            background-color: rgb(205, 171, 107) !important;
            border-radius: 10px !important;
        }

        .text-center a:hover {
            color: #e30a1c !important;
        }

        .cart-shiping-update-wrapper {
            display: flex;
            justify-content: space-between;
            padding: 15px 0px;
        }

        .delete-cart {
            cursor: pointer;
            color: #df2121 !important;
        }

        .grand-totall {
            background-color: #f9f9f9;
            border: 1px solid #ebebeb;
            border-radius: 12px;
            padding: 10px;
        }

        h4.grand-totall-title {
            color: #df2121;
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 0px;
        }

        textarea#order_note {
            padding: 10px;
            height: 100px;
        }

        svg {
            width: 22px;
        }

        .svg-cart-icon {
            vertical-align: unset !important;
        }

        .cart-icon {
            color: transparent !important;
        }

        span {
            box-sizing: unset !important;
        }

        .btn-submit:hover {
            background-color: #df2121 !important;
            color: white !important;
        }
    </style>
    <link href="{{ asset('assets/frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/frontend/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/frontend/css/mystyle0.css') }}" rel="stylesheet">
@endpush

@php
    //dd(session()->get('infor_customer'));
    if (!empty(session()->get('infor_customer'))) {
        $infor_customer = (object) session()->get('infor_customer');
        $order_customer = $infor_customer->order_customer;
        // $cmnd_customer_domain = $infor_customer->cmnd_customer_domain;
        // $fax_customer_domain = $infor_customer->fax_customer_domain;
        $order_address = $infor_customer->order_address;
        // $order_province = $infor_customer->order_province;
        // $order_country = $infor_customer->order_country;
        $order_phone = $infor_customer->order_phone;
        $order_email = $infor_customer->order_email;
        $order_note = $infor_customer->order_note;
    }

@endphp

@extends('frontend.layout.layout')

@section('content')
    <div class="wrapper bg--shaft cart-page">
        <div class="breadcrumb-area">
            <div class="container">
                @if (session('lang') && session('lang') != '1')
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="page-title" style="color:#000">Cart</h1>
                            <ul class="breadcrumb justify-content-center">
                                <li><a href="{{ route('homepage') }}">Home</a></li>
                                <li class="current"><a href="{{ route('cart') }}">Cart</a></li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="page-title" style="color:#000">Giỏ hàng</h1>
                            <ul class="breadcrumb justify-content-center">
                                <li><a href="{{ route('homepage') }}">Trang chủ</a></li>
                                <li class="current"><a href="{{ route('cart') }}">Giỏ hàng</a></li>
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div>
            <div class="cart-area pt--40 pb--80 pt-md--30 pb-md--60">
                <div class="container">
                    @if (!empty($cart) || !empty($cartPrice) || !empty($cartDomain))
                        <a href="{{ route('homepage') }}" class="continue-buy">Tiếp tục mua hàng</a>
                        <div class="cart-wrapper mb--80 mb-md--60">
                            <div class="row">
                                <div class="col-12">
                                    <!-- Cart Area Start -->
                                    <form action="#" class="form cart-form">
                                        <div class="cart-table table-content table-responsive">
                                            @php
                                                $totalBill_cartAndPrice = 0;
                                            @endphp
                                            @if (!empty($cart))
                                                <label class="cursor">
                                                    <h4>
                                                        <input type="radio" name="checkout_type" class="checkout_type"
                                                            value="1" checked> Đơn hàng sản phẩm
                                                    </h4>
                                                </label>
                                                <table class="bg--2 table mb--30">
                                                    <thead>
                                                        <tr>
                                                            <th>STT</th>
                                                            <th>Hình ảnh</th>
                                                            <th>Sản phẩm</th>
                                                            <th>Giá</th>
                                                            <th>Số lượng</th>
                                                            <th>Tổng</th>
                                                            <th>Xoá</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $totalItem = 0;
                                                            $totalBill = 0;
                                                            $stt = 0;
                                                        @endphp
                                                        @foreach ($cart as $key => $item)
                                                            @php
                                                                $detail = $item['associatedModel'];
                                                                $stt++;
                                                                if (isset($detail->product_child_id)) {
                                                                    $url = product_link(
                                                                        $detail->product_id,
                                                                        Str::slug($detail->product_name, '-'),
                                                                    );
                                                                    $image = json_decode($detail->product_image)->image;
                                                                    $attributeName = $detail->attribute_name;
                                                                    $attributeValue = $detail->attribute_value;
                                                                } else {
                                                                    $url = product_link(
                                                                        $detail->product_id,
                                                                        $detail->product_slug,
                                                                    );
                                                                    $image = get_first_image($detail->product_image);
                                                                }
                                                                $name = $detail->product_name;
                                                                $price = $item['price'];
                                                                $qty = $item['quantity'];
                                                                $total_price = $qty * $price;
                                                                $totalItem += $qty;
                                                                $totalBill += $total_price;
                                                                $totalBill_cartAndPrice += $total_price;
                                                                $id = $item['id'];
                                                            @endphp
                                                            <tr class="item-cart item-cart-{{ $id }}"
                                                                data-id="{{ $id }}">
                                                                <td>{{ $stt }}</td>
                                                                <td>
                                                                    <a href="{{ $url }}">
                                                                        <img src="{{ $image }}"
                                                                            style="border-radius:12px;"
                                                                            alt="{{ $name }}">
                                                                    </a>
                                                                </td>
                                                                <td class="wide-column text-center">
                                                                    <h5 class="text-center">
                                                                        <a href="{{ $url }}">{{ $name }}
                                                                        </a>
                                                                    </h5>
                                                                    <div class="attribute-text-cart">
                                                                        @if (isset($attributeValue) && isset($attributeName))
                                                                            {{ $attributeName }}: {{ $attributeValue }}
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td class="cart-product-price">
                                                                    <strong>{{ number_format($price) }}đ</strong>
                                                                </td>
                                                                <td width="150px">
                                                                    <div class="quantity-2 quantity"
                                                                        data-price="{{ $price }}"
                                                                        data-qty="{{ $qty }}">
                                                                        <input type="number"
                                                                            class="quantity-input-custom quantity-input pro_qty"
                                                                            name="qty" disabled
                                                                            value="{{ $qty }}" min="1">

                                                                        <div class="dec qtybutton update-cart-btn"
                                                                            style="border:1px solid #e3e3e3"
                                                                            data-id="{{ $id }}"
                                                                            data-type="minus">
                                                                            -
                                                                        </div>

                                                                        <div class="inc qtybutton update-cart-btn"
                                                                            style="border:1px solid #e3e3e3"
                                                                            data-id="{{ $id }}" data-type="plus">
                                                                            +
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="cart-product-price cart-price cart-price_product"
                                                                    id="total_price_product"
                                                                    data-total_cart="{{ $total_price }}">
                                                                    <strong>
                                                                        <span
                                                                            class="js-total-price_product">{{ number_format($total_price) }}</span>đ</strong>
                                                                </td>
                                                                <td>
                                                                    <a class="delete delete-item-cart"
                                                                        data-id="{{ $id }}"
                                                                        href="javascript:void(0)">
                                                                        <svg fill="#dd2121" width="64px" height="64px"
                                                                            viewBox="0 0 32 32" version="1.1"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                                            <g id="SVGRepo_tracerCarrier"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"></g>
                                                                            <g id="SVGRepo_iconCarrier">
                                                                                <title>times</title>
                                                                                <path
                                                                                    d="M17.062 16l9.37-9.37c0.136-0.136 0.219-0.323 0.219-0.53 0-0.415-0.336-0.751-0.751-0.751-0.208 0-0.395 0.084-0.531 0.22v0l-9.369 9.369-9.37-9.369c-0.135-0.131-0.319-0.212-0.522-0.212-0.414 0-0.75 0.336-0.75 0.75 0 0.203 0.081 0.387 0.212 0.522l9.368 9.369-9.369 9.369c-0.136 0.136-0.22 0.324-0.22 0.531 0 0.415 0.336 0.751 0.751 0.751 0.207 0 0.394-0.084 0.53-0.219v0l9.37-9.37 9.369 9.37c0.136 0.136 0.324 0.22 0.531 0.22 0.415 0 0.751-0.336 0.751-0.751 0-0.207-0.084-0.395-0.22-0.531v0z">
                                                                                </path>
                                                                            </g>
                                                                        </svg>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endif

                                            @if (!empty($cartPrice))
                                                <label class="cursor">
                                                    <h4>
                                                        <input type="radio" name="checkout_type" class="checkout_type"
                                                            value="2" @if (empty($cart)) checked @endif>
                                                        Đơn hàng dịch vụ
                                                    </h4>
                                                </label>
                                                <table class="bg--2 table mb--30">
                                                    <thead>
                                                        <tr>
                                                            <th>STT</th>
                                                            <!-- <th>Hình ảnh</th> -->
                                                            <th>Tên</th>
                                                            <th>Giá</th>
                                                            <!-- <th>Số lượng</th> -->
                                                            <!-- <th>Tổng</th> -->
                                                            <th>Xoá</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $totalItem = 0;
                                                            $totalBill = 0;
                                                            $stt = 0;
                                                        @endphp
                                                        @foreach ($cartPrice as $key => $item)
                                                            @php
                                                                $stt++;
                                                                $name = $item['name'];
                                                                $price = $item['price'];
                                                                $qty = $item['quantity'];
                                                                //$total_price = $qty*$price;
                                                                //$totalItemPrice += $qty;
                                                                $totalBill_cartAndPrice += $qty * $price;
                                                                $id = $item['id'];
                                                            @endphp
                                                            <tr class="item-cart item-cart-{{ $id }}"
                                                                data-id="{{ $id }}">
                                                                <td>{{ $stt }}</td>
                                                                <td class="">
                                                                    <strong>{{ $name }}</strong>
                                                                    @if (!empty($item['image']))
                                                                        <img src="{{ $item['image'] }}"
                                                                            alt="{{ $item['name'] }}"
                                                                            title="{{ $name }}">
                                                                    @endif
                                                                </td>
                                                                <td class="cart-product-price cart-price"
                                                                    data-total_cart="{{ $price }}">
                                                                    <strong>{{ number_format($price) }}đ</strong>
                                                                </td>
                                                                <td><a class="delete delete-item-cartPrice"
                                                                        data-id="{{ $id }}"
                                                                        href="javascript:void(0)"><i class="fa fa-times"
                                                                            aria-hidden="true"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endif

                                            @if (!empty($cartDomain))
                                                <label class="cursor">
                                                    <h4>
                                                        <input type="radio" name="checkout_type" class="checkout_type"
                                                            value="3"
                                                            @if (empty($cart) && empty($cartPrice)) checked @endif>
                                                        Đơn hàng Domain
                                                    </h4>
                                                </label>
                                                <table class="bg--2 table mb--30">
                                                    <thead>
                                                        <tr>
                                                            <th>STT</th>
                                                            <!-- <th>Hình ảnh</th> -->
                                                            <th>Tên</th>
                                                            <th>Giá</th>
                                                            <th>Số lưng</th>
                                                            <!-- <th>Tổng</th> -->
                                                            <th>Xoá</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $totalItem = 0;
                                                            $totalBill = 0;
                                                            $stt = 0;
                                                        @endphp
                                                        @foreach ($cartDomain as $key => $item)
                                                            @php
                                                                $stt++;
                                                                $text_domain = $item['text_domain'];
                                                                $name = $item['name'];
                                                                $price = $item['price'];
                                                                $qty = $item['quantity'];
                                                                $total_price = $qty * $price;
                                                                //$totalItemPrice += $qty;
                                                                $totalBill_cartAndPrice += $qty * $price;
                                                                $id = $item['id'];
                                                            @endphp
                                                            <tr class="item-cart item-cart-{{ $id }}"
                                                                data-id="{{ $id }}">
                                                                <td>{{ $stt }}</td>
                                                                <td class="cart-product-price">
                                                                    <strong>{{ $text_domain . '.' . $name }}</strong>
                                                                </td>
                                                                <td class="cart-product-price">
                                                                    <strong>{{ number_format($price) }}đ</strong> / năm
                                                                </td>
                                                                <td>
                                                                    <div class="quantity-2 quantity"
                                                                        data-price="{{ $price }}"
                                                                        data-qty="{{ $qty }}">
                                                                        <input type="number"
                                                                            class="quantity-input-custom quantity-input pro_qty"
                                                                            name="qty" value="{{ $qty }}"
                                                                            min="1">
                                                                        <div class="dec qtybutton update-cart-domain-btn"
                                                                            data-id="{{ $id }}"
                                                                            data-type="minus"><i
                                                                                class="fa fa-angle-down "></i></div>
                                                                        <div class="inc qtybutton update-cart-domain-btn"
                                                                            data-id="{{ $id }}"
                                                                            data-type="plus"><i
                                                                                class="fa fa-angle-up"></i></div>
                                                                    </div>
                                                                </td>
                                                                <td class="cart-price cart-product-price cart-product-total_price"
                                                                    id="total_price_domain"
                                                                    data-total_cart="{{ $total_price }}">
                                                                    <strong>
                                                                        <span
                                                                            class="js-total-price_domain">{{ number_format($total_price) }}</span>đ
                                                                        / <span class="year-domain">
                                                                            @if ($qty > 1)
                                                                                {{ $qty }}
                                                                            @endif
                                                                        </span>năm</strong>
                                                                </td>
                                                                <td>
                                                                    <a class="delete delete-item-cartDomain"
                                                                        data-id="{{ $id }}"
                                                                        href="javascript:void(0)"><i
                                                                            class="fa fa-times"></i></a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endif


                                        </div>
                                        @if (!empty($cart) || !empty($cartPrice) || !empty($cartDomain))
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="cart-shiping-update-wrapper">
                                                        <span class="delete-cart">
                                                            <svg fill="#dd2121" height="64px" width="64px"
                                                                version="1.1" id="Layer_1"
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                viewBox="0 0 512 512" xml:space="preserve">
                                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                    stroke-linejoin="round"></g>
                                                                <g id="SVGRepo_iconCarrier">
                                                                    <g>
                                                                        <g>
                                                                            <g>
                                                                                <path
                                                                                    d="M207.495,215.579c-4.466,0-8.084,3.62-8.084,8.084v204.8c0,4.465,3.618,8.084,8.084,8.084 c4.466,0,8.084-3.62,8.084-8.084v-204.8C215.579,219.199,211.96,215.579,207.495,215.579z">
                                                                                </path>
                                                                                <path
                                                                                    d="M78.147,495.832H67.368c-4.466,0-8.084,3.62-8.084,8.084c0,4.465,3.618,8.084,8.084,8.084h10.779 c4.466,0,8.084-3.62,8.084-8.084C86.232,499.451,82.613,495.832,78.147,495.832z">
                                                                                </path>
                                                                                <path
                                                                                    d="M344.926,428.463v-204.8c0-4.465-3.619-8.084-8.084-8.084s-8.084,3.62-8.084,8.084v204.8 c0,4.465,3.619,8.084,8.084,8.084S344.926,432.928,344.926,428.463z">
                                                                                </path>
                                                                                <path
                                                                                    d="M423.074,53.895h-35.032V29.642C388.042,13.297,374.744,0,358.4,0H185.937c-16.344,0-29.642,13.297-29.642,29.642v24.253 h-35.032c-16.344,0-29.642,13.297-29.642,29.642v53.895c0,13.627,9.243,25.134,21.787,28.586l10.549,316.486 c0.024,4.794,1.192,9.325,3.243,13.328h-16.717c-4.466,0-8.084,3.62-8.084,8.084c0,4.465,3.618,8.084,8.084,8.084h97.011 c4.466,0,8.084-3.62,8.084-8.084c0-4.465-3.619-8.084-8.084-8.084H153.6c-7.43,0-13.474-6.044-13.474-13.474 c0-0.089-0.001-0.18-0.004-0.269l-10.501-315.015h207.221c4.466,0,8.084-3.62,8.084-8.084c0-4.465-3.619-8.084-8.084-8.084 H121.306c-0.024,0-0.047,0-0.07,0c-7.417-0.015-13.447-6.053-13.447-13.474v-18.863h185.937c4.466,0,8.084-3.62,8.084-8.084 c0-4.465-3.619-8.084-8.084-8.084H107.79V83.537c0-7.43,6.044-13.474,13.474-13.474h301.81c7.43,0,13.474,6.044,13.474,13.474 v53.895c0,7.42-6.03,13.459-13.447,13.474c-0.021,0-0.045,0-0.07,0h-43.073c-4.466,0-8.084,3.62-8.084,8.084 c0,4.465,3.619,8.084,8.084,8.084h34.758l-10.501,315.015c-0.003,0.089-0.004,0.18-0.004,0.269 c0,7.43-6.044,13.474-13.474,13.474H239.832c-4.466,0-8.084,3.62-8.084,8.084c0,4.465,3.618,8.084,8.084,8.084h150.905 c16.296,0,29.562-13.219,29.642-29.497l10.549-316.486c12.545-3.451,21.787-14.959,21.787-28.586V83.537 C452.716,67.192,439.418,53.895,423.074,53.895z M371.874,53.895h-199.41V29.642c0-7.43,6.044-13.474,13.474-13.474H358.4 c7.43,0,13.474,6.044,13.474,13.474V53.895z">
                                                                                </path>
                                                                                <path
                                                                                    d="M280.253,428.463v-204.8c0-4.465-3.618-8.084-8.084-8.084c-4.466,0-8.084,3.62-8.084,8.084v204.8 c0,4.465,3.618,8.084,8.084,8.084C276.634,436.547,280.253,432.928,280.253,428.463z">
                                                                                </path>
                                                                            </g>
                                                                        </g>
                                                                    </g>
                                                                </g>
                                                            </svg> Xoá toàn bộ
                                                        </span>
                                                        <div class="cart-clear">
                                                            <div class="grand-totall">
                                                                <h5 class="grand-totall-title mb-0" style="color:#df4d53">
                                                                    TỔNG TIỀN: <span class="js-total_bill">
                                                                        {{ number_format($totalBill_cartAndPrice) }}</span>đ
                                                                </h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>

                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home"
                                    style="cursor:pointer;" type="button" role="tab" aria-controls="home"
                                    aria-selected="true">{{ session('lang') && session('lang') != '1' ? 'Delivery' : 'Giao món tận nhà' }}</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile"
                                    type="button" role="tab" aria-controls="profile" aria-selected="false"
                                    style="cursor:pointer;">{{ session('lang') && session('lang') != '1' ? 'Booking' : 'Đặt bàn' }}</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                aria-labelledby="home-tab">
                                <div class="cart-page-total-wrapper">
                                    <div class="checkout-wrapper bg--2">
                                        @php
                                            $url = route('post.checkout');
                                        @endphp
                                        <form action="{{ $url }}" method="post" id="checkout-form"
                                            class="form">
                                            @csrf
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="checkout-title">
                                                        <h3>Thông tin người nhận</h3>
                                                    </div>
                                                    <div class="checkout-form">
                                                        @php

                                                            $order_type = 1;

                                                            if (empty($cart)) {
                                                                if (!empty($cartPrice)) {
                                                                    $order_type = 2;
                                                                } else {
                                                                    if (!empty($cartDomain)) {
                                                                        $order_type = 3;
                                                                    }
                                                                }
                                                            }

                                                        @endphp
                                                        <input type="hidden" name="order_type" id="order_type"
                                                            value="{{ $order_type }}">
                                                        <div class="form-row mb--30">
                                                            <div class="form__group col-md-12">
                                                                <label for="order_customer"
                                                                    class="form__label">{{ session('lang') && session('lang') != '1' ? 'Full name' : 'Họ tên' }}
                                                                    <span>*</span></label>
                                                                <input type="text" name="order_customer"
                                                                    id="order_customer"
                                                                    class="form__input form__input--2 p-2"
                                                                    value="{{ $order_customer ?? '' }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="form-row mb--30 customer_domain dangky-customer_domain"
                                                            style="@if ($order_type != 3) display: none @endif">
                                                            <div class="form__group col-12">
                                                                <label for="order_address" class="form__label">Đăng
                                                                    ký<span>*</span></label>
                                                                <select class="form__input form-control p-2"
                                                                    name="for_customer_domain" id="for_customer_domain">
                                                                    <option value="canhan"
                                                                        @if (Request::get('for_customer_domain') == 'canhan') selected @endif>
                                                                        Cá nhân
                                                                    </option>
                                                                    <option value="congty"
                                                                        @if (Request::get('for_customer_domain') == 'congty') selected @endif>
                                                                        Công ty
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        {{-- <div class="form-row mb--30 customer_domain cmnd-customer_domain"
                                                            style="@if ($order_type != 3) display: none @endif">
                                                            <div class="form__group col-12">
                                                                <label for="order_address" class="form__label">Chứng minh nhân
                                                                    dân<span>*</span></label>
                                                                <input type="text" name="cmnd_customer_domain"
                                                                    value="{{ $cmnd_customer_domain ?? '' }}"
                                                                    id="cmnd_customer_domain"
                                                                    class="form__input form__input--2 p-2" required>
                                                            </div>
                                                        </div> --}}
                                                        {{-- <div class="form-row mb--30 customer_domain fax-customer_domain"
                                                            style="display: none">
                                                            <div class="form__group col-12">
                                                                <label for="order_address" class="form__label">Mã số
                                                                    thuế<span>*</span></label>
                                                                <input type="text" name="fax_customer_domain"
                                                                    value="{{ $fax_customer_domain ?? '' }}"
                                                                    id="fax_customer_domain"
                                                                    class="form__input form__input--2 p-2" required>
                                                            </div>
                                                        </div> --}}
                                                        <div class="form-row mb--30">
                                                            <div class="form__group col-12">
                                                                <label for="order_address"
                                                                    class="form__label">{{ session('lang') && session('lang') != '1' ? 'Address' : 'Địa chỉ' }}<span>*</span></label>
                                                                <input type="text" name="order_address"
                                                                    id="order_address"
                                                                    class="form__input form__input--2 p-2"
                                                                    value="{{ $order_address ?? '' }}" required>
                                                            </div>
                                                        </div>
                                                        {{-- <div class="form-row">
                                                            <div class="form__group col-md-6 order-province mb--30">
                                                                <label for="order_province" class="form__label">Tỉnh/thành
                                                                    phố<span>*</span></label>
                                                                <input type="text" name="order_province"
                                                                    value="{{ $order_province ?? '' }}" id="order_province"
                                                                    class="form__input form__input--2 p-2" required>
                                                            </div>
                                                            <div class="form__group col-md-6 order-country mb--30">
                                                                <label for="order_country" class="form__label">Quốc
                                                                    gia<span>*</span></label>
                                                                <input type="text" name="order_country"
                                                                    value="{{ $order_country ?? '' }}" id="order_country"
                                                                    class="form__input form__input--2 p-2" required>
                                                            </div>
                                                        </div> --}}
                                                        <div class="form-row mb--30">
                                                            <div class="form__group col-md-6 mb-sm--30">
                                                                <label for="order_phone"
                                                                    class="form__label">{{ session('lang') && session('lang') != '1' ? 'Phone' : 'Số điện thoại' }}<span>*</span></label>
                                                                <input type="text" name="order_phone" id="order_phone"
                                                                    class="form__input form__input--2 p-2"
                                                                    value="{{ $order_phone ?? '' }}" required>
                                                            </div>
                                                            <div class="form__group col-md-6">
                                                                <label for="order_email" class="form__label">Địa chỉ
                                                                    Email</label>
                                                                <input type="email" name="order_email" id="order_email"
                                                                    class="form__input form__input--2 p-2"
                                                                    value="{{ $order_email ?? '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form__group col-12">
                                                                <label for="orderNotes"
                                                                    class="form__label">{{ session('lang') && session('lang') != '1' ? 'Message' : 'Ghi chú' }}</label>
                                                                <textarea class="form__input form__input--2 p-2 form__input--textarea" id="order_note" name="order_note">{{ $order_note ?? '' }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="error"></div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6 mt-md--30">
                                                    <div class="order-details">
                                                        <h3 class="heading-tertiary">Phương thức thanh toán</h3>
                                                        <input type="hidden" name="total_price_form"
                                                            id="total_price_form" value="{{ $totalBill_cartAndPrice }}">
                                                        <div class="checkout-payment" id="list-pay-method">

                                                            <div class="payment-group single-ship">
                                                                <label><input type="radio" value="cod"
                                                                        name="order_payment" checked>
                                                                </label>
                                                                <span class="payment-info">Thanh toán khi nhận hàng
                                                                    (COD)</span>
                                                            </div>

                                                            {{-- <div class="payment-group single-ship">
                                                                <label><input type="radio" value="Visa/Master/JCB"
                                                                        name="order_payment">
                                                                </label>
                                                                <span class="payment-info">Visa/Master/JCB</span>
                                                            </div> --}}

                                                            {{-- <div class="payment-group single-ship">
                                                                <label><input type="radio" value="ATM_ONLINE"
                                                                        name="order_payment">
                                                                </label>
                                                                <span class="payment-info">Thanh toán bằng th ATM</span>
                                                            </div> --}}

                                                            <div class="payment-group single-ship">
                                                                <label><input type="radio" value="IB_ONLINE"
                                                                        name="order_payment">
                                                                </label>
                                                                <span class="payment-info">Thanh toán bằng Internet
                                                                    Banking</span>
                                                            </div>

                                                            {{-- <div class="payment-group single-ship">
                                                                <label><input type="radio" value="QRCODE" name="order_payment">
                                                                </label>
                                                                <span class="payment-info">Thanh ton bằng QRCode</span>
                                                            </div> --}}

                                                            {{-- <div class="payment-group single-ship">
                                                                <label><input type="radio" value="TRA_GOP"
                                                                        name="order_payment">
                                                                </label>
                                                                <span class="payment-info">Thanh toán trả góp</span>
                                                            </div> --}}

                                                            {{-- <h6 class="text-red mb-3" style="color: red;">Phí ship: Cửa hng liên
                                                                hệ lại với khách hàng</h6> --}}

                                                            <div class="payment-btn-group">
                                                                <button type="submit" class="btn btn-style-3 btn-submit"
                                                                    style="background:#b30000">Đặt hàng
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <section class="cta-form_section">
                                    <a title="Đặt bàn" style="display: unset!important;height: 1px;" href="#"
                                        class="anchor_item colelem shared_content" id="reservation"
                                        data-sizepolicy="fixed" data-pintopage="page_fluidx"
                                        data-content-guid="reservation_content"></a>
                                    <div class="clearfix colelem" id="pu20564">
                                        <div class="h2 clearfix grpelem shared_content" id="u7885-4"
                                            data-sizepolicy="fixed" data-pintopage="page_fixedCenter"
                                            data-content-guid="u7885-4_content">

                                            <h2 id="u7885-2">
                                                {{ session('lang') && session('lang') != '1' ? 'Booking' : 'Đặt bàn' }}
                                            </h2>
                                        </div>
                                        <form method="post" enctype="multipart/form-data"
                                            action="{{ route('send.contact') }}"
                                            class="form-grp clearfix grpelem form form--contact" id="widgetu7903"
                                            data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                            @csrf
                                            @if (!empty(session('success')))
                                                <script>
                                                    alert('Thông tin của bạn đã được gửi.')
                                                </script>
                                            @endif
                                            <input type="hidden" name="type_cta" value="true">
                                            <input type="hidden" name="url_type" value="gio-hang">

                                            <div class="fld-grp clearfix grpelem empty" id="widgetu7911"
                                                data-required="true" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">
                                                <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u7913-4"
                                                    for="widgetu7911_input" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <span class="actAsPara shared_content"
                                                        data-content-guid="u7913-4_0_content">Name:</span>
                                                </label>
                                                <span
                                                    class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                                                    id="u7912-4" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <input required class="wrapped-input shared_content" type="text"
                                                        spellcheck="false"
                                                        placeholder="{{ session('lang') && session('lang') != '1' ? 'Full name' : 'Họ tên' }}"
                                                        oninvalid="this.setCustomValidity('Vui lòng nhập tên')"
                                                        onchange="this.setCustomValidity('')" id="widgetu7911_input"
                                                        name="customer_name" data-sizepolicy="fixed"
                                                        data-pintopage="page_fixedLeft"
                                                        data-content-guid="widgetu7911_input_content"
                                                        value=""><label class="wrapped-input fld-prompt"
                                                        id="widgetu7911_prompt" for="widgetu7911_input"><span
                                                            class="actAsPara shared_content"
                                                            data-content-guid="widgetu7911_prompt_0_content">Name</span></label>
                                                </span>
                                            </div>

                                            <div class="clearfix grpelem" id="u7906-4" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">

                                                <p class="shared_content" data-content-guid="u7906-4_0_content">Submitting
                                                    Form...</p>
                                            </div>
                                            <div class="clearfix grpelem" id="u7915-4" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">

                                                <p class="shared_content" data-content-guid="u7915-4_0_content">The server
                                                    encountered an error.</p>
                                            </div>
                                            <div class="clearfix grpelem" id="u7905-4" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">

                                                <p class="shared_content" data-content-guid="u7905-4_0_content">Form
                                                    received.</p>
                                            </div>


                                            <div class="fld-grp clearfix grpelem empty" id="widgetu8040"
                                                data-required="true" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">
                                                <!-- none box -->
                                                <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8042-4"
                                                    for="widgetu8040_input" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <span class="actAsPara shared_content"
                                                        data-content-guid="u8042-4_0_content">Cell
                                                        Phone:</span>
                                                </label>
                                                <span
                                                    class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                                                    id="u8043-4" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <input required class="wrapped-input shared_content" type="tel"
                                                        spellcheck="false"
                                                        placeholder="{{ session('lang') && session('lang') != '1' ? 'Phone' : 'Số điện thoại' }}"
                                                        oninvalid="this.setCustomValidity('Vui lòng nhập số diện thoi')"
                                                        onchange="this.setCustomValidity('')" id="widgetu8040_input"
                                                        name="customer_phone" data-sizepolicy="fixed"
                                                        data-pintopage="page_fixedLeft"
                                                        data-content-guid="widgetu8040_input_content"
                                                        value=""><label class="wrapped-input fld-prompt"
                                                        id="widgetu8040_prompt" for="widgetu8040_input"><span
                                                            class="actAsPara shared_content"
                                                            data-content-guid="widgetu8040_prompt_0_content">Phone</span></label>
                                                </span>
                                            </div>


                                            <div class="fld-grp clearfix grpelem empty" id="widgetu8097"
                                                data-required="true" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">
                                                <!-- none box -->
                                                <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4"
                                                    for="widgetu8149_input" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <span class="actAsPara shared_content"
                                                        data-content-guid="u8151-4_0_content">Guest:</span>
                                                </label>
                                                <span
                                                    class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                                                    id="u8226-4" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <input required class="wrapped-input shared_content" type="number"
                                                        min="1" id="widgetu8225_input"
                                                        placeholder="{{ session('lang') && session('lang') != '1' ? 'Guest' : 'Khách' }}"
                                                        oninvalid="this.setCustomValidity('Vui lòng nhập số lượng')"
                                                        onchange="this.setCustomValidity('')" name="customer_guest"
                                                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft"
                                                        data-content-guid="widgetu8225_input_content" value=""
                                                        style="margin-left: 18px; padding-left: 10px !important;">
                                                    <label class="wrapped-input fld-prompt" id="widgetu8225_prompt"
                                                        for="widgetu8225_input">
                                                    </label>
                                                </span>
                                            </div>


                                            <div class="fld-grp clearfix grpelem empty" id="widgetu8149"
                                                data-required="true" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">
                                                <!-- none box -->
                                                <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4"
                                                    for="widgetu8225_input" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <span class="actAsPara shared_content"
                                                        data-content-guid="u8228-4_0_content">Time:</span>
                                                </label>

                                                <span style="line-height:1.2;"
                                                    class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                                                    id="u8152-4" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <input required class="wrapped-input shared_content" type="date"
                                                        id="widgetu8149_input"
                                                        placeholder="{{ session('lang') && session('lang') != '1' ? 'Date' : 'Ngày' }}"
                                                        oninvalid="this.setCustomValidity('Vui lòng chọn ngày')"
                                                        onchange="this.setCustomValidity('')" name="date"
                                                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft"
                                                        data-content-guid="widgetu8149_input_content" value=""
                                                        style="margin-left: 18px; padding-left: 10px !important;height:67px;display:flex;align-items:center;">
                                                    <label class="wrapped-input fld-prompt" id="widgetu8149_prompt"
                                                        for="widgetu8149_input">
                                                        <!-- <span class="actAsPara shared_content" data-content-guid="widgetu8149_prompt_0_content">Date</span> -->
                                                    </label>
                                                </span>
                                            </div>



                                            <div class="fld-grp clearfix grpelem empty person-widget" id="widgetu8149"
                                                data-required="true" style="left: 310px;" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">
                                                <!-- none box -->
                                                <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4"
                                                    for="widgetu8225_input" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <span class="actAsPara shared_content"
                                                        data-content-guid="u8228-4_0_content">Date:</span>
                                                </label>
                                                <span style="line-height:1.2;"
                                                    class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                                                    id="u8226-4" data-sizepolicy="fixed"
                                                    data-pintopage="page_fixedLeft">
                                                    <input required class="wrapped-input shared_content" type="time"
                                                        id="widgetu8225_input"
                                                        placeholder="{{ session('lang') && session('lang') != '1' ? 'Time' : 'Giờ' }}"
                                                        oninvalid="this.setCustomValidity('Vui lòng chọn giờ')"
                                                        onchange="this.setCustomValidity('')" name="time"
                                                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft"
                                                        data-content-guid="widgetu8225_input_content" value=""
                                                        style="margin-left: 18px; padding-left: 10px !important;height:67px;display:flex;align-items:center;gap:3px;">
                                                    <label class="wrapped-input fld-prompt" id="widgetu8225_prompt"
                                                        for="widgetu8225_input">
                                                        <!-- <span class="actAsPara shared_content" data-content-guid="widgetu8225_prompt_0_content">Time</span> -->
                                                    </label>
                                                </span>
                                            </div>
                                            <button
                                                class="submit-btn NoWrap museBGSize transition button-1 clearfix grpelem"
                                                id="u7904-4" type="submit" value="Submit" data-sizepolicy="fixed"
                                                data-pintopage="page_fixedLeft">
                                                <div style="height:32px;" class="shared_content"
                                                    data-content-guid="u7904-4_0_content">
                                                    <p class="text-center text-white">
                                                        {{ session('lang') && session('lang') != '1' ? 'Booking' : 'Đặt bàn' }}
                                                    </p>
                                                </div>
                                            </button>
                                        </form>
                                    </div>
                                </section>
                            </div>
                        </div>
                    @else
                        @if (session('lang') && session('lang') != '1')
                            <div class="text-center mb-5 mt-5" style="font-size: 30px">Cart is empty</div>
                        @else
                            <div class="text-center mb-5 mt-5" style="font-size: 30px">Giỏ hàng trống</div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
