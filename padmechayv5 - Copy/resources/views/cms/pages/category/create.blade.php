@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js')}}"></script>
    <script src="{{ asset('assets/cms/js/category.js') }}"></script>
    <script src="{{ asset('assets/cms/js/page.js') }}"></script>
@endpush
@push('mystyle')
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/nestable.css')}}">
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/fonts-style.css')}}">
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <script>
        const urlCreateCategory = "{{route('post.category.create')}}";
        const urlListCategory = "{{route('category.list')}}";
        {{--const urlCategory = "{{category_link('','')}}";--}}
        const isDisableButton = false;
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Danh mục mới
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('category.list')}}" class="btn btn-clean kt-margin-r-10">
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
        <form class="kt-form" id="form-category" method="POST" action="{{route('post.category.create')}}">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Cấu hình Danh mục
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section__body">
                                <div class="form-group">
                                    <label for="category_title">Tên danh mục <span class="text-danger">(*)</span></label>
                                    <input type="text" id="category_title" name="category_title" class="form-control"
                                           placeholder="Tên danh mục">
                                </div>
                                <div class="form-group">
                                    <label for="category_slug">Đường dẫn thân thiện <span class="text-danger">(*)</span></label>
                                    <div class="input-group">
                                        {{--<div class="input-group-prepend"><span class="input-group-text">{{url('/').'/'}}</span></div>--}}
                                        <input type="text" id="category_slug" name="category_slug" class="form-control"
                                               placeholder="Đường dẫn thân thiện">
                                    </div>
                                    {{--<span class="form-text text-muted">Xem trước đường dẫn: <a href="#" target="_blank" class="kt-link preview-link"></a></span>--}}
                                </div>

                                <div class="row">
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="category_type">Loại danh mục</label>
                                            <select name="category_type" id="category_type" class="form-control"
                                                    placeholder="Loại danh mục">
                                                <option value="-1" selected>Loại danh mục</option>
                                                @foreach ($types as $item)
                                                    <option value="{{$item->type_id}}">{{$item->type_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="parent_category">Danh mục cha</label>
                                            <select name="parent_category" id="parent_category" class="form-control"
                                                    placeholder="Danh mục cha">
                                                <option value="-1" selected>Chọn danh mục cha</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{$category->category_id}}">{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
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
                    <div class="kt-portlet" style="top: 2rem;position: sticky;">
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
                                           class="form-control"
                                           placeholder="Mô tả trang web">
                                </div>
                                <div class="form-group">
                                    <label for="meta_key">Thẻ Meta Key</label>
                                    <input type="text" id="meta_key" name="meta_key" class="form-control"
                                           placeholder="Từ khoá trang web">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Danh mục
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group">
                                    <label for="category_content">Nội dung</label>
                                    <textarea class="form-control" id="category_content" name="category_content"
                                              rows="3"></textarea>
                                    <script>
                                        CKEDITOR.replace('category_content', options);
                                    </script>
                                </div>
                            </div>
                            <div class="kt-section">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="banner_pc"><b>Ảnh Banner PC</b></label>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="banner_pc_alt" name="banner_pc_alt"
                                                   class="form-control" placeholder="Alt ảnh" value="">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="banner_pc_title" name="banner_pc_title"
                                                   class="form-control" placeholder="Title ảnh" value="">
                                        </div>
                                        <div class="form-group">
                                            <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="banner_pc" data-preview="banner_pc-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                <input id="banner_pc" class="form-control" type="text" name="banner_pc"
                                                       placeholder="Ảnh Banner PC" value="">
                                            </div>
                                            <div id="banner_pc-preview" class="text-center preview-image">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="banner_mb"><b>Ảnh Banner Mobile</b></label>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="banner_mb_alt" name="banner_mb_alt"
                                                   class="form-control" placeholder="Alt ảnh" value="">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="banner_mb_title" name="banner_mb_title"
                                                   class="form-control" placeholder="Title ảnh" value="">
                                        </div>
                                        <div class="form-group">
                                            <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="banner_mb" data-preview="banner_mb-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                <input id="banner_mb" class="form-control" type="text" name="banner_mb"
                                                       placeholder="Ảnh Banner Mobile" value="">
                                            </div>
                                            <div id="banner_mb-preview" class="text-center preview-image">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for=""><b>Ảnh đại diện danh mục</b></label>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="category_thumbnail_alt" name="category_thumbnail_alt"
                                                   class="form-control" placeholder="Alt ảnh" value="">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="category_thumbnail_title" name="category_thumbnail_title"
                                                   class="form-control" placeholder="Title ảnh" value="">
                                        </div>
                                        <div class="form-group">
                                            <div class="input-group">
                                               <span class="input-group-btn">
                                                  <a data-input="category_thumbnail" data-preview="category_thumbnail-preview"
                                                     class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                  </a>
                                               </span>
                                                <input id="category_thumbnail" class="form-control" type="text" name="category_thumbnail"
                                                       placeholder="Ảnh đại diện danh mục" value="">
                                            </div>
                                            <div id="category_thumbnail-preview" class="text-center preview-image">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Portlet-->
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
                                            <input type="checkbox" id="is_top_position" value="1" name="is_top_position"> Hiển thị trước dữ liệu danh mục
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                @if(count($modules) > 0)
                                    <div class="form-group">
                                        <label for="page_module">Module sử dụng</label>
                                        <select class="form-control kt-select2" id="page_module" name="category_modules"
                                                multiple="multiple">
                                            @foreach($modules as $module)
                                                <option
                                                    value="{{$module->module_id}}">{{$module->module_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="list-item dd">
                                        <ol class="dd-list dd-list-module">
                                        </ol>
                                    </div>
                                    <input type="hidden" name="page_modules" id="page_modules">
                                    {{--                        <div class="form-group">--}}
                                    {{--                            <label>Module sử dụng</label>--}}
                                    {{--                            <div class="kt-checkbox-list">--}}
                                    {{--                                @foreach($modules as $module)--}}

                                    {{--                                    <label class="kt-checkbox kt-checkbox--bold kt-checkbox--brand">--}}
                                    {{--                                        <input type="checkbox" name="page_modules[]" value="{{$module->module_id}}"> {{$module->module_name}}--}}
                                    {{--                                        <span></span>--}}
                                    {{--                                    </label>--}}
                                    {{--                                @endforeach--}}
                                    {{--                            </div>--}}
                                    {{--                        </div>--}}
                                @endif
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
