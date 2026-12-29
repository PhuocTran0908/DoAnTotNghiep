@extends('frontend.layout.layout')
@push('mystyle')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/new/events.css') }}">
    @if (!empty($schema_breadrum_detail_category))
        {!! $schema_breadrum_detail_category->data !!}
    @endif
    <style>
        #text-dish-title:hover {
            color: #e20013 !important;
        }

        #add-cart-svg-slider:hover {
            transform: scale(1.25);
            transition: transform .25s ease;
        }

        .item-post:hover {
            transform: scale(1.02);
            transition: transform .25s ease;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: .375rem .75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--bs-body-color);
            background-color: var(--bs-form-control-bg);
            background-clip: padding-box;
            border: 1px solid #dcdcdd;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            border-radius: .375rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .btn {
            --bs-btn-padding-x: 0.75rem;
            --bs-btn-padding-y: 0.375rem;
            --bs-btn-font-family: ;
            --bs-btn-font-size: 1rem;
            --bs-btn-font-weight: 400;
            --bs-btn-line-height: 1.5;
            --bs-btn-color: #212529;
            --bs-btn-bg: transparent;
            --bs-btn-border-color: transparent;
            --bs-btn-border-radius: 0.375rem;
            --bs-btn-hover-border-color: transparent;
            --bs-btn-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), 0 1px 1px rgba(0, 0, 0, 0.075);
            --bs-btn-disabled-opacity: 0.65;
            display: inline-block;
            padding: var(--bs-btn-padding-y) var(--bs-btn-padding-x);
            font-family: var(--bs-btn-font-family);
            font-size: var(--bs-btn-font-size);
            font-weight: var(--bs-btn-font-weight);
            line-height: var(--bs-btn-line-height);
            color: var(--bs-btn-color);
            text-align: center;
            text-decoration: none;
            vertical-align: middle;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            border: var(--bs-btn-border-width) solid var(--bs-btn-border-color);
            border-radius: var(--bs-btn-border-radius);
            background-color: var(--bs-btn-bg);
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        section.menu_section .box {
            width: 92%;
            height: auto;
            background-color: #fff;
            border-radius: 70px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            box-sizing: border-box;
            padding: 30px 50px 30px 50px;
            margin: 0 auto;
        }

        section.menu_section .wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 25px 24px;
            box-sizing: border-box;
        }

        section.menu_section .title {
            margin: 0;
            font-family: '__Merienda_5';
            font-size: 28px;
            font-weight: 700;
            line-height: 36px;
            padding: 0px;

        }

        section.menu_section .title:hover {
            text-decoration: none;
            color: #F32121;
        }

        section.menu_section .title:visited {
            text-decoration: none;
            color: #F32121;
        }

        section.menu_section .card {
            width: calc(33.33% - 1rem);
            height: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            box-sizing: border-box;
            text-decoration: none;
            color: #2f2f2f;
            /* margin-bottom: 30px; */
        }

        section.menu_section .card-image {
            width: 100%;
            height: auto;
            max-height: 268px;
            background-size: cover;
        }

        section.menu_section .card-image>img {
            width: 100%;
            max-height: 268px;
            min-height: 250px;
            border-radius: 20px;
        }

        section.menu_section .card-content {

            flex-direction: column;
            gap: 12px;
        }

        section.menu_section .card-title,
        section.menu_section .card-price {
            font-family: '__Source Sans Pro_5';
            font-size: 21px;
            font-weight: 600;
            line-height: 26px;
            padding: 0px;
        }

        section.menu_section .card-dot {
            border-bottom: 2px dotted #000;
            flex-grow: 1;
            margin: 0 10px;
        }

        section.menu_section .card-description,
        section.menu_section .card-gram {
            font-family: '__Source Sans Pro_5';
            font-size: 18px;
            font-weight: 400;
            line-height: 24px;
            padding: 0px;
            color: #8E8E8E;
        }

        section.menu_section .col-flex {
            display: flex;
            justify-content: space-between;
        }

        @media (min-width: 768px) and (max-width: 1200px) {
            section.menu_section .card {
                width: calc(50% - 1rem) !important;
            }
        }

        @media (min-width: 540px) and (max-width: 767px) {
            section.menu_section .box {
                padding: 30px 24px 30px 24px;
            }

            section.menu_section .card {
                flex-direction: row;
                gap: 10px;
                width: 100%;
                padding: 0 8px 0 0;
            }

            section.menu_section .card-image {
                width: 100%;
                height: auto;
                /* max-width: calc(50% - 10px);
                                                                                                                                                max-height: calc(50% - 10px); */
            }

            section.menu_section .card-content {
                width: 100%;
                justify-content: center;
                flex-grow: 1;
                margin-bottom: 0;
            }
        }

        @media (max-width: 540px) {
            section.menu_section .box {
                padding: 30px 20px 30px 20px;
            }

            section.menu_section .card {
                width: 100%;
            }
        }
    </style>
