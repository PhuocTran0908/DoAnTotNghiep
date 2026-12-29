@extends('cms.layout')
@section('content');
    @push('myscript')
        <script src="{{ asset('assets/cms/vendors/general/bootstrap-datetime-picker/js/bootstrap-datetimepicker.min.js') }}"
            type="text/javascript"></script>
        <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
        <script src="{{ asset('assets/cms/js/posts.js') }}"></script>
        <script src="{{ asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js') }}"></script>
        <script src="{{ asset('assets/cms/js/page.js') }}"></script>
    @endpush
    @push('mystyle')
        <link href="{{ asset('assets/cms/vendors/general/bootstrap-datetime-picker/css/bootstrap-datetimepicker.css') }}"
            rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/nestable.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/fonts-style.css') }}">
        <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
        <script>
            const urlCreatePost = "{{ route('post.post.create') }}";
            const urlListPost = "{{ route('post.list') }}";
            const isEditPage = false;
            const isDisableButton = false;
        </script>
    @endpush
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <!-- begin:: Subheader -->
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Bài viết mới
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
            <form class="kt-form" id="form-post" method="POST" action="{{ route('post.post.create') }}">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row" style="margin-bottom: 15px;">
                            <div class="col-md-6">
                                <div class="kt-portlet" style="height:100%;">
                                    <div class="kt-portlet__head">
                                        <div class="kt-portlet__head-label">
                                            <span class="kt-portlet__head-icon kt-hide">
                                                <i class="la la-gear"></i>
                                            </span>
                                            <h3 class="kt-portlet__head-title font-weight-bold">
                                                Thông tin bài viết
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="kt-portlet__body">
                                        <div class="kt-section__body">
                                            <div class="form-group">
                                                <label for="post_title">Tiêu đề <span class="text-danger">(*)</span></label>
                                                <input type="text" id="post_title" name="post_title" class="form-control"
                                                    placeholder="Tiêu đề bài viết">
                                            </div>
                                            <div class="form-group">
                                                <label for="post_slug">Đường dẫn thân thiện <span
                                                        class="text-danger">(*)</span></label>
                                                <input type="text" id="post_slug" name="post_slug" class="form-control"
                                                    placeholder="Đường dẫn thân thiện">
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="category_id">Danh mục</label>
                                                        <select class="form-control kt-select2" id="category_id"
                                                            name="category_id" multiple="multiple">
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->category_id }}">
                                                                    {{ $category->category_title }} @if (!empty($category->type_name))
                                                                        - Loại: {{ $category->type_name }}
                                                                    @endif
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="meta_image">Thẻ Meta Image</label>
                                                <div class="input-group">
                                                    <input type="text" id="meta_image" name="meta_image"
                                                        class="form-control" placeholder="Meta Image">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-primary lfm-upload-image text-center"
                                                            data-input="meta_image" type="button"><i
                                                                class="fas fa-file-upload"></i></button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="row align-items-center p-3">
                                                    <label for="category_title">Ngôn ngữ</label>
                                                    <div class="ml-3">
                                                        <select id="language" name="language"
                                                            class="language form-control">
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
                                <div class="kt-portlet" style="height:100%">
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
                                                <input type="text" id="meta_title" name="meta_title"
                                                    class="form-control" placeholder="Tiêu đề trang web">
                                            </div>
                                            <div class="form-group">
                                                <label for="meta_description">Thẻ Meta Description</label>
                                                <input type="text" id="meta_description" name="meta_description"
                                                    class="form-control" placeholder="Mô tả trang web">
                                            </div>
                                            <div class="form-group">
                                                <label for="meta_key">Thẻ Meta Key</label>
                                                <input type="text" id="meta_key" name="meta_key"
                                                    class="form-control" placeholder="Từ khoá trang web">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                                    <div class="kt-section">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group box-image">
                                                    <label for="banner_pc">Ảnh đại điện bài viết <span
                                                            class="text-danger">(*)</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a data-input="post_thumbnail"
                                                                data-preview="banner_pc-preview"
                                                                class="btn lfm-upload-image btn-primary">
                                                                <i class="flaticon-upload"></i>
                                                            </a>
                                                        </span>
                                                        <input id="post_thumbnail" class="form-control" type="text"
                                                            name="post_thumbnail" placeholder="Ảnh đại diện bài viết"
                                                            value="">
                                                    </div>
                                                    <small class="error" style="color: red"></small>
                                                </div>
                                                <div class="form-group">
                                                    <label>Alt</label>
                                                    <input type="text" id="post_thumbnail_alt"
                                                        name="post_thumbnail_alt" class="form-control form-control-sm"
                                                        placeholder="Alt ảnh" value="">
                                                </div>
                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" id="post_thumbnail_title"
                                                        name="post_thumbnail_title" class="form-control form-control-sm"
                                                        placeholder="Title ảnh" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="banner_pc-preview" class="text-center preview-image">
                                                    <img src="{{ asset('assets/cms/media/no-image.png') }}"
                                                        alt="no-image">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cài đặt thời gian đăng bài</label>
                                                <div class="input-group date">
                                                    <input type="text" class="form-control" value=""
                                                        placeholder="Chọn ngày" name="post_date_publish"
                                                        id="date_publish" readonly="">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="la la-calendar"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="post_brief">Mô tả ngắn <span class="text-danger">(*)</span></label>
                                        <textarea class="form-control" id="post_brief" name="post_brief" rows="3"></textarea>
                                        <script>
                                            CKEDITOR.replace('post_brief', options);
                                        </script>
                                    </div>
                                    <div class="form-group">
                                        <label for="post_sapo">Sapo</label>
                                        <textarea class="form-control" id="post_sapo" name="post_sapo" rows="3"></textarea>
                                        <script>
                                            CKEDITOR.replace('post_sapo', options);
                                        </script>
                                    </div>
                                    <div class="form-group content">
                                        <label for="post_content">Nội dung bài viết <span
                                                class="text-danger">(*)</span></label>
                                        <textarea name="post_content" id="post_content"></textarea>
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
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="views">Lượt xem</label>
                                            <input type="number" id="views" min="1" name="views"
                                                value="1" class="form-control" placeholder="Lượt xem">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="views">Đánh giá</label>
                                            <input type="number" max="5" min="0" id="rate"
                                                name="rate" class="form-control" placeholder="Sao đánh giá"
                                                value="5">
                                            <span class="text-muted">Nhập số sao nhỏ hơn 5</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    @if (count($tags) > 0)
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
                                    @foreach ($tags as $tag)
                                        <option value="{{ $tag->tag_id }}">{{ $tag->tag_title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif
                    <div class="col-lg-12">
                        <div class="kt-portlet">
                            <div class="kt-portlet__body">
                                <div class="row">
                                    @if (count($posts) > 0)
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="category_id">Bài viết liên quan</label>
                                                <select class="form-control kt-select2" id="related_post"
                                                    name="related_post" multiple="multiple">
                                                    @foreach ($posts as $post)
                                                        <option value="{{ $post->post_id }}">{{ $post->post_title }}
                                                            @if ($post->post_status == 'draft')
                                                                - bản nháp
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-12">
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
                                            <select class="form-control kt-select2" id="page_module" name="post_modules"
                                                multiple="multiple">
                                                @foreach ($modules as $module)
                                                    <option value="{{ $module->module_id }}">{{ $module->module_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="list-item dd">
                                            <ol class="dd-list dd-list-module">
                                            </ol>
                                        </div>
                                        <input type="hidden" name="page_modules" id="page_modules">
                                        {{--                        <div class="form-group"> --}}
                                        {{--                            <label>Module sử dụng</label> --}}
                                        {{--                            <div class="kt-checkbox-list"> --}}
                                        {{--                                @foreach ($modules as $module) --}}

                                        {{--                                    <label class="kt-checkbox kt-checkbox--bold kt-checkbox--brand"> --}}
                                        {{--                                        <input type="checkbox" name="page_modules[]" value="{{$module->module_id}}"> {{$module->module_name}} --}}
                                        {{--                                        <span></span> --}}
                                        {{--                                    </label> --}}
                                        {{--                                @endforeach --}}
                                        {{--                            </div> --}}
                                        {{--                        </div> --}}
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="kt-portlet" data-ktportlet="true">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        Schema Article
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
                                    <div class="row box-schema box-article" id="box_schema">
                                        <div class="col-lg-7 template-schema template-article"></div>
                                        <div class="col-lg-5">
                                            <div class="row" style="display: none;">
                                                <div class="col-lg-12">
                                                    <div class="copy_script btn-schema" data-hintname="smg-copy">Copy
                                                    </div>
                                                </div>
                                            </div>
                                            <textarea id="schema" class="schema" style="display: none;"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="kt-portlet" data-ktportlet="true">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        Schema FAQ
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
                                    <div class="row box-schema box-faq" id="box_schema">
                                        <div class="col-lg-7 template-schema template-faq"></div>
                                        <div class="col-lg-5">
                                            <div class="row" style="display: none;">
                                                <div class="col-lg-12">
                                                    <div class="copy_script btn-schema" data-hintname="smg-copy">Copy
                                                    </div>
                                                </div>
                                            </div>
                                            <textarea id="schema" class="schema" style="display: none;"></textarea>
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

    <!--Temp SCHEMA-->
    @include('cms.pages.post.template_schema')

@endsection
