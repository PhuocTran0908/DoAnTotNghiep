@php
    $id = $product->product_id;
    $name = $product->product_name;
    $slug = $product->product_slug;
    $sapo = $product->product_sapo;
    $brief = $product->product_brief;
    $content = $product->product_content;
    $specification = $product->product_specification;
    $price = $product->product_price;
    $images = json_decode($product->product_image);
    $image360 = !empty($product->product_image360) ? json_decode($product->product_image360) : '';
    $thumbnails = json_decode($product->product_thumbnail);
    $quantity = $product->product_quantity;
    $rate = $product->product_rate;
    $sold = $product->product_sold;
    $view = $product->product_view;
    $child = $product->childProducts ?? null;

    $background = '';
    if (!empty($product->product_thumbnail)) {
        $thumnail = json_decode($product->product_thumbnail);
        $background = $thumnail[0]->thumbnail_pc != '' ? $thumnail[0]->thumbnail_pc : '';
    }
@endphp
@php

    $svg_eye =
        '<svg xmlns="http://www.w3.org/2000/svg" class="eye-product-svg" height="50" viewBox="0 -131 512.00026 512" width="50"><path d="m509.769531 115.890625c-92.234375-98.390625-196.074219-134.390625-308.625-107.007813-88.34375 21.496094-157.425781 76.5625-190.742187 107.472657-12.476563 11.578125-13.90625 30.238281-3.332032 43.410156 9.992188 12.4375 27.992188 16.449219 42.753907 9.546875l10.78125-5.035156c65.5 57.421875 133.546875 86.453125 202.558593 86.453125 4.566407 0 9.152344-.125 13.726563-.382813 112.5625-6.269531 185.78125-86.90625 188.84375-90.335937 3.035156-3.398438 2.734375-8.609375-.660156-11.644531-3.382813-3.019532-8.617188-2.742188-11.644531.660156-.703126.789062-71.660157 78.957031-177.453126 84.851562-70.546874 3.914063-140.75-24.835937-208.449218-85.5-2.449219-2.210937-6.007813-2.726562-8.988282-1.332031l-15.6875 7.320313c-7.980468 3.710937-17.628906 1.660156-22.925781-4.925782-5.171875-6.449218-4.460937-15.277344 1.707031-20.996094 59.882813-55.566406 271.203126-219.859374 476.109376-1.273437 3.109374 3.328125 8.339843 3.496094 11.652343.375 3.320313-3.113281 3.492188-8.332031.375-11.65625zm0 0"></path><path d="m446.324219 133.898438c2.078125 0 4.164062-.78125 5.765625-2.351563 3.253906-3.183594 3.3125-8.402344.128906-11.660156-45.042969-46.050781-90.726562-70.246094-134.222656-80.414063-40.734375-11.238281-83.175782-9.359375-126.734375 5.574219-76.691407 23.277344-129.566407 73.703125-130.582031 74.699219-3.265626 3.183594-3.328126 8.394531-.144532 11.65625 3.195313 3.277344 8.414063 3.320312 11.660156.15625.398438-.394532 34.328126-32.953125 86.160157-56.855469-3.738281 11.082031-5.871094 22.699219-5.871094 34.457031 0 59.542969 48.449219 107.988282 107.996094 107.988282s107.992187-48.445313 107.992187-107.988282c0-12.433594-2.21875-24.753906-6.429687-36.425781 27.179687 13.621094 53.355469 33.09375 78.386719 58.683594 1.617187 1.652343 3.753906 2.480469 5.894531 2.480469zm-185.84375 65.1875c-49.582031 0-89.921875-40.34375-89.921875-89.925782 0-14.101562 3.34375-28.074218 9.695312-40.609375 18.730469-7.914062 37.222656-13.183593 55.445313-15.9375-9.777344 4.316407-18.265625 11-24.617188 19.441407 11.347657.046874 20.535157 9.25 20.535157 20.609374 0 11.386719-9.230469 20.617188-20.617188 20.617188-4.660156 0-8.910156-1.605469-12.363281-4.210938 0 .027344-.003907.058594-.003907.085938 0 34.160156 27.6875 61.847656 61.847657 61.847656 34.15625 0 61.847656-27.6875 61.847656-61.847656 0-26.667969-16.910156-49.324219-40.566406-58.007812 19.632812 1.835937 38.855469 6.839843 57.609375 15.023437 7.222656 13.21875 11.03125 28.019531 11.03125 42.984375 0 49.585938-40.335938 89.929688-89.921875 89.929688zm0 0"></path></svg>';
    $svg_cart = '<svg xmlns="http://www.w3.org/2000/svg" class="cart-product-svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 450.391 450.391" style="enable-background:new 0 0 450.391 450.391;" xml:space="preserve" width="35" height="35">
            <g>
            	<g>
            		<g>
            			<path d="M143.673,350.322c-25.969,0-47.02,21.052-47.02,47.02c0,25.969,21.052,47.02,47.02,47.02     c25.969,0,47.02-21.052,47.02-47.02C190.694,371.374,169.642,350.322,143.673,350.322z M143.673,423.465     c-14.427,0-26.122-11.695-26.122-26.122c0-14.427,11.695-26.122,26.122-26.122c14.427,0,26.122,11.695,26.122,26.122     C169.796,411.77,158.1,423.465,143.673,423.465z"/>
            			<path d="M342.204,350.322c-25.969,0-47.02,21.052-47.02,47.02c0,25.969,21.052,47.02,47.02,47.02s47.02-21.052,47.02-47.02     C389.224,371.374,368.173,350.322,342.204,350.322z M342.204,423.465c-14.427,0-26.122-11.695-26.122-26.122     c0-14.427,11.695-26.122,26.122-26.122s26.122,11.695,26.122,26.122C368.327,411.77,356.631,423.465,342.204,423.465z"/>
            			<path d="M448.261,76.037c-2.176-2.377-5.153-3.865-8.359-4.18L99.788,67.155L90.384,38.42     C83.759,19.211,65.771,6.243,45.453,6.028H10.449C4.678,6.028,0,10.706,0,16.477s4.678,10.449,10.449,10.449h35.004     c11.361,0.251,21.365,7.546,25.078,18.286l66.351,200.098l-5.224,12.016c-5.827,15.026-4.077,31.938,4.702,45.453     c8.695,13.274,23.323,21.466,39.184,21.943h203.233c5.771,0,10.449-4.678,10.449-10.449c0-5.771-4.678-10.449-10.449-10.449     H175.543c-8.957-0.224-17.202-4.936-21.943-12.539c-4.688-7.51-5.651-16.762-2.612-25.078l4.18-9.404l219.951-22.988     c24.16-2.661,44.034-20.233,49.633-43.886l25.078-105.012C450.96,81.893,450.36,78.492,448.261,76.037z M404.376,185.228     c-3.392,15.226-16.319,26.457-31.869,27.69l-217.339,22.465L106.58,88.053l320.261,4.702L404.376,185.228z"/>
            		</g>
            	</g>
            </g>
            </svg>';
    $svg_product =
        '<svg xmlns="http://www.w3.org/2000/svg" class="check-svg" height="15" viewBox="0 0 512 512" width="15"><path d="m369.164062 174.769531c7.8125 7.8125 7.8125 20.476563 0 28.285157l-134.171874 134.175781c-7.8125 7.808593-20.472657 7.808593-28.285157 0l-63.871093-63.875c-7.8125-7.808594-7.8125-20.472657 0-28.28125 7.808593-7.8125 20.472656-7.8125 28.28125 0l49.730468 49.730469 120.03125-120.035157c7.8125-7.808593 20.476563-7.808593 28.285156 0zm142.835938 81.230469c0 141.503906-114.515625 256-256 256-141.503906 0-256-114.515625-256-256 0-141.503906 114.515625-256 256-256 141.503906 0 256 114.515625 256 256zm-40 0c0-119.394531-96.621094-216-216-216-119.394531 0-216 96.621094-216 216 0 119.394531 96.621094 216 216 216 119.394531 0 216-96.621094 216-216zm0 0"/></svg>';
    $svg_start_is =
        '<svg xmlns="http://www.w3.org/2000/svg" class="start-product-svg" width="20" height="20" viewBox="0 0 32 32"><path fill="#FDD835" fill-rule="evenodd" stroke="#FFB500" stroke-width="1.5" d="M16 1.695l-4.204 8.518-9.401 1.366 6.802 6.631-1.605 9.363L16 23.153l8.408 4.42-1.605-9.363 6.802-6.63-9.4-1.367L16 1.695z"></path></svg>';
    $svg_start =
        '<svg xmlns="http://www.w3.org/2000/svg" class="start-product-svg" width="20" height="20" viewBox="0 0 32 32"><path fill="none" fill-rule="evenodd" stroke="#FFB500" stroke-width="1.5" d="M16 1.695l-4.204 8.518-9.401 1.366 6.802 6.631-1.605 9.363L16 23.153l8.408 4.42-1.605-9.363 6.802-6.63-9.4-1.367L16 1.695z"></path></svg>';