@endpush
@section('content')
    @php
        $metadata = null;
        $background = '';
        if (!empty($category->meta_value)) {
            $metadata = json_decode($category->meta_value, false);
            $background =
                $metadata->banner_pc->image != ''
                    ? 'background:url(' .
                        $metadata->banner_pc->image .
                        '); background-size: cover; background-position: center;'
                    : '';
        }
        $svg_home = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" width="20" height="20" viewBox="0 0 460.298 460.297" style="enable-background:new 0 0 460.298 460.297;" xml:space="preserve">
<g>
    <g>
        <path d="M230.149,120.939L65.986,256.274c0,0.191-0.048,0.472-0.144,0.855c-0.094,0.38-0.144,0.656-0.144,0.852v137.041    c0,4.948,1.809,9.236,5.426,12.847c3.616,3.613,7.898,5.431,12.847,5.431h109.63V303.664h73.097v109.64h109.629    c4.948,0,9.236-1.814,12.847-5.435c3.617-3.607,5.432-7.898,5.432-12.847V257.981c0-0.76-0.104-1.334-0.288-1.707L230.149,120.939    z"/>
        <path d="M457.122,225.438L394.6,173.476V56.989c0-2.663-0.856-4.853-2.574-6.567c-1.704-1.712-3.894-2.568-6.563-2.568h-54.816    c-2.666,0-4.855,0.856-6.57,2.568c-1.711,1.714-2.566,3.905-2.566,6.567v55.673l-69.662-58.245    c-6.084-4.949-13.318-7.423-21.694-7.423c-8.375,0-15.608,2.474-21.698,7.423L3.172,225.438c-1.903,1.52-2.946,3.566-3.14,6.136    c-0.193,2.568,0.472,4.811,1.997,6.713l17.701,21.128c1.525,1.712,3.521,2.759,5.996,3.142c2.285,0.192,4.57-0.476,6.855-1.998    L230.149,95.817l197.57,164.741c1.526,1.328,3.521,1.991,5.996,1.991h0.858c2.471-0.376,4.463-1.43,5.996-3.138l17.703-21.125    c1.522-1.906,2.189-4.145,1.991-6.716C460.068,229.007,459.021,226.961,457.122,225.438z"/>
    </g>
