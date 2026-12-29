@extends('cms.layout')
@php
    $urlPost = route('post.config.overview', 'general');
    if(!empty($data)){
        $id = $data['id'];
        $urlPost = route('post.config.update',['general',$id]);
        $raw = json_decode($data['value']);
        $name_website = $raw->name_website ?? "";
        $slogan_website = $raw->slogan_website ?? "";
        $email_manager = $raw->email_manager ?? '';
        $email_smtp = $raw->email_smtp ?? '';
        $favicon = $raw->favicon ?? "";
        $logo_header = $raw->logo_header ?? "";
        $logo_footer = $raw->logo_footer ?? "";
        $script_in_head = $raw->script_in_head ?? "";
        $script_in_after_open_body_tag = $raw->script_in_after_open_body_tag ?? "";
        $script_in_before_close_body_tag = $raw->script_in_before_close_body_tag ?? "";
        $seo_title = $raw->seo_title ?? "";
        $seo_description = $raw->seo_description ?? "";
        $seo_key = $raw->seo_key ?? "";
    }
    $show_tracking = false;
@endphp
@push('myscript')
    <script src="{{asset('assets/cms/libs/highlight.js/highlight.min.js')}}"></script>
    <script src="{{asset('assets/cms/libs/ace.js')}}"></script>
    <script src="{{asset('assets/cms/js/config.js')}}"></script>
@endpush
@push('mystyle')
    <link rel="stylesheet" href="{{asset('assets/cms/libs/highlight.js/default.min.css')}}">
    <style>
        .ace_editor {
            position: relative;
            min-height: 100px;
        }
    </style>
    <script>
        @if(isset($script_in_head) == true && !empty($script_in_head) == true)
            var script_in_head_value = `{{$script_in_head}}`;
        @endif
        @if(isset($script_in_after_open_body_tag) == true && !empty($script_in_after_open_body_tag) == true)
            var script_in_after_open_body_tag_value = `{{$script_in_after_open_body_tag}}`;
        @endif
        @if(isset($script_in_before_close_body_tag) == true && !empty($script_in_before_close_body_tag) == true)
            var script_in_before_close_body_tag_value = `{{$script_in_before_close_body_tag}}`;
        @endif
    </script>
@endpush

