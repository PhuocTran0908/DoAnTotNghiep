@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js')}}"></script>
    <script src="{{ asset('assets/cms/js/module.js') }}"></script>
    <script src="{{ asset('assets/cms/color/tinycolor.js') }}"></script>
    <script src="{{ asset('assets/cms/color/script.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/nestable.css')}}">
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/fonts-style.css')}}">
    <script>
        const urlCreateTag = "{{route('post.tag.create')}}";
        var startItem = 1;
        var layout = "{{$layout}}";
        var startItemTemplate = 1;
        @if(!empty($type))
            var isType = true;
        @else
            var isType = false;
        @endif
    </script>
    <style>
        .dd3-handle {
            height: 39px;
        }

        .dd-item > button:before {
            color: black;
        }
    </style>
@endpush
@php
    $uri = '';
    if(isset($_GET['layout']))
    {
        $uri = '?layout='.$_GET['layout'];
        if(isset($_GET['type']))
        {
            $uri .= '&type=' . $_GET['type'];
        }else{
            if($_GET['layout'] == 'slides')
                $uri .= '&type=normal';
        }
        if(isset($_GET['subtype']))
        {
            $uri .= '&subtype='.$_GET['subtype'];
        }
    }
    
    $subtype = '';
    
    if(isset($_GET['subtype']))
    {
        $subtype = $_GET['subtype'];
    }
@endphp
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <form class="kt-form" id="form-module" method="POST" action="{{route('post.module.create') . $uri}}">
        @csrf
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    {{$textType}}
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <a href="{{route('module.list').$uri}}" class="btn btn-clean kt-margin-r-10">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">Quay lại</span>
                </a>
                <div class="btn-group">
                    <button type="submit"
                            class="btn btn-test btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                            data-status="published">
                        <i class="la la-check"></i>Lưu
                    </button>
                    
                    <button type="submit"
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
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Tạo mới Module {{$textType}}
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên Module chính<span class="text-danger">(*)</span> <small>(Tên để phân biệt module trong Admin, không hiển thị ngoài giao diện người dùng)</small></label>
                                <input type="text" class="form-control" name="module_name"
                                       placeholder="Tên Module">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên Module phụ<small>(Hiển thị ở giao diện người dùng)</small></label>
                                <input type="text" class="form-control" name="module_name_second"
                                       placeholder="Tên Module">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @if($subtype == 'mission')
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="module_description">Ảnh nhỏ</label>
                                {{-- Preview --}}
                                <div id="module_avatar_small_preview" class="text-center preview-image">
                                    @if(!empty($module->module_avatar_small))
                                    <img src="{{$module->module_avatar_small}}">
                                    @endif
                                </div>
                                {{-- End preview --}}
                                <div class="input-group select-banner">
                                   <span class="input-group-btn">
                                      <a data-input="module_avatar_small"
                                         data-preview="module_avatar_small_preview"
                                         class="lfm-upload-image btn btn-primary">
                                            <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                    <input id="module_avatar_small" class="form-control" type="text" name="module_avatar_small" placeholder="Ảnh đại diện" value="{{$module->module_avatar_small}}">
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="module_description">Ảnh đại diện Module</label>
                                <div id="module_avatar_preview" class="text-center preview-image">
                                </div>
                                <div class="input-group select-banner">
                                   <span class="input-group-btn">
                                      <a data-input="module_avatar"
                                         data-preview="module_avatar_preview"
                                         class="lfm-upload-image btn btn-primary">
                                            <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                    <input id="module_avatar" class="form-control" type="text" name="module_avatar" placeholder="Ảnh đại diện" value="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="module_description">Ảnh background Module</label>
                                <div id="module_background_preview" class="text-center preview-image">
                                </div>
                                <div class="input-group select-banner">
                                   <span class="input-group-btn">
                                      <a data-input="module_background" data-preview="module_background_preview" class="lfm-upload-image btn btn-primary">
                                          <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                    <input id="module_background" class="form-control" type="text" name="module_background" placeholder="Ảnh background" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tiêu đề Module</label>
                                <input type="text" class="form-control" name="module_title" value="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Màu Background Module</label>
                                <input type="text" class="form-control" name="module_background_color" value="">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="module_description">Mô tả</label>
                        <textarea class="form-control" id="module_description" name="module_description"
                                  rows="3"></textarea>
                        <script>
                            CKEDITOR.replace('module_description', options);
                        </script>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tiêu Đề nút Kêu Gọi Hành Động</label>
                                <input type="text" class="form-control form-control-sm" name="module_title_button"
                                       placeholder="Tiêu Đề Kêu Gọi Hành Động" value="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Đường dẫn Kêu Gọi Hành Động</label>
                                <input type="text" class="form-control form-control-sm" name="module_url_button"
                                       placeholder="Đường dẫn Kêu Gọi Hành Động" value="">
                               <small class="error" style="color: red"></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Title Đường dẫn</label>
                                <input type="text" class="form-control form-control-sm" name="module_title_url_button"
                                       placeholder="Title Đường dẫn Kêu Gọi Hành Động"
                                       value="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Màu Nút</label>
                                <input type="text" class="form-control form-control-sm" name="module_button_color"
                                       placeholder="Màu Nút" value="">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Icon Kêu Gọi Hành Động</label>
                                <input type="text" class="form-control form-control-sm" name="module_icon_button"
                                       placeholder="Icon Kêu Gọi Hành Động" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Màu Icon</label>
                                <input type="text" class="form-control form-control-sm" name="module_icon_button_color"
                                       placeholder="Màu Icon" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Size Icon</label>
                                <input type="number" class="form-control form-control-sm" name="module_icon_button_size"
                                       placeholder="Size Icon" value="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" id="dataRaw" name="dataRaw">
        <input type="hidden" name="type" value="{{$layout}}">
        <input type="hidden" name="data_type" value="{{$type ?? 'normal'}}">
        <input type="hidden" name="subtype" value="{{$subtype}}">
        <input type="hidden" id="eventInput" name="event" value="default">
    </form>
    <div class="kt-content kt-grid__item kt-grid__item--fluid">
        @if(isset($layout) == true || !empty($layout) == true )
            @php
                $view = 'cms.pages.module.layout.'.$layout;
                if (!empty($type)){
                    $view = 'cms.pages.module.layout.slides-product';
                }
            @endphp
            @include($view)
        @endif
    </div>


    <!-- end:: Content -->
</div>
@endsection
