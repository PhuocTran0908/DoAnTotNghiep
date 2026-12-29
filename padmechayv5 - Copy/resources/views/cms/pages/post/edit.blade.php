@extends('cms.layout')
@section('content')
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
            const urlEditPost = "{{ route('post.post.edit', $post->post_id) }}";
            const urlListPost = "{{ route('post.list') }}";
            const isEditPage = true;
            const isDisableButton = false;
        </script>
    @endpush
    @php
        $meta = json_decode($post->meta_value, false);
        $title = $post->post_title;
        $slug = $post->post_slug;
        $post_category = $post->categories;
        $image = $post->post_thumbnail;
        $alt_image = $post->post_thumbnail_alt;
        $title_image = $post->post_thumbnail_title;
        $post_tag = $post->tags;
        $content = $post->post_content;
        $brief = $post->post_brief;
        $sapo = $post->post_sapo;
        $view = $post->post_view;
        $rate = $post->post_rate;

        $data_article = '';

        if (!empty($schema_article)) {
            $data_article = json_decode($schema_article->data, false);
        }

        //FAQ

        $arr_faq = null;
        $data_faq = null;

        if (!empty($schema_faq)) {
            $data_faq = $schema_faq->data ?? null;
            $arr_faq = json_decode($schema_faq->metadata, false);
        }
    @endphp
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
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
                        <div class="row" style="margin-bottom:15px;">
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
                                                    placeholder="Tiêu đề bài viết" value="{{ $title }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="post_slug">Đường dẫn thân thiện <span
                                                        class="text-danger">(*)</span></label>
                                                <input type="text" id="post_slug" name="post_slug" class="form-control"
                                                    placeholder="Đường dẫn thân thiện" value="{{ $slug }}">
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="category_id">Danh mục</label>
                                                        <select class="form-control kt-select2" id="category_id"
                                                            name="category_id" multiple="multiple">
                                                            @foreach ($categories as $category)
                                                                @php
                                                                    $check = array_search(
                                                                        $category->category_id,
                                                                        array_column($post_category, 'category_id'),
                                                                    );
                                                                @endphp
                                                                <option value="{{ $category->category_id }}"
                                                                    @if ($check !== false) selected @endif>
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
                                                <div class="row align-items-center p-3">
                                                    <label for="category_title">Ngôn ngữ</label>
                                                    <div class="ml-3">
                                                        <select id="language" name="language"
                                                            class="language form-control">
                                                            @foreach ($languages as $keylang => $itemlang)
                                                                <option value="{{ $itemlang->id }}"
                                                                    {{ $post->language === $itemlang->id ? 'selected' : '' }}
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
                                <div class="kt-portlet" style="height:100%;">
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
                                                    class="form-control" placeholder="Tiêu đề trang web"
                                                    value="{{ $meta->meta_title ?? '' }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="meta_description">Thẻ Meta Description</label>
                                                <input type="text" id="meta_description" name="meta_description"
                                                    class="form-control" placeholder="Mô tả trang web"
                                                    value="{{ $meta->meta_description ?? '' }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="meta_key">Thẻ Meta Key</label>
                                                <input type="text" id="meta_key" name="meta_key"
                                                    class="form-control" placeholder="Từ khoá trang web"
                                                    value="{{ $meta->meta_key ?? '' }}">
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
                                                            value="{{ $image }}">
                                                    </div>
                                                    <small class="error" style="color: red"></small>
                                                </div>
                                                <div class="form-group">
                                                    <label>Alt</label>
                                                    <input type="text" id="post_thumbnail_alt"
                                                        name="post_thumbnail_alt" class="form-control form-control-sm"
                                                        placeholder="Alt ảnh" value="{{ $alt_image }}">
                                                </div>
                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" id="post_thumbnail_title"
                                                        name="post_thumbnail_title" class="form-control form-control-sm"
                                                        placeholder="Title ảnh" value="{{ $title_image }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="banner_pc-preview" class="text-center preview-image">
                                                    @if (!empty($image))
                                                        <img src="{{ $image }}" alt="{{ $alt_image }}">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cài đặt thời gian đăng bài</label>
                                                <div class="input-group date">
                                                    <input type="text" class="form-control"
                                                        value="{{ $post->post_date_publish }}" placeholder="Chọn ngày"
                                                        name="post_date_publish" id="date_publish" readonly="">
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
                                        <textarea class="form-control" id="post_brief" name="post_brief" rows="3">{{ $brief }}</textarea>
                                        <script>
                                            CKEDITOR.replace('post_brief', options);
                                        </script>
                                    </div>
                                    <div class="form-group">
                                        <label for="post_sapo">Mô tả - Sapo</label>
                                        <textarea class="form-control" id="post_sapo" name="post_sapo" rows="3">{{ $sapo }}</textarea>
                                        <script>
                                            CKEDITOR.replace('post_sapo', options);
                                        </script>

                                    </div>
                                    <div class="form-group content">
                                        <label for="post_content">Nội dung bài viết <span
                                                class="text-danger">(*)</span></label>
                                        <textarea name="post_content" id="post_content">{{ $content }}</textarea>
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
                                            <input type="number" min="1" id="views" name="views"
                                                class="form-control" placeholder="Lượt xem"
                                                value="{{ $view > 0 ? $view : 1 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="views">Đánh giá</label>
                                            <input type="number" max="5" min="0" id="rate"
                                                name="rate" class="form-control" placeholder="Sao đánh giá"
                                                value="{{ $rate }}">
                                            <span class="text-muted">Nhập số sao nhỏ hơn 5</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">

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
                                            @php
                                                $check = array_search($tag->tag_id, array_column($post_tag, 'tag_id'));
                                            @endphp
                                            <option value="{{ $tag->tag_id }}"
                                                @if ($check !== false) selected @endif>{{ $tag->tag_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-12">
                        <div class="kt-portlet">
                            <div class="kt-portlet__body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="category_id">Bài viết liên quan</label>
                                            <select class="form-control kt-select2" id="related_post" name="related_post"
                                                multiple="multiple">
                                                @foreach ($posts as $post)
                                                    @php
                                                        if (!empty($meta->related_posts)) {
                                                            $check = in_array($post->post_id, $meta->related_posts)
                                                                ? 'selected'
                                                                : '';
                                                        }
                                                    @endphp
                                                    <option value="{{ $post->post_id }}" {{ $check }}>
                                                        {{ $post->post_title }} @if ($post->post_status == 'draft')
                                                            - bản nháp
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    @if (isset($modules) && count($modules) > 0)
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
                                                    <input type="checkbox" id="is_top_position"
                                                        @if ($post->is_top_position == 1) checked @endif value="1"
                                                        name="is_top_position"> Hiển thị trước dữ liệu danh mục
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                        @php
                                            $array = [];
                                            if (!empty($post->post_modules)) {
                                                $array = explode(',', $post->post_modules);
                                            }
                                        @endphp
                                        <div class="form-group">
                                            <label for="page_module">Module sử dụng</label>
                                            <select class="form-control kt-select2" id="page_module" name="post_modules"
                                                multiple="multiple">
                                                @foreach ($modules as $module)
                                                    @php
                                                        $check = in_array($module->module_id, $array) ? 'selected' : '';
                                                    @endphp
                                                    <option value="{{ $module->module_id }}" {{ $check }}>
                                                        {{ $module->module_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="list-item dd">
                                            <ol class="dd-list">
                                                @foreach ($array as $item)
                                                    @if (!empty(\App\Models\Cms_module::getNameModuleById($item)))
                                                        <li class="dd-item dd3-item" data-id="{{ $item }}">
                                                            <div class="dd-handle dd3-handle">Drag</div>
                                                            <div class="dd3-content">
                                                                {{ \App\Models\Cms_module::getNameModuleById($item) }}
                                                            </div>
                                                            <div class="close-dd position-absolute"
                                                                data-id="{{ $item }}"><i
                                                                    class="fas fa-times"></i></div>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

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
                                            <textarea id="schema" class="schema" style="display: none;">{{ $data_article }}</textarea>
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
                                            <textarea id="schema" class="schema" style="display: none;">{{ $data_faq }}</textarea>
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
