@extends('cms.layout')
@section('content')
    @push('myscript')
        <link href="{{ asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker.css') }}"
            rel="stylesheet" type="text/css" />
        <script src="{{ asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"
            type="text/javascript"></script>

        <script src="{{ asset('assets/cms/vendors/general/bootstrap-datetime-picker/js/bootstrap-datetimepicker.min.js') }}"
            type="text/javascript"></script>
        <script src="{{ asset('assets/cms/vendors/general/dropzone/dist/dropzone.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/cms/js/underscore.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/cms/js/underscore-observe.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/cms/js/product.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js') }}"></script>
        <script src="{{ asset('assets/cms/js/page.js') }}"></script>
    @endpush
    @push('mystyle')
        <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
        <link href="{{ asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css') }}"
            rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/cms/vendors/general/bootstrap-datetime-picker/css/bootstrap-datetimepicker.css') }}"
            rel="stylesheet" type="text/css">
        {{--    Dropzone --}}
        <link href="{{ asset('assets/cms/vendors/general/dropzone/dist/dropzone.css') }}" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/nestable.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/fonts-style.css') }}">
        <script>
            const urlListProduct = "{{ route('product.list') }}";
            const urlCreateProduct = "{{ route('post.product.create') }}";
            const urlCreateAttribute = "{{ route('post.attribute.create') }}";
            const urlGetChildProduct = "";
            var countImage = 1;
            const isDisableButton = false;
        </script>
        <style>
            .list-image .col-md-4 {
                margin-top: 10px;
            }
        </style>
    @endpush


    @php

        $metadata = $data = null;

        //PRODUCT

        //text schema

        $url = 'Url';
        $name = 'Name';
        $description = 'Description';

        $image_url = 'Image URL';
        $image_width = 'Image Width';
        $image_height = 'Image Height';

        $brand = 'Brand';
        $properties = 'ID Properties';
        $sku = 'sku';
        $gtin8 = 'gtin8';
        $gtin13 = 'gtin13';
        $gtin14 = 'gtin14';
        $mpn = 'mpn';
        $rating_value = 'Aggregate rating value';
        $rating_number = 'Number of ratings';
        $allowed_highest = 'Highest value allowed';
        $allowed_lowest = 'Lowest value allowed';
        $offer_type = 'Offer Type';

        $offer = 'Offer';
        $currency_code = 'Currency Code';
        $price = 'Price';
        $price_valid_until = 'Price Valid Until';
        $condition = 'Condition';
        $availability = 'Availability';

        $aggregate_offer = 'Aggregate Offer';
        $currency_code = 'Currency Code';
        $low_price = 'Low Price';
        $high_price = 'High Price';
        $offer_count = 'Number Of Offers';

        $body = 'Body';
        $rating = 'Rating';
        $author = 'Author';
        $publisher = 'Publisher';
        $date = 'Date';

        $val_name = $val_url = $val_description = $val_image_url = $val_image_width = $val_image_height = null;
        $val_brand = $val_sku = $val_gtin8 = $val_gtin13 = $val_gtin14 = $val_mpn = null;
        $val_rating_value = $val_rating_number = $val_offer_type = $val_allowed_highest = $val_allowed_lowest = $val_currency_code = null;
        $val_date_published = $val_price = $val_condition = $val_availability = $val_low_price = $val_high_price = $val_offer_count = null;
        $arr_reviews = null;
        $arr_social_profiles = null;
        $dayOfWeek_data = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $arr_opening_hours = null;
    @endphp
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <!-- begin:: Subheader -->
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Tạo sản phẩm mới
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <a href="{{ route('product.list') }}" class="btn btn-clean kt-margin-r-10">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">Quay lại</span>
                </a>
                <div class="btn-group">
                    <button type="button"
                        class="btn btn-secondary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="draft">
                        <i class="la la-cloud"></i>Lưu nháp
                    </button>
                    <button type="button"
                        class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published">
                        <i class="la la-check"></i>Lưu
                    </button>
                    <button type="button"
                        class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" data-event="save-out">
                        <i class="la la-check"></i>Lưu & thoát
                    </button>
                </div>
            </div>
        </div>
        <!-- end:: Subheader -->
        <!-- begin:: Content -->
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <form class="kt-form" id="form-product" method="POST" action="{{ route('post.product.create') }}">
                @csrf
                <!--begin::Portlet-->
                <div class="row mb-5">
                    <div class="col-md-6">
                        <div class="kt-portlet mb-0">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title font-weight-bold">
                                        Cấu hình sản phẩm
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="kt-section__body">
                                    <div class="form-group">
                                        <label for="product_sku">Mã sản phẩm</label>
                                        <input type="text" id="product_sku" name="product_sku" class="form-control"
                                            placeholder="Mã sản phẩm">
                                    </div>

                                    <div class="form-group">
                                        <label for="product_name">Tên sản phẩm <span class="text-danger">(*)</span></label>
                                        <input type="text" id="product_name" name="product_name" class="form-control"
                                            placeholder="Tên sản phẩm">
                                    </div>
                                    <div class="form-group">
                                        <label for="product_slug">Slug <span class="text-danger">(*)</span></label>
                                        <input type="text" id="product_slug" name="product_slug" class="form-control"
                                            placeholder="Đường dẫn sản phẩm">
                                    </div>
                                    <div class="form-group">
                                        <label for="category_id">Danh mục <span class="text-danger">(*)</span></label>
                                        <select class="form-control kt-select2" id="category_id" name="categories"
                                            multiple="multiple">
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->category_id }}">
                                                    {{ $category->category_title }} @if (!empty($category->type_name))
                                                        - Loại: {{ $category->type_name }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="product_quantity">Số lượng</span></label>
                                        <input type="number" id="product_quantity" name="product_quantity"
                                            class="form-control" placeholder="Số lượng">
                                    </div>

                                    <div class="form-group">
                                        <div class="row align-items-center p-3">
                                            <label for="category_title">Ngôn ngữ</label>
                                            <div class="ml-3">
                                                <select id="language" name="language" class="language form-control">
                                                    @foreach ($languages as $keylang => $itemlang)
                                                        <option value="{{ $itemlang->id }}"
                                                            data-img="{{ $itemlang->image }}">
                                                            {{ $itemlang->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="kt-portlet mb-0" style="height:100%;">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title font-weight-bold">
                                        Cấu hình SEO
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="kt-section__body">
                                    <div class="form-group">
                                        <label for="meta_title">Tiêu đề</label>
                                        <input type="text" id="meta_title" name="meta_title" class="form-control"
                                            placeholder="Tiêu đề trang web">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_description">Thẻ Meta Description</label>
                                        <input type="text" id="meta_description" name="meta_description"
                                            class="form-control" placeholder="Mô tả trang web">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_key" style="display: flex;">Thẻ Meta Key<span
                                                class="form-text text-muted"> (Các từ khoá ngăn cách nhau bằng dấu " ,
                                                ")</span></label>
                                        <input type="text" id="meta_key" name="meta_key" class="form-control"
                                            placeholder="Từ khoá trang web">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_image">Thẻ Meta Image</label>
                                        <div class="input-group">
                                            <input type="text" id="meta_image" name="meta_image" class="form-control"
                                                placeholder="Meta Image">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary lfm-upload-image text-center"
                                                    data-input="meta_image" type="button"><i
                                                        class="fas fa-file-upload"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Thông tin sản phẩm
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <h3 class="kt-section__title font-weight-bold">Giá bán</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Giá bán <span class="text-danger">(*)</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"
                                                    id="basic-addon2">VNĐ</span>
                                            </div>
                                            <input type="text" data-type='currency' class="form-control kt-font-lg"
                                                id="product_price" name="product_price" placeholder="Giá sản phẩm">
                                            <input type="hidden" id="product_price_raw">
                                        </div>
                                        {{-- Check is Sale --}}
                                        {{-- <div class="row mt-2">
                                            <label class="col-3 col-form-label">Khuyến mãi</label>
                                            <div class="col-3">
                                                <span class="kt-switch kt-switch--outline kt-switch--icon kt-switch--info">
                                                    <label>
                                                        <input type="checkbox" name="checkSale" id="checkSale">
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                                <div class="col-md-6 sale-block">
                                    <div class="form-group">
                                        <label class="text-danger font-weight-bold">Giá khuyến mãi</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"
                                                    id="">VNĐ</span>
                                            </div>
                                            <input type="text" data-type='currency' class="form-control kt-font-lg"
                                                id="product_price_sale" name="product_price_sale"
                                                placeholder="Giá khuyến mãi">
                                            <input type="hidden" id="product_price_sale_raw" value="">
                                        </div>
                                    </div>
                                    {{-- <div class="form-group row">
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group">
                                                <label>Ngày bắt đầu KM</label>
                                                <div class="input-group date">
                                                    <input type="text" class="form-control" readonly=""
                                                        value="" placeholder="Chọn ngày" id="start_date_sale">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="la la-calendar"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group">
                                                <label>Ngày kết thúc KM</label>
                                                <div class="input-group date">
                                                    <input type="text" class="form-control" readonly=""
                                                        placeholder="Chọn ngày" value="" id="end_date_sale">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="la la-calendar"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
                {{-- <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Sản phẩm con
                            </h3>
                        </div>
                        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                            <div class="btn-group">
                                <button type="button" class="btn btn-danger" data-target="#modal_child_product"
                                    data-toggle="modal">
                                    <i class="la la-plus"></i>Thêm mới
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="kt-portlet__body list-child-product">
                        <div class="kt-section kt-section--first">
                           
                        </div>
                    </div>
                </div> --}}
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Ảnh sản phẩm <span class="text-danger">(*)</span>
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <div class="row list-image">
                                <div class="col-md-4 item-image-block" datd-id="1">
                                    <div class="border p-2">
                                        <div class="form-group">
                                            <div id="image-1-preview" class="text-center preview-image"></div>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a data-input="image-1" data-preview="image-1-preview"
                                                        class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                    </a>
                                                </span>
                                                <input id="image-1" class="form-control" type="text" name="image"
                                                    placeholder="Ảnh sản phẩm">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="image-alt-1" name="image_alt" class="form-control"
                                                placeholder="Alt ảnh">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="image-title-1" name="image_title"
                                                class="form-control" placeholder="Title ảnh">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4" style="display: grid">
                                    <button type="button"
                                        class="btn btn-secondary add-block-image btn-square btn-font-lg">Thêm ảnh
                                    </button>
                                </div>
                            </div>
                            <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>


                        </div>
                    </div>
                </div>
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Nội dung - Content
                            </h3>
                        </div>
                    </div>

                    <div class="kt-portlet__body">
                        <div class="form-group">
                            <div class="row">
                                <label for="product_sapo" class="col-md-2">Trạng thái: </label>
                                <div class="col-md-2">
                                    <input type="checkbox" name="isNew" value="1" id="isNew">
                                    <label for="vehicle1"> Mới</label><br>
                                </div>

                                <div class="col-md-2">
                                    <input type="checkbox" name="isOrder" value="1" id="isOrder">
                                    <label for="vehicle1"> Đặt nhiều</label><br>
                                </div>

                                <div class="col-md-2">
                                    <input type="checkbox" name="isTry" value="1" id="isTry">
                                    <label for="vehicle1"> Nếm thử</label><br>
                                </div>

                                <div class="col-md-2">
                                    <input type="checkbox" name="isSignature" value="1" id="isSignature">
                                    <label for="vehicle1"> Đặc trưng</label><br>
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="product_brief">Mô tả ngắn</label>
                            <textarea class="form-control" id="product_brief" name="product_brief" rows="3"></textarea>
                            <script>
                                CKEDITOR.replace('product_brief', options);
                            </script>
                        </div>
                        <div class="form-group">
                            <label for="product_sapo">Sapo</label>
                            <textarea class="form-control" id="product_sapo" name="product_sapo" rows="3"></textarea>
                            <script>
                                CKEDITOR.replace('product_sapo', options);
                            </script>
                        </div>
                        <div class="form-group">
                            <label for="product_content">Mô tả chi tiết</label>
                            <textarea class="form-control" id="product_content" name="product_content" rows="3"></textarea>
                            <script>
                                CKEDITOR.replace('product_content', options);
                            </script>
                        </div>
                        {{-- <div class="form-group">
                            <label for="product_content">Thông số sản phẩm</label>
                            <textarea class="form-control" id="product_specification" name="product_specification" rows="3"></textarea>
                            <script>
                                CKEDITOR.replace('product_specification', options);
                            </script>
                        </div> --}}
                    </div>
                </div>

                <div class="kt-portlet">
                    <div class="kt-portlet__body">
                        <div class="row">
                            @if (count($posts) > 0)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id">Bài viết liên quan</label>
                                        <select class="form-control kt-select2" id="related_post" name="related_post"
                                            multiple="multiple">
                                            @foreach ($posts as $post)
                                                <option value="{{ $post->post_id }}">{{ $post->post_title }} @if ($post->post_status == 'draft')
                                                        - bản nháp
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            @if (count($products) > 0)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id">Sản phẩm liên quan</label>
                                        <select class="form-control kt-select2" id="related_product"
                                            name="related_product" multiple="multiple">
                                            @foreach ($products as $product)
                                                <option value="{{ $product->product_id }}">{{ $product->product_name }}
                                                    @if ($product->product_status == 'draft')
                                                        - bản nháp
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            {{-- @if (count($image_gallery))
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id">Bộ sưu tập Ảnh liên quan</label>
                                        <select class="form-control kt-select2" id="related_image_gallery"
                                            name="related_image_gallery" multiple="multiple">
                                            @foreach ($image_gallery as $gallery)
                                                <option value="{{ $gallery->gallery_id }}">{{ $gallery->gallery_title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif --}}
                            {{-- @if (count($video_gallery))
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id">Bộ sưu tập Video liên quan</label>
                                        <select class="form-control kt-select2" id="related_video_gallery"
                                            name="related_video_gallery" multiple="multiple">
                                            @foreach ($video_gallery as $gallery)
                                                <option value="{{ $gallery->gallery_id }}">{{ $gallery->gallery_title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif --}}
                        </div>
                    </div>
                </div>

                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Module Sử dụng
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <div class="form-group">
                                <label>Vị trí hiển thị khối Module</label>
                                <div class="kt-checkbox-list">
                                    <label class="kt-checkbox kt-checkbox--solid kt-checkbox--brand">
                                        <input type="checkbox" id="is_top_position" value="1"
                                            name="is_top_position"> Hiển thị trước dữ liệu danh mục
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                            @if (count($modules) > 0)
                                <div class="form-group">
                                    <label for="page_module">Module sử dụng</label>
                                    <select class="form-control kt-select2" id="page_module" name="product_modules"
                                        multiple="multiple">
                                        @foreach ($modules as $module)
                                            <option value="{{ $module->module_id }}">{{ $module->module_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="list-item dd">
                                    <ol class="dd-list dd-list-module">
                                    </ol>
                                </div>
                                <input type="hidden" name="page_modules" id="page_modules">
                                {{-- <div class="form-group">
                                    <label>Module sử dụng</label>
                                    <div class="kt-checkbox-list">
                                        @foreach ($modules as $module)
                                            <label class="kt-checkbox kt-checkbox--bold kt-checkbox--brand">
                                                <input type="checkbox" name="page_modules[]"
                                                    value="{{ $module->module_id }}"> {{ $module->module_name }}
                                                <span></span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div> --}}
                            @endif
                        </div>

                    </div>
                </div>

                <div class="kt-portlet" data-ktportlet="true" style="display: none;">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                Dữ liệu có cấu trúc - Schema
                            </h3>
                        </div>
                        <div class="kt-portlet__head-toolbar">
                            <div class="kt-portlet__head-group">
                                <a href="#" data-ktportlet-tool="toggle"
                                    class="btn btn-sm btn-icon btn-clean btn-icon-md"
                                    aria-describedby="tooltip_mfedwpahsw"><i class="la la-angle-down"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="kt-portlet__body" style="">
                        <div class="kt-portlet__content">
                            <div class="form-group">
                                <select name="schema_type" id="schema_type" data-item="product">
                                    <option value="-1" disabled selected>Chọn loại Schema</option>
                                    @foreach (schema_type_array() as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="json_schema">Json Schema</label>
                                <textarea class="form-control" id="json_schema" rows="10"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- end:: Content -->
    </div>
    {{-- @include('cms.pages.product.create_child_product_modal') --}}

    <!--Temp SCHEMA-->
    @include('cms.pages.product.template_schema')

@endsection
