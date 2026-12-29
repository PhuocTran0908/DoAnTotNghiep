@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js')}}"></script>
    <script src="{{ asset('assets/cms/js/category.js') }}"></script>
    <script src="{{ asset('assets/cms/js/page.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/nestable.css')}}">
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/fonts-style.css')}}">
    <script>
        const urlEditCategory = "{{route('post.category.edit',$category->category_id)}}";
        const urlListCategory = "{{route('category.list')}}";
        const isDisableButton = false;
    </script>
@endpush
@php
    $id = $category->category_id;
    $title = $category->category_title;
    $slug = $category->category_slug;
    $parent = $category->category_parent;
    $meta = json_decode($category->meta_value,false);
    $content = $category->category_content;
    $type = $category->category_type;
@endphp
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Chỉnh sửa danh mục: {{$title}}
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
        <form class="kt-form" id="form-category" method="POST" action="{{route('post.category.edit',$id)}}">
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
                                           placeholder="Tên danh mục" value="{{$title}}">
                                </div>
                                <div class="form-group">
                                    <label for="category_slug">Đường dẫn thân thiện <span class="text-danger">(*)</span></label>
                                    <div class="input-group">
                                        {{--                                        <div class="input-group-prepend"><span class="input-group-text">{{url('/').'/'}}</span></div>--}}
                                        <input type="text" id="category_slug" name="category_slug" class="form-control"
                                               placeholder="Đường dẫn thân thiện" value="{{$slug}}">
                                    </div>
                                    <div class="form-text text-muted mt-2">Xem trước đường dẫn:
                                        @if($type == 11)
                                        <a href="/{{$slug}}" target="_blank" class="kt-link preview-link">{{$slug}}</a>
                                        @else
                                        <a href="{{category_link($id,$slug)}}" target="_blank" class="kt-link preview-link">{{category_link($id,$slug)}}</a>
                                        @endif
                                    </div>
                                </div>
                                @php
                                $arrIdDm = [1,2,3,5,6];
                                @endphp
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_type">Loại danh mục</label>
                                            <select name="category_type" id="category_type" class="form-control"
                                                    placeholder="Loại danh mục">
                                                <option value="-1" selected>Loại danh mục</option>
                                                @foreach ($types as $item)
                                                    @php
                                                        $check = ($item->type_id == $type) ? 'selected' : '';
                                                    @endphp
                                                    <option value="{{$item->type_id}}" {{$check}}> @if(in_array($item->type_id, $arrIdDm)) Danh mục @endif {{$item->type_name}}</option>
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
                                                @foreach ($categories as $item)
                                                    @php
                                                        $check = ($item->category_id == $parent) ? "selected" : "";
                                                    @endphp
                                                    <option
                                                        value="{{$item->category_id}}" {{$check}}>{{$item->category_title}}</option>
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
                                           placeholder="Tiêu đề trang web" value="{{$meta->meta_title}}">
                                </div>
                                <div class="form-group">
                                    <label for="meta_description">Thẻ Meta Description</label>
                                    <input type="text" id="meta_description" name="meta_description"
                                           class="form-control"
                                           placeholder="Mô tả trang web" value="{{$meta->meta_description}}">
                                </div>
                                <div class="form-group">
                                    <label for="meta_key">Thẻ Meta Key</label>
                                    <input type="text" id="meta_key" name="meta_key" class="form-control"
                                           placeholder="Từ khoá trang web" value="{{$meta->meta_key}}">
                                    <span class="form-text text-muted">Các từ khoá ngăn cách nhau bằng dấu " , "</span>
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
                                              rows="3">{{$content}}</textarea>
                                    <script>
                                        CKEDITOR.replace('category_content', options);
                                    </script>
                                </div>
                            </div>
                            <div class="kt-section">
                                <div class="row">
                                    @php
                                        $banner_pc = $meta->banner_pc;
                                    @endphp
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="banner_pc"><b>Ảnh Banner PC</b></label>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="banner_pc_alt" name="banner_pc_alt"
                                                   class="form-control" placeholder="Alt ảnh" value="{{$banner_pc->alt ?? ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="banner_pc_title" name="banner_pc_title"
                                                   class="form-control" placeholder="Title ảnh" value="{{$banner_pc->title ?? ''}}">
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
                                                       placeholder="Ảnh Banner PC" value="{{$banner_pc->image ?? ''}}">
                                            </div>
                                            <div id="banner_pc-preview" class="text-center preview-image">
                                                @if(!empty($banner_pc->image))
                                                    <img src="{{$banner_pc->image}}" alt="{{$banner_pc->alt ?? ''}}">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @php
                                        $banner_mb = $meta->banner_mobile;
                                    @endphp
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="banner_mb"><b>Ảnh Banner Mobile</b></label>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="banner_mb_alt" name="banner_mb_alt"
                                                   class="form-control" placeholder="Alt ảnh" value="{{$banner_mb->alt ?? ''}}">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="banner_mb_title" name="banner_mb_title"
                                                   class="form-control" placeholder="Title ảnh" value="{{$banner_mb->title ?? ''}}">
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
                                                       placeholder="Ảnh Banner Mobile" value="{{$banner_mb->image ?? ''}}">
                                            </div>
                                            <div id="banner_mb-preview" class="text-center preview-image">
                                                @if(!empty($banner_mb->image))
                                                    <img src="{{$banner_mb->image}}" alt="{{$banner_mb->alt ?? ''}}">
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for=""><b>Ảnh đại diện</b></label>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="category_thumbnail_alt" name="category_thumbnail_alt"
                                                   class="form-control" placeholder="Alt ảnh" value="{{$category->category_thumbnail_alt}}">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="category_thumbnail_title" name="category_thumbnail_title"
                                                   class="form-control" placeholder="Title ảnh" value="{{$category->category_thumbnail_title}}">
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
                                                       placeholder="Ảnh đại diện danh mục" value="{{$category->category_thumbnail}}">
                                            </div>
                                            <div id="category_thumbnail-preview" class="text-center preview-image">
                                                @if(!empty($category->category_thumbnail))
                                                    <img src="{{$category->category_thumbnail}}" alt="{{$category->category_thumbnail_alt ?? ''}}">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Portlet-->
                    </div>
                </div>
                @if(isset($modules) && count($modules) > 0)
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
                                            <input type="checkbox" id="is_top_position"  @if($category->is_top_position == 1) checked @endif value="1" name="is_top_position"> Hiển thị trước dữ liệu danh mục
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                    @php
                                        $array = [];
                                        if (!empty($category->category_modules)){
                                            $array = explode(',',$category->category_modules);
                                        }
                                    @endphp
                                    <div class="form-group">
                                        <label for="page_module">Module sử dụng</label>
                                        <select class="form-control kt-select2" id="page_module" name="category_modules"
                                                multiple="multiple">
                                            @foreach($modules as $module)
                                                @php
                                                    $check = (in_array($module->module_id,$array)) ? 'selected' : '';
                                                @endphp
                                                <option
                                                    value="{{$module->module_id}}" {{$check}}>{{$module->module_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="list-item dd">
                                        <ol class="dd-list">
                                            @foreach($array as $item)
                                                @if(!empty(\App\Models\Cms_module::getNameModuleById($item)))
                                                    <li class="dd-item dd3-item" data-id="{{$item}}">
                                                        <div class="dd-handle dd3-handle">Drag</div>
                                                        <div
                                                            class="dd3-content">{{\App\Models\Cms_module::getNameModuleById($item)}}</div>
                                                        <div class="close-dd position-absolute" data-id="{{$item}}"><i class="fas fa-times"></i></div>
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

            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>
@endsection