@endphp
@extends('frontend.layout.layout')
@push('mystyle')
    @if (!empty($schema))
        {!! $schema->data !!}
    @endif
    @if (!empty($schema_faq_product))
        {!! $schema_faq_product->data !!}
    @endif
    @if (!empty($schema_breadrum_detail_product))
        {!! $schema_breadrum_detail_product->data !!}
    @endif

    <link href="{{ asset('assets/frontend/css/swiper.min.css') }}" rel="stylesheet">

    <style>
        img {
            max-width: 100%;
        }

        swiper-container {
            width: 100%;
            height: 100%;
        }

        swiper-slide {
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        swiper-slide img {
            cursor: pointer;
            width: 100%;
        }

        swiper-container {
            width: 100%;
            height: 465px;
            margin-left: auto;
            margin-right: auto;
        }

        swiper-slide {
            background-size: cover;
            background-position: center;
        }

        .mySwiper {
            height: 85%;
        }

        .mySwiper2 {
            height: 135px;
            box-sizing: border-box;
            padding: 10px 0;
        }

        .mySwiper2 swiper-slide {
            width: 25%;
            opacity: 0.4;
        }

        .mySwiper2 swiper-slide img {
            height: 100%;
        }

        .mySwiper2 .swiper-slide-thumb-active {
            opacity: 1;
        }

        svg {
            width: 22px;
        }

        .add-to-cart:nth-child(1):hover {
            background-color: #fa9e09 !important;
        }

        .add-to-cart:nth-child(2):hover {
            background-color: #ef1527 !important;
        }

        @media only screen and (max-width: 992px) {
            .row {
                flex-wrap: wrap;
            }

            .col-lg-6 {
                width: 100% !important;
            }
          
          .detail-product-information{
          	 margin-block-start: 10px;
          }

            .item-product-related {
                width: 45.5% !important;
            }
        }

        @media only screen and (max-width: 576px) {
            .main-content-wrapper {
                padding-top: 0 !important;
                margin-top: 0 !important;
            }

            .item-product-related {
                width: 100% !important;
            }
        }

    </style>

@endpush

@push('myscript')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>
@endpush

@section('content')
    <div class="breadcrumb-area flex-center"
        style="background:url({{ $background }}); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{ url('/') }}">Trang chủ</a></li>
                        @if (!empty($categories))
                            @foreach ($categories as $category)
                                <li><a
                                        href="{{ category_link($category->category_id, $category->category_slug) }}">{{ $category->category_title }}</a>
                                </li>
                            @endforeach
                        @endif
                        <li class="current">{{ $name }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcumb area End -->
    @if ($product->product_price_sale != '' && $product->start_date_sale != '' && $product->end_date_sale != '')
        @php
            $checkDate_end = strtotime($product->end_date_sale);
            $isNow = strtotime(now());
        @endphp

        @if ($checkDate_end > $isNow)
            @push('myscript')
                <script>
                    // Set the date we're counting down to
                    var countDownDate = {{ $checkDate_end * 1000 }};

                    // Update the count down every 1 second
                    var x = setInterval(function() {

                        // Get today's date and time
                        var now = new Date().getTime();

                        // Find the distance between now and the count down date
                        var distance = countDownDate - now;

                        // Time calculations for days, hours, minutes and seconds
                        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        if (days != 0) {
                            $('._date').text(days + ' d');
                        } else {
                            $('._date').remove();
                        }

                        $('._hour').text(hours + " h")
                        $('._minute').text(minutes + " m")
                        $('._second').text(seconds + " s")

                        if (distance < 0) {
                            $('.flash-sale-countdown').html('Hết thi hạn khuyến mãi');
                        }
                    }, 1000);
                </script>
            @endpush
        @endif
    @endif

    <!-- Main Content Wrapper Start -->
    <div class="main-content-wrapper" id="pbuttonu5326" style="padding-top:40px;">
        <div class="single-products-area section-padding section-md-padding">
            <div class="container mb-5">
                <!-- Single Product Start -->
                <section class="mirora-single-product product-detail">
                    <h2 class="display-none" style="display: none;">{{ $name }}</h2>
                    <div class="row" style="display: flex; gap:20px; align-items:flex-start;">
                        <div class="col-lg-6 swiper-image-col" style="width: 60%;">
                            <!-- Tab Content Start -->
                            <swiper-container style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff;"
                                class="mySwiper" thumbs-swiper=".mySwiper2" loop="true" space-between="10"
                                navigation="true">
                                @if (!empty($images))
                                    @foreach ($images as $key => $image)
                                        @if (!empty($image))
                                            <swiper-slide style="border-radius:12px;">
                                                {{-- <a href="{{ getImage($image) }}" data-fancybox="product" data-fancybox-thumbs="image"> --}}
                                                <img src="{{ $image->image }}" style="border-radius:12px;"
                                                    title="{{ !empty($image->alt) ? $image->alt : $name }}"
                                                    alt="{{ !empty($image->alt) ? $image->alt : $name }}">
                                                {{-- </a> --}}
                                            </swiper-slide>
                                        @endif
                                    @endforeach
                                @endif
                            </swiper-container>

                            <div style="margin-top: 5px;">
                                <swiper-container class="mySwiper2" loop="true" space-between="10" slides-per-view="4"
                                    free-mode="true" watch-slides-progress="true">
                                    @if (!empty($images))
                                        @foreach ($images as $key => $image)
                                            @if (!empty($image))
                                                <swiper-slide style="border-radius:12px;">
                                                    <img src="{{ $image->image }}" style="border-radius:12px;"
                                                        title="{{ !empty($image->alt) ? $image->alt : $name }}"
                                                        alt="{{ !empty($image->alt) ? $image->alt : $name }}">
                                                </swiper-slide>
                                            @endif
                                        @endforeach
                                    @endif
                                </swiper-container>
                            </div>

                            <!-- Tab Content End -->
                        </div>

                        <div class="col-lg-6 detail-product-information" style="width:40%;">
                            <!-- Single Product Content Start -->
                            <div class="product-details-content" style="padding:0 15px;">
                                <div class="product-details-top">
                                    <h2 class="product-details-name" style="font-size:34px;line-height:1;">
                                        {{ $name }}
                                    </h2>

                                    <div class="ratings-wrap" style="display:flex;align-items:center; gap:10px;">
                                        <div class="sold-item flex-center"
                                            style="display: flex;align-items:center;gap:10px;">
                                            <div class="cart-product">{!! $svg_cart !!}</div>
                                            Đã bán: {{ $sold }}
                                        </div>
                                        <span> | </span>
                                        <div class="view-item flex-center"
                                            style="display: flex;align-items:center;gap:10px;">
                                            <div class="eye-product">{!! $svg_eye !!}</div>
                                            Lượt xem: {{ $view }}
                                        </div>
                                    </div>

                                    @if (!empty($product->product_sku))
                                        <div class="product-details-availability flex" style="font-size: 18px;">
                                            <b>Mã sản phẩm: </b><span class="text pl-2">{{ $product->product_sku ?? '' }}
                                            </span>
                                        </div>
                                    @endif
                                    @if ($price > 0)
                                        <div class="product-details-price-wrapper" style="margin-top:15px;">
                                            @if (!empty($product->product_price_sale))
                                                @if ($product->start_date_sale != '' && $product->end_date_sale != '' && $checkDate_end > $isNow)
                                                    <div class="cta-zone mb--10 mt--20">
                                                        <div class="flash-sale-price">
                                                            <span>{{ number_format($product->product_price_sale) }}
                                                                ₫</span>
                                                            <div class="sale">
                                                                <span class="list-price">{{ number_format($price) }}
                                                                    ₫</span>
                                                            </div>
                                                        </div>
                                                        <div class="flash-sale-countdown"><span>Kết thúc sau</span>
                                                            <div class="time">
                                                                <span class="colon _date"></span>
                                                                <span class="colon _hour"></span>
                                                                <span class="colon _minute"></span>
                                                                <span class="_second"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="money"
                                                        style="color:#ee4d2d;font-size:1.875rem;">{{ number_format($product->product_price_sale) }}
                                                        đ</span>
                                                    <span class="product-price-old"
                                                        style="text-decoration: line-through; margin-left:10px; font-size:1.5rem;">
                                                        <span class="money"> {{ number_format($price) }}đ</span>
                                                    </span>
                                                @endif
                                            @else
                                                <span class="money"
                                                    style="color:#ee4d2d;font-size:1.875rem;">{{ number_format($price) }}
                                                    đ</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if (!empty($brief))
                                        <div class="product-brief mt-3"
                                            style="margin-top:15px; font-size:18px;line-height:1.8;">
                                            {!! $brief !!}
                                        </div>
                                    @endif
                                </div>

                                <div class="product-details-bottom">
                                    @if (!empty($attribute))
                                        @foreach ($attribute as $key => $item)
                                            <div class="form-group mb--10 attribute-child flex align-items-center cursor">
                                                <label class="attribute-name">{{ $key }}<sup>*</sup></label>
                                                <div class="list-attribute">
                                                    @foreach ($item as $_item)
                                                        <div class="item hover-bg" data-id="{{ $_item['attribute_id'] }}"
                                                            data-product="{{ $_item['attribute_product'] }}">
                                                            {{ $_item['attribute_value'] }}</div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                        <hr>
                                    @endif

                                    <div class="product-details-action-wrapper mb--20" style="margin-top:15px;">
                                        @if ($price > 0)
                                            <div class="product-details-action-top align-items-center mb--20">
                                                <div class="quantity quantity-custom" style="font-size:18px;">
                                                    <span class="show-sm" style="margin-right:10px;">Số lượng: </span>
                                                    <input type="number" class="quantity-input" name="qty"
                                                        style="padding:5px;border-radius:10px;" id="pro_qty"
                                                        value="1" min="1"
                                                        max="{{ $quantity ? $quantity : '' }}">
                                                </div>

                                                <div style="margin-top:15px; margin-bottom:15px; display:flex">
                                                    <button type="button" data-id="{{ $id }}" data-qty="1"
                                                        style="padding:15px;border-radius:12px; width:150px;cursor: pointer;background:#e8a705;color:#fff;"
                                                        class="btn btn-medium add-to-cart">
                                                        Thêm vào giỏ hàng
                                                    </button>

                                                    <button type="button" data-id="{{ $id }}"
                                                        style="padding:15px;border-radius:12px;width:150px;margin-left:10px;cursor: pointer;background:#e20013;color:#fff;"
                                                        data-type="buynow" data-qty="1"
                                                        class="ml-3 btn buy-now-product btn-medium add-to-cart">
                                                        Mua ngay
                                                    </button>
                                                </div>
                                            </div>
                                        @else
                                            @php
                                                if (!empty($info)) {
                                                    $info = json_decode($info->value);
                                                }
                                            @endphp
                                            @if (!empty($info->phone_number))
                                                <a class=" btn btn-medium btn-style-2"
                                                    href="tel:{{ $info->phone_number }}">
                                                    Liên hệ: {{ $info->phone_number }}
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                    @if (!empty($tags) && count($tags) > 0)
                                        <p class="product-details-tags">
                                            Tags:
                                            @foreach ($tags as $tag)
                                                @if ($loop->last)
                                                    <a href="{{ tag_link($tag->tag_slug) }}">{{ $tag->tag_title }}</a>
                                                @else
                                                    <a href="{{ tag_link($tag->tag_slug) }}">{{ $tag->tag_title }}</a>,
                                                @endif
                                            @endforeach
                                        </p>
                                    @endif
                                    @include('frontend.social.fb_btn_like_comment')
                                </div>

                            </div>
                            <!-- Single Product Content End -->
                        </div>
                    </div>
                </section>
                <!-- Single Product End -->

                <!-- Single Product Tab Start -->
                <section class="product-details-tab @if (empty($content) && empty($specification)) d-none @endif"
                    style="margin-top:35px;">
                    <h2 class="display-none" style="display: none;">{{ $name }}</h2>

                    <div class="row">
                        <div class="col-12">
                            <ul class="product-details-tab-head nav nav-tab" id="singleProductTab" role="tablist"
                                style="display:flex; gap:10px;justify-content:center;font-size:20px;margin-bottom:15px;">
                                @if (!empty($content))
                                    <li class="nav-item product-details-tab-item">
                                        <div class="nav-link product-details-tab-link active" id="nav-desc-tab"
                                            data-toggle="tab" href="#nav-desc" role="tab" aria-controls="nav-desc"
                                            aria-selected="true" style="">Mô tả món ăn</div>
                                    </li>
                                @endif

                                @if (!empty($specification))
                                    <li> | </li>
                                    <li class="nav-item product-details-tab-item">
                                        <a class="nav-link product-details-tab-link  @if (empty($content)) active @endif"
                                            id="nav-info-tab" data-toggle="tab" href="#nav-info" role="tab"
                                            aria-controls="nav-info" aria-selected="true">Thông
                                            số sản phẩm</a>
                                    </li>
                                @endif
                            </ul>

                            @if (!empty($content))
                                <div class="product-details-tab-content tab-content"
                                    style="background-color: #ffff; border-radius:8px;padding:18px;">
                                    <div class="tab-pane fade show active" id="nav-desc" role="tabpanel"
                                        aria-labelledby="nav-desc-tab" style="color:#000 !important;line-height:1.5;">
                                        @if (!empty($content))
                                            {!! $sapo !!}
                                            {!! $content !!}
                                        @else
                                            <h2 class="text-center">Chưa có mô tả</h2>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            @if (!empty($specification))
                                <div class="tab-pane @if (empty($content)) fade show active @endif"
                                    role="tabpanel" id="nav-info" aria-labelledby="nav-details-tab">
                                    <div class="product-details-additional-info">
                                        {!! $specification !!}
                                    </div>
                                </div>
                            @endif


                        </div>
                    </div>
                </section>
                @include('frontend.social.fb_form_comment')
            </div>

            @if ($product->is_top_position && !empty($modules))
                @foreach ($modules as $module)
                    @php
                        $blade = $module->module_blade;
                    @endphp
                    @include('frontend.components.' . $blade)
                @endforeach
            @endif
            @include('frontend.related.product_related')
            @include('frontend.related.post_related')
            @include('frontend.related.gallery_related')

            @if (!$product->is_top_position && !empty($modules))
                @foreach ($modules as $module)
                    @php
                        $blade = $module->module_blade;
                    @endphp
                    @include('frontend.components.' . $blade)
                @endforeach
            @endif
        </div>
    </div>
@endsection
