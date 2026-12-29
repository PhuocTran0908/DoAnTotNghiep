@extends('cms.layout')
@section('content')
@push('myscript')
        <script src="{{ asset('assets/cms/js/admin.js') }}"></script>
@endpush
@push('mystyle')
    <script>
        const urlReset = "{{route('post.account.resetPass')}}";
        const urlListAdmin = "";
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Tài khoản Admin
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <!--<a href="{{--route('admin.list')--}}" class="btn btn-clean kt-margin-r-10">-->
            <!--    <i class="la la-arrow-left"></i>-->
            <!--    <span class="kt-hidden-mobile">Quay lại</span>-->
            <!--</a>-->
            <div class="btn-group">
                <button type="button"
                        class="btn btn-primary button-submit-reset kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published">
                    <i class="la la-check"></i>Lưu
                </button>
                <!--<button type="button"-->
                <!--        class="btn btn-danger button-submit-reset kt-spinner--v2 kt-spinner--sm kt-spinner--brand"-->
                <!--        data-status="published" data-event="save-out">-->
                <!--    <i class="la la-check"></i>Lưu & thoát-->
                <!--</button>-->
            </div>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <form class="kt-form" id="form-category" method="POST" action="{{route('post.account.resetPass')}}">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Đổi mật khẩu
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group ">
                                    <label>Mật khẩu mới</label>
                                    <div class="input-group">
                                        <input type="text" id="password" name="password" class="form-control" maxlength="255" placeholder="Mật khẩu">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary generate-password" type="button">Tạo mật khẩu</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="confirm_password">Xác nhận Mật khẩu mới</label>
                                    <input type="text" id="confirm_password" name="confirm_password" class="form-control"
                                           placeholder="Nhập lại mật khẩu">
                                </div>
                            </div>
                        </div>
                        <!--end::Portlet-->
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>
@endsection