</g>
</svg>';

        $breadrum_title = $category->category_title;
    @endphp
    <div class="main-content-wrapper archive-page">

        @include('frontend.temp_breadrum')

        <div class="container sort-page mt-3 mb-3">
            <h2 class="page-title" style="display: none;">{{ $category->category_title }}</h2>
            {{-- <form id="formPaginate">
                <div class="shop-toolbar">
                    <ul class="breadcrumb">
                        <li>
                            <a href="{{route('homepage')}}" class="mr-1 flex-center">
                                {!!$svg_home!!}
                            </a>
                        </li>
                        @if (!empty($categories))
                        <li>
                            @foreach ($categories as $key => $item)
                            <a class="flex-center" href="/{{$item->category_slug}}-ca{{$item->category_id}}.html" title="{{$item->category_title}}">
                                @if ($key < count($categories) - 1)
                                    {{$item->category_title . ', '}}
                                @else
                                    {{$item->category_title}}
                                @endif
                            </a>
                            @endforeach
                            <span class ="text-white"> / </span>
                        </li>
                        @endif
                        <li class="current flex-center">{{$category->category_title}}</li>
                    </ul>
                    <div class="right-breadrum">
                        @if ($type == 1)
                        <div class="product-showing sort-price">
                            <select class="short-select nice-select" name="sorted_by" id="sorted_by_price">
                                <option value="">-- Xếp theo giá --</option>
                                <option value="low2high" @if (Request::get('sorted_by') == 'low2high') selected @endif>
                                    Thấp đến Cao
                                </option>
                                <option value="high2low" @if (Request::get('sorted_by') == 'high2low') selected @endif>
                                    Cao đến Thấp
                                </option>
                            </select>
                        </div>
                        <div class="box-search-price flex-center">
                            <input type="number" name="price_from" class="form-control" placeholder="Giá từ" value="@if (Request::get('price_from')) {{ Request::get('price_from') }} @endif"/>
                            <input type="number" name="price_to" class="form-control ml-1" placeholder="Giá đến" value="@if (Request::get('price_to')) {{ Request::get('price_to') }} @endif"/>
                            <div class="">
                                <button type="button" class="btn btn-search-breadcrumb search-box-btn">
                                <i class="fa fa-search" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        @endif
                        <div class="product-showing sort-number">
                            <select class="short-select nice-select" name="item_per_page" id="item_per_page">
                                <option value="">Số lượng</option>
                                <option value="20" @if (Request::get('item_per_page') == 20) selected @endif>20
                                </option>
                                <option value="50"
                                        @if (Request::get('item_per_page') == 50) selected @endif>
                                    50
                                </option>
                                <option value="100" @if (Request::get('item_per_page') == 100) selected @endif>100
                                </option>
                            </select>
                        </div>
                        <div class="product-showing sort-status">
                            <select class="short-select nice-select" name="sorted_by" id="sorted_by_status">
                                <option value="newest" @if (Request::get('sorted_by') == 'newest') selected @endif>Mới nhất
                                </option>
                                <option value="oldest" @if (Request::get('sorted_by') == 'oldest') selected @endif>Cũ nhất
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </form> --}}
        </div>
        @if ($category->is_top_position && !empty($modules))
            @foreach ($modules as $module)
                @php
                    $blade = $module->module_blade;
                @endphp
                @include('frontend.components.' . $blade)
            @endforeach
        @endif
        <div class="blog-area mt-5 list-product">
            @if ($type == 1)
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="shop-product-wrap product-archive row animated" data-animate="fadeInUp"
                                data-relay="0" data-duration="1">
                                @if (!empty($pages) && count($pages) > 0)
                                    @foreach ($pages as $page)
                                        @php
                                            $id = $page->page_id;
                                            $slug = $page->page_slug;
                                            $name = $page->page_name;
                                            $thumbnail = $page->page_thumbnail ?? get_url_no_image('390x390');
                                            $thumbnail_alt = $page->page_thumbnail_alt;
                                            $thumbnail_title = $page->page_thumbnail_title;
                                            $desc = $page->meta_description;
                                            $url = landing_link($id, $slug);
                                        @endphp
                                        <div class="col-xl-4 col-lg-4 col-md-6 col-12 mt--30">
                                            <div class="mirora-product">
                                                <div class="product-img"><a href="{{ $url }}" class="d-block">
                                                        <img loading="true" src="{{ $thumbnail }}" class="primary-image"
                                                            alt="{{ $thumbnail_alt }}" title="{{ $thumbnail_title }}">
                                                        <img loading="true" src="{{ $thumbnail }}"
                                                            title="{{ $thumbnail_title }}" class="secondary-image"
                                                            alt="{{ $thumbnail_alt }}"></a>
                                                </div>
                                                <div class="product-content text-center">
                                                    <h4>
                                                        <a href="{{ $url }}">{{ $name }}</a>
                                                    </h4>
                                                    @if (!empty($desc))
                                                        <div class="brief-product">
                                                            {{ $desc }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                                <section class="menu_section myGallery" style="float: none !important;">
                                    <div class= "box">
                                        <a href="" title="Món Súp &amp; Khai Vị"
                                            class="title">{{ $category->category_title }}
                                        </a>
                                        <form id="formPaginate">
                                            <div style="display: flex; gap:5px;justify-content: end;">
                                                <div class="form-group">
                                                    <input type="number" class="form-control form-filter" name="price_from"
                                                        min="0" placeholder="Giá từ" style="max-width: 150px;">
                                                </div>

                                                <div class="form-group">
                                                    <input type="number" class="form-control form-filter" min="0"
                                                        name="price_to" placeholder="Giá đến" style="max-width: 150px;">
                                                </div>


                                                <div class="form-group">
                                                    <select class="form-control form-filter short-select nice-select"
                                                        name="sorted_price" id="sorted_by_price"
                                                        onchange="this.form.submit()">
                                                        <option disabled selected value="">Xếp theo giá</option>
                                                        <option value="low2high">Thấp đến Cao</option>
                                                        <option value="high2low">Cao đến thấp</option>
                                                    </select>
                                                </div>

                                                <div class="form-group product-showing sort-status">
                                                    <select class="form-control form-filter short-select nice-select"
                                                        name="sorted_by" id="sorted_by_status"
                                                        style="padding-inline: 5px 30px;" onchange="this.form.submit()">
                                                        <option value="newest"
                                                            @if (Request::get('sorted_by') == 'newest') selected @endif>
                                                            {{ $lang['newest'] ?? 'Mới nhất' }}
                                                        </option>
                                                        <option value="oldest"
                                                            @if (Request::get('sorted_by') == 'oldest') selected @endif>
                                                            {{ $lang['oldest'] ?? 'Cũ nhất' }}
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <button type="submit"
                                                        class="btn btn-primary btn btn-search-breadcrumb search-box-btn"
                                                        style="background-color: #e20013 !important; border: unset;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                            style="width: 14px;fill:#ffff;">
                                                            <path
                                                                d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6 .1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                        @if (!empty($data) && count($data) > 0)
                                            <div class="wrapper">
                                                @foreach ($data as $product)
                                                    @include('frontend.product.item-slider', [
                                                        'class' => 'p-3',
                                                        'md_product' => true,
                                                    ])
                                                @endforeach
                                            </div>
                                        @else
                                            <h2 class="text-center d-block"
                                                style="text-align: center; font-size:22px;height:65vh;">Không có sản
                                                phẩm</h2>
                                        @endif
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($type == 2)
                <div id="content-main">
                    <div style="width: 100%!important;">
                        <div style="width: 100%;">
                            <div style="display:flex;width:100%;justify-content:end;padding:0 6%;box-sizing:border-box;">
                                <form id="formPaginate">
                                    <div style="display: flex; gap:5px;justify-content: end;">
                                        <div class="form-group product-showing sort-status">
                                            <select class="form-control form-filter short-select nice-select"
                                                style="background:#fff;" name="sorted_by" id="sorted_by_status"
                                                style="padding-inline: 5px 30px;" onchange="this.form.submit()">
                                                <option value="newest" @if (Request::get('sorted_by') == 'newest') selected @endif>
                                                    {{ $lang['newest'] ?? 'Mới nhất' }}
                                                </option>
                                                <option value="oldest" @if (Request::get('sorted_by') == 'oldest') selected @endif>
                                                    {{ $lang['oldest'] ?? 'Cũ nhất' }}
                                                </option>
                                            </select>
                                        </div>


                                    </div>
                                </form>
                            </div>
                            <div class="list-post w-1000">
                                @if (!empty($data))
                                    @foreach ($data as $post)
                                        @include('frontend.news.news-item')
                                        {{-- renderItemPost($post) !! --}}
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="container list-post mb-5">
                    @if (!empty($data) || !empty($pages))
                        <div class="row">
                            <div class="col-12">
                                <div class="shop-product-wrap row animated" data-animate="fadeInUp" data-relay="0" data-duration="1">
                                    @if (!empty($pages) && count($pages) > 0)
                                        @foreach ($pages as $page)
                                            @php
                                                $id = $page->page_id;
                                                $slug = $page->page_slug;
                                                $name = $page->page_name;
                                                $thumbnail = $page->page_thumbnail ?? get_url_no_image('200x150');
                                                $thumbnail_alt = $page->page_thumbnail_alt;
                                                $thumbnail_title = $page->page_thumbnail_title;
                                                $desc = $page->meta_description;
                                                $url = landing_link($id,$slug);
                                            @endphp
                                            <div class="col-lg-4 col-md-6 mb--30">
                                                <article class="post sticky single-post format-image">
                                                    <div class="post-media">
                                                        <div class="image">
                                                            <a href="{{$url}}">
                                                                <img loading="true" src="{{$thumbnail}}"
                                                                     alt="{{$thumbnail_alt}}"
                                                                     title="{{$thumbnail_title}}">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="post-info">
                                                        <header class="entry-header">
                                                            <h2 class="post-title"><a href="{{$url}}">{!! $name !!}</a>
                                                            </h2>
                                                            @if (!empty($desc))
                                                                <div class="post-description two-text-line">
                                                                    {{$desc}}
                                                                </div>
                                                            @endif
                                                        </header>
                                                        <div class="box-btn-read">
                                                        <a href="{{$url}}" class="btn btn-read-more btn-style-2">Xem
                                                            thêm</a></div>
                                                    </div>
                                                </article>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if (!empty($data))
                                        @foreach ($data as $post)
                                            @include('frontend.news.news-item')
                                                --}}{{-- renderItemPost($post) !! --}}{{--
                                        @endforeach
                                    @endif

                                </div>
                            </div>
                        </div>
                    @else
                        <h2 class="text-center d-block no-content">Không có bài viết</h2>
                    @endif
                </div> --}}
            @elseif($type == 3 || $type == 5 || $type == 6)
                <div class="container list-gallery mt-5">
                    @if (!empty($data_image) || !empty($data_video))
                        <div class="shop-product-wrap row animated" data-animate="fadeInUp" data-relay="0"
                            data-duration="1">
                            @if (!empty($data_image))
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="section-title title-related animated" data-animate="fadeInDown"
                                            data-delay=".1">
                                            <h2>Bộ sưu tập Ảnh</h2>
                                        </div>
                                    </div>
                                    @foreach ($data_image as $key => $gallery)
                                        <div class="col-lg-4 col-md-6 mb--30">
                                            {!! renderItemGallery($gallery, $key) !!}
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (!empty($data_video))
                                <div class="row mb-4">
                                    <div class="col-lg-12">
                                        <div class="section-title title-related animated mt-4" data-animate="fadeInDown"
                                            data-delay=".1">
                                            <h2>Bộ sưu tập Video</h2>
                                        </div>
                                    </div>
                                    @foreach ($data_video as $key => $gallery)
                                        <div class="col-lg-4 col-md-6 mb--30">
                                            {!! renderItemGallery($gallery, $key) !!}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <h2 class="text-center d-block mb-5">Không có bộ sưu tập</h2>
                    @endif
                </div>
            @elseif($type == 12)
                <section class="menu_section" data-module="290" style="">
                    <div class="box">
                        <div class="wrapper">
                            @foreach ($data as $category)
                                <div class="card">
                                    <a href="{{ $category->category_slug . '-ca' . $category->category_id . '.html' }}"
                                        title="Món Súp &amp; Khai Vị" class="card-image">
                                        <img width="272px" height="200px" loading="lazy"
                                            style="width: 100%;height: auto;max-width: unset; min-height: unset!important;"
                                            src="{{ $category->category_thumbnail }}" title="" alt="">
                                    </a>
                                    <div class="card-content">
                                        <div class="col-flex">
                                            <a
                                                href="{{ $category->category_slug . '-ca' . $category->category_id . '.html' }}">
                                                <span class="card-title">{{ $category->category_title }}</span>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if (!empty($data) && count($data) > 0)
                <style>
                    ul.pagination {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        margin-top: 50px;
                        font-size: 16px;
                    }

                    ul.pagination li {
                        margin-right: 7px;
                    }

                    ul.pagination li:last-child {
                        margin-right: 0;
                    }

                    ul.pagination li a {
                        padding: 7px 14px;
                        background: white;
                        color: rgb(243, 33, 33);
                        border-radius: 4px;
                    }

                    ul.pagination li a.current {
                        background: rgb(243, 33, 33);
                        color: #fff;
                    }
                </style>
                @if ($data->hasPages())
                    <div class="container">
                        <div class="pagination-wrap mt--15 mt-md--10">
                            {{-- <p class="page-ammount">Trang {{$data->currentPage()}}/{{$data->lastPage()}}</p> --}}
                            <ul class="pagination">
                                @if (!$data->onFirstPage())
                                    <li><a href="{{ '?page=1' }}" class="first">|&lt;</a></li>
                                    <li><a href="{{ $data->previousPageUrl() }}" class="prev">&lt;</a></li>
                                @endif
                                @for ($i = 1; $i <= $data->lastPage(); $i++)
                                    @php
                                        $item_per_page = Request::get('item_per_page');
                                        $sorted_by = Request::get('sorted_by');
                                        $url = request()->fullUrlWithQuery([
                                            'item_per_page' => $item_per_page,
                                            'sorted_by' => $sorted_by,
                                            'page' => $i,
                                        ]);
                                    @endphp
                                    <li><a href="{{ $url }}"
                                            @if ($i == $data->currentPage()) class="current" @endif>{{ $i }}</a>
                                    </li>
                                @endfor
                                <li><a href="{{ $data->nextPageUrl() }}" class="next">&gt;</a></li>
                                <li><a href="{{ '?page=' . $data->lastPage() }}" class="next">&gt;|</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif
            @endif
            @if (!$category->is_top_position && !empty($modules))
                @foreach ($modules as $module)
                    @php
                        $blade = $module->module_blade;
                    @endphp
                    @include('frontend.components.' . $blade)
                @endforeach
            @endif
            @if (!empty($category->category_content))
                <div class="container mt-5">
                    <div class="row">
                        <!-- <div class="col-lg-9 order-lg-2 order-1 mb-md--30"> -->
                        <div class="col-12 col-md-12 order-lg-2 order-1 mb-md--30">
                            <div class="single-post-wrapper">
                                <article class="post post-details mb--30">
                                    <div class="post-info">
                                        <div class="post-content">
                                            {!! $category->category_content !!}
                                        </div>
                                        <div class="social__sharing mb--30">
                                            <ul class="social social-round">
                                                <li class="social__item">
                                                    <iframe
                                                        src="https://www.facebook.com/plugins/share_button.php?href={{ urlencode(url()->current()) }}&layout=button_count&size=small&appId=242142420396341&width=119&height=20"
                                                        width="119" height="20" style="border:none;overflow:hidden"
                                                        scrolling="no" frameborder="0" allowTransparency="true"
                                                        allow="encrypted-media"></iframe>
                                                </li>
                                                <li class="social__item">
                                                    <div class="zalo-share-button" data-href="{{ url()->current() }}"
                                                        data-oaid="579745863508352884" data-layout="1" data-color="blue"
                                                        data-customize=false></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
