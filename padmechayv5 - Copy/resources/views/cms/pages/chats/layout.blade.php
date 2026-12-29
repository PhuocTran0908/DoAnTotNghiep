@php
    
    $svg_chat = '<svg xmlns="http://www.w3.org/2000/svg" class="svg-chat" width="18px" height="18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>';
    $svg_customer = '<svg xmlns="http://www.w3.org/2000/svg" class="svg-customer" width="18px" height="18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';
    $svg_bot = '<svg version="1.1" xmlns="http://www.w3.org/1999/xlink" class="svg-bot" width="18px" height="18px" x="0px" y="0px" viewBox="0 0 24 24" xml="preserve"><path d="M8.2,12.6c0.1,0,0.3-0.1,0.4-0.2c0.1-0.1,0.2-0.2,0.2-0.4c0-0.3,0.2-0.5,0.6-0.5c0.3,0,0.6,0.2,0.6,0.5
	c0,0.3,0.2,0.5,0.5,0.5c0.3,0,0.6-0.2,0.6-0.5c0-0.9-0.7-1.6-1.6-1.6c-0.9,0-1.6,0.7-1.6,1.6c0,0.1,0.1,0.3,0.2,0.4
	C7.9,12.5,8,12.6,8.2,12.6z" class="st0"></path><path d="M14.8,10.4c-0.9,0-1.6,0.7-1.6,1.6c0,0.3,0.2,0.5,0.5,0.5c0.3,0,0.6-0.2,0.6-0.5c0-0.3,0.2-0.5,0.6-0.5
	c0.3,0,0.5,0.2,0.5,0.5c0,0.3,0.2,0.5,0.6,0.5s0.6-0.2,0.6-0.5C16.4,11.1,15.7,10.4,14.8,10.4z" class="st0"></path><path d="M21.3,9.8H21V8.3c0-1.6-1.3-3-3-3h-1.4V4.5c0.8-0.3,1.2-1.2,1.1-2C17.5,1.6,16.8,1,15.8,1
	c-0.9,0-1.7,0.7-1.8,1.6c-0.1,0.8,0.3,1.7,1.1,2v0.8H8.9V4.5c0.8-0.3,1.2-1.2,1.1-2C9.8,1.6,9.1,1,8.2,1C7.2,1,6.5,1.6,6.3,2.5
	c-0.1,0.8,0.3,1.7,1.1,2v0.8H6c-1.6,0-3,1.3-3,3v1.4H2.7c-1,0-1.9,0.8-1.9,1.9v2.2c0,1,0.8,1.9,1.9,1.9H3v2c0,1.6,1.3,3,3,3h2.5v2
	c0,0.3,0.2,0.5,0.4,0.7c0.1,0.1,0.2,0.1,0.4,0.1c0.1,0,0.3,0,0.4-0.1l4.2-2.6H18c1.6,0,3-1.3,3-3v-2h0.3c1,0,1.9-0.8,1.9-1.9v-2.2
	C23.2,10.6,22.4,9.8,21.3,9.8z M3,14.2H2.7c-0.2,0-0.3-0.1-0.3-0.3v-2.2c0-0.2,0.1-0.3,0.3-0.3H3V14.2z M14.9,2.8
	c0-0.5,0.4-0.9,0.9-0.9c0.5,0,0.9,0.4,0.9,0.9c0,0.5-0.4,0.9-0.9,0.9C15.4,3.7,14.9,3.3,14.9,2.8z M7.2,2.8c0-0.5,0.4-0.9,0.9-0.9
	C8.6,1.9,9,2.3,9,2.8c0,0.5-0.4,0.9-0.9,0.9C7.7,3.7,7.2,3.3,7.2,2.8z M19.5,17.7c0,0.8-0.6,1.4-1.4,1.4h-4.4c-0.1,0-0.3,0-0.4,0.1
	l-3.2,2v-1.4c0-0.2-0.1-0.4-0.2-0.5c-0.1-0.1-0.3-0.2-0.5-0.2H6c-0.8,0-1.4-0.6-1.4-1.4V8.3c0-0.8,0.6-1.4,1.4-1.4H18
	c0.8,0,1.4,0.6,1.4,1.4V17.7z M21.7,13.8c0,0.2-0.1,0.3-0.3,0.3H21v-2.8h0.3c0.2,0,0.3,0.1,0.3,0.3V13.8z" class="st0"></path></svg>';
	
    $useBot = \App\Models\Cms_one::getUseBot();
    
    $show_bot = false;
    
@endphp

