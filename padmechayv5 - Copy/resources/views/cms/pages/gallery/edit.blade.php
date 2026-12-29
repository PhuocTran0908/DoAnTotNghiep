@extends('cms.layout')
@section('content')
    @push('myscript')
        <link href="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker.css')}}" rel="stylesheet" type="text/css"/>
        <script src="{{asset('assets/cms/vendors/general/bootstrap-datepicker/dist/js/bootstrap-datepicker.js')}}" type="text/javascript"></script>
        
        <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
        <script src="{{ asset('assets/cms/js/gallery.js') }}"></script>
        <script src="{{asset('assets/cms/vendors/general/nestable/js/nestable.jquery.js')}}"></script>
        <script src="{{ asset('assets/cms/js/page.js') }}"></script>
    @endpush
    @php
        $id = $gallery->gallery_id;
        $title = $gallery->gallery_title;
        $slug = $gallery->gallery_slug;
        $type = $gallery->gallery_type;
        $sapo = $gallery->gallery_sapo;
        $description = $gallery->gallery_description; 
        $thumbnail = $gallery->gallery_thumbnail;
        $thumbnail_alt = $gallery->gallery_thumbnail_alt;
        $thumbnail_title = $gallery->gallery_thumbnail_title;
        $content = json_decode($gallery->gallery_content,false);
        $meta_title = $gallery->meta_title;
        $meta_key = $gallery->meta_key;
        $meta_description = $gallery->meta_description;
        
        $uri = (isset($_GET['type'])) ? '?type='.$_GET['type'] : '';
        
        //Schema Video
        
        $name = 'Name';
        $url = 'Url';
        $txt_description = 'Description';
        
        $image_url = 'Image URL';
        $image_width = 'Image Width';
        $image_height = 'Image Height';
        
        $author = 'Author Type';
        $author_name = 'Author Name';
        $publisher = 'Publisher Name';
        $pushlish_logo_url = 'Publisher Logo URL';
        $pushlish_logo_width = 'Publisher Logo Width';
        $pushlish_logo_height = 'Publisher Logo Height';
        
        $date_pushlish = 'Date Published';
        
        //Video
        
        $video = 'Videos List';
        $thumbnail_video = 'Thumbnail Url';
        $minutes = 'Minutes';
        $second = 'Seconds';
        $content_url = 'Content URL';
        $embed_url = 'Embed URL';
            
        $val_ipname = null;
        $arr_thumbnail = null;
        $val_minutes = $val_second = $val_content_url = $val_embed_url = $val_description = null;
        $val_publisher_name = $val_date_published = null;
        $val_publisher_logo_url = $val_publisher_logo_width = $val_publisher_logo_height = null;
        
        //dd($schema_video);
    @endphp
    @push('mystyle')
        <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
        <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/nestable.css')}}">
        <link rel="stylesheet" href="{{asset('assets/cms/vendors/general/nestable/css/fonts-style.css')}}">
        <script>
            const urlEditGallery = "{{route('post.gallery.edit',$id)}}";
            const urlListGallery = "{{route('gallery.list') . $uri}}";
            const isEditPage = true;
            const galleryType = "{{$type}}";
            var counterItem = {{count($content)}};
            const isDisableButton = false;
        </script>
    @endpush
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
                                        <input type="text" id="gallery_name" name="gallery_name" value="{{$title}}"
                                               class="form-control"
                                               placeholder="Tên bộ sưu tập">
                                    </div>
                                    <div class="form-group">
                                        <label for="gallery_slug">Đường dẫn thân thiện <span class="text-danger">(*)</span></label>
                                        <input type="text" id="gallery_slug" name="gallery_slug" class="form-control"
                                               placeholder="Đường dẫn thân thiện" value="{{$slug}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="category_id">Danh mục bộ sưu tập</label>
                                        <select class="form-control kt-select2" id="category_id"
                                                name="category_id"
                                                multiple="multiple">
                                            @foreach($categories as $category)
                                                @php
                                                    $check = array_search($category->category_id,array_column($selectedCategory, 'category_id'));
                                                @endphp
                                                <option
                                                    value="{{$category->category_id}}"
                                                    @if($check !== false) selected @endif>{{$category->category_title}} @if(!empty($category->type_name))
                                                        - Loại: {{$category->type_name}} @endif</option>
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
                                               placeholder="Tiêu đề trang web" value="{{$meta_title}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_description">Thẻ Meta Description</label>
                                        <input type="text" id="meta_description" name="meta_description"
                                               class="form-control"
                                               placeholder="Mô tả trang web" value="{{$meta_description}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="meta_key">Thẻ Meta Key</label>
                                        <input type="text" id="meta_key" name="meta_key" class="form-control"
                                               placeholder="Từ khoá trang web" value="{{$meta_key}}">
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
                                                               placeholder="Ảnh đại diện bộ sưu tập"
                                                               value="{{$thumbnail}}">
                                                    </div>
                                                    <small class="error" style="color: red"></small>
                                                </div>
                                                <div class="form-group">
                                                    <label>Alt</label>
                                                    <input type="text" id="gallery_thumbnail_alt"
                                                           name="gallery_thumbnail_alt"
                                                           class="form-control form-control-sm" placeholder="Alt ảnh"
                                                           value="{{$thumbnail_alt}}">
                                                </div>
                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" id="gallery_thumbnail_title"
                                                           name="gallery_thumbnail_title"
                                                           class="form-control form-control-sm" placeholder="Title ảnh"
                                                           value="{{$thumbnail_title}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="banner_pc-preview" class="text-center preview-image">
                                                    @if(!empty($thumbnail))
                                                        <img src="{{$thumbnail}}" alt="">
                                                    @endif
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
                                        <div class="row list-image ">
                                            @foreach($content as  $key => $item)
                                                @php
                                                    $image = $item->image ?? '';
                                                    $alt = $item->alt ?? '';
                                                    $title = $item->title ?? '';
                                                @endphp
                                                @if(!empty($image))
                                                    <div class="col-md-4 mt-1 item-image-block" datd-id="{{$key+1}}">
                                                    <div class="border p-2">
                                                        <div class="close remove-item-list-image" data-id="{{$key+1}}">
                                                            <i class="fas fa-times"></i>
                                                        </div>
                                                        <div class="form-group box-image">
                                                            <div id="image-{{$key+1}}-preview"
                                                                 class="text-center preview-image">
                                                                @if(!empty($image))
                                                                    <img src="{{$image}}" alt="{{$alt}}">
                                                                @endif
                                                            </div>
                                                            <div class="input-group">
                                                                <span class="input-group-btn">
                                                                    <a data-input="image-{{$key+1}}" data-preview="image-{{$key+1}}-preview" class="btn lfm-upload-image btn-primary">
                                                                        <i class="flaticon-upload"></i>
                                                                    </a>
                                                                </span>
                                                                <input id="image-{{$key+1}}" class="form-control" type="text" name="image" placeholder="Ảnh sản phẩm" value="{{$image}}">
                                                            </div>
                                                            <small class="error" style="color: red"></small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Alt</label>
                                                            <input type="text" id="image-alt-{{$key+1}}"
                                                                   name="image_alt"
                                                                   class="form-control"
                                                                   placeholder="Alt ảnh">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Title</label>
                                                            <input type="text" id="image-title-{{$key+1}}"
                                                                   name="image_title" class="form-control"
                                                                   placeholder="Title ảnh">
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            @endforeach
                                            <div class="col-md-4 mt-1" style="display: grid">
                                                <button type="button"
                                                        class="btn btn-secondary add-block-image btn-square btn-font-lg">
                                                    Thêm ảnh
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <div class="row list-image">
                                            @foreach($content as $key => $item)
                                                <div class="col-md-4 mt-1 item-image-block" datd-id="{{$key+1}}">
                                                    <div class="border p-2">
                                                        <div class="close remove-item-list-image" data-id="{{$key+1}}">
                                                            <i class="fas fa-times"></i>
                                                        </div>
                                                        <div class="form-group">
                                                            <div id="image-{{$key+1}}-preview" class="text-center preview-image">
                                                                @if(!empty($item->image))
                                                                    <img src="{{$item->image}}" alt="">
                                                                @endif
                                                            </div>
                                                            <div class="input-group box-image">
                                                               <span class="input-group-btn">
                                                                  <a data-input="image-{{$key+1}}"
                                                                     data-preview="image-{{$key+1}}-preview"
                                                                     class="btn lfm-upload-image btn-primary">
                                                                        <i class="flaticon-upload"></i>
                                                                  </a>
                                                               </span>
                                                                <input id="image-{{$key+1}}" class="form-control" type="text" name="image" placeholder="Ảnh đại diện" value="{{$item->image ?? ""}}">
                                                            </div>
                                                            <small class="error" style="color: red"></small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Tiêu đề</label>
                                                            <input id="video_title-{{$key+1}}"
                                                                   name="video_title" class="form-control"
                                                                   placeholder="Tiêu đề Video"
                                                                   value="{{$item->title ?? ''}}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>ID Video Youtube</label>
                                                            <textarea id="video_embeded-{{$key+1}}" rows="4"
                                                                      name="video_embeded" class="form-control"
                                                                      placeholder="ID Video Youtube">{{$item->video ?? ''}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-md-4 mt-1" style="display: grid">
                                                <button type="button"
                                                        class="btn btn-secondary add-block-image btn-square btn-font-lg">
                                                    Thêm video
                                                </button>
                                            </div>
                                        </div>

                                    @endif
                                    <div class="form-group">
                                        <label for="gallery_sapo">Mô tả bộ sưu tập</label>
                                        <textarea class="form-control" id="gallery_sapo" name="gallery_sapo"
                                                  rows="3">{{$sapo}}</textarea>
                                        <script>
                                            CKEDITOR.replace('gallery_sapo', options);
                                        </script>

                                    </div>
                                    <div class="form-group">
                                        <label for="gallery_sapo">Nội dung bộ sưu tập</label>
                                        <textarea class="form-control" id="gallery_description"
                                                  name="gallery_description"
                                                  rows="3">{{$description}}</textarea>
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
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">Bài viết liên quan</label>
                                            <select class="form-control kt-select2" id="related_post"
                                                    name="related_post"
                                                    multiple="multiple">
                                                @foreach($posts as $post)
                                                    @php
                                                        $check = "";
                                                        if (!empty($gallery->gallery_related_post)){
                                                            $check = (in_array($post->post_id,explode(',',$gallery->gallery_related_post))) ? 'selected' : "";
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
                                                        $check = "";
                                                            if (!empty($gallery->gallery_related_product)){
                                                                 $check = (in_array($product->product_id,explode(',',$gallery->gallery_related_product))) ? 'selected' : "";
                                                            }
                                                    @endphp
                                                    <option
                                                        value="{{$product->product_id}}" {{$check}}>{{$product->product_name}} @if($product->product_status == 'draft')
                                                            - bản nháp @endif</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    @if(count($image_gallery))
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category_id">Bộ sưu tập Ảnh liên quan</label>
                                                <select class="form-control kt-select2" id="related_image_gallery"
                                                        name="related_image_gallery"
                                                        multiple="multiple">
                                                    @foreach($image_gallery as $item)
                                                        @php
                                                            $check = "";
                                                            if (!empty($gallery->gallery_related_image)){
                                                                $check = (in_array($item->gallery_id,explode(',',$gallery->gallery_related_image))) ? 'selected' : "";
                                                            }
                                                        @endphp
                                                        <option
                                                            value="{{$item->gallery_id}}" {{$check}}>{{$item->gallery_title}}</option>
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
                                                    @foreach($video_gallery as $item)
                                                        @php
                                                            $check = "";
                                                            if (!empty($gallery->gallery_related_video)){
                                                                $check = (in_array($item->gallery_id,explode(',',$gallery->gallery_related_video))) ? 'selected' : "";
                                                            }
                                                        @endphp
                                                        <option
                                                            value="{{$item->gallery_id}}" {{$check}}>{{$item->gallery_title}}</option>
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
                                            <input type="number" id="gallery_view" min="1" name="views" value="{{$gallery->gallery_view ?? 1}}" class="form-control" placeholder="Lượt xem">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="views">Đánh giá</label>
                                            <input type="number" max="5" min="0" id="gallery_rate" name="rate" class="form-control" placeholder="Sao đánh giá" value="{{$gallery->gallery_rate ?? 5}}">
                                            <span class="text-muted">Nhập số sao nhỏ hơn 5</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                                                    <input type="checkbox" id="is_top_position"  @if($gallery->is_top_position == 1) checked @endif value="1" name="is_top_position"> Hiển thị trước dữ liệu danh mục
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                        @php
                                            $array = [];
                                            if (!empty($gallery->gallery_modules)){
                                                $array = explode(',',$gallery->gallery_modules);
                                            }
                                        @endphp
                                        <div class="form-group">
                                            <label for="page_module">Module sử dụng</label>
                                            <select class="form-control kt-select2" id="page_module" name="gallery_modules"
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
                    <div class="col-lg-12 box-video">
                        @if($type == 'video')
                            
                            @if(!empty($schema_video) && count($schema_video) > 0)
                            
                                @foreach($schema_video as $keyS => $itemS)
                                
                                    @php
                                        $data_schema = $itemS->data;
                                        $val_metadata = $itemS->metadata;
                                        $metadata = json_decode($val_metadata, false);
                                        
                                        $STT = $keyS + 1;
                                        $val_title = $metadata->name ?? '';
                                        $val_description = $metadata->description ?? '';
                                        $val_date_published = $metadata->date_published ?? '';
                                        $val_minutes = $metadata->minutes ?? '';
                                        $val_second = $metadata->second ?? '';
                                        $val_thumbnail = $metadata->thumbnail ?? '';
                                        
                                        $arr_thumbnail = null;
                                        if(!empty($val_thumbnail))
                                        {
                                            $arr_thumbnail = json_decode($metadata->thumbnail, false) ?? null;
                                        }
                                        
                                        $val_content_url = $metadata->content_url ?? url('/') . '/' . $slug;
                                        $val_embed_url = $metadata->embed_url ?? 'http://www.youtube.com/embed/' . $itemS->video;
                                        $val_publisher_name = $metadata->publisher_name ?? auth()->user()->name;
                                        $val_publisher_logo_url = $metadata->publisher_logo_url ?? auth()->user()->avatar;
                                        $val_publisher_logo_width = $metadata->publisher_logo_width ?? '';
                                        $val_publisher_logo_height = $metadata->publisher_logo_height ?? '';
                                        
                                        //dd($arr_thumbnail);
                                        
                                    @endphp
                                    
                                    <div class="kt-portlet kt-portlet--collapse box-alia box-alia-{{$STT}}" data-key="{{$STT}}" data-ktportlet="true">
                                        <div class="kt-portlet__head">
                                            <div class="kt-portlet__head-label">
                                                <h3 class="kt-portlet__head-title">
                                                    Schema Video "{{$val_title}}"
                                                </h3>
                                            </div>
                                            <div class="kt-portlet__head-toolbar">
                                                <div class="kt-portlet__head-group">
                                                    <a href="#" data-ktportlet-tool="toggle"
                                                       class="btn btn-sm btn-icon btn-clean btn-icon-md"
                                                       aria-describedby="tooltip_mfedwpahsw"><i class="la la-angle-down"></i></a>
                                                </div>
                                                <div class="close remove-box ml-3" data-id="" style="float: left; margin-right: 10px">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="kt-portlet__body" style="display: none;">
                                            <div class="kt-portlet__content">
                                                <div class="row box-schema" id="box_schema">
                                                    <div class="col-lg-12">
                                                        <div class="row">
                                                            <input type="hidden" id="data" name="data" class="form-control" maxlength="255" placeholder="" value="{{$data_schema}}">
                                                            <input type="hidden" id="metadata" name="metadata" class="form-control" maxlength="255" placeholder="" value="{{$val_metadata}}">
                                                            
                                                            <div class="col-lg-12" style="display: none">
                                                                <h5>#{{$STT}}</h5>
                                                                <div class="close remove-box" data-id="" style="float: left; margin-right: 10px">
                                                                    <i class="fas fa-times"></i>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-7">
                                                                <div class="form-group">
                                                                    <label for="category_title">{{$name}}</label>
                                                                    <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="" value="{{$val_title}}">
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$txt_description}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$date_pushlish}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="date_published" name="date_published" class="form-control datepicker" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_published}}">
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <label>{{$minutes}}</label>
                                                                            <div class="form-group m-0 mt-2">
                                                                                <input class="form-control" type="text" name="minutes" id="minutes" class="" placeholder="" value="{{$val_minutes}}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>{{$second}}</label>
                                                                            <div class="form-group m-0 mt-2">
                                                                                <input class="form-control" type="text" name="second" id="second" class="" placeholder="" value="{{$val_second}}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <hr/>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <h4>{{$thumbnail_video}}</h4>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row box-add-thumbnail" style="">
                                                                        <div class="col-md-12">
                                                                            <input class="form-control" type="hidden" name="thumbnail" id="thumbnail" class="" placeholder="" value="{{$val_thumbnail}}">
                                                                            <div class="form-group">
                                                                                <div class="btn-schema mb-0 js-add-thumbnail" data-hintname="smg-copy">+ Add Thumbnail Url</div>
                                                                            </div>
                                                                        </div>
                                                                        @if(!empty($arr_thumbnail))
                                                                            @foreach($arr_thumbnail as $key => $item)
                                                                            <div class="col-md-12 js-root item-thumbnail mt-3">
                                                                                <div class="row">
                                                                                    <div class="col-md-11">
                                                                                        <div class="form-group m-0 mt-2">
                                                                                            <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$item}}">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                                                                                        <i class="fas fa-times"></i>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @endforeach
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group ">
                                                                    <hr/>
                                                                    <label>{{$content_url}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="content_url" name="content_url" class="form-control" maxlength="255" placeholder="" value="{{$val_content_url}}">
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <label for="category_title">{{$embed_url}}</label>
                                                                    <input type="text" id="embed_url" name="embed_url" class="form-control" maxlength="255" placeholder="" value="{{$val_embed_url}}">
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$publisher}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_name" name="publisher_name" class="form-control" maxlength="255" placeholder="" value="{{$val_publisher_name}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$pushlish_logo_url}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_logo_url" name="publisher_logo_url" class="form-control" maxlength="255" placeholder="{{$pushlish_logo_url}}" value="{{$val_publisher_logo_url}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$pushlish_logo_width}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_logo_width" name="publisher_logo_width" class="form-control" maxlength="255" placeholder="<=600px" value="{{$val_publisher_logo_width}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$pushlish_logo_height}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_logo_height" name="publisher_logo_height" class="form-control" maxlength="255" placeholder="<=60px" value="{{$val_publisher_logo_height}}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-5">
                                                                <div class="row" style="display: none;">
                                                                    <div class="col-lg-12">
                                                                        <div class="copy_script btn-schema" data-hintname="smg-copy" >Copy</div>
                                                                    </div>
                                                                </div>
                                                                <textarea id="schema" class="schema" style="display: none;">{{$data_schema}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                @endforeach
                                
                            @else
                            
                                @foreach($content as $keyS => $itemS)
                                
                                    @php
                                        $STT = $keyS + 1;
                                        $val_title = $itemS->title ?? '';
                                        $val_content_url = url('/') . '/' . $slug ?? '';
                                        $val_embed_url = 'http://www.youtube.com/embed/' . $itemS->video ?? '';
                                        $val_publisher_name = auth()->user()->name;
                                        $val_publisher_logo_url = auth()->user()->avatar;
                                        //die($itemS);
                                        $arr_thumbnail = [];
                                        $data_schema = '';
                                    @endphp
                                    
                                    <div class="kt-portlet kt-portlet--collapse box-alia box-alia-{{$STT}}" data-key="{{$STT}}" data-ktportlet="true">
                                        <div class="kt-portlet__head">
                                            <div class="kt-portlet__head-label">
                                                <h3 class="kt-portlet__head-title">
                                                    Tạo Schema Video "{{$val_title}}"
                                                </h3>
                                            </div>
                                            <div class="kt-portlet__head-toolbar">
                                                <div class="kt-portlet__head-group">
                                                    <a href="#" data-ktportlet-tool="toggle"
                                                       class="btn btn-sm btn-icon btn-clean btn-icon-md"
                                                       aria-describedby="tooltip_mfedwpahsw"><i class="la la-angle-down"></i></a>
                                                </div>
                                                <div class="close remove-box ml-3" data-id="" style="float: left; margin-right: 10px">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="kt-portlet__body" style="display: none;">
                                            <div class="kt-portlet__content">
                                                <div class="row box-schema" id="box_schema">
                                                    <div class="col-lg-12">
                                                        <div class="row">
                                                            <input type="hidden" id="data" name="data" class="form-control" maxlength="255" placeholder="" value="{{$val_ipname}}">
                                                            <input type="hidden" id="metadata" name="metadata" class="form-control" maxlength="255" placeholder="" value="{{$val_ipname}}">
                                                            
                                                            <div class="col-lg-12" style="display: none">
                                                                <h5>#{{$STT}}</h5>
                                                                <div class="close remove-box" data-id="" style="float: left; margin-right: 10px">
                                                                    <i class="fas fa-times"></i>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-7">
                                                                <div class="form-group">
                                                                    <label for="category_title">{{$name}}</label>
                                                                    <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="" value="{{$val_title}}">
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$txt_description}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$date_pushlish}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="date_published" name="date_published" class="form-control datepicker" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_published}}">
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <label>{{$minutes}}</label>
                                                                            <div class="form-group m-0 mt-2">
                                                                                <input class="form-control" type="text" name="minutes" id="minutes" class="" placeholder="" value="{{$val_minutes}}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label>{{$second}}</label>
                                                                            <div class="form-group m-0 mt-2">
                                                                                <input class="form-control" type="text" name="second" id="second" class="" placeholder="" value="{{$val_second}}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <hr/>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <h4>{{$thumbnail_video}}</h4>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row box-add-thumbnail" style="">
                                                                        <div class="col-md-12">
                                                                            <input class="form-control" type="hidden" name="thumbnail" id="thumbnail" class="" placeholder="" value="">
                                                                            <div class="form-group">
                                                                                <div class="btn-schema mb-0 js-add-thumbnail" data-hintname="smg-copy">+ Add Thumbnail Url</div>
                                                                            </div>
                                                                        </div>
                                                                        @if(!empty($arr_thumbnail))
                                                                            @foreach($arr_thumbnail as $key => $item)
                                                                            <div class="col-md-12 js-root item-thumbnail mt-3">
                                                                                <div class="row">
                                                                                    <div class="col-md-11">
                                                                                        <div class="form-group m-0 mt-2">
                                                                                            <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$item}}">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                                                                                        <i class="fas fa-times"></i>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @endforeach
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group ">
                                                                    <hr/>
                                                                    <label>{{$content_url}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="content_url" name="content_url" class="form-control" maxlength="255" placeholder="" value="{{$val_content_url}}">
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <label for="category_title">{{$embed_url}}</label>
                                                                    <input type="text" id="embed_url" name="embed_url" class="form-control" maxlength="255" placeholder="" value="{{$val_embed_url}}">
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$publisher}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_name" name="publisher_name" class="form-control" maxlength="255" placeholder="" value="{{$val_publisher_name}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$pushlish_logo_url}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_logo_url" name="publisher_logo_url" class="form-control" maxlength="255" placeholder="{{$pushlish_logo_url}}" value="{{$val_publisher_logo_url}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$pushlish_logo_width}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_logo_width" name="publisher_logo_width" class="form-control" maxlength="255" placeholder="<=600px" value="{{$val_publisher_logo_width}}">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <label>{{$pushlish_logo_height}}</label>
                                                                    <div class="input-group">
                                                                        <input type="text" id="publisher_logo_height" name="publisher_logo_height" class="form-control" maxlength="255" placeholder="<=60px" value="{{$val_publisher_logo_height}}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-5">
                                                                <div class="row" style="display: none;">
                                                                    <div class="col-lg-12">
                                                                        <div class="copy_script btn-schema" data-hintname="smg-copy" >Copy</div>
                                                                    </div>
                                                                </div>
                                                                <textarea id="schema" class="schema" style="display: none;">{{$data_schema}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                @endforeach
                            @endif
                        @endif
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
