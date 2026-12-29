@extends('cms.layout')
@section('content');
@push('myscript')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="{{ asset('assets/cms/js/footer.js') }}"></script>
@endpush
@push('mystyle')
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    <script>
        const urlCreateFooter = "{{route('post.footer.create')}}";
        const urlListFooter = "{{route('footer.list')}}";
    </script>
@endpush
@php
    // Config Text
    $text_col_1_title = "Số điện thoại";
    $text_col_2_title = "Email";
    $text_col_3_title = "Địa chỉ";
    $text_col_4_title = "Thời gian làm việc";
    // Config Display
    $show_col_1_title = true;
    $show_col_2_title = true;
    $show_col_3_title = true;
    $show_col_4_title = true;
    $show_col_1_content = $show_col_2_content = $show_col_3_content = $show_col_4_content = false;
@endphp
<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Footer Mới
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <a href="{{route('category.list')}}}" class="btn btn-clean kt-margin-r-10">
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
        <form class="kt-form" id="form-footer" method="POST" action="{{route('post.footer.create')}}">
            @csrf
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Thêm mới Footer
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="footer_title">Tên Footer</label>
                                    <input type="text" id="footer_title" name="footer_title" class="form-control" placeholder="Tên Footer" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="module_description">Ảnh nền Footer</label>
                                    <div class="input-group select-banner">
                                        <input id="footer_background" class="form-control" type="text" name="footer_background" placeholder="Ảnh nền Footer" value="">
                                       <span class="input-group-btn">
                                          <a data-input="footer_background"
                                             data-preview="footer_background_preview"
                                             class="lfm-upload-image btn btn-primary">
                                                <i class="flaticon-upload"></i>
                                          </a>
                                       </span>
                                    </div>
                                    <div id="footer_background_preview" class="text-center preview-image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-3 col-form-label">Đặt làm Footer Chính ?</label>
                            <div class="col-3">
                                <span class="kt-switch kt-switch--icon">
                                    <label>
                                        <input type="checkbox" id="is_main_footer" name="is_main_footer" value="1">
                                        <span></span>
                                    </label>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cột 1
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                        <div class="form-group">
                            <label for="title_col_1">{{ $text_col_1_title }}</label>
                            <input type="text" id="title_col_1" name="title_col_1" class="form-control"
                                   placeholder="{{ $text_col_1_title }}">
                        </div>
                    </div>
                    {{-- <div class="form-group">
                        <label for="content_col_1">Nội dung</label>
                        <textarea class="form-control" id="content_col_1" name="content_col_1"
                                  rows="3"></textarea>
                        <script>
                            CKEDITOR.replace('content_col_1', options);
                        </script>
                    </div> --}}
                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cột 2
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                        <div class="form-group">
                            <label for="title_col_2">{{ $text_col_2_title }}</label>
                            <input type="text" id="title_col_2" name="title_col_2" class="form-control" placeholder="{{ $text_col_2_title }}">
                        </div>
                        {{-- <div class="form-group">
                            <label for="address_col_2">Địa chỉ</label>
                            <input type="text" id="address_col_2" name="address_col_2" class="form-control" placeholder="Địa chỉ">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hotline_col_2">Số Hotline</label>
                                    <input type="text" id="hotline_col_2" name="hotline_col_2" class="form-control" placeholder="Số Hotline">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone_col_2">Số Điện thoại cố định</label>
                                    <input type="text" id="phone_col_2" name="phone_col_2" class="form-control" placeholder="Số điện thoại cố định">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email_address_col_2">Địa chỉ Email</label>
                                    <input type="text" id="email_address_col_2" name="email_address_col_2" class="form-control" placeholder="Địa chỉ Email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="time_work_col_2">Thời gian làm việc</label>
                                    <input type="text" id="time_work_col_2" name="time_work_col_2" class="form-control" placeholder="Thời gian làm việc">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_code_col_2">Mã số thuế</label>
                                    <input type="text" id="tax_code_col_2" name="tax_code_col_2" class="form-control" placeholder="Mã số thuế">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fax_col_2">Fax</label>
                                    <input type="text" id="fax_col_2" name="fax_col_2" class="form-control" placeholder="Nhập Fax">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="content_col_1">Nội dung</label>
                            <textarea class="form-control" id="content_col_2" name="content_col_2"
                                      rows="3"></textarea>
                            <script>
                                CKEDITOR.replace('content_col_2', options);
                            </script>
                        </div> --}}
                    </div>

                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cột 3
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                        <div class="form-group">
                            <label for="title_col_3">{{ $text_col_3_title }}</label>
                            <input type="text" id="title_col_3" name="title_col_3" class="form-control" placeholder="{{ $text_col_3_title }}">
                        </div>
                    </div>
                    {{-- <div class="form-group">
                        <label for="content_col_3">Nội dung</label>
                        <textarea class="form-control" id="content_col_3" name="content_col_3"
                                  rows="3"></textarea>
                        <script>
                            CKEDITOR.replace('content_col_3', options);
                        </script>
                    </div> --}}
                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cột 4
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                        <div class="form-group">
                            <label for="title_col_4">{{ $text_col_4_title }}</label>
                            <input type="text" id="title_col_4" name="title_col_4" class="form-control" placeholder="{{ $text_col_4_title }}">
                        </div>
                    </div>
                    {{-- <div class="form-group">
                        <label for="content_col_4">Nội dung</label>
                        <textarea class="form-control" id="content_col_4" name="content_col_4"
                                  rows="3"></textarea>
                        <script>
                            CKEDITOR.replace('content_col_4', options);
                        </script>
                    </div> --}}
                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Mạng xã hội
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                    </div>
                    <div class="form-group">
                        <div class="item">
                            <input type="checkbox" name="check_facebook" id="check_facebook">
                            <label for="check_facebook">Facebook</label>
                        </div>
                        <div class="item-social">
                            <input type="checkbox" name="check_messenger" id="check_messenger">
                            <label for="check_messenger">Messenger</label>
                        </div>
                        <div class="item-social">
                            <input type="checkbox" name="check_zalo" id="check_zalo">
                            <label for="check_zalo">Zalo</label>
                        </div>
                        <div class="item-social">
                            <input type="checkbox" name="check_youtube" id="check_youtube">
                            <label for="check_youtube">Youtube</label>
                        </div>
                        <div class="item-social">
                            <input type="checkbox" name="check_instagram" id="check_instagram">
                            <label for="check_instagram">Instagram</label>
                        </div>
                        <div class="item-social">
                            <input type="checkbox" name="check_tiktok" id="check_tiktok">
                            <label for="check_tiktok">Tiktok</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Copyright
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section">
                    </div>
                    <div class="form-group">
                        <label for="copyright">Nội dung</label>
                        <textarea class="form-control" id="copyright" name="copyright"
                                  rows="3"></textarea>
                        <script>
                            CKEDITOR.replace('copyright', options);
                        </script>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- end:: Content -->
</div>
@endsection