<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->
<head>
    <!--begin::Base Path (base relative path for assets of this page) -->
    <base href="../">
    <!--end::Base Path -->
    <meta charset="utf-8"/>
    <title>ClickCMS | Dashboard</title>
    <meta name="description" content="Knowledge is infinite">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="click.edu.vn">
    <!--begin::Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <!--end::Fonts -->
    <!--begin::Page Vendors Styles(used by this page) -->
    <link href="{{ asset('assets/cms/vendors/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet"
          type="text/css"/>
    <!--end::Page Vendors Styles -->
    <!--begin:: Global Mandatory Vendors -->
    <link href="{{ asset('assets/cms/vendors/general/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet"
          type="text/css"/>
    <!--end:: Global Mandatory Vendors -->
    <!--begin:: Global Optional Vendors -->
    <link href="{{asset('assets/cms/vendors/general/tether/dist/css/tether.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.css')}}"
          rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-select/dist/css/bootstrap-select.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-switch/dist/css/bootstrap3/bootstrap-switch.css')}}"
          rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/select2/dist/css/select2.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/ion-rangeslider/css/ion.rangeSlider.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/nouislider/distribute/nouislider.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/owl.carousel/dist/assets/owl.carousel.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/owl.carousel/dist/assets/owl.theme.default.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/summernote/dist/summernote.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/bootstrap-markdown/css/bootstrap-markdown.min.css')}}"
          rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/animate.css/animate.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/toastr/build/toastr.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/sweetalert2/dist/sweetalert2.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/socicon/css/socicon.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/vendors/custom/vendors/line-awesome/css/line-awesome.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/custom/vendors/flaticon/flaticon.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/custom/vendors/flaticon2/flaticon.css')}}" rel="stylesheet"
          type="text/css"/>
    <link href="{{asset('assets/cms/vendors/general/@fortawesome/fontawesome-free/css/all.min.css')}}" rel="stylesheet"
          type="text/css"/>
    <!--end:: Global Optional Vendors -->
    <!--begin::Global Theme Styles(used by all pages) -->
    <link href="{{asset('assets/cms/css/demo1/style.bundle.css')}}" rel="stylesheet" type="text/css"/>
    <!--end::Global Theme Styles -->
    <!--begin::Layout Skins(used by all pages) -->
    <link href="{{asset('assets/cms/css/demo1/skins/header/base/light.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/css/demo1/skins/header/menu/light.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/css/demo1/skins/brand/dark.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('assets/cms/css/demo1/skins/aside/dark.css')}}" rel="stylesheet" type="text/css"/>
    <!--end::Layout Skins -->
    <link rel="shortcut icon" href="{{asset('assets/cms/media/logos/favicon.ico')}}"/>
    {{-- My style --}}
    <link rel="stylesheet" type="text/css" href="{{asset('assets/cms/css/custom.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/cms/css/live-chat.css')}}">
    <script src="{{asset('assets/cms/vendors/general/jquery/dist/jquery.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/cms/vendors/general/toastr/build/toastr.min.js')}}" type="text/javascript"></script>
    <script type="text/javascript">
        const base_url = {!! json_encode(url('/')) !!};
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        
        const urlUseBot = '{{route("post.chats.bot.use")}}';
    </script>
    @stack("mystyle")
     <script src="{{asset('assets/frontend/js/fancybox/lib/jquery.mousewheel.pack.js')}}"></script> 
    <!-- Add fancyBox -->
     <link rel="stylesheet" href="{{asset('assets/frontend/js/fancybox/source/jquery.fancybox.css?v=2.1.7')}}" type="text/css" media="screen"/>
    <script src="{{asset('assets/frontend/js/fancybox/source/jquery.fancybox.pack.js?v=2.1.7')}}"></script>
    <!-- Optionally add helpers - button, thumbnail and/or media -->
     <script src="{{asset('assets/frontend/js/fancybox/source/helpers/jquery.fancybox-media.js?v=1.0.6')}}"></script> 
     <link rel="stylesheet" href="{{asset('assets/frontend/js/fancybox/source/helpers/jquery.fancybox-thumbs.css?v=1.0.7')}}" type="text/css" media="screen"/> 
     <script src="{{asset('assets/frontend/js/fancybox/source/helpers/jquery.fancybox-thumbs.js?v=1.0.7')}}"></script>
</head>
<!-- end::Head -->
<!-- begin::Body -->
<body
    class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--fixed kt-subheader--enabled kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading">
<!-- begin:: Page -->
<div class="page-loader">
    <img alt="Loading" class="max-h-75px" src="{{asset('assets/cms/media/loading.gif')}}">
</div>
<div class="auth" data-aut="{{Auth::user()->id}}" ></div>
<div class="position-fixed overflow-hidden w-100 vh-100 notice-mobile-device">
    <div class="text-center font-weight-bold text-danger kt-font-lg">CMS hoạt động tốt nhất trên Máy tính bảng và PC.</div>
</div>
<!-- begin:: Header Mobile -->

<div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
    <div class="kt-header-mobile__logo text-center">
        <a href="{{ route('homepage') }}">
            <img src="{{ asset('assets/cms/media/logo-click.png') }}" class="height:5rem">
        </a>
    </div>
    <div class="kt-header-mobile__toolbar">
        <button class="kt-header-mobile__toggler kt-header-mobile__toggler--left"
                id="kt_aside_mobile_toggler"><span></span></button>
        <button class="kt-header-mobile__topbar-toggler" id="kt_header_mobile_topbar_toggler"><i
                class="flaticon-more"></i></button>
    </div>
