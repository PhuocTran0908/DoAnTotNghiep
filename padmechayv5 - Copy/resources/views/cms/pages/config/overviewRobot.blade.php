@extends('cms.layout')
@php
    $act_robot = '';
    $act_site = '';
@endphp
@push('myscript')
    <script src="{{asset('assets/cms/libs/highlight.js/highlight.min.js')}}"></script>
    <!-- <script src="{{asset('assets/cms/libs/ace.js')}}"></script> -->
    <script src="{{asset('assets/cms/js/config.js')}}"></script>
    <script type="text/javascript">
        var url = "{{route('post.config.overviewRobot', $type)}}";
    </script>
@endpush
@push('mystyle')
    <link rel="stylesheet" href="{{asset('assets/cms/libs/highlight.js/default.min.css')}}">
@endpush

@section('content')

    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <form class="kt-form" id="" method="" action="">
        @csrf
        <!-- begin:: Subheader -->
            <div class="kt-subheader kt-grid__item" id="kt_subheader">
                <div class="kt-subheader__main">
                    <h3 class="kt-subheader__title">
                        Cấu hình @if($type == 'robot') Robot.txt @else Sitemap @endif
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
                                            <a class="nav-link @if($type == 'robot') active @endif"
                                               href="{{route('config.overviewRobot', 'robot')}}">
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
                                                Robot.txt
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link @if($type == 'sitemap') active @endif"
                                               href="{{route('config.overviewRobot', 'sitemap')}}" role="tab"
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
                                                Cấu hình Sitemap
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane @if($type == 'robot') active @endif" id="robot_tab"
                                         role="tabpanel">
                                        <div class="kt-section">
                                            <div class="row">
                                                @if(isset($data) == true && !empty($data) == true)
                                                    <textarea class="data-txt"
                                                              style="width: 100%; padding: 10px; border: 1px solid #ccc;"
                                                              rows="10">{{$data}}</textarea>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane @if($type == 'sitemap') active @endif" id="sitemap_tab"
                                         role="tabpanel">
                                        <div class="kt-section">
                                            <div class="kt-section__content">
                                                <strong>Sitemap</strong> sẽ được lấy tự động. Xem tại <a href="{{route('sitemap')}}" target="_blank" class="kt-link--danger">đây</a>
                                            </div>

                                            {{--                                            <div class="row">--}}
                                            {{--                                                @if(isset($sitemap) == true && !empty($sitemap) == true)--}}
                                            {{--                                                    <textarea class="data-xml"--}}
                                            {{--                                                              style="width: 100%; padding: 10px; border: 1px solid #ccc;"--}}
                                            {{--                                                              rows="10">{{$sitemap}}</textarea>--}}
                                            {{--                                                @endif--}}
                                            {{--                                            </div>--}}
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
