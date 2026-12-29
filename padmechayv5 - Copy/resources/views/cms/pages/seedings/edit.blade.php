@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"
            type="text/javascript"></script>
    <script src="{{asset('assets/cms/vendors/general/dropzone/dist/dropzone.js')}}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/underscore.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/underscore-observe.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/cms/js/product.js') }}" type="text/javascript"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}"
          rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-datetime-picker/css/bootstrap-datetimepicker.css')}}"
          rel="stylesheet" type="text/css">

    {{--    Dropzone--}}
    <link href="{{asset('assets/cms/vendors/general/dropzone/dist/dropzone.css')}}" rel="stylesheet" type="text/css"/>
    <script>
        const urlEditProduct = "{{route('post.product.edit',$product->product_id)}}";
        const urlDeleteChildProduct = "{{route('post.product-child.delete')}}";
    </script>
    <style>
        .list-image .col-md-4 {
            margin-top: 10px;
        }
    </style>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Cập nhật sản phẩm: {{$product->product_name}}
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>

        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="#" class="btn btn-clean kt-margin-r-10">
                <i class="la la-arrow-left"></i>
                <span class="kt-hidden-mobile">Quay lại</span>
            </a>
            <div class="btn-group">
                <button type="button"
                        class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "
                        data-status="published" data-type="edit">
                    <i class="la la-check"></i>Cập nhật
                </button>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <ul class="kt-nav">
                        <li class="kt-nav__item">
                            <a href="#" class="kt-nav__link">
                                <i class="kt-nav__link-icon flaticon2-power"></i>
                                <span class="kt-nav__link-text">Lưu &amp; thoát</span>
                            </a>
                        </li>
                        <li class="kt-nav__item">
                            <a href="#" class="kt-nav__link">
                                <i class="kt-nav__link-icon flaticon2-power"></i>
                                <span class="kt-nav__link-text">Lưu nháp</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-category" method="POST"
              action="{{route('post.product.edit',$product->product_id)}}">
        @csrf
        <!--begin::Portlet-->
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
                        <div class="form-group">
                            <label for="product_name">Tên sản phẩm</label>
                            <input type="text" id="product_name" name="product_name" value="{{$product->product_name}}"
                                   class="form-control"
                                   placeholder="Tiêu đề bài viết">
                        </div>
                        <div class="form-group">
                            <label for="product_slug">Slug</label>
                            <input type="text" id="product_slug" name="product_slug" class="form-control"
                                   placeholder="Đường dẫn" value="{{$product->product_slug}}">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_quantity">Số lượng</label>
                                    <input type="number" id="product_quantity" value="{{$product->product_quantity}}"
                                           name="product_quantity"
                                           class="form-control"
                                           placeholder="Số lượng sản phẩm trong kho">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="category_id">Danh mục</label>
                                    <select class="form-control kt-select2" id="category_id" name="categories" multiple="multiple">
                                        @foreach($categories as $category)
                                            @php
                                                $check = array_search($category->category_id,array_column($selectedCategory, 'category_id'));
                                            @endphp
                                            <option value="{{$category->category_id}}" @if($check !== false) selected @endif>{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 d-none">
                                <div class="form-group">
                                    <label for="tag_id">Thẻ</label>
                                    <select class="form-control kt-select2" id="tag_id" name="tags" multiple="multiple">
                                        @foreach($tags as $tag)
                                            @php
                                                $check = array_search($tag->tag_id,array_column($selectedTag, 'tag_id'));
                                            @endphp
                                            <option value="{{$tag->tag_id}}" @if($check !== false) selected @endif>{{$tag->tag_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                        <h3 class="kt-section__title font-weight-bold">Giá bán</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Giá bán</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"
                                                                               id="basic-addon2">VNĐ</span>
                                        </div>
                                        <input type="text" data-type='currency' class="form-control kt-font-lg"
                                               id="product_price" name="product_price"
                                               value="{{number_format($product->product_price)}}"
                                               placeholder="Giá sản phẩm">
                                        <input type="hidden" id="product_price_raw" value="{{$product->product_price}}">
                                    </div>
                                    {{--Check is Sale--}}
                                    <div class="row mt-2">
                                        <label class="col-3 col-form-label">Khuyến mãi</label>
                                        <div class="col-3">
                                                    <span
                                                        class="kt-switch kt-switch--outline kt-switch--icon kt-switch--info">
                                                        <label>
                                                            <input type="checkbox" name="checkSale"
                                                                   id="checkSale"
                                                                   @if(!empty($product->pr@extends('cms.layout')
@section('content')
    @push('myscript')
        <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
        <script src="{{ asset('assets/cms/js/posts.js') }}"></script>
    @endpush
    @push('mystyle')
        <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
        <script>
            const urlEditPost = "{{route('post.post.edit',$post->post_id)}}";
            const urlListPost = "{{route('post.list')}}";
            const isEditPage = true;
        </script>
    @endpush
    @php
        $meta = json_decode($post->meta_value,false);
        $title = $post->post_title;
        $slug = $post->post_slug;
        $post_category = $post->categories;
        $image = $post->post_thumbnail;
        $alt_image = $post->post_thumbnail_alt;
        $title_image = $post->post_thumbnail_title;
        $post_tag = $post->tags;
        $content = $post->post_content;
        $sapo = $post->post_sapo;
        $view = $post->post_view;
        $rate = $post->post_rate;
    @endphp
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main" style="width: 55%;">
                <h3 class="kt-subheader__title">
                    Chỉnh sửa bài viết: {{ $post->post_title }}
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <a href="#" class="btn btn-clean kt-margin-r-10">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">Quay lại</span>
                </a>
                <div class="btn-group">
                    <button type="button"
                            class="btn btn-secondary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                            data-status="draft" data-type="edit">
                        <i class="la la-cloud"></i>Lưu nháp
                    </button>
                    <button type="button"
                            class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                            data-status="published" data-type="edit">
                        <i class="la la-check"></i>Lưu
                    </button>
                    <button type="button"
                            class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                            data-status="published" data-event="save-out" data-type="edit">
                        <i class="la la-check"></i>Lưu & thoát
                    </button>
                </div>
            </div>
        </div>
        <!-- end:: Subheader -->
        <!-- begin:: Content -->
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <form class="kt-form" id="form-post" method="POST" action="">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <!--begin::Portlet-->
                        <div class="kt-portlet">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title font-weight-bold">
                                        Nội dung bài viết
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="kt-section kt-section--first">
                                    <div class="form-group">
                                        <label for="post_title">Tiêu đề</label>
                                        <input type="text" id="post_title" name="post_title" class="form-control"
                                               placeholder="Tiêu đề bài viết" value="{{$title}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="post_slug">Đường dẫn thân thiện</label>
                                        <input type="text" id="post_slug" name="post_slug" class="form-control"
                                               placeholder="Đường dẫn thân thiện" value="{{$slug}}">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="category_id">Danh mục</label>
                                                <select class="form-control kt-select2" id="category_id"
                                                        name="category_id" multiple="multiple">
                                                    @foreach($categories as $category)
                                                        @php
                                                            $check = array_search($category->category_id,array_column($post_category, 'category_id'));
                                                        @endphp
                                                        <option value="{{$category->category_id}}"
                                                                @if($check !== false) selected @endif>{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kt-section">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="banner_pc">Ảnh đại điện bài viết</label>
                                                    <div class="input-group">
                                                   <span class="input-group-btn">
                                                      <a data-input="post_thumbnail" data-preview="banner_pc-preview"
                                                         class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                      </a>
                                                   </span>
                                                        <input id="post_thumbnail" class="form-control" type="text"
                                                               name="post_thumbnail"
                                                               placeholder="Ảnh đại diện bài viết" value="{{$image}}">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label>Alt</label>
                                                    <input type="text" id="post_thumbnail_alt" name="post_thumbnail_alt"
                                                           class="form-control form-control-sm" placeholder="Alt ảnh"
                                                           value="{{$alt_image}}">
                                                </div>
                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" id="post_thumbnail_title"
                                                           name="post_thumbnail_title"
                                                           class="form-control form-control-sm" placeholder="Title ảnh"
                                                           value="{{$title_image}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="banner_pc-preview" class="text-center preview-image">
                                                    @if(!empty($image))
                                                        <img src="{{$image}}" alt="{{$alt_image}}">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="post_sapo">Mô tả - Sapo</label>
                                        <textarea class="form-control" id="post_sapo" name="post_sapo"
                                                  rows="3">{{$sapo}}</textarea>
                                        <script>
                                            CKEDITOR.replace('post_sapo', options);
                                        </script>

                                    </div>
                                    <div class="form-group content">
                                        <label for="post_content">Nội dung bài viết</label>
                                        <textarea name="post_content" id="post_content">{{$content}}</textarea>
                                        <script>
                                            CKEDITOR.replace('post_content', options);
                                        </script>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Portlet-->
                    </div>
                    <div class="col-lg-12">
                        <div class="kt-portlet">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title font-weight-bold">
                                        Cấu hình Seeding
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="views">Lượt xem</label>
                                            <input type="number" min="1" id="views" name="views" class="form-control"
                                                   placeholder="Lượt xem" value="{{($view > 0) ? $view : 1}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="views">Đánh giá</label>
                                            <input type="number" max="5" min="0" id="rate" name="rate"
                                                   class="form-control"
                                                   placeholder="Sao đánh giá" value="{{$rate}}">
                                            <span class="text-muted">Nhập số sao nhỏ hơn 5</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">

                        @if(count($tags)>0)
                            <div class="kt-portlet d-none">
                                <div class="kt-portlet__head">
                                    <div class="kt-portlet__head-label">
                                    <span class="kt-portlet__head-icon kt-hide">
                                        <i class="la la-gear"></i>
                                    </span>
                                        <h3 class="kt-portlet__head-title font-weight-bold">
                                            Thẻ
                                        </h3>
                                    </div>
                                </div>
                                <div class="kt-portlet__body">
                                    <select class="form-control kt-select2" id="tag_id" name="tag_id"
                                            multiple="multiple">
                                        @foreach($tags as $tag)
                                            @php
                                                $check = array_search($tag->tag_id,array_column($post_tag, 'tag_id'));
                                            @endphp
                                            <option value="{{$tag->tag_id}}"
                                                    @if($check !== false) selected @endif>{{$tag->tag_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-12">
                            <div class="kt-portlet">
                                <div class="kt-portlet__head">
                                    <div class="kt-portlet__head-label">
                                <span class="kt-portlet__head-icon kt-hide">
                                    <i class="la la-gear"></i>
                                </span>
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
                                                   placeholder="Tiêu đề trang web" value="{{$meta->meta_title ?? ""}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_description">Thẻ Meta Description</label>
                                            <input type="text" id="meta_description" name="meta_description"
                                                   class="form-control"
                                                   placeholder="Mô tả trang web"
                                                   value="{{$meta->meta_description ?? ""}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_key">Thẻ Meta Key</label>
                                            <input type="text" id="meta_key" name="meta_key" class="form-control"
                                                   placeholder="Từ khoá trang web" value="{{$meta->meta_key ?? ""}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="kt-portlet">
                                <div class="kt-portlet__body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category_id">Bài viết liên quan</label>
                                                <select class="form-control kt-select2" id="related_post"
                                                        name="related_post"
                                                        multiple="multiple">
                                                    @foreach($posts as $post)
                                                        @php
                                                            if (!empty($meta->related_posts)){
                                                                $check = (in_array($post->post_id,$meta->related_posts)) ? 'selected' : "";
                                                            }
                                                        @endphp
                                                        <option
                                                            value="{{$post->post_id}}" {{$check}}>{{$post->post_title}} @if($post->post_status == 'draft')
                                                                - bản nháp @endif</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category_id">Sản phẩm liên quan</label>
                                                <select class="form-control kt-select2" id="related_product"
                                                        name="related_product"
                                                        multiple="multiple">
                                                    @foreach($products as $product)
                                                        @php
                                                            if (!empty($meta->related_products)){
                                                                 $check = (in_array($product->product_id,$meta->related_products)) ? 'selected' : "";
                                                            }
                                                        @endphp
                                                        <option
                                                            value="{{$product->product_id}}" {{$check}}>{{$product->product_name}} @if($product->product_status == 'draft')
                                                                - bản nháp @endif</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        <!-- end:: Content -->
    </div>
@endsection
oduct_price_sale)) checked  @endif>
                                                            <span></span>
                                                        </label>
                                                    </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 sale-block"
                                 @if(empty($product->product_price_sale)) style="display: none" @endif>
                                <div class="form-group">
                                    <label class="text-danger font-weight-bold">Giá khuyến mại</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"
                                                                               id="">VNĐ</span>
                                        </div>
                                        <input type="text" data-type='currency' class="form-control kt-font-lg"
                                               id="product_price_sale" name="product_price_sale"
                                               placeholder="Giá khuyến mại"
                                               value="{{number_format($product->product_price_sale) ?? ""}}">
                                        <input type="hidden" value="{{$product->product_price_sale}}" id="product_price_sale_raw">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6 col-sm-12 col-12">
                                        <div class="form-group">
                                            <label>Ngày bắt đầu KM</label>
                                            <div class="input-group date">
                                                <input type="text" class="form-control" readonly="" value=""
                                                       placeholder="Chọn ngày" id="start_date_sale">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Portlet-->
            @php
                $childProducts = $product->childProducts ?? null;
            @endphp
            @if (!empty($childProducts)):
                <div class="kt-portlet">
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
                        {{--List child product here--}}
                        @if(count($childProducts))
                            @foreach($childProducts as $key =>  $child)
                                @php
                                    $image = json_decode($child->product_image);
                                @endphp
                                <div class="item pb-3 pt-2 border-bottom">
                                    <div class="row">
                                        <div class="col-md-1">
                                            <div
                                                class="stt h-100 text-center align-items-center d-flex">{{$key+1}}</div>
                                        </div>
                                        <div class="col-md-2">
                                            <img src="{{$image->image}}" class="w-100 rounded"
                                                 alt="{{$image->alt ?? ''}}">
                                        </div>
                                        <div class="col-md-4 d-flex align-items-center">
                                            <div class="info">
                                                <div class="name font-weight-bold">{{$child->product_name}}</div>
                                                <div class="quantity">Kho: {{$child->product_quantity}}</div>
                                                @if(!empty($child->attributeInfo->attribute_name))
                                                    <div class="attribute">{{$child->attributeInfo->attribute_name}}
                                                        : {{$child->attributeInfo->attribute_value}}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-center">
                                            <div class="price">Giá: <strong>{{number_format($child->product_price)}}
                                                    vnđ</strong></div>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-center">
                                            <button class="btn btn-danger mr-4 btn-delete-child-product"
                                                    data-id="{{$child->product_child_id}}" type="button">Xoá
                                            </button>
                                            <button class="btn btn-secondary" data-id="{{$child->product_child_id}}"
                                                    type="button">Chỉnh sửa
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @php
                $thumbnails = json_decode($product->product_thumbnail);
            @endphp
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Ảnh/Media
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_pc">Ảnh Thumbnail PC</label>
                                    <div id="thumbnail_pc-preview" class="text-center preview-image">
                                        @if(!empty($thumbnails[0]->thumbnail_pc))
                                            <img src="{{$thumbnails[0]->thumbnail_pc}}" alt="">
                                        @endif
                                    </div>
                                    <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="thumbnail_pc" data-preview="thumbnail_pc-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                        <input id="thumbnail_pc" class="form-control" type="text"
                                               name="thumbnail_pc"
                                               placeholder="Ảnh Thumbnail PC"
                                               value="{{$thumbnails[0]->thumbnail_pc ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Alt</label>
                                    <input type="text" id="thumbnail_pc_alt" name="thumbnail_pc_alt"
                                           class="form-control" placeholder="Alt ảnh" value="{{$thumbnails[0]->alt}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_mb">Ảnh Thumbnail Mobile</label>
                                    <div id="thumbnail_mb-preview" class="text-center preview-image">
                                        @if(!empty($thumbnails[1]->thumbnail_mb))
                                            <img src="{{$thumbnails[1]->thumbnail_mb}}" alt="">
                                        @endif
                                    </div>
                                    <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="thumbnail_mb" data-preview="thumbnail_mb-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                        <input id="thumbnail_mb" class="form-control" type="text"
                                               name="thumbnail_mb"
                                               placeholder="Ảnh Thumbnail Mobile"
                                               value="{{$thumbnails[1]->thumbnail_mb ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Alt</label>
                                    <input type="text" id="thumbnail_mb_alt" name="thumbnail_mb_alt"
                                           class="form-control" placeholder="Alt ảnh" value="{{$thumbnails[1]->alt}}">
                                </div>
                            </div>
                        </div>
                        @php
                            $list_image = json_decode($product->product_image);
                        @endphp
                        <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                        <h3 class="kt-section__title">Ảnh sản phẩm</h3>
                        <div class="row list-image">
                            @foreach($list_image as $key => $image)
                                @if(!empty($image))
                                    <div class="col-md-4 item-image-block" datd-id="{{$key+1}}">
                                        <div class="border p-2">
                                            <div class="form-group">
                                                <div id="image-{{$key+1}}-preview" class="text-center preview-image">
                                                    @if(!empty($image->image))
                                                        <img src="{{$image->image}}" alt="">
                                                    @endif
                                                </div>
                                                <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="image-{{$key+1}}" data-preview="image-{{$key+1}}-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                    <input id="image-{{$key+1}}" class="form-control" type="text" name="image"
                                                           placeholder="Ảnh sản phẩm" value="{{$image->image ?? ""}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Alt</label>
                                                <input type="text" id="image-alt-{{$key+1}}" name="image_alt"
                                                       class="form-control"
                                                       placeholder="Alt ảnh" value="{{$image->alt ?? ''}}">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                            <div class="col-md-4" style="display: grid">
                                <button type="button"
                                        class="btn btn-secondary add-block-image btn-square btn-font-lg">Thêm ảnh
                                </button>
                            </div>
                        </div>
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
                        <label for="product_sapo">Mô tả - Sapo</label>
                        <textarea class="form-control" id="product_sapo" name="product_sapo"
                                  rows="3">{{$product->product_sapo}}</textarea>
                        <script>
                            CKEDITOR.replace('product_sapo', options);
                        </script>
                    </div>
                    <div class="form-group">
                        <label for="product_content">Mô tả sản phẩm</label>
                        <textarea class="form-control" id="product_content" name="product_content"
                                  rows="3">{{$product->product_content}}</textarea>
                        <script>
                            CKEDITOR.replace('product_content', options);
                        </script>
                    </div>
                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cấu hình Seeding
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section__body">
                        <div class="form-group">
                            <label for="product_view">Lượt xem</label>
                            <input type="number" min="0" id="product_view" name="product_view" class="form-control"
                                   placeholder="Lượt xem" value="{{$product->product_view}}">
                        </div>
                        <div class="form-group">
                            <label for="product_sold">Số lượng đã bán</label>
                            <input type="number" min="0" value="{{$product->product_sold}}" id="product_sold" name="product_sold"
                                   class="form-control"
                                   placeholder="Số lượng sản phẩm đã bán">
                        </div>
                        <div class="form-group">
                            <label for="product_rate">Đánh giá sao</label>
                            <input type="number" min="0" id="product_rate" value="{{$product->product_rate}}" name="product_rate"
                                   class="form-control"
                                   placeholder="Đánh giá sao">
                        </div>
                    </div>
                </div>
            </div>
            @php
                $seo = json_decode($product->meta_value);
            @endphp
            <div class="kt-portlet">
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
                                   placeholder="Tiêu đề trang web" value="{{$seo->meta_title}}">
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Thẻ Meta Description</label>
                            <input type="text" id="meta_description" name="meta_description"
                                   class="form-control"
                                   placeholder="Mô tả trang web" value="{{$seo->meta_description}}">
                        </div>
                        <div class="form-group">
                            <label for="meta_key">Thẻ Meta Key</label>
                            <input type="text" id="meta_key" name="meta_key" class="form-control"
                                   placeholder="Từ khoá trang web" value="{{$seo->meta_key}}">
                            <span class="form-text text-muted">Các từ khoá ngăn cách nhau bằng dấu " , "</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button"
                                class="btn mr-3 btn-secondary kt-spinner--v2 kt-spinner--sm kt-spinner--brand button-submit"
                                data-status="draft" data-type="edit">Lưu nháp
                        </button>
                        <button type="button"
                                class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "
                                data-status="published" data-type="edit">Cập nhật
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>
@endsection