@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <form class="kt-form" id="form-config" method="POST" action="{{$urlPost}}">
        @csrf
        <!-- begin:: Subheader -->
            <div class="kt-subheader kt-grid__item" id="kt_subheader">
                <div class="kt-subheader__main">
                    <h3 class="kt-subheader__title">
                        Cấu hình tổng quan
                    </h3>
                    <span class="kt-subheader__separator kt-hidden"></span>
                </div>

                <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                    <a href="#" class="btn btn-clean kt-margin-r-10">
                        <i class="la la-arrow-left"></i>
                        <span class="kt-hidden-mobile">Quay lại</span>
                    </a>
                    <div class="btn-group">
                        <button type="submit"
                                class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand">
                            <i class="la la-check"></i>Lưu
                        </button>
                    </div>
                </div>
            </div>
            <!-- end:: Subheader -->
            <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
                <div class="row">
                    <div class="col-md-12">
                        @if(!empty(session('message')))
                            @php
                                $text = session('message')['message'];
                                $status = (session('message')['sucess']) ? "alert-success" : "alert-danger"
                            @endphp
                            <div class="alert {{$status}} fade show" role="alert">
                                <div class="alert-icon"><i class="flaticon-warning"></i></div>
                                <div class="alert-text">{{$text}}</div>
                                <div class="alert-close">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true"><i class="la la-close"></i></span>
                                    </button>
                                </div>
                            </div>
                        @endif
                        <!--begin::Portlet-->
                        <div class="kt-portlet kt-portlet--tabs">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-toolbar">
                                    <ul class="nav nav-tabs nav-tabs-line nav-tabs-line-brand nav-tabs-line-2x nav-tabs-line-right nav-tabs-bold"
                                        role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#overview_tab" role="tab"
                                               aria-selected="true">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1"
                                                     class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect id="bound" x="0" y="0" width="24" height="24"/>
                                                        <path
                                                            d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                                            id="Combined-Shape" fill="#000000"/>
                                                    </g>
                                                </svg>
                                                Tổng quan
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab"
                                               href="#logo_tab" role="tab"
                                               aria-selected="false">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1"
                                                     class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <polygon id="Shape" points="0 0 24 0 24 24 0 24"/>
                                                        <path
                                                            d="M6,5 L18,5 C19.6568542,5 21,6.34314575 21,8 L21,17 C21,18.6568542 19.6568542,20 18,20 L6,20 C4.34314575,20 3,18.6568542 3,17 L3,8 C3,6.34314575 4.34314575,5 6,5 Z M5,17 L14,17 L9.5,11 L5,17 Z M16,14 C17.6568542,14 19,12.6568542 19,11 C19,9.34314575 17.6568542,8 16,8 C14.3431458,8 13,9.34314575 13,11 C13,12.6568542 14.3431458,14 16,14 Z"
                                                            id="Rectangle-25" fill="#000000"/>
                                                    </g>
                                                </svg>
                                                Logo
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab"
                                               href="#seo_tab" role="tab"
                                               aria-selected="false">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1"
                                                     class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect id="bound" x="0" y="0" width="24" height="24"/>
                                                        <path
                                                            d="M13,9 L13,6 C9.04563815,7.48814977 6.78867438,8.99350441 5,13 L8,13 C8.7428521,12.2 9.98856336,10 13,9 Z"
                                                            id="Oval" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                        <circle id="Oval-7" fill="#000000" cx="18" cy="7.5" r="3"/>
                                                        <circle id="Oval-7-Copy" fill="#000000" cx="6" cy="18" r="3"/>
                                                    </g>
                                                </svg>
                                                SEO
                                            </a>
                                        </li>
                                        @if($show_tracking == true)
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab"
                                               href="#tracking_tab" role="tab"
                                               aria-selected="false">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1"
                                                     class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect id="bound" x="0" y="0" width="24" height="24"/>
                                                        <path
                                                            d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                            id="Combined-Shape" fill="#000000" fill-rule="nonzero"/>
                                                        <rect id="Rectangle-28" fill="#000000" opacity="0.3"
                                                              transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                              x="11" y="4" width="2" height="16" rx="1"/>
                                                    </g>
                                                </svg>
                                                Mã Tracking
                                            </a>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="overview_tab" role="tabpanel">
                                        <div class="kt-section kt-section--first">
                                            <div class="form-group row">
                                                <label for="name_website" class="col-4 col-form-label font-weight-bold">Tên
                                                    webiste</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$name_website ?? ''}}" name="name_website"
                                                           id="name_website">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="name_website" class="col-4 col-form-label font-weight-bold">Slogan
                                                    webiste</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$slogan_website ?? ''}}" name="slogan_website"
                                                           id="slogan_website">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="email_manager"
                                                       class="col-4 col-form-label font-weight-bold">Địa chỉ
                                                    Email quản trị</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$email_manager ?? ''}}" name="email_manager"
                                                           id="email_manager">
                                                    <span class="form-text text-muted">Email này được sử dụng vào mục đích quản trị.</span>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="email_smtp"
                                                       class="col-4 col-form-label font-weight-bold">Mật khẩu Email quản trị (smtp)</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$email_smtp ?? ''}}" name="email_smtp"
                                                           id="email_smtp">
                                                    <span class="form-text text-muted">Nhập mật khẩu Smtp Email</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="logo_tab" role="tabpanel">
                                        <div class="kt-section">
                                            <div class="form-group row">
                                                <label for="favicon"
                                                       class="col-4 col-form-label font-weight-bold">Favicon</label>
                                                <div class="input-group col-8">

                                               <span class="input-group-btn">
                                              <a id="lfm" data-input="favicon" data-preview="holder_favicon"
                                                 class="btn lfm-upload-image btn-primary">
                                                    <i class="flaticon-upload"></i>
                                              </a>
                                           </span>
                                                    <input id="favicon" class="form-control" type="text"
                                                           name="favicon" value="{{$favicon ?? ''}}"
                                                           placeholder="Favicon">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4"></div>
                                                <div class="col-8">
                                                    <div id="holder_favicon"
                                                         class="pt-0 pb-1 text-center preview-image">
                                                        @if(isset($favicon) == true && !empty($favicon) == true)
                                                            <img src="{{$favicon}}" alt="">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="logo_header" class="col-4 col-form-label font-weight-bold">Logo
                                                    header</label>
                                                <div class="input-group col-8">
                                           <span class="input-group-btn">
                                              <a id="lfm" data-input="logo_header" data-preview="holder_logo_header"
                                                 class="btn lfm-upload-image btn-primary">
                                                    <i class="flaticon-upload"></i>
                                              </a>
                                           </span>
                                                    <input id="logo_header" class="pt-0 pb-1 form-control" type="text"
                                                           name="logo_header" value="{{$logo_header ?? ''}}"
                                                           placeholder="Favicon">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4"></div>
                                                <div class="col-8">
                                                    <div id="holder_logo_header"
                                                         class="pt-0 pb-1 text-center preview-image">
                                                        @if(isset($logo_header) == true && !empty($logo_header) == true)
                                                            <img src="{{$logo_header}}" alt="">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="favicon" class="col-4 col-form-label font-weight-bold">Logo
                                                    footer</label>
                                                <div class="input-group col-8">
                                           <span class="input-group-btn">
                                              <a id="lfm" data-input="logo_footer" data-preview="holder_logo_footer"
                                                 class="btn lfm-upload-image btn-primary">
                                                    <i class="flaticon-upload"></i>
                                              </a>
                                           </span>
                                                    <input id="logo_footer" class="form-control" type="text"
                                                           name="logo_footer" value="{{$logo_footer ?? ''}}"
                                                           placeholder="Logo Footer">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4"></div>
                                                <div class="col-8">
                                                    <div id="holder_logo_footer"
                                                         class="pt-0 pb-1 text-center preview-image">
                                                        @if(isset($logo_footer) == true && !empty($logo_footer) == true)
                                                            <img src="{{$logo_footer}}" alt="">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if($show_tracking == true)
                                    <div class="tab-pane" id="tracking_tab" role="tabpanel">
                                        <div class="kt-section kt-section--first">
                                            <div class="form-group">
                                                <label class="col-form-label" for="script_in_head">Script trong thẻ
                                                    head</label>
                                                <div id="script_in_head" class="ace_editor"></div>
                                                <textarea name="script_in_head"
                                                          class="d-none">{!! $script_in_head ?? '' !!}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label" for="script_in_head">Script sau thẻ mở
                                                    body</label>
                                                <div id="script_in_after_open_body_tag" class="ace_editor"></div>
                                                <textarea name="script_in_after_open_body_tag"
                                                          class="d-none">{!! $script_in_after_open_body_tag ?? '' !!}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label" for="script_in_head">Script trước thẻ đóng
                                                    body</label>
                                                <div id="script_in_before_close_body_tag" class="ace_editor"></div>
                                                <textarea name="script_in_before_close_body_tag"
                                                          class="d-none">{!! $script_in_before_close_body_tag ?? '' !!}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="tab-pane" id="seo_tab" role="tabpanel">
                                        <div class="kt-section kt-section--first">
                                            <div class="form-group row">
                                                <label for="seo_title" class="col-4 col-form-label font-weight-bold">Tiêu
                                                    đề website</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text" value="{{$seo_title ?? ''}}"
                                                           name="seo_title" id="seo_title">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="seo_description"
                                                       class="col-4 col-form-label font-weight-bold">Mô tả
                                                    website</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text" id="seo_description"
                                                           value="{{$seo_description ?? ''}}" name="seo_description">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="seo_key"
                                                       class="col-4 col-form-label font-weight-bold">Từ khoá
                                                    website</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text" value="{{$seo_key ?? ''}}"
                                                           id="seo_key" name="seo_key">
                                                </div>
                                            </div>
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
@endsection