</div>
<!-- end:: Header Mobile -->
<div class="kt-grid kt-grid--hor kt-grid--root page-chats">
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">
        <!-- begin:: Aside -->
        <button class="kt-aside-close " id="kt_aside_close_btn"><i class="la la-close"></i></button>
        <div class="kt-aside kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop @if(isset($pagechat)) kt_aside_chat @endif"
             id="kt_aside">
            <!-- begin:: Aside -->
            <div class="kt-aside__brand kt-grid__item " id="kt_aside_brand">
                <div class="kt-aside__brand-logo text-center">
                    <a href="{{route('homepage')}}" title="Đi đến trang chủ" target="_blank" class="text-center"
                       style="font-size: 24px;">
                        <img src="{{ asset('assets/cms/media/logo-click.png') }}" class="height:5rem">
                    </a>
                </div>
                <div class="kt-aside__brand-tools">
                    <button class="kt-aside__brand-aside-toggler" id="kt_aside_toggler">
                        <span>
                           <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                 <polygon id="Shape" points="0 0 24 0 24 24 0 24"/>
                                 <path
                                     d="M5.29288961,6.70710318 C4.90236532,6.31657888 4.90236532,5.68341391 5.29288961,5.29288961 C5.68341391,4.90236532 6.31657888,4.90236532 6.70710318,5.29288961 L12.7071032,11.2928896 C13.0856821,11.6714686 13.0989277,12.281055 12.7371505,12.675721 L7.23715054,18.675721 C6.86395813,19.08284 6.23139076,19.1103429 5.82427177,18.7371505 C5.41715278,18.3639581 5.38964985,17.7313908 5.76284226,17.3242718 L10.6158586,12.0300721 L5.29288961,6.70710318 Z"
                                     id="Path-94" fill="#000000" fill-rule="nonzero"
                                     transform="translate(8.999997, 11.999999) scale(-1, 1) translate(-8.999997, -11.999999) "/>
                                 <path
                                     d="M10.7071009,15.7071068 C10.3165766,16.0976311 9.68341162,16.0976311 9.29288733,15.7071068 C8.90236304,15.3165825 8.90236304,14.6834175 9.29288733,14.2928932 L15.2928873,8.29289322 C15.6714663,7.91431428 16.2810527,7.90106866 16.6757187,8.26284586 L22.6757187,13.7628459 C23.0828377,14.1360383 23.1103407,14.7686056 22.7371482,15.1757246 C22.3639558,15.5828436 21.7313885,15.6103465 21.3242695,15.2371541 L16.0300699,10.3841378 L10.7071009,15.7071068 Z"
                                     id="Path-94" fill="#000000" fill-rule="nonzero" opacity="0.3"
                                     transform="translate(15.999997, 11.999999) scale(-1, 1) rotate(-270.000000) translate(-15.999997, -11.999999) "/>
                              </g>
                           </svg>
                        </span>
                        <span>
                           <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                 <polygon id="Shape" points="0 0 24 0 24 24 0 24"/>
                                 <path
                                     d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z"
                                     id="Path-94" fill="#000000" fill-rule="nonzero"/>
                                 <path
                                     d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z"
                                     id="Path-94" fill="#000000" fill-rule="nonzero" opacity="0.3"
                                     transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999) "/>
                              </g>
                           </svg>
                        </span>
                    </button>
                    <!--
                       <button class="kt-aside__brand-aside-toggler kt-aside__brand-aside-toggler--left" id="kt_aside_toggler"><span></span></button>
                       -->
                </div>
            </div>
            <!-- end:: Aside -->
            
            <!-- begin:: Aside Menu -->

            @if(isset($pagechat))
            <div class="box-user-chat">
              <div class="btn-status-chat">
                <div class="cursorPointer btn-chat chats-open btn-chat-active" data-value="open">Đang mở</div>
                <div class="cursorPointer btn-chat chats-all" data-value="all">Tất cả</div>
              </div>
              <div class="header-user">
                <div class="search-input">
                  <input class="form-control name" placeholder="Tìm kiếm người dùng" />
                  <div class="search cursor">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="search-svg" x="0px" y="0px" viewBox="0 0 512.005 512.005" style="enable-background:new 0 0 512.005 512.005;" xml:space="preserve">
                      <g>
                        <g>
                          <path d="M505.749,475.587l-145.6-145.6c28.203-34.837,45.184-79.104,45.184-127.317c0-111.744-90.923-202.667-202.667-202.667    S0,90.925,0,202.669s90.923,202.667,202.667,202.667c48.213,0,92.48-16.981,127.317-45.184l145.6,145.6    c4.16,4.16,9.621,6.251,15.083,6.251s10.923-2.091,15.083-6.251C514.091,497.411,514.091,483.928,505.749,475.587z     M202.667,362.669c-88.235,0-160-71.765-160-160s71.765-160,160-160s160,71.765,160,160S290.901,362.669,202.667,362.669z"/>
                        </g>
                      </g>
                    </svg>
                  </div>
                </div>
              </div>
              <div class="list-users" data-detail="@if(isset($_GET['id'])) {{$_GET['id']}} @endif">
                @if(!empty($users))
                  @foreach($users as $key => $item)
                      @php
                        //dd($item)
                      @endphp
                      <div class="row user-info user-info-{{$item->id}} cursor  @if($key == 0) active @endif" data-id="{{$item->id}}">
                          <div class="col-lg-3 avatar">
                              <img src="{{ asset('assets/frontend/image/avatar.png') }}" style="max-width: 100%">
                          </div>
                          <div class="col-lg-9 fullname">
                            @if($item->countMessNew > 0)
                              <span class="status-new">{{$item->countMessNew}}</span>
                            @endif
                            <p class="txt_fullname">{{$item->name}}</p>
                          </div>
                      </div>
                  @endforeach
                @else
                    <p class="text-white text-center">Không có dữ liệu</p>
                @endif
              </div>
            </div>
            @else

            @php
            $url_page = Request::is('cms/chats/form');
            $uri_page = ltrim($_SERVER['REQUEST_URI'], '/');
            @endphp

            <div class="kt-aside-menu-wrapper kt-grid__item kt-grid__item--fluid" id="kt_aside_menu_wrapper">
                <div id="kt_aside_menu" class="kt-aside-menu " data-ktmenu-vertical="1" data-ktmenu-scroll="1"
                     data-ktmenu-dropdown-timeout="500">
                    <ul class="kt-menu__nav">
                        <li class="kt-menu__item" aria-haspopup="true">
                            <a href="{{ route('chats.form') }}" class="kt-menu__link ">
                                <span class="svg-icon">
                                    {!!$svg_chat!!}
                                </span>
                                <span class="text-menu @if($uri_page == 'cms/chats/form') color-white @else color-opacity @endif">
                                    Cài đặt Hộp thoại chat
                                </span>
                            </a>
                        </li>
                        <li class="kt-menu__item  {{Request::is('cms/chats') ? 'kt-menu__item--active' : '' }}" aria-haspopup="true">
                            <a href="{{ route('chats.list') }}" class="kt-menu__link ">
                                <span class="svg-icon">
                                    {!!$svg_chat!!}
                                </span>
                                <span class="text-menu @if($uri_page == 'cms/chats') color-white @else color-opacity @endif">
                                    Hội thoại
                                </span>
                            </a>
                        </li>
                        <li class="kt-menu__item" aria-haspopup="true">
                            <a href="{{ route('chats.customers') }}" class="kt-menu__link ">
                                <span class="svg-icon">
                                    {!!$svg_customer!!}
                                </span>
                                <span class="text-menu @if($uri_page == 'cms/chats/customers') color-white @else color-opacity @endif">
                                    Khách hàng tiềm năng
                                </span>
                            </a>
                        </li>
                        <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu"
                            aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                            <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                <span class="kt-menu__link-icon">
                                    {!!$svg_chat!!}
                                </span>
                                <span class="kt-menu__link-text" style="@if($uri_page == 'cms/chats/condition' || $uri_page == 'cms/chats/condition/create') color: #fff @else color: #ffffffba @endif">Cấu hình Push tin nhắn</span>
                                <i class="kt-menu__ver-arrow la la-angle-right"></i>
                            </a>
                            <div class="kt-menu__submenu "
                            >
                                <span class="kt-menu__arrow"></span>
                                <ul class="kt-menu__subnav">
                                    <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span
                                        class="kt-menu__link">
                                        <span class="kt-menu__link-text">Push tin nhắn mới</span>
                                    </span>
                                    </li>
                                    <li class="kt-menu__item {{Request::is('cms/chats/condition') ? 'kt-menu__item--active' : '' }}"
                                        aria-haspopup="true">
                                        <a
                                            href="{{ route('chats.condition') }}" class="kt-menu__link ">
                                            <i
                                                class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                <span></span>
                                            </i>
                                            <span
                                                class="kt-menu__link-text">Danh sách mẫu câu</span>
                                        </a>
                                    </li>
                                    <li class="kt-menu__item {{Request::is('cms/chats/condition/create') ? 'kt-menu__item--active' : '' }}"
                                        aria-haspopup="true">
                                        <a
                                            href="{{ route('chats.condition.create') }}" class="kt-menu__link ">
                                            <i
                                                class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                <span></span>
                                            </i>
                                            <span
                                                class="kt-menu__link-text">Tạo mới mẫu câu</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        @if($show_bot == true)
                        <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu"
                            aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                            <p class="kt-menu__link" style="display: flex; align-items: center;">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle" style="display: flex; width: 100%;">
                                    <span class="kt-menu__link-icon">
                                        {!!$svg_bot!!}
                                    </span>
                                    <span class="kt-menu__link-text">Cấu hình Bot</span>
                                </a>
                                <span class="kt-switch kt-switch--icon bot-chat">
            						<label>
            							<input type="checkbox" value="0" name="use_bot" id="use_bot" @if(!empty($useBot) && $useBot->status == 1) checked @endif>
            							<span></span>
            						</label>
                                </span>
                                <i class="kt-menu__ver-arrow la la-angle-right"></i>
                            </p>
                            <div class="kt-menu__submenu "
                            >
                                <span class="kt-menu__arrow"></span>
                                <ul class="kt-menu__subnav">
                                    <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span
                                        class="kt-menu__link">
                                        <span class="kt-menu__link-text">Push tin nhắn mới</span>
                                    </span>
                                    </li>
                                    <li class="kt-menu__item {{Request::is('cms/chats/bot') ? 'kt-menu__item--active' : '' }}"
                                        aria-haspopup="true">
                                        <a
                                            href="{{ route('chats.bot') }}" class="kt-menu__link ">
                                            <i
                                                class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                <span></span>
                                            </i>
                                            <span
                                                class="kt-menu__link-text">Danh sách mẫu câu</span>
                                        </a>
                                    </li>
                                    <li class="kt-menu__item {{Request::is('cms/chats/bot/create') ? 'kt-menu__item--active' : '' }}"
                                        aria-haspopup="true">
                                        <a
                                            href="{{ route('chats.bot.create') }}" class="kt-menu__link ">
                                            <i
                                                class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                <span></span>
                                            </i>
                                            <span
                                                class="kt-menu__link-text">Tạo mới mẫu câu</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
            @endif
            <!-- end:: Aside Menu -->
        
        </div>
        <!-- end:: Aside -->
        <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper @if(isset($pagechat)) wrapper-right @endif" id="page_setting_chats">
            <!-- begin:: Header -->
            <div id="kt_header" class="kt-header kt-grid__item  kt-header--fixed ">
                <!-- begin:: Header Menu -->

                <button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i
                        class="la la-close"></i></button>
                <div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">

                </div>
                <!-- end:: Header Menu -->
                <!-- begin:: Header Topbar -->
                <div class="kt-header__topbar">
                  <div class="btn-schema setting cursor">
                      <a href="{{route('chats.form')}}" class="text-white">
                        Cấu hình live chat
                        <svg xmlns="http://www.w3.org/2000/svg" class="setting-svg" enable-background="new 0 0 24 24" height="512" viewBox="0 0 24 24" width="512"><path d="m22.683 9.394-1.88-.239c-.155-.477-.346-.937-.569-1.374l1.161-1.495c.47-.605.415-1.459-.122-1.979l-1.575-1.575c-.525-.542-1.379-.596-1.985-.127l-1.493 1.161c-.437-.223-.897-.414-1.375-.569l-.239-1.877c-.09-.753-.729-1.32-1.486-1.32h-2.24c-.757 0-1.396.567-1.486 1.317l-.239 1.88c-.478.155-.938.345-1.375.569l-1.494-1.161c-.604-.469-1.458-.415-1.979.122l-1.575 1.574c-.542.526-.597 1.38-.127 1.986l1.161 1.494c-.224.437-.414.897-.569 1.374l-1.877.239c-.753.09-1.32.729-1.32 1.486v2.24c0 .757.567 1.396 1.317 1.486l1.88.239c.155.477.346.937.569 1.374l-1.161 1.495c-.47.605-.415 1.459.122 1.979l1.575 1.575c.526.541 1.379.595 1.985.126l1.494-1.161c.437.224.897.415 1.374.569l.239 1.876c.09.755.729 1.322 1.486 1.322h2.24c.757 0 1.396-.567 1.486-1.317l.239-1.88c.477-.155.937-.346 1.374-.569l1.495 1.161c.605.47 1.459.415 1.979-.122l1.575-1.575c.542-.526.597-1.379.127-1.985l-1.161-1.494c.224-.437.415-.897.569-1.374l1.876-.239c.753-.09 1.32-.729 1.32-1.486v-2.24c.001-.757-.566-1.396-1.316-1.486zm-10.683 7.606c-2.757 0-5-2.243-5-5s2.243-5 5-5 5 2.243 5 5-2.243 5-5 5z"/></svg>
                      </a>
                      
                      <div class="menu-setting" style="display:none">
                      <ul class="ul-menu-setting">
                        <li class="greeting">Cài đặt lời chào</li>
                        <li class="groupSample">Nhóm tin nhắn mẫu</li>
                        <li class="messagesSample">Tin nhắn mẫu</li>
                      </ul>
                    </div>
                  </div>
                    <span class="kt-switch kt-switch--icon">
          						<label>
          							<input type="checkbox" value="1" name="online" id="status_online" @if(auth()->user()->status_online == 1) checked @endif>
          							<span></span>
          						</label>
                    </span>
                    <!--begin: User Bar -->
                    <div class="kt-header__topbar-item kt-header__topbar-item--user">
                        <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,0px">
                            <div class="kt-header__topbar-user">
                                <span class="kt-header__topbar-welcome kt-hidden-mobile">Xin chào,</span>
                                <span class="kt-header__topbar-username kt-hidden-mobile">
                              {{ Auth::user()->name }}
                              </span>
                                <img class="kt-hidden" alt="Pic" src="{{asset('assets/cms/media/users/300_25.jpg')}}"/>
                                <!--use below badge element instead the user avatar to display username's first letter(remove kt-hidden class to display it) -->
                                <span
                                    class="kt-badge kt-badge--username kt-badge--unified-success kt-badge--lg kt-badge--rounded kt-badge--bold @if(!empty(Auth::user()->avatar)) auth-avatar @endif">
                                    @if(!empty(Auth::user()->avatar))
                                        <img src="{{ Auth::user()->avatar }}" title="{{ Auth::user()->name }}" alt="{{ Auth::user()->name }}">
                                    @else
                                        {{ Auth::user()->name[0] }}
                                    @endif
                                    </span>
                            </div>
                        </div>
                        <div
                            class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-top-unround dropdown-menu-xl">
                            <!--begin: Head -->
                            <div class="kt-user-card kt-user-card--skin-dark kt-notification-item-padding-x" style="background-image: url(assets/crm/media/misc/bg-1.jpg); display: none">
                                <div class="kt-user-card__avatar">
                                    <img class="kt-hidden" alt="Pic" src="{{asset('assets/cms/media/users/300_25.jpg')}}"/>
                                    <!--use below badge element instead the user avatar to display username's first letter(remove kt-hidden class to display it) -->
                                    <span
                                        class="kt-badge kt-badge--lg kt-badge--rounded kt-badge--bold kt-font-success">
                                        @if(!empty(Auth::user()->avatar))
                                            <img src="{{ Auth::user()->avatar }}" title="{{ Auth::user()->name }}" alt="{{ Auth::user()->name }}">
                                        @else
                                            {{ Auth::user()->name[0] }}
                                        @endif
                                        </span>
                                </div>
                                <div class="kt-user-card__name">
                                    {{ Auth::user()->name }}
                                </div>
                                <div class="kt-user-card__badge">
                                    <span class="btn btn-success btn-sm btn-bold btn-font-md">23 messages</span>
                                </div>
                            </div>
                            <!--end: Head -->
                            <!--begin: Navigation -->
                            <div class="kt-notification">
                                <a href="{{route('account.infor')}}" class="kt-notification__item">
                                    <div class="kt-notification__item-icon">
                                        <i class="flaticon2-calendar-3 kt-font-success"></i>
                                    </div>
                                    <div class="kt-notification__item-details">
                                        <div class="kt-notification__item-title kt-font-bold">
                                            Thông tin tài khoản
                                        </div>
                                        <div class="kt-notification__item-time kt-font-sm">
                                            Thay đổi thông tin tài khoản và xem lịch sử hoạt động
                                        </div>
                                    </div>
                                </a>
                                <div class="kt-notification__custom kt-flex-end text-right">
                                    <a
                                        href="{{route('logout_admin')}}" class="btn btn-label btn-label-danger btn-sm
                                    btn-bold">Đăng xuất</a>
                                </div>
                            </div>
                            <!--end: Navigation -->
                        </div>
                    </div>
                    <!--end: User Bar -->
                </div>
                <!-- end:: Header Topbar -->
            </div>
            <!-- end:: Header -->
            
            <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
                <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
                    @yield('content')
                </div>
            </div>
            
            <div class="kt-footer kt-grid__item kt-grid kt-grid--desktop kt-grid--ver-desktop" id="kt_footer">
                <div class="kt-footer__copyright">
                    Phát triển bởi <a class="font-weight-bold ml-1"
                        target="_blank" href="{{env('URLBY')}}">{{env('DEVBY')}}</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end:: Page -->
