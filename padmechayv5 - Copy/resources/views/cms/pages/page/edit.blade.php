@extends('cms.layout')
@section('content');
    @push('myscript')
        <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
        <script src="{{ asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js') }}"></script>
        <script src="{{ asset('assets/cms/js/page.js') }}"></script>
    @endpush
    @push('mystyle')
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/nestable.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/fonts-style.css') }}">
        <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
        <script>
            const isDisableButton = true;
            const urlGetModule = "{{ route('ajax.post.module.getOne') }}";
        </script>
    @endpush
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor is-page">
        <!-- begin:: Subheader -->
        <form class="kt-form" id="form-page" method="POST" action="{{ route('post.page.edit', $page->page_id) }}">
            @csrf
            <div class="kt-subheader kt-grid__item" id="kt_subheader">
                <div class="kt-subheader__main">
                    <h3 class="kt-subheader__title">
                        Trang
                    </h3>
                    <span class="kt-subheader__separator kt-hidden"></span>
                </div>
                <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                    <a href="#" class="btn btn-clean kt-margin-r-10">
                        <i class="la la-arrow-left"></i>
                        <span class="kt-hidden-mobile">Quay lại</span>
                    </a>
                    <div class="btn-group">
                        <button type="submit"
                            class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand">
                            <i class="la la-check"></i>Lưu
                        </button>
                    </div>
                </div>
            </div>
            <!-- end:: Subheader -->
            <!-- begin:: Content -->
            <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="kt-portlet">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title font-weight-bold">
                                        Cấu hình Landing page
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="kt-section__body">
                                    <div class="form-group">
                                        <label>Tên Trang</label>
                                        <input type="text" class="form-control" id="page_name" name="page_name"
                                            value="{{ $page->page_name }}" placeholder="Tên Trang">
                                    </div>
                                    <div class="form-group">
                                        <label>Đường dẫn thân thiện</label>
                                        <input type="text" class="form-control" value="{{ $page->page_slug }}"
                                            id="page_slug" name="page_slug" placeholder="Đường dẫn trang">
                                        <span class="form-text text-muted">Ví dụ: trang-gioi-thieu</span>
                                    </div>

                                    <div class="form-group">
                                        <div class="row align-items-center">
                                            <label for="category_title">Ngôn ngữ</label>
                                            <div class="ml-3">
                                                <select id="language" name="language" class="language form-control">
                                                    @foreach ($languages as $keylang => $itemlang)
                                                        <option value="{{ $itemlang->id }}"
                                                            {{ $page->language === $itemlang->id ? 'selected' : '' }}
                                                            data-img="{{ $itemlang->image }}">{{ $itemlang->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-md-4 col-form-label"><b>Đặt làm trang chủ ?</b></label>
                                            <div class="col-md-8">
                                                <span class="kt-switch kt-switch--icon">
                                                    <label>
                                                        <input type="checkbox" name="is_homepage"
                                                            @if ($page->is_homepage) checked @endif value="1">
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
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
                                        <input type="text" id="meta_title" name="meta_title"
                                            value="{{ $page->meta_title }}" class="form-control"
                                            placeholder="Tiêu đề trang ">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_description">Thẻ Meta Description</label>
                                        <input type="text" id="meta_description" name="meta_description"
                                            value="{{ $page->meta_description }}" class="form-control"
                                            placeholder="Mô tả trang ">
                                    </div>
                                    <div class="form-group">
                                        <div style="display: flex;">
                                            <label for="meta_key">Thẻ Meta Key</label> <span class="form-text text-muted">
                                                (Các từ khoá ngăn cách nhau bằng dấu " , ")</span>
                                        </div>
                                        <input type="text" id="meta_key" name="meta_key" value="{{ $page->meta_key }}"
                                            class="form-control" placeholder="Từ khoá trang ">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_image">Thẻ Meta Image</label>
                                        <div class="input-group">
                                            <input type="text" id="meta_image" name="meta_image" class="form-control"
                                                placeholder="Meta Image" value="{{ $page->meta_image }}">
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
                            <h3 class="kt-portlet__head-title">
                                Sửa trang: {{ $page->page_name }}
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <h5>Ảnh đại diện trang (Sử dụng khi hiển thị ở trang danh mục)</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                            <a data-input="page_thumbnail" data-preview="page_thumbnail-preview"
                                                class="btn lfm-upload-image btn-primary">
                                                <i class="flaticon-upload"></i>
                                            </a>
                                        </span>
                                        <input id="page_thumbnail" class="form-control" type="text"
                                            name="page_thumbnail" placeholder="Ảnh đại diện danh mục"
                                            value="{{ $page->page_thumbnail }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Alt</label>
                                    <input type="text" id="page_thumbnail_alt" name="page_thumbnail_alt"
                                        class="form-control" placeholder="Alt ảnh"
                                        value="{{ $page->page_thumbnail_alt }}">
                                </div>
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" id="page_thumbnail_title" name="page_thumbnail_title"
                                        class="form-control" placeholder="Title ảnh"
                                        value="{{ $page->page_thumbnail_title }}">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div id="page_thumbnail-preview" class="text-center preview-image">
                                    @if (!empty($page->page_thumbnail))
                                        <img src="{{ $page->page_thumbnail }}" alt="{{ $page->page_thumbnail_alt }}">
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="category_id">Chọn Menu hiển thị</label>
                                    <select class="form-control kt-select2" id="page_menu" name="page_menu">
                                        @foreach ($menu as $item)
                                            <option value="{{ $item->menu_id }}"
                                                @if ($page->page_menu == $item->menu_id) selected @endif>{{ $item->menu_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="category_id">Chọn Footer hiển thị</label>
                                    <select class="form-control kt-select2" id="page_footer" name="page_footer">
                                        @foreach ($footer as $item)
                                            <option value="{{ $item->footer_id }}"
                                                @if ($page->page_footer == $item->footer_id) selected @endif>{{ $item->footer_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="category_id">Chọn Seeding hiển thị</label>
                            <select class="form-control kt-select2" id="page_seeding" name="page_seeding">
                                <option value="0">Không hiển thị</option>
                                @foreach ($seedings as $item)
                                    <option value="{{ $item->seeding_id }}"
                                        @if ($page->page_seeding == $item->seeding_id) selected @endif>{{ $item->seeding_title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category_id">Danh mục</label>
                            <select class="form-control kt-select2" id="category_id" name="page_category[]"
                                multiple="multiple">
                                @foreach ($categories as $category)
                                    @php
                                        $check = array_search(
                                            $category->category_id,
                                            array_column($selectedCategory, 'category_id'),
                                        );
                                    @endphp
                                    <option value="{{ $category->category_id }}"
                                        @if ($check !== false) selected @endif>{{ $category->category_title }}
                                        @if (!empty($category->type_name))
                                            - Loại: {{ $category->type_name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category_id">Đặt trang này làm: </label>
                            <select class="form-control kt-select2" id="page_type" name="page_type">
                                <option value="" disabled selected>Chọn</option>
                                <option value="1" @if ($page->page_type == 1) selected @endif>Bài viết</option>
                                <option value="2" @if ($page->page_type == 2) selected @endif>Sản phẩm</option>
                            </select>
                        </div>
                        @if (count($modules) > 0)

                            @php

                                $no_selecttype_module = false;

                                $array = explode(',', $page->page_modules);
                                $arr_module_subtype = [];
                                $arr_module = [];
                                foreach ($modules as $module) {
                                    $module_data_type = $module->module_data_type;

                                    if ($module_data_type == 'normal') {
                                        if (!empty($module->module_subtype)) {
                                            $arr_module[$module->module_subtype][] = $module;

                                            if (!in_array($module->module_subtype, $arr_module_subtype)) {
                                                $arr_module_subtype[] = $module->module_subtype;
                                            }
                                        }
                                    } else {
                                        if (!empty($module_data_type)) {
                                            $arr_module[$module_data_type][] = $module;

                                            if (!in_array($module_data_type, $arr_module_subtype)) {
                                                $arr_module_subtype[] = $module_data_type;
                                            }
                                        }
                                    }
                                    if (isset($_GET['db_page'])) {
                                        echo 'type: ' .
                                            $module->module_type .
                                            ', name: ' .
                                            $module->module_name .
                                            '<br/>';
                                    }
                                }
                                if (isset($_GET['db_page'])) {
                                    dd($arr_module_subtype);
                                }
                            @endphp

                            <div class="form-group">
                                <label>Loại module</label>
                                <select class="form-control" id="subtype_module" name="subtype_module">
                                    <option value=''>--Chọn loại--</option>
                                    @foreach ($arr_module_subtype as $key => $subtype_module)
                                        @php
                                            $module_data_type_text = '';

                                            switch ($subtype_module) {
                                                case 'product':
                                                    $module_data_type_text =
                                                        'Module Sản phẩm Mới | Hot | Bán Chạy | Nổi Bật';
                                                    break;
                                                case 'post':
                                                    $module_data_type_text =
                                                        'Module Bài viết Mới | Xem Nhiều | Nổi Bật';
                                                    break;
                                                case 'gallery':
                                                    $module_data_type_text =
                                                        'Module Bộ sưu tập Mới | Nổi Bật | Yêu Thích';
                                                    break;
                                                case 'intro_editor':
                                                    $module_data_type_text = 'Module Media Giới thiệu';
                                                    break;
                                                case 'intro':
                                                    $module_data_type_text = 'Module Media Nổi bật';
                                                    break;
                                                case 'domain':
                                                    $module_data_type_text = 'Module Domain';
                                                    break;
                                                case 'banner':
                                                    $module_data_type_text = 'Module Banner';
                                                    break;
                                                case 'banner-category':
                                                    $module_data_type_text = 'Module Banner Danh mục';
                                                    break;
                                                case 'price':
                                                    $module_data_type_text = 'Module Bảng giá';
                                                    break;
                                                case 'commit':
                                                    $module_data_type_text = 'Module Cam kết';
                                                    break;
                                                case 'history':
                                                    $module_data_type_text = 'Module Lịch sử hình thành';
                                                    break;
                                                case 'benefits':
                                                    $module_data_type_text = 'Module Lợi ích';
                                                    break;
                                                case 'features':
                                                    $module_data_type_text = 'Module Đặc điểm nổi bật';
                                                    break;
                                                case 'cores_value':
                                                    $module_data_type_text = 'Module Giá trị cốt lõi';
                                                    break;
                                                case 'warranty':
                                                    $module_data_type_text = 'Module Chế độ hậu mãi';
                                                    break;
                                                case 'mission':
                                                    $module_data_type_text = 'Module Sứ mệnh';
                                                    break;
                                                case 'thanks':
                                                    $module_data_type_text = 'Module Lời cảm ơn';
                                                    break;
                                                case 'statistic':
                                                    $module_data_type_text = 'Module Thống kê';
                                                    break;
                                                case 'partner':
                                                    $module_data_type_text = 'Module Đối tác';
                                                    break;
                                                case 'customer_list':
                                                    $module_data_type_text = 'Module Danh sách khách hàng';
                                                    break;
                                                case 'customer':
                                                    $module_data_type_text = 'Module Cảm nhận khách hàng';
                                                    break;
                                                case 'personnel':
                                                    $module_data_type_text = 'Module nhân sự';
                                                    break;
                                                case 'procedure':
                                                    $module_data_type_text = 'Module quy trình';
                                                    break;
                                                case 'showcase':
                                                    $module_data_type_text = 'Module Showcase';
                                                    break;
                                                case 'category':
                                                    $module_data_type_text = 'Module Danh mục nổi bật';
                                                    break;
                                                case 'cta':
                                                    $module_data_type_text = 'Module Chi tiết sản phẩm';
                                                    break;
                                                case 'cta_form':
                                                    $module_data_type_text = 'Module Kêu gọi hành động';
                                                    break;
                                                case 'seeding':
                                                    $module_data_type_text = 'Module Seeding';
                                                    break;
                                                // ----
                                                case 'banner-video':
                                                    $module_data_type_text = 'Module Banner video';
                                                    break;
                                                case 'banner-gallery':
                                                    $module_data_type_text = 'Module Banner thư viện';
                                                    break;
                                                case 'banner-menu':
                                                    $module_data_type_text = 'Module Banner thực đơn';
                                                    break;
                                                case 'customer-review':
                                                    $module_data_type_text = 'Module Cảm nhận khách hàng';
                                                    break;
                                                case 'menu':
                                                    $module_data_type_text = 'Module Thực đơn chi tiết';
                                                    break;
                                                case 'special-menu':
                                                    $module_data_type_text = 'Module Thực đơn đặc biệt';
                                                    break;
                                                case 'menu_home':
                                                    $module_data_type_text = 'Module Thực đơn chi tiết Trang chủ';
                                                    break;
                                                // ----
                                                default:
                                                    $module_data_type_text = 'Module Slide Tuỳ chỉnh';
                                                    break;
                                            }
                                        @endphp
                                        <option value="{{ json_encode($arr_module[$subtype_module]) }}">
                                            {{ $module_data_type_text }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Tên module</label>
                                <select class="form-control kt-select2" id="page_module" name="page_module_id"
                                    multiple="multiple">
                                </select>
                            </div>

                            @if ($no_selecttype_module == true)
                                <div class="form-group">
                                    <label>Module sử dụng</label>
                                    <select class="form-control kt-select2" id="page_module" name="page_module_id"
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
                            @endif

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Số Module hiển thị cùng dòng</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input class="form-control number-module" max="3" name="number-module"
                                            title="Số Module hiển thị cùng dòng"
                                            placeholder="Nhập số Module hiển thị cùng dòng">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button type="button"
                                            class="btn btn-primary button-add-col kt-spinner--v2 kt-spinner--sm kt-spinner--brand">
                                            Thêm cột
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="row add-col">

                            </div>
                            <div class="list-item dd">
                                <label>Module sử dụng</label>
                                <ol class="dd-list">
                                    @foreach ($array as $item)
                                        @php
                                            $convertArr = explode('|', trim($item, '|'));
                                        @endphp
                                        @if (count($convertArr) > 1)
                                            @php
                                                $nameArr = [];
                                                $bladesArr = [];
                                            @endphp
                                            @foreach ($convertArr as $id)
                                                @if (!empty(\App\Models\Cms_module::getNameModuleById($id)))
                                                    @php
                                                        $nameArr[] = \App\Models\Cms_module::getNameModuleById($id);
                                                        $bladesArr[] = \App\Models\Cms_module::getBladeModuleById($id);
                                                    @endphp
                                                @endif
                                            @endforeach
                                            @php
                                                $nameModule = implode(', ', $nameArr);
                                                $bladesModule = '|' . implode('|', $bladesArr) . '|';
                                            @endphp

                                            @if (!empty($nameArr) || !empty($bladesArr))
                                                <li class="dd-item dd3-item" data-id="{{ $item }}"
                                                    data-blade="{{ $bladesModule }}">
                                                    <div class="dd-handle dd3-handle">Drag</div>
                                                    <div class="dd3-content">{{ $nameModule }}</div>
                                                    <div class="duplicate-dd position-absolute"
                                                        data-id="{{ $item }}"><i class="far fa-copy"></i></div>
                                                    <div class="close-dd position-absolute"
                                                        data-id="{{ $item }}"><i class="fas fa-times"></i></div>
                                                </li>
                                            @endif
                                        @else
                                            @if (!empty(\App\Models\Cms_module::getNameModuleById($item)))
                                                <li class="dd-item dd3-item" data-id="{{ $item }}"
                                                    data-blade="{{ \App\Models\Cms_module::getBladeModuleById($item) }}">
                                                    <div class="dd-handle dd3-handle">Drag</div>
                                                    <div class="dd3-content">
                                                        {{ \App\Models\Cms_module::getNameModuleById($item) }}</div>
                                                    <div class="duplicate-dd position-absolute"
                                                        data-id="{{ $item }}"><i class="far fa-copy"></i></div>
                                                    <div class="close-dd position-absolute"
                                                        data-id="{{ $item }}"><i class="fas fa-times"></i></div>
                                                </li>
                                            @endif
                                        @endif
                                    @endforeach
                                </ol>
                            </div>
                            <input type="hidden" name="page_modules" value="{{ $page->page_modules }}"
                                id="page_modules">
                            <input type="hidden" name="page_module_blade" value="{{ $page->page_module_blade }}"
                                id="page_module_blade">
                        @endif
                    </div>
                </div>
            </div>

            <input type="hidden" id="dataSchema_breadrum" name="dataSchema_breadrum" class="form-control"
                maxlength="255" placeholder="" value="">
        </form>
        <!-- end:: Content -->
    </div>
@endsection
