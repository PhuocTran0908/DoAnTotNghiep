@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/seedingfb.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <script>
        const urlCreateSeeding = "{{route('post.seeding-facebook.create')}}";
        const urlListSeeding = "{{route('seeding-facebook.list')}}";
        const isEditPage = false;
        var counterItem = 0;
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Seeding Bình luận Facebook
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
                                    Thêm mới Seeding
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group">
                                    <label for="post_title">Tên khối Seeding</label>
                                    <input type="text" id="seeding_title" name="seeding_title" class="form-control"
                                           placeholder="Tên khối Seeding">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tổng số lượt Like</label>
                                            <input type="number" id="seeding_count_like" name="seeding_count_like"
                                                   placeholder="Tổng số lượt Like" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tổng số lượt Bình luận</label>
                                            <input type="number" id="seeding_count_comment" name="seeding_count_comment"
                                                   placeholder="Tổng số lượt bình luận" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="kt-section">
                                    <div class="row">
                                        <div class="col-md-4 mt-1" style="display: grid">
                                            <button type="button"
                                                    class="btn btn-secondary add-block-fbcmt btn-square btn-font-lg">
                                                Thêm bình luận
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Portlet-->
                </div>
            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>
@endsection