<!-- begin::Quick Panel -->
<div id="kt_quick_panel" class="kt-quick-panel">
    <a href="#" class="kt-quick-panel__close" id="kt_quick_panel_close_btn"><i class="flaticon2-delete"></i></a>
    <div class="kt-quick-panel__nav">
        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x nav-tabs-line-brand  kt-notification-item-padding-x"
            role="tablist">
            <li class="nav-item active">
                <a class="nav-link active" data-toggle="tab" href="#kt_quick_panel_tab_notifications"
                   role="tab">Notifications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#kt_quick_panel_tab_logs" role="tab">Audit Logs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#kt_quick_panel_tab_settings" role="tab">Settings</a>
            </li>
        </ul>
    </div>
    <div class="kt-quick-panel__content">
        <div class="tab-content">
            <div class="tab-pane fade show kt-scroll active" id="kt_quick_panel_tab_notifications" role="tabpanel">
                <div class="kt-notification">
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-line-chart kt-font-success"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New order has been received
                            </div>
                            <div class="kt-notification__item-time">
                                2 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-box-1 kt-font-brand"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New customer is registered
                            </div>
                            <div class="kt-notification__item-time">
                                3 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-chart2 kt-font-danger"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                Application has been approved
                            </div>
                            <div class="kt-notification__item-time">
                                3 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-image-file kt-font-warning"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New file has been uploaded
                            </div>
                            <div class="kt-notification__item-time">
                                5 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-bar-chart kt-font-info"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New user feedback received
                            </div>
                            <div class="kt-notification__item-time">
                                8 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-pie-chart-2 kt-font-success"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                System reboot has been successfully completed
                            </div>
                            <div class="kt-notification__item-time">
                                12 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-favourite kt-font-danger"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New order has been placed
                            </div>
                            <div class="kt-notification__item-time">
                                15 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item kt-notification__item--read">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-safe kt-font-primary"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                Company meeting canceled
                            </div>
                            <div class="kt-notification__item-time">
                                19 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-psd kt-font-success"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New report has been received
                            </div>
                            <div class="kt-notification__item-time">
                                23 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon-download-1 kt-font-danger"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                Finance report has been generated
                            </div>
                            <div class="kt-notification__item-time">
                                25 hrs ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon-security kt-font-warning"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New customer comment recieved
                            </div>
                            <div class="kt-notification__item-time">
                                2 days ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification__item">
                        <div class="kt-notification__item-icon">
                            <i class="flaticon2-pie-chart kt-font-warning"></i>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                New customer is registered
                            </div>
                            <div class="kt-notification__item-time">
                                3 days ago
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="tab-pane fade kt-scroll" id="kt_quick_panel_tab_logs" role="tabpanel">
                <div class="kt-notification-v2">
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon-bell kt-font-brand"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                5 new user generated report
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                Reports based on sales
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon2-box kt-font-danger"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                2 new items submited
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                by Grog John
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon-psd kt-font-brand"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                79 PSD files generated
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                Reports based on sales
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon2-supermarket kt-font-warning"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                $2900 worth producucts sold
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                Total 234 items
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon-paper-plane-1 kt-font-success"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                4.5h-avarage response time
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                Fostest is Barry
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon2-information kt-font-danger"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                Database server is down
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                10 mins ago
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon2-mail-1 kt-font-brand"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                System report has been generated
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                Fostest is Barry
                            </div>
                        </div>
                    </a>
                    <a href="#" class="kt-notification-v2__item">
                        <div class="kt-notification-v2__item-icon">
                            <i class="flaticon2-hangouts-logo kt-font-warning"></i>
                        </div>
                        <div class="kt-notification-v2__itek-wrapper">
                            <div class="kt-notification-v2__item-title">
                                4.5h-avarage response time
                            </div>
                            <div class="kt-notification-v2__item-desc">
                                Fostest is Barry
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="tab-pane kt-quick-panel__content-padding-x fade kt-scroll" id="kt_quick_panel_tab_settings"
                 role="tabpanel">
                <form class="kt-form">
                    <div class="kt-heading kt-heading--sm kt-heading--space-sm">Customer Care</div>
                    <div class="form-group form-group-xs row">
                        <label class="col-8 col-form-label">Enable Notifications:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--success kt-switch--sm">
                           <label>
                           <input type="checkbox" checked="checked" name="quick_panel_notifications_1">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="form-group form-group-xs row">
                        <label class="col-8 col-form-label">Enable Case Tracking:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--success kt-switch--sm">
                           <label>
                           <input type="checkbox" name="quick_panel_notifications_2">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="form-group form-group-last form-group-xs row">
                        <label class="col-8 col-form-label">Support Portal:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--success kt-switch--sm">
                           <label>
                           <input type="checkbox" checked="checked" name="quick_panel_notifications_2">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="kt-separator kt-separator--space-md kt-separator--border-dashed"></div>
                    <div class="kt-heading kt-heading--sm kt-heading--space-sm">Reports</div>
                    <div class="form-group form-group-xs row">
                        <label class="col-8 col-form-label">Generate Reports:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--sm kt-switch--danger">
                           <label>
                           <input type="checkbox" checked="checked" name="quick_panel_notifications_3">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="form-group form-group-xs row">
                        <label class="col-8 col-form-label">Enable Report Export:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--sm kt-switch--danger">
                           <label>
                           <input type="checkbox" name="quick_panel_notifications_3">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="form-group form-group-last form-group-xs row">
                        <label class="col-8 col-form-label">Allow Data Collection:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--sm kt-switch--danger">
                           <label>
                           <input type="checkbox" checked="checked" name="quick_panel_notifications_4">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="kt-separator kt-separator--space-md kt-separator--border-dashed"></div>
                    <div class="kt-heading kt-heading--sm kt-heading--space-sm">Memebers</div>
                    <div class="form-group form-group-xs row">
                        <label class="col-8 col-form-label">Enable Member singup:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--sm kt-switch--brand">
                           <label>
                           <input type="checkbox" checked="checked" name="quick_panel_notifications_5">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="form-group form-group-xs row">
                        <label class="col-8 col-form-label">Allow User Feedbacks:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--sm kt-switch--brand">
                           <label>
                           <input type="checkbox" name="quick_panel_notifications_5">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                    <div class="form-group form-group-last form-group-xs row">
                        <label class="col-8 col-form-label">Enable Customer Portal:</label>
                        <div class="col-4 kt-align-right">
                           <span class="kt-switch kt-switch--sm kt-switch--brand">
                           <label>
                           <input type="checkbox" checked="checked" name="quick_panel_notifications_6">
                           <span></span>
                           </label>
                           </span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- end::Quick Panel -->
