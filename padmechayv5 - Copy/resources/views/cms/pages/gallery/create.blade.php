@extends('cms.layout')
@section('content');
@push('myscript')
    <link href="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.js')}}" type="text/javascript"></script>
        
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/gallery.js') }}"></script>
    <script src="{{asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js')}}"></script>
    <script src="{{ asset('assets/cms/js/page.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/nestable.css')}}">
    <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/fonts-style.css')}}">
    <script>
        const urlCreateGallery = "{{route('post.gallery.create')}}";
        const urlListGallery = "{{route('gallery.list','type='.$type)}}";
        const isEditPage = false;
        const galleryType = "{{$type}}";
        var counterItem = 1;
        const isDisableButton = false;
    </script>
@endpush

@php
 $uri = (isset($_GET['type'])) ? '?type='.$_GET['type'] : '';
@endphp

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Bộ sưu tập {{$typeText}}
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('gallery.list') . $uri}}" class="btn btn-clean kt-margin-r-10">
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
        <form class="kt-form" id="form-gallery" method="post" action="{{route('post.gallery.create') . $uri}}">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Cấu hình bộ sưu tập
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section__body">
                                <div class="form-group">
                                    <label for="gallery_name">Tiêu đề <span class="text-danger">(*)</span></label>
                                    <input type="text" id="gallery_name" name="gallery_name" class="form-control"
                                           placeholder="Tên bộ sưu tập">
                                </div>
                                <div class="form-group">
                                    <label for="gallery_slug">Đường dẫn thân thiện <span class="text-danger">(*)</span></label>
                                    <input type="text" id="gallery_slug" name="gallery_slug" class="form-control"
                                           placeholder="Đường dẫn thân thiện">
                                </div>
                                <div class="form-group">
                                    <label for="category_id">Danh mục bộ sưu tập</label>
                                    <select class="form-control kt-select2" id="category_id" name="category_id"
                                            multiple="multiple">
                                        @foreach($categories as $category)
                                            <option
                                                value="{{$category->category_id}}">{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                                        @endforeach
                                    </select>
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
                                    Nội dung bộ sưu tập
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="kt-section">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group box-image">
                                                <label for="banner_pc">Ảnh đại điện bộ sưu tập <span class="text-danger">(*)</span></label>
                                                <div class="input-group">
                                                   <span class="input-group-btn">
                                                      <a data-input="gallery_thumbnail" data-preview="banner_pc-preview"
                                                         class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                      </a>
                                                   </span>
                                                    <input id="gallery_thumbnail" class="form-control" type="text"
                                                           name="gallery_thumbnail"
                                                           placeholder="Ảnh đại diện bộ sưu tập" value="">
                                                </div>
                                                <small class="error" style="color: red"></small>
                                            </div>
                                            <div class="form-group">
                                                <label>Alt</label>
                                                <input type="text" id="gallery_thumbnail_alt"
                                                       name="gallery_thumbnail_alt"
                                                       class="form-control form-control-sm" placeholder="Alt ảnh"
                                                       value="">
                                            </div>
                                            <div class="form-group">
                                                <label>Title</label>
                                                <input type="text" id="gallery_thumbnail_title"
                                                       name="gallery_thumbnail_title"
                                                       class="form-control form-control-sm" placeholder="Title ảnh"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div id="banner_pc-preview" class="text-center preview-image">
                                                <img src="{{asset('assets/cms/media/no-image.png')}}" alt="no-image">
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                                <h3 class="kt-section__title">Danh sách {{$typeText}}</h3>
                                @if($type == 'image')
                                <div class="form-group">
                                    <label for="banner_pc">Tải lên <span class="text-danger">(*)</span></label>
                                    <div class="input-group">
                                                   <span class="input-group-btn">
                                                      <a data-input="gallery_content"
                                                         class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                      </a>
                                                   </span>
                                        <input id="gallery_content" class="form-control" type="text"
                                               name="gallery_content"
                                               placeholder="Chọn 1 hoặc nhiều ảnh" disabled value="">
                                    </div>
                                </div>
                                <div class="row list-image d-none">
                                </div>
                                @elseif($type == 'video')
                                    <div class="row list-image">
                                        <div class="col-md-4 mt-1 item-image-block" datd-id="1">
                                            <div class="border p-2">
                                                <div class="close remove-item-list-image" data-id="1">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                                <div class="form-group box-image">
                                                    <div id="image-1-preview" class="text-center preview-image">
                                                    </div>
                                                    <div class="input-group">
                                                       <span class="input-group-btn">
                                                          <a data-input="image-1"
                                                             data-preview="image-1-preview"
                                                             class="btn lfm-upload-image btn-primary">
                                                                <i class="flaticon-upload"></i>
                                                          </a>
                                                       </span>
                                                        <input id="image-1" class="form-control" type="text" name="image" placeholder="Ảnh đại diện" value="">
                                                    </div>
                                                    <small class="error" style="color: red"></small>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tiêu đề</label>
                                                    <input id="video_title-1"
                                                           name="video_title" class="form-control"
                                                           placeholder="Tiêu đề Video">
                                                </div>
                                                <div class="form-group">
                                                    <label>Mã nhúng Video Youtube</label>
                                                    <textarea id="video_embeded-1" rows="4"
                                                              name="video_embeded" class="form-control"
                                                              placeholder="Mã nhúng Video Youtube"></textarea>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-1" style="display: grid">
                                            <button type="button"
                                                    class="btn btn-secondary add-block-image btn-square btn-font-lg">Thêm video
                                            </button>
                                        </div>
                                    </div>
                                @endif
                                <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                                <div class="form-group">
                                    <label for="gallery_sapo">Mô tả bộ sưu tập - Sapo</label>
                                    <textarea class="form-control" id="gallery_sapo" name="gallery_sapo"
                                              rows="3"></textarea>
                                    <script>
                                        CKEDITOR.replace('gallery_sapo', options);
                                    </script>

                                </div>
                                <div class="form-group">
                                    <label for="gallery_sapo">Nội dung bộ sưu tập</label>
                                    <textarea class="form-control" id="gallery_description" name="gallery_description"
                                              rows="3"></textarea>
                                    <script>
                                        CKEDITOR.replace('gallery_description', options);
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Portlet-->
                </div>
                <div class="col-lg-12">
                    <div class="kt-portlet">
                        <div class="kt-portlet__body">
                            <div class="row">
                                @if(count($posts) > 0)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">Bài viết liên quan</label>
                                            <select class="form-control kt-select2" id="related_post"
                                                    name="related_post"
                                                    multiple="multiple">
                                                @foreach($posts as $post)
                                                    <option
                                                        value="{{$post->post_id}}">{{$post->post_title}} @if($post->post_status == 'draft')
                                                            - bản nháp @endif</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                @if(count($products) > 0)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">Sản phẩm liên quan</label>
                                            <select class="form-control kt-select2" id="related_product"
                                                    name="related_product"
                                                    multiple="multiple">
                                                @foreach($products as $product)
                                                    <option
                                                        value="{{$product->product_id}}">{{$product->product_name}} @if($product->product_status == 'draft')
                                                            - bản nháp @endif</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                @if(count($image_gallery))
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">Bộ sưu tập Ảnh liên quan</label>
                                            <select class="form-control kt-select2" id="related_image_gallery"
                                                    name="related_image_gallery"
                                                    multiple="multiple">
                                                @foreach($image_gallery as $gallery)
                                                    <option
                                                        value="{{$gallery->gallery_id}}">{{$gallery->gallery_title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                @if(count($video_gallery))
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">Bộ sưu tập Video liên quan</label>
                                            <select class="form-control kt-select2" id="related_video_gallery"
                                                    name="related_video_gallery"
                                                    multiple="multiple">
                                                @foreach($video_gallery as $gallery)
                                                    <option
                                                        value="{{$gallery->gallery_id}}">{{$gallery->gallery_title}}</option>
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
                                    Cấu hình Seeding
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="views">Lượt xem</label>
                                        <input type="number" id="gallery_view" min="1" name="views" value="1" class="form-control" placeholder="Lượt xem">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="views">Đánh giá</label>
                                        <input type="number" max="5" min="0" id="gallery_rate" name="rate" class="form-control" placeholder="Sao đánh giá" value="5">
                                        <span class="text-muted">Nhập số sao nhỏ hơn 5</span>
                                    </div>
                                </div>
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
                                            <input type="checkbox" id="is_top_position" value="1" name="is_top_position"> Hiển thị trước dữ liệu danh mục
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                @if(count($modules) > 0)
                                    <div class="form-group">
                                        <label for="page_module">Module sử dụng</label>
                                        <select class="form-control kt-select2" id="page_module" name="gallery_modules"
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
                
                <div class="col-lg-12 box-video">
                    <div class="btn-schema mb-0 js-add-box">+ Add Schema Video</div>
                </div>
            </div>

        </form>
    </div>
    <!-- end:: Content -->
</div>

<!--Temp SCHEMA-->
@include('cms.pages.gallery.template_schema')
@endsection
