@extends('cms.layout')
@php
    $urlPost = route('post.config.overview', 'logo');
    if(!empty($data)){
        $id = $data['id'];
        $urlPost = route('post.config.update',['logo',$id]);
        $raw = json_decode($data['value']);
        $favicon = $raw->favicon;
        $logo_header = $raw->logo_header;
        $logo_footer = $raw->logo_footer;
    }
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
@endpush

@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <form class="kt-form" id="form-config" method="POST" action="{{$urlPost}}">
        @csrf
        <!-- begin:: Subheader -->
            <div class="kt-subheader kt-grid__item" id="kt_subheader">
                <div class="kt-subheader__main">
                    <h3 class="kt-subheader__title">
                        Logo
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
                                            <a class="nav-link active" data-toggle="tab"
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
                                    </ul>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="logo_tab" role="tabpanel">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
@endsection
