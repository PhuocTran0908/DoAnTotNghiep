@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/module.js') }}"></script>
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
                Giao diện
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
    </div>
    <!-- end:: Subheader -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Chọn Layout Module
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <!--begin::Section-->
                <div class="kt-section">
                    <div class="kt-section__content kt-section__content--border kt-section__content--fit">

                        <!--begin: Grid Nav -->
                        <div class="kt-grid-nav kt-grid-nav--skin-light">
                            <div class="kt-grid-nav__row">
                                <a href="{{route('module.create')."?layout=slides"}}" class="kt-grid-nav__item">
																<span class="kt-grid-nav__icon">
																	<svg xmlns="http://www.w3.org/2000/svg"
                                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                         width="24px" height="24px" viewBox="0 0 24 24"
                                                                         version="1.1" class="kt-svg-icon">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <rect id="bound" x="0" y="0" width="24" height="24"/>
        <path
            d="M1.5,5 L4.5,5 C5.32842712,5 6,5.67157288 6,6.5 L6,17.5 C6,18.3284271 5.32842712,19 4.5,19 L1.5,19 C0.671572875,19 1.01453063e-16,18.3284271 0,17.5 L0,6.5 C-1.01453063e-16,5.67157288 0.671572875,5 1.5,5 Z M18.5,5 L22.5,5 C23.3284271,5 24,5.67157288 24,6.5 L24,17.5 C24,18.3284271 23.3284271,19 22.5,19 L18.5,19 C17.6715729,19 17,18.3284271 17,17.5 L17,6.5 C17,5.67157288 17.6715729,5 18.5,5 Z"
            id="Combined-Shape" fill="#000000"/>
        <rect id="Rectangle-7-Copy-2" fill="#000000" opacity="0.3" x="8" y="5" width="7" height="14" rx="1.5"/>
    </g>
</svg>
                                                                </span>
                                    <span class="kt-grid-nav__title">Dạng Slide</span>
                                    <span class="kt-grid-nav__desc">Áp dụng cho các Module có nhiều thành phần lặp lại - Nhập thủ công. VD: Banner, box khuyến mại...</span>
                                </a>
                                <a href="{{route('module.create')."?layout=slides&type=product"}}"
                                   class="kt-grid-nav__item">
																<span class="kt-grid-nav__icon">
																	<svg xmlns="http://www.w3.org/2000/svg"
                                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                         width="24px" height="24px" viewBox="0 0 24 24"
                                                                         version="1.1" class="kt-svg-icon">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <rect id="bound" x="0" y="0" width="24" height="24"/>
        <path
            d="M4,9.67471899 L10.880262,13.6470401 C10.9543486,13.689814 11.0320333,13.7207107 11.1111111,13.740321 L11.1111111,21.4444444 L4.49070127,17.526473 C4.18655139,17.3464765 4,17.0193034 4,16.6658832 L4,9.67471899 Z M20,9.56911707 L20,16.6658832 C20,17.0193034 19.8134486,17.3464765 19.5092987,17.526473 L12.8888889,21.4444444 L12.8888889,13.6728275 C12.9050191,13.6647696 12.9210067,13.6561758 12.9368301,13.6470401 L20,9.56911707 Z"
            id="Combined-Shape" fill="#000000"/>
        <path
            d="M4.21611835,7.74669402 C4.30015839,7.64056877 4.40623188,7.55087574 4.5299008,7.48500698 L11.5299008,3.75665466 C11.8237589,3.60013944 12.1762411,3.60013944 12.4700992,3.75665466 L19.4700992,7.48500698 C19.5654307,7.53578262 19.6503066,7.60071528 19.7226939,7.67641889 L12.0479413,12.1074394 C11.9974761,12.1365754 11.9509488,12.1699127 11.9085461,12.2067543 C11.8661433,12.1699127 11.819616,12.1365754 11.7691509,12.1074394 L4.21611835,7.74669402 Z"
            id="Path" fill="#000000" opacity="0.3"/>
    </g>
</svg></span>
                                    <span class="kt-grid-nav__title">Dạng sản phẩm</span>
                                    <span class="kt-grid-nav__desc">Áp dụng có Module hiển thị danh sách sản phẩm - Nhập tự động. <br>VD:Sản phẩm mới nhất, sản phẩm hot...</span>
                                </a>
                            </div>
                            <div class="kt-grid-nav__row">
                                <a href="{{route('module.create')."?layout=intro"}}" class="kt-grid-nav__item">
																<span class="kt-grid-nav__icon">
																    <svg xmlns="http://www.w3.org/2000/svg"
                                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                         width="24px" height="24px" viewBox="0 0 24 24"
                                                                         version="1.1" class="kt-svg-icon">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <rect id="bound" x="0" y="0" width="24" height="24"/>
        <rect id="Rectangle-7-Copy" fill="#000000" x="2" y="5" width="13" height="14" rx="1.5"/>
        <rect id="Rectangle-7-Copy-2" fill="#000000" opacity="0.3" x="17" y="5" width="5" height="14" rx="1"/>
    </g>
</svg>
                                                                </span>
                                    <span class="kt-grid-nav__title">Dạng Giới thiệu</span>
                                    <span class="kt-grid-nav__desc">Áp dụng cho các Layout có 2 cột. VD: Về chúng tôi, giới thiệu sản phẩm....</span>
                                </a>
                                <a href="{{route('module.create')."?layout=slides&type=post"}}"
                                   class="kt-grid-nav__item">
																<span class="kt-grid-nav__icon">
																	<svg xmlns="http://www.w3.org/2000/svg"
                                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                         width="24px" height="24px" viewBox="0 0 24 24"
                                                                         version="1.1" class="kt-svg-icon">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect id="bound" x="0" y="0" width="24" height="24"/>
                                                                        <path
                                                                            d="M4.5,3 L19.5,3 C20.3284271,3 21,3.67157288 21,4.5 L21,19.5 C21,20.3284271 20.3284271,21 19.5,21 L4.5,21 C3.67157288,21 3,20.3284271 3,19.5 L3,4.5 C3,3.67157288 3.67157288,3 4.5,3 Z M8,5 C7.44771525,5 7,5.44771525 7,6 C7,6.55228475 7.44771525,7 8,7 L16,7 C16.5522847,7 17,6.55228475 17,6 C17,5.44771525 16.5522847,5 16,5 L8,5 Z"
                                                                            id="Combined-Shape" fill="#000000"/>
                                                                    </g>
                                                                </svg>
                                                                </span>
                                    <span class="kt-grid-nav__title">Dạng bài viết</span>
                                    <span class="kt-grid-nav__desc">Áp dụng có Module hiển thị danh sách bài viết - Nhập tự động. <br>VD:Bài viết mới nhất, bài viết nhiều lượt xem...</span>
                                </a>
                            </div>
                        </div>

                        <!--end: Grid Nav -->
                    </div>
                </div>

                <!--end::Section-->
            </div>
        </div>
    </div>
    <!-- end:: Content -->
</div>
@endsection
