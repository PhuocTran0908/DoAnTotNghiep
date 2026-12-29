@extends('cms.layout')
@section('content')
    @push('myscript')
        <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
        <script src="{{ asset('assets/cms/js/posts.js') }}"></script>
    @endpush
    @push('mystyle')
        <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
        <script>
            const urlEditPost = "{{route('post.post.edit',$post->post_id)}}";
            const urlListPost = "{{route('post.list')}}";
            const isEditPage = true;
        </script>
    @endpush

    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main" style="width: 55%;">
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
                                    <div class="form-group">
                                        <label for="post_title">Tiêu đề</label>
                                        <input type="text" id="post_title" name="post_title" class="form-control"
                                               placeholder="Tiêu đề bài viết" value="{{$title}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="post_slug">Đường dẫn thân thiện</label>
                                        <input type="text" id="post_slug" name="post_slug" class="form-control"
                                               placeholder="Đường dẫn thân thiện" value="{{$slug}}">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="category_id">Danh mục</label>
                                                <select class="form-control kt-select2" id="category_id"
                                                        name="category_id" multiple="multiple">
                                                    @foreach($categories as $category)
                                                        @php
                                                            $check = array_search($category->category_id,array_column($post_category, 'category_id'));
                                                        @endphp
                                                        <option value="{{$category->category_id}}"
                                                                @if($check !== false) selected @endif>{{$category->category_title}} @if(!empty($category->type_name)) - Loại: {{$category->type_name}} @endif</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="kt-section">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="banner_pc">Ảnh đại điện bài viết</label>
                                                    <div class="input-group">
                                                   <span class="input-group-btn">
                                                      <a data-input="post_thumbnail" data-preview="banner_pc-preview"
                                                         class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                      </a>
                                                   </span>
                                                        <input id="post_thumbnail" class="form-control" type="text"
                                                               name="post_thumbnail"
                                                               placeholder="Ảnh đại diện bài viết" value="{{$image}}">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label>Alt</label>
                                                    <input type="text" id="post_thumbnail_alt" name="post_thumbnail_alt"
                                                           class="form-control form-control-sm" placeholder="Alt ảnh"
                                                           value="{{$alt_image}}">
                                                </div>
                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" id="post_thumbnail_title"
                                                           name="post_thumbnail_title"
                                                           class="form-control form-control-sm" placeholder="Title ảnh"
                                                           value="{{$title_image}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="banner_pc-preview" class="text-center preview-image">
                                                    @if(!empty($image))
                                                        <img src="{{$image}}" alt="{{$alt_image}}">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="post_sapo">Mô tả - Sapo</label>
                                        <textarea class="form-control" id="post_sapo" name="post_sapo"
                                                  rows="3">{{$sapo}}</textarea>
                                        <script>
                                            CKEDITOR.replace('post_sapo', options);
                                        </script>

                                    </div>
                                    <div class="form-group content">
                                        <label for="post_content">Nội dung bài viết</label>
                                        <textarea name="post_content" id="post_content">{{$content}}</textarea>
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
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="views">Lượt xem</label>
                                            <input type="number" min="1" id="views" name="views" class="form-control"
                                                   placeholder="Lượt xem" value="{{($view > 0) ? $view : 1}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="views">Đánh giá</label>
                                            <input type="number" max="5" min="0" id="rate" name="rate"
                                                   class="form-control"
                                                   placeholder="Sao đánh giá" value="{{$rate}}">
                                            <span class="text-muted">Nhập số sao nhỏ hơn 5</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">

                        @if(count($tags)>0)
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
                                        @foreach($tags as $tag)
                                            @php
                                                $check = array_search($tag->tag_id,array_column($post_tag, 'tag_id'));
                                            @endphp
                                            <option value="{{$tag->tag_id}}"
                                                    @if($check !== false) selected @endif>{{$tag->tag_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-12">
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
                                                   placeholder="Tiêu đề trang web" value="{{$meta->meta_title ?? ""}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_description">Thẻ Meta Description</label>
                                            <input type="text" id="meta_description" name="meta_description"
                                                   class="form-control"
                                                   placeholder="Mô tả trang web"
                                                   value="{{$meta->meta_description ?? ""}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_key">Thẻ Meta Key</label>
                                            <input type="text" id="meta_key" name="meta_key" class="form-control"
                                                   placeholder="Từ khoá trang web" value="{{$meta->meta_key ?? ""}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                                                            if (!empty($meta->related_posts)){
                                                                $check = (in_array($post->post_id,$meta->related_posts)) ? 'selected' : "";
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
                                                            if (!empty($meta->related_products)){
                                                                 $check = (in_array($product->product_id,$meta->related_products)) ? 'selected' : "";
                                                            }
                                                        @endphp
                                                        <option
                                                            value="{{$product->product_id}}" {{$check}}>{{$product->product_name}} @if($product->product_status == 'draft')
                                                                - bản nháp @endif</option>
                                                    @endforeach
                                                </select>
                                            </div>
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
@endsection