<!-- begin::Scrolltop -->
<div id="kt_scrolltop" class="kt-scrolltop">
    <i class="fa fa-arrow-up"></i>
</div>
    
<div id="notify-block" class="">
    <div class="ladi-notify">
        <div class="close remove-notify-chat">
            <i class="fas fa-times"></i>
        </div>
        <div class="ladi-notify-image">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="notification-svg" x="0px" y="0px" viewBox="0 0 416 416" style="enable-background:new 0 0 416 416;" xml:space="preserve">
                <g>
                	<g>
                		<g>
                			<path d="M208,416c23.573,0,42.667-19.093,42.667-42.667h-85.333C165.333,396.907,184.427,416,208,416z"/>
                			<path d="M336,288V181.333c0-65.6-34.88-120.32-96-134.827V32c0-17.707-14.293-32-32-32s-32,14.293-32,32v14.507     c-61.12,14.507-96,69.227-96,134.827V288l-42.667,42.667V352h341.333v-21.333L336,288z"/>
                		</g>
                	</g>
                </g>
            </svg>
        </div>
        <div class="ladi-notify-content"></div>
    </div>
</div>

<!--ENd:: Chat-->
<!-- begin::Global Config(global config for global JS sciprts) -->
<script>
    const KTAppOptions = {
        "colors": {
            "state": {
                "brand": "#5d78ff",
                "dark": "#282a3c",
                "light": "#ffffff",
                "primary": "#5867dd",
                "success": "#34bfa3",
                "info": "#36a3f7",
                "warning": "#ffb822",
                "danger": "#fd3995"
            },
            "base": {
                "label": ["#c5cbe3", "#a1a8c3", "#3d4465", "#3e4466"],
                "shape": ["#f0f3ff", "#d9dffa", "#afb4d4", "#646c9a"]
            }
        }
    };

