@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/seedingfb.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <script>
        const urlCreatePost = "{{route('post.post.create')}}";
        const urlListPost = "{{route('post.list')}}";
        const isEditPage = false;
        var counterItem = 1;
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Seedings Facebook comment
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
        <form class="kt-form" id="form-post" method="POST" action="{{route('post.fbcomments.create')}}">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Chi tiết facebook comment
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group">
                                    <label for="post_title">Tiêu đề</label>
                                    <input type="text" id="post_title" name="post_title" class="form-control"
                                           placeholder="Tiêu đề">
                                </div>
                                <div class="form-group">
                                    <label>Nội Dung Bình Luận</label>
                                    <input type="text" id="post_content" name="post_content" placeholder="Nhập nội dung" class="form-control" value="{{ old('content') }}">
                                </div>
                                <div class="form-group">
                                    <label>số người bình luận</label>
                                    <input type="number" id="post_member" name="member" placeholder="888" class="form-control" value="{{ old('member') }}">
                                </div>

                                <div class="kt-section">
                                    <div class="row">


                                        <div class="col-md-4 mt-1" style="display: grid">
                                        <button type="button"
                                                class="btn btn-secondary add-block-fbcmt btn-square btn-font-lg">Thêm fb-comments
                                        </button>
                                    </div>
                                    </div>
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
                                        <input type="number" id="views" min="1" name="views" value="1" class="form-control"
                                               placeholder="Lượt xem">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="views">Lượt Like</label>
                                        <input type="number" id="views" min="1" name="likes" value="1" class="form-control"
                                               placeholder="Lượt xem">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="views">Lượt comment</label>
                                        <input type="number" id="views" min="1" name="comments" value="1" class="form-control"
                                               placeholder="Lượt xem">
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
