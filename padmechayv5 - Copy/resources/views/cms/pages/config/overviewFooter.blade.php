@extends('cms.layout')
@php
    $script_in_before_close_body_tag = '';
    $urlPost = route('post.config.overview','footer');
    if(!empty($data)){
        $id = $data['id'];
        $raw = json_decode($data['value']);
        if(isset($raw->script_in_before_close_body_tag))
        {
            $urlPost = route('post.config.update',['footer',$id]);
            $script_in_before_close_body_tag = $raw->script_in_before_close_body_tag;
        }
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
            min-height: 200px;
        }
    </style>
    <script>
        var script_in_before_close_body_tag_value = '';
        @if(isset($script_in_before_close_body_tag) == true && !empty($script_in_before_close_body_tag) == true)
            script_in_before_close_body_tag_value = `{!!$script_in_before_close_body_tag!!}`;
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
                                    </ul>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="overview_tab" role="tabpanel">
                                        <div class="kt-section kt-section--first">
                                            <div class="form-group">
                                                <label class="col-form-label" for="script_in_before_close_body_tag">Script trước thẻ đóng
                                                    body</label>
                                                <div id="script_in_before_close_body_tag" class="ace_editor">{{ $script_in_before_close_body_tag ?? '' }}</div>
                                                <textarea name="script_in_before_close_body_tag"
                                                          class="d-none">{!! $script_in_before_close_body_tag ?? '' !!}</textarea>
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