</script>
<!-- end::Global Config -->
<!--begin:: Global Mandatory Vendors -->

<script src="{{asset('assets/cms/vendors/general/popper.js/dist/umd/popper.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/bootstrap/dist/js/bootstrap.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/js-cookie/src/js.cookie.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/tooltip.js/dist/umd/tooltip.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/perfect-scrollbar/dist/perfect-scrollbar.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/sticky-js/dist/sticky.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/wnumb/wNumb.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/jquery-form/dist/jquery.form.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/block-ui/jquery.blockUI.js')}}" type="text/javascript"></script>
<script
    src="{{asset('assets/cms/vendors/custom/vendors/bootstrap-multiselectsplitter/bootstrap-multiselectsplitter.min.js')}}"
    type="text/javascript"></script>
{{-- <script src="assets/cms/vendors/general/bootstrap-select/dist/js/bootstrap-select.js" type="text/javascript"></script> --}}
<script src="{{asset('assets/cms/vendors/general/bootstrap-switch/dist/js/bootstrap-switch.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/custom/js/vendors/bootstrap-switch.init.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/select2/dist/js/select2.full.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/ion-rangeslider/js/ion.rangeSlider.js')}}"
        type="text/javascript"></script>
{{-- <script src="{{asset('assets/cms/vendors/general/typeahead.js/dist/typeahead.bundle.js')}}"
   type="text/javascript"> </script>--}}
