@extends('cms.layout')
@section('content');
@php
    $layout = $module->module_type;
    $type = $module->module_data_type;
    $metadata = json_decode($module->module_metadata,false);
@endphp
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
        var layout = "{{$layout}}";
            @if($type === 'normal')
        var isType = false;
        var startItemTemplate = 1;
            @if($layout == 'slides')
                // var startItem = {{--count($metadata)--}};
            @endif
            @else
        var startItem = {{count($metadata)}};
        var isType = true;
        @endif
    </script>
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
    $subtype = $module->module_subtype;
    if(isset($_GET['subtype']))
    {
        $subtype = $_GET['subtype'];
    }
    
    $type_btn = 'submit';
    
    if(isset($_GET['db_save']))
    {
        $type_btn = 'button';
    }
    
@endphp
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <form class="kt-form" id="form-module" method="POST" action="{{route('post.module.edit',$module->module_id).$uri}}">
        @csrf
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Giao diện
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <a href="{{route('module.list').$uri}}" class="btn btn-clean kt-margin-r-10">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">Quay lại</span>
                </a>
                <div class="btn-group">
                    <button type="{{$type_btn}}"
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
        @if(!empty(session('message')))
            @php
                $text = session('message')['message'];
                $status = (session('message')['sucess']) ? "alert-success" : "alert-danger";
                $icon = (session('message')['sucess']) ? '<i class="flaticon2-checkmark"></i>' : '<i class="flaticon-warning"></i>'
            @endphp
            <div class="alert {{$status}} fade show" role="alert">
                <div class="alert-icon">{!! $icon !!}</div>
                <div class="alert-text">{{$text}}</div>
                <div class="alert-close">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="la la-close"></i></span>
                    </button>
                </div>
            </div>
        @endif
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            Chỉnh sửa Module : {{$module->module_name}}
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên Module chính<span class="text-danger">(*)</span> <small>(Tên để phân biệt module trong Admin, không hiển thị ngoài giao diện người dùng)</small></label>
                                <input type="text" class="form-control" name="module_name" placeholder="Tên Module" value="{{$module->module_name}}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên Module phụ<small> (Hiển thị ở giao diện người dùng)</small></label>
                                <input type="text" class="form-control" name="module_name_second" placeholder="Tên Module phụ" value="{{$module->module_name_second}}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group d-none">
                        <label>Blade file name</label>
                        <input type="text" class="form-control form-control-sm" value="{{$module->module_blade}}"
                               name="module_blade"
                               placeholder="Blade file name" readonly>
                        <span
                            class="form-text text-muted">Blade sẽ được tạo ở resources/views/frontend/components</span>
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
                                {{-- Preview --}}
                                <div id="module_avatar_preview" class="text-center preview-image">
                                    @if(!empty($module->module_avatar))
                                    <img src="{{$module->module_avatar}}">
                                    @endif
                                </div>
                                {{-- End preview --}}
                                <div class="input-group select-banner">
                                   <span class="input-group-btn">
                                      <a data-input="module_avatar"
                                         data-preview="module_avatar_preview"
                                         class="lfm-upload-image btn btn-primary">
                                            <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                    <input id="module_avatar" class="form-control" type="text" name="module_avatar" placeholder="Ảnh đại diện" value="{{$module->module_avatar}}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="module_description">Ảnh background Module</label>
                                {{-- Preview --}}
                                <div id="module_background_preview" class="text-center preview-image">
                                    @if(!empty($module->module_background))
                                    <img src="{{$module->module_background}}">
                                    @endif
                                </div>
                                {{-- End preview --}}
                                <div class="input-group select-banner">
                                   <span class="input-group-btn">
                                      <a data-input="module_background"
                                         data-preview="module_background_preview"
                                         class="lfm-upload-image btn btn-primary">
                                            <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                    <input id="module_background" class="form-control" type="text" name="module_background"
                                           placeholder="Ảnh background" value="{{$module->module_background}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tiêu đề Module</label>
                                <input type="text" class="form-control" name="module_title" value="{{$module->module_title}}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Màu Background Module</label>
                                <input type="text" class="form-control" name="module_background_color" value="{{$module->module_background_color}}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="module_description">Mô tả</label>
                        <textarea class="form-control" id="module_description" name="module_description"
                                  rows="3">{{$module->module_description}}</textarea>
                        <script>
                            CKEDITOR.replace('module_description', options);
                        </script>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tiêu Đề Kêu Gọi Hành Động</label>
                                <input type="text" class="form-control form-control-sm" name="module_title_button"
                                       placeholder="Tiêu Đề Kêu Gọi Hành Động" value="{{$module->module_title_button}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Đường dẫn Kêu Gọi Hành Động</label>
                                <input type="text" class="form-control form-control-sm" name="module_url_button"
                                       placeholder="Đường dẫn Kêu Gọi Hành Động" value="{{$module->module_url_button}}">
                               <small class="error" style="color: red"></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Title Đường dẫn</label>
                                <input type="text" class="form-control form-control-sm" name="module_title_url_button"
                                       placeholder="Title Đường dẫn Kêu Gọi Hành Động"
                                       value="{{$module->module_title_url_button}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Màu Nút</label>
                                <input type="text" class="form-control form-control-sm" name="module_button_color"
                                       placeholder="Màu Nút" value="{{$module->module_button_color}}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Icon Kêu Gọi Hành Động</label>
                                <input type="text" class="form-control form-control-sm" name="module_icon_button"
                                       placeholder="Icon Kêu Gọi Hành Động" value="{{$module->module_icon_button}}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Màu Icon</label>
                                <input type="text" class="form-control form-control-sm" name="module_icon_button_color"
                                       placeholder="Màu Icon" value="{{$module->module_icon_button_color}}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Size Icon</label>
                                <input type="number" class="form-control form-control-sm" name="module_icon_button_size"
                                       placeholder="Size Icon" value="{{$module->module_icon_button_size}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" id="dataRaw" value="{{$module->module_metadata}}" name="dataRaw">
        <input type="hidden" name="type" value="{{$layout}}">
        <input type="hidden" name="subtype" value="{{$subtype}}">
        <input type="hidden" name="data_type" value="{{$type ?? 'normal'}}">
        <input type="hidden" id="eventInput" name="event" value="default">
    </form>
    <div class="kt-content kt-grid__item kt-grid__item--fluid">
        @if(isset($layout) == true || !empty($layout) == true )
            @php
                if ($type === 'normal'){
                    $view = 'cms.pages.module.layout.'.$layout;
                }else{
                    $view = 'cms.pages.module.layout.slides-product';
                }
            @endphp
            @include($view)
        @endif
    </div>
    <!-- end:: Content -->
</div>
@endsection
