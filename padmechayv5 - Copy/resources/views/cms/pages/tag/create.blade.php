@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/tag.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <script>
        const urlCreateTag = "{{route('post.tag.create')}}";
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Thẻ Tag Mới
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-tag" method="POST" action="{{route('post.tag.create')}}">
            @csrf
            <div class="row">
                <div class="col-lg-9">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Thẻ
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group">
                                    <label for="tag_title">Tiêu đề</label>
                                    <input type="text" id="tag_title" name="tag_title" class="form-control"
                                           placeholder="Tiêu đề bài viết">
                                </div>
                                <div class="form-group">
                                    <label for="tag_content">Nội dung</label>
                                    <textarea class="form-control" id="tag_content" name="tag_content"
                                              rows="3"></textarea>
                                    <script>
                                        CKEDITOR.replace('tag_content', options);
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Portlet-->
                </div>
                <div class="col-lg-3">
                    <div class="kt-portlet" style="top: 2rem;position: sticky;">
                        <div class="kt-portlet__body">
                            <div class="d-flex justify-content-between">
                                <button type="button"
                                        class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "                                 >Đăng
                                </button>
                            </div>
                            <div class="kt-section kt-section--first">
                                {{-- Preview --}}
                                <div id="holder" class="text-center preview-image">
                                </div>
                                {{-- End preview --}}
                                <div class="form-group">
                                    <label for="banner_pc">Banner PC</label>
                                    <div class="input-group">
                                   <span class="input-group-btn">
                                      <a id="lfm" data-input="banner_pc" data-preview="holder" class="btn lfm-upload-image btn-primary">
                                            <i class="flaticon-upload"></i>
                                      </a>
                                   </span>
                                        <input id="banner_pc" class="form-control" type="text"
                                               name="banner_pc" placeholder="Banner PC">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="banner_mobile">Banner Moble</label>
                                    <div class="input-group">
                                       <span class="input-group-btn">
                                          <a id="lfm" data-input="banner_mobile" data-preview="holder"
                                             class="btn lfm-upload-image btn-primary">
                                                <i class="flaticon-upload"></i>
                                          </a>
                                       </span>
                                        <input id="banner_mobile" class="form-control" type="text"
                                               name="banner_mobile" placeholder="Banner Mobile">
                                    </div>
                                </div>
                            </div>
                            <h5 class="kt-section__title">Tối ưu SEO</h5>
                            <div class="kt-section__body">
                                <div class="form-group">
                                    <label for="meta_title">Tiêu đề</label>
                                    <input type="text" id="meta_title" name="meta_title" class="form-control"
                                           placeholder="Tiêu đề trang web">
                                </div>
                                <div class="form-group">
                                    <label for="tag_slug">Slug</label>
                                    <input type="text" id="tag_slug" name="tag_slug" class="form-control"
                                           placeholder="Slug">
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
                                    <span class="form-text text-muted">Các từ khoá ngăn cách nhau bằng dấu " , "</span>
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
