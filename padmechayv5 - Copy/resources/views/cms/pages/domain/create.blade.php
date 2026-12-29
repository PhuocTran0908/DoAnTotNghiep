@extends('cms.layout')
@section('content');
@push('myscript')
        <script src="{{ asset('assets/cms/js/domain.js') }}"></script>
@endpush
@push('mystyle')
    <script>
        const urlCreate = "{{route('post.domain.create')}}";
        const urlList = "{{route('domain.list')}}";
    </script>
@endpush
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Tạo đuôi Domain
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('domain.list')}}" class="btn btn-clean kt-margin-r-10">
                <i class="la la-arrow-left"></i>
                <span class="kt-hidden-mobile">Quay lại</span>
            </a>
            <div class="btn-group">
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
        <div class="row">
            <div class="col-lg-12">
                <!--begin::Portlet-->
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Domain
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <form class="kt-form" id="list_item">
                                @csrf
                                <div class="row row-root">
                                    
                                    <div class="col-md-12 item-root item-domain-1">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="category_title">Domain</label>
                                                    <input type="text" id="name" name="domain" class="form-control" maxlength="255" placeholder="Domain" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="category_title">Giá bán</label>
                                                    <input type="number" id="price" name="price" class="form-control" maxlength="255" placeholder="Giá bán" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="category_title">Giá Khuyến mãi [Nếu có]</label>
                                                    <input type="number" id="sale_off" name="sale_off" class="form-control" maxlength="255" placeholder="Giá Khuyến mãi" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-3" style="display: none">
                                                <div class="form-group">
                                                    <label for="category_title"><br/></label>
                                                    <div class="btn-add-domain" data-input="">
                                                      <label class="btn btn-primary">Thêm</label>
                                                    </div>
                                                </div>
                                            </div>
                                                    
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>
                                                                <input type="checkbox" name="phobien" class="type" value="1">
                                                                Phổ biến
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>
                                                                <input type="checkbox" name="vietnam" class="type" value="1">
                                                                Tên miền Việt Nam
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>
                                                                <input type="checkbox" name="quocte" class="type" value="1">
                                                                Tên miền Quốc tế
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--end::Portlet-->
                </div>
            </div>
        </div>
    </div>
    <!-- end:: Content -->
</div>

<template id="temp-item-domain">
    <div class="col-md-12 js-root-item item-root item-domain-_STT_">
        <div class="row">
            <div class="col-md-12">
                <div class="close remove-item" data-id="_STT_">
                    <i class="fas fa-times"></i>
                </div>
                <p><b>#<span class="stt">_STT_</span></b></p>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="category_title">Domain</label>
                    <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="Domain" value="">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="category_title">Giá bán</label>
                    <input type="number" id="price" name="price" class="form-control" maxlength="255" placeholder="Giá bán" value="">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="category_title">Giá Khuyến mãi [Nếu có]</label>
                    <input type="number" id="sale_off" name="sale_off" class="form-control" maxlength="255" placeholder="Giá Khuyến mãi" value="">
                </div>
            </div>
                                                    
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="phobien" class="type" value="1">
                                Phổ biến
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="vietnam" class="type" value="1">
                                Tên miền Việt Nam
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="quocte" class="type" value="1">
                                Tên miền Quốc tế
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

@endsection