<script src="{{asset('assets/cms/vendors/general/handlebars/dist/handlebars.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/inputmask/dist/jquery.inputmask.bundle.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/inputmask/dist/inputmask/inputmask.date.extensions.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/inputmask/dist/inputmask/inputmask.numeric.extensions.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/nouislider/distribute/nouislider.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/chart.js/dist/Chart.bundle.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/owl.carousel/dist/owl.carousel.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/autosize/dist/autosize.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/clipboard/dist/clipboard.min.js')}}" type="text/javascript"></script>
{{-- <script src="assets/cms/vendors/general/dropzone/dist/dropzone.js" type="text/javascript"></script> --}}
<script src="{{asset('assets/cms/vendors/general/summernote/dist/summernote.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/markdown/lib/markdown.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/bootstrap-markdown/js/bootstrap-markdown.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/custom/js/vendors/bootstrap-markdown.init.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/bootstrap-notify/bootstrap-notify.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/custom/js/vendors/bootstrap-notify.init.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/jquery-validation/dist/jquery.validate.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/jquery-validation/dist/additional-methods.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/custom/js/vendors/jquery-validation.init.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/raphael/raphael.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/morris.js/morris.js')}}" type="text/javascript"></script>
{{--    <script
      src="{{asset('assets/cms/vendors/custom/vendors/bootstrap-session-timeout/dist/bootstrap-session-timeout.min.js')}}"
      type="text/javascript"></script> --}}
