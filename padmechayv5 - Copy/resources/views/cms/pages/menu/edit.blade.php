@extends('cms.layout')
@section('content');
    @push('myscript')
        <script src="{{ asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js') }}"></script>
        <script src="{{ asset('assets/cms/js/menu.js') }}"></script>
    @endpush
    @push('mystyle')
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/nestable.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/cms/vendors/general/nestable/css/fonts-style.css') }}">
        <script>
            const urlEditMenu = "{{ route('post.menu.edit', $menu->menu_id) }}";
            const urlGetInfoCategory = "{{ route('ajax.post.category.getOne') }}";
            const urlGetInfoPost = "{{ route('ajax.post.post.getOne') }}";
        </script>
        <style>
            .menu-block {
                width: 50%;
            }

            .dd3-handle {
                height: 39px;
            }

            .dd-item>button:before {
                color: black;
            }
        </style>
    @endpush
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <!-- begin:: Subheader -->
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Cập nhật Menu: {{ $menu->menu_title }}
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
        </div>
        <!-- end:: Subheader -->
        <!-- begin:: Content -->
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Tiêu đề Menu
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first">
                        <div class="form-group">
                            <label for="post_title">Tiêu đề <span class="text-danger">(*)</span></label>
                            <input type="text" id="menu_title" name="menu_title" class="form-control"
                                placeholder="Tiêu đề menu" value="{{ $menu->menu_title }}">
                        </div>
                        <div class="form-group">
                            <label for="category_id">Vị trí Menu</label>
                            <select class="form-control kt-select2" id="menu_position" name="menu_position">
                                @foreach (menu_postion_array() as $key => $value)
                                    <option value="{{ $key }}" @if ($key == $menu->menu_position) selected @endif>
                                        {{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="row align-items-center p-3">
                                <label for="category_title">Ngôn ngữ</label>
                                <div class="ml-3">
                                    <select id="language" name="language" class="language form-control">
                                        @foreach ($languages as $keylang => $itemlang)
                                            <option value="{{ $itemlang->id }}"
                                                {{ $menu->language === $itemlang->id ? 'selected' : '' }}
                                                data-img="{{ $itemlang->image }}">{{ $itemlang->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="col-2 col-form-label">Đặt làm Menu mặc định ?</label>
                                <div class="col-3">
                                    <span class="kt-switch kt-switch--icon">
                                        <label>
                                            <input type="checkbox" name="is_main_menu" id="is_main_menu" value="1"
                                                @if ($menu->is_main_menu == 1) checked @endif>
                                            <span></span>
                                        </label>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="kt-portlet ">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Thêm Liên kết
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <!--begin::Accordion-->
                            <div class="accordion accordion-light accordion-toggle-arrow" id="accordionExample2">
                                @if (count($categories) > 0)
                                    <div class="card">
                                        <div class="card-header" id="headingOne2">
                                            <div class="card-title" data-toggle="collapse" data-target="#category"
                                                aria-expanded="true" aria-controls="collapseOne2">
                                                Danh mục
                                            </div>
                                        </div>
                                        <div id="category" class="collapse show" aria-labelledby="headingOne2"
                                            data-parent="#accordionExample2">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <div class="kt-checkbox-list">
                                                        @foreach ($categories as $category)
                                                            <label class="kt-checkbox">
                                                                <input type="checkbox" name="category[]"
                                                                    value="{{ $category->category_id }}">{{ $category->category_title }}
                                                                <span></span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div
                                                    class="kt-separator kt-separator--space-sm kt-separator--border-dashed">
                                                </div>
                                                <div class="form-input">
                                                    <label class="kt-checkbox" style="margin-top: 6px;margin-bottom: 0px;">
                                                        <input type="checkbox" name="checkall" class="checkall">Chọn hết
                                                        <span></span>
                                                    </label>
                                                    <button type="button"
                                                        class="btn btn-sm float-right btn-brand btn-square btn-add"
                                                        data-type="category">Thêm vào
                                                        Menu
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (isset($tags) && count($tags) > 0)
                                    <div class="card">
                                        <div class="card-header" id="headingOne2">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#tag"
                                                aria-expanded="true" aria-controls="collapseOne2">
                                                Thẻ
                                            </div>
                                        </div>
                                        <div id="tag" class="collapse" aria-labelledby="headingOne2"
                                            data-parent="#accordionExample2">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <div class="kt-checkbox-list">
                                                        @foreach ($tags as $tag)
                                                            <label class="kt-checkbox">
                                                                <input type="checkbox" name="category[]"
                                                                    value="{{ $tag->tag_id }}">{{ $tag->tag_title }}
                                                                <span></span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div
                                                    class="kt-separator kt-separator--space-sm kt-separator--border-dashed">
                                                </div>
                                                <div class="form-input">
                                                    <label class="kt-checkbox"
                                                        style="margin-top: 6px;margin-bottom: 0px;">
                                                        <input type="checkbox" name="checkall" class="checkall">Chọn hết
                                                        <span></span>
                                                    </label>
                                                    <button type="button"
                                                        class="btn btn-sm float-right btn-brand btn-square btn-add"
                                                        data-type="tag">Thêm vào
                                                        Menu
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (isset($posts) && count($posts) > 0)
                                    <div class="card">
                                        <div class="card-header" id="headingOne2">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#post"
                                                aria-expanded="false" aria-controls="collapseOne2">
                                                Bài viết
                                            </div>
                                        </div>
                                        <div id="post" class="collapse" aria-labelledby="headingOne2"
                                            data-parent="#accordionExample2" style="">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <div class="kt-checkbox-list">
                                                        @foreach ($posts as $post)
                                                            <label class="kt-checkbox">
                                                                <input type="checkbox" name="category"
                                                                    value="{{ $post->post_id }}">{{ $post->post_title }}
                                                                <span></span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div
                                                    class="kt-separator kt-separator--space-sm kt-separator--border-dashed">
                                                </div>
                                                <div class="form-input">
                                                    <label class="kt-checkbox"
                                                        style="margin-top: 6px;margin-bottom: 0px;">
                                                        <input type="checkbox" name="checkall" class="checkall">Chọn hết
                                                        <span></span>
                                                    </label>
                                                    <button type="button"
                                                        class="btn btn-sm float-right btn-brand btn-square btn-add"
                                                        data-type="post">Thêm vào
                                                        Menu
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="card">
                                    <div class="card-header" id="headingOne2">
                                        <div class="card-title collapsed" data-toggle="collapse" data-target="#custom"
                                            aria-expanded="false" aria-controls="collapseOne2">
                                            Liên kết tự tạo
                                        </div>
                                    </div>
                                    <div id="custom" class="collapse" aria-labelledby="headingOne2"
                                        data-parent="#accordionExample2">
                                        <div class="card-body">
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <label for="custom_link">Đường dẫn</label>
                                                    <input type="text" id="custom_link" name="custom_link"
                                                        class="form-control" placeholder="Đường dẫn">
                                                </div>
                                                <div class="form-group">
                                                    <label for="name_link">Tên đường dẫn</label>
                                                    <input type="text" id="name_link" name="name_link"
                                                        class="form-control" placeholder="Tên đường dẫn">
                                                </div>
                                            </div>
                                            <div class="kt-separator kt-separator--space-sm kt-separator--border-dashed">
                                            </div>
                                            <button type="button"
                                                class="btn btn-sm float-right btn-brand btn-square btn-add"
                                                data-type="custom">Thêm vào
                                                Menu
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--end::Accordion-->
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Cấu trúc Menu
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="menu-block">
                                    <div class="dd">
                                        <ol class="dd-list">
                                            @if (!empty($menu->menu_data))
                                                @php
                                                    $struct = json_decode($menu->menu_data, false);
                                                @endphp
                                                @foreach ($struct as $item)
                                                    <li class="dd-item dd3-item" data-id="{{ $item->id ?? '' }}"
                                                        data-url="{{ $item->url }}" data-title="{{ $item->title }}"
                                                        data-type="{{ $item->type }}">
                                                        <div class="dd-handle dd3-handle">Drag</div>
                                                        <div class="dd3-content">{{ $item->title ?? '' }}</div>
                                                        <div class="remove-item-menu"><i class="fas fa-times"></i></div>
                                                        @if (isset($item->children))
                                                            <ol class="dd-list">
                                                                @foreach ($item->children as $child)
                                                                    <li class="dd-item dd3-item"
                                                                        data-id="{{ $child->id }}"
                                                                        data-url="{{ $child->url }}"
                                                                        data-type="{{ $child->type }}"
                                                                        data-title="{{ $child->title }}">
                                                                        <div class="dd-handle dd3-handle">Drag</div>
                                                                        <div class="dd3-content">{{ $child->title ?? '' }}
                                                                        </div>
                                                                        <div class="remove-item-menu"><i
                                                                                class="fas fa-times"></i></div>
                                                                        @if (isset($child->children))
                                                                            <ol class="dd-list">
                                                                                @foreach ($child->children as $_child)
                                                                                    <li class="dd-item dd3-item"
                                                                                        data-id="{{ $_child->id }}"
                                                                                        data-url="{{ $_child->url }}"
                                                                                        data-type="{{ $_child->type }}"
                                                                                        data-title="{{ $_child->title }}">
                                                                                        <div class="dd-handle dd3-handle">
                                                                                            Drag</div>
                                                                                        <div class="dd3-content">
                                                                                            {{ $_child->title ?? '' }}
                                                                                        </div>
                                                                                        <div class="remove-item-menu"><i
                                                                                                class="fas fa-times"></i>
                                                                                        </div>
                                                                                    </li>
                                                                                @endforeach
                                                                            </ol>
                                                                        @endif
                                                                    </li>
                                                                @endforeach
                                                            </ol>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kt-portlet__foot text-right">
                            <button class="btn btn-secondary btn-save kt-spinner--left kt-spinner--sm kt-spinner--light"
                                data-status="draft" data-type="edit">Lưu nháp
                            </button>
                            <button class="btn btn-brand btn-save kt-spinner--left kt-spinner--sm kt-spinner--light"
                                data-status="published" data-type="edit">Cập nhật
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end:: Content -->
    </div>
    @include('cms.pages.menu.modal_edit_menu')
@endsection