<script src="{{asset('assets/cms/vendors/custom/vendors/jquery-idletimer/idle-timer.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/waypoints/lib/jquery.waypoints.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/counterup/jquery.counterup.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/es6-promise-polyfill/promise.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/sweetalert2/dist/sweetalert2.min.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/custom/js/vendors/sweetalert2.init.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/jquery.repeater/src/lib.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/jquery.repeater/src/jquery.input.js')}}"
        type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/jquery.repeater/src/repeater.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/cms/vendors/general/dompurify/dist/purify.js')}}" type="text/javascript"></script>
<!--end:: Global Optional Vendors -->
<!--begin::Global Theme Bundle(used by all pages) -->
<script src="{{asset('assets/cms/js/demo1/scripts.bundle.js')}}" type="text/javascript"></script>
<!--end::Global Theme Bundle -->
<!--begin::Page Scripts(used by this page) -->
<script src="{{asset('assets/cms/js/demo1/pages/dashboard.js')}}" type="text/javascript"></script>

{{-- <script src="{{asset('js/app.js')}}"></script> --}}
<!--end::Page Scripts -->
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}" type="text/javascript"></script>
<script src="{{asset('assets/cms/js/global.js')}}"></script>
<script src="{{asset('assets/cms/js/common.js')}}" type="text/javascript"></script>
@stack("myscript")
    <script type="text/javascript" src="{{asset('assets/cms/js/live-chat.js')}}"></script>
<script>
    $(window).on('load',function() {
        $(".page-loader").fadeOut("slow");
    });
    var triggered = false;
    $(window).on("unload",function(event) {
        if (triggered === true) {
            return; //this is run automatically after the timeout
        }
        event.preventDefault();
        // your animation here
        $(".page-loader").fadeIn("slow");
        triggered = true; // set flag
        setTimeout(function(){$(this).trigger('unload');},1000); //set animation length as timeout
    });
</script>
</body>
<!-- end::Body -->
</html>
