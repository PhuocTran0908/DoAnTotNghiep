<!doctype html>
<html itemscope itemtype="http://schema.org/WebPage" class="no-js" lang="zxx">

<head>
    @php
    $title = $config['seo_title'] ?? $config['name_website'];
    $seo_description = $config['seo_description'] ?? "";
    $seo_key = $config['seo_key'] ?? "";
    $seo_image = $config['logo_header'] ?? "";
    if (isset($config_custom)){
    $title = (!empty($config_custom->meta_title)) ? $config_custom->meta_title : $config['seo_title'] ;
    $seo_description = (!empty($config_custom->meta_description)) ? $config_custom->meta_description :
    $config['seo_description'] ;
    $seo_key = (!empty($config_custom->meta_key)) ? $config_custom->meta_key : $config['seo_key'];
    $seo_image = (!empty($config_custom->meta_image)) ? $config_custom->meta_image : $config['logo_header'];
    }
    @endphp
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{$seo_description}}">
    <meta name="keyword" content="{{$seo_key}}">
    <title>{{$title}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicons -->
    @if(!empty($config['favicon']))
    <link rel="shortcut icon" href="{{$config['favicon']}}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{$config['favicon']}}">
    @endif
    <!-- Google / Search Engine Tags -->
    <meta itemprop="name" content="{{$title}}">
    <meta itemprop="description" content="{{$seo_description}}">
    <meta itemprop="image" content="{{$seo_image}}">

    <!-- Facebook Meta Tags -->
    <meta property="og:url" content="{{url()->current()}}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{$title}}">
    <meta property="og:description" content="{{$seo_description}}">
    <meta property="og:image" content="{{$seo_image}}">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="{{$seo_image}}">
    <meta name="twitter:title" content="{{$title}}">
    <meta name="twitter:description" content="{{$seo_description}}">
    <meta name="twitter:image" content="{{$seo_image}}">
    @php
        $old = false;
    @endphp
    @if ($old == true)
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{asset('assets/frontend/css/bootstrap.min.css')}}">

        <!-- Font Awesome CSS -->
        <link rel="stylesheet" href="{{asset('assets/frontend/css/search-popup.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/seeding-order.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/seeding-fb.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/horizontal-sidebar.css')}}">

        <!-- All Plugins CSS css -->
        <link rel="stylesheet" href="{{asset('assets/frontend/css/plugins.css')}}">

        <!-- style css -->

        <link rel="shortcut icon" type="image/png" href="favicon.png">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Karla:400%7CPoppins:400,400i,500,700">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/fontawesome-all.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/plugins/swiper/swiper.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/plugins/magnific-popup/magnific-popup.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/live-chat.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/adminbar.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/responsive.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/css/custom.css')}}">

        <link href="{{asset('assets/cms/vendors/general/toastr/build/toastr.css')}}" rel="stylesheet" type="text/css" />
        <script src="{{asset('assets/cms/vendors/general/toastr/build/toastr.min.js')}}"></script>

        <!-- modernizr JS
        ============================================ -->

        <script src="{{asset('assets/frontend/js/jquery-3.2.1.min.js')}}"></script>
        <script src="{{asset('assets/frontend/js/lazysizes.min.js')}}"></script>
        <!-- <![endif]-->
        <!-- jQuery JS -->
        <script src="{{asset('assets/frontend/js/vendor/jquery.min.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"
            integrity="sha512-UdIMMlVx0HEynClOIFSyOrPggomfhBKJE28LKl8yR3ghkgugPnG6iLfRfHwushZl1MOPSY6TsuBDGPK2X4zYKg=="
            crossorigin="anonymous"></script>
        <!-- Add mousewheel plugin (this is optional) -->
        <script src="{{asset('assets/frontend/js/fancybox/lib/jquery.mousewheel.pack.js')}}"></script>
        <!-- Add fancyBox -->
        <link rel="stylesheet" href="{{asset('assets/frontend/js/fancybox/source/jquery.fancybox.css?v=2.1.7')}}"
            type="text/css" media="screen" />
        <script src="{{asset('assets/frontend/js/fancybox/source/jquery.fancybox.pack.js?v=2.1.7')}}"></script>
        <!-- Optionally add helpers - button, thumbnail and/or media -->
        <script src="{{asset('assets/frontend/js/fancybox/source/helpers/jquery.fancybox-media.js?v=1.0.6')}}"></script>
        <link rel="stylesheet"
            href="{{asset('assets/frontend/js/fancybox/source/helpers/jquery.fancybox-thumbs.css?v=1.0.7')}}"
            type="text/css" media="screen" />
        <script src="{{asset('assets/frontend/js/fancybox/source/helpers/jquery.fancybox-thumbs.js?v=1.0.7')}}"></script>

        <script src="{{asset('assets/frontend/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('assets/frontend/plugins/parsley/parsley.min.js')}}"></script>
        <script src="{{asset('assets/frontend/plugins/waypoints/jquery.waypoints.min.js')}}"></script>
        <script src="{{asset('assets/frontend/plugins/waypoints/sticky.min.js')}}"></script>
        <script src="{{asset('assets/frontend/js/scripts.js')}}"></script>
        <script src="{{asset('assets/frontend/js/slick.js')}}"></script>
        <script src="{{asset('assets/frontend/js/myscripts.js')}}"></script>
        <!--<script src="{{--asset('assets/frontend/js/jquery.mCustomScrollbar.concat.min.js')--}}"></script>-->
        <script src="{{asset('assets/frontend/js/menu.js')}}"></script>
        <!-- <script src="{{asset('assets/frontend/js/live-chat.js')}}"></script> -->
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            const urlStartChat = "{{route('chat.start')}}";
            const urlSendMessage = "{{route('chat.sendMessage')}}";
            const urlUpdateStatusMess = "{{route('chat.updateStatus')}}";
            const urlExitChat = "{{route('chat.exitChat')}}";

            const urlRotate = "{{route('product.rotate')}}";
            const urlAddToCart = "{{route('cart.add')}}";
            const urlGetCartComponent = "{{route('cart.component')}}";
            const urlRemoveCart = "{{route('cart.remove')}}";
            const urlRemoveCartItem = "{{route('cart.removeItem')}}";
            const urlUpdateCart = "{{route('cart.update')}}";
            const urlGetAttributeProduct = "{{route('getChildProduct')}}";
            const base_url = {!! json_encode(url('/')) !!};

            const urlUpdateCartDomain = "{{route('cart.update.domain')}}";
            const urlAddPriceToCart = "{{route('cart.addPrice')}}";
            const urlRemoveCartPriceItem = "{{route('cart.removePriceItem')}}";

            const urlAddDomainToCart = "{{route('cart.addDomain')}}";
            const urlRemoveCartDomainItem = "{{route('cart.removeDomainItem')}}";

            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": true,
                "progressBar": false,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
        </script>
        <script src="{{asset('assets/frontend/js/header.js')}}"></script>
        <script src="{{asset('assets/frontend/js/domain.js')}}"></script>

        <!-- ADD -->
        <link rel="stylesheet" href="{{asset('assets/frontend/css/css-item/style-main.css')}}">

        <link href="{{asset('assets/frontend/js/menuzord/css/menuzord.css')}}" rel="stylesheet" />
        <link href="{{asset('assets/frontend/css/menuzord-skins/menuzord-rounded-boxed.css')}}" rel="stylesheet" />
        <link href="{{asset('assets/frontend/css/colors/theme-skin-color-set1.css')}}" rel="stylesheet" />
        <script src="{{asset('assets/frontend/js/menuzord/js/menuzord.js')}}"></script>

        <link href="{{asset('assets/frontend/js/js-item/revolution-slider/css/rs6.css')}}" rel="stylesheet" />
        <link href="{{asset('assets/frontend/js/js-item/revolution-slider/extra-rev-slider1.css')}}" rel="stylesheet" />

        <script src="{{asset('assets/frontend/js/js-item/javascript-plugins-bundle.js')}}"></script>
        <script src="{{asset('assets/frontend/js/js-item/revolution-slider/js/revolution.tools.min.js')}}"></script>
        <script src="{{asset('assets/frontend/js/js-item/revolution-slider/js/rs6.min.js')}}"></script>
        <script src="{{asset('assets/frontend/js/js-item/revolution-slider/extra-rev-slider1.js')}}"></script>

        <link href="{{asset('assets/frontend/css/style.css')}}" rel="stylesheet" />

        <!-- END ADD -->

    @endif

    @stack("mystyle")
    {!!$config['script_in_head']!!}
</head>

<body>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v8.0&appId=242142420396341&autoLogAppEvents=1"
        nonce="384G9EKz"></script>
    {!!$config['script_in_after_open_body_tag']!!}
    <!-- Main Wrapper Start -->
    <div class="wrapper bg--shaft">

        @include('frontend.components.header')
        @php
        $svg_eye = '<svg xmlns="http://www.w3.org/2000/svg" class="eye-svg" height="50" viewBox="0 -131 512.00026 512"
            width="50">
            <path
                d="m509.769531 115.890625c-92.234375-98.390625-196.074219-134.390625-308.625-107.007813-88.34375 21.496094-157.425781 76.5625-190.742187 107.472657-12.476563 11.578125-13.90625 30.238281-3.332032 43.410156 9.992188 12.4375 27.992188 16.449219 42.753907 9.546875l10.78125-5.035156c65.5 57.421875 133.546875 86.453125 202.558593 86.453125 4.566407 0 9.152344-.125 13.726563-.382813 112.5625-6.269531 185.78125-86.90625 188.84375-90.335937 3.035156-3.398438 2.734375-8.609375-.660156-11.644531-3.382813-3.019532-8.617188-2.742188-11.644531.660156-.703126.789062-71.660157 78.957031-177.453126 84.851562-70.546874 3.914063-140.75-24.835937-208.449218-85.5-2.449219-2.210937-6.007813-2.726562-8.988282-1.332031l-15.6875 7.320313c-7.980468 3.710937-17.628906 1.660156-22.925781-4.925782-5.171875-6.449218-4.460937-15.277344 1.707031-20.996094 59.882813-55.566406 271.203126-219.859374 476.109376-1.273437 3.109374 3.328125 8.339843 3.496094 11.652343.375 3.320313-3.113281 3.492188-8.332031.375-11.65625zm0 0">
            </path>
            <path
                d="m446.324219 133.898438c2.078125 0 4.164062-.78125 5.765625-2.351563 3.253906-3.183594 3.3125-8.402344.128906-11.660156-45.042969-46.050781-90.726562-70.246094-134.222656-80.414063-40.734375-11.238281-83.175782-9.359375-126.734375 5.574219-76.691407 23.277344-129.566407 73.703125-130.582031 74.699219-3.265626 3.183594-3.328126 8.394531-.144532 11.65625 3.195313 3.277344 8.414063 3.320312 11.660156.15625.398438-.394532 34.328126-32.953125 86.160157-56.855469-3.738281 11.082031-5.871094 22.699219-5.871094 34.457031 0 59.542969 48.449219 107.988282 107.996094 107.988282s107.992187-48.445313 107.992187-107.988282c0-12.433594-2.21875-24.753906-6.429687-36.425781 27.179687 13.621094 53.355469 33.09375 78.386719 58.683594 1.617187 1.652343 3.753906 2.480469 5.894531 2.480469zm-185.84375 65.1875c-49.582031 0-89.921875-40.34375-89.921875-89.925782 0-14.101562 3.34375-28.074218 9.695312-40.609375 18.730469-7.914062 37.222656-13.183593 55.445313-15.9375-9.777344 4.316407-18.265625 11-24.617188 19.441407 11.347657.046874 20.535157 9.25 20.535157 20.609374 0 11.386719-9.230469 20.617188-20.617188 20.617188-4.660156 0-8.910156-1.605469-12.363281-4.210938 0 .027344-.003907.058594-.003907.085938 0 34.160156 27.6875 61.847656 61.847657 61.847656 34.15625 0 61.847656-27.6875 61.847656-61.847656 0-26.667969-16.910156-49.324219-40.566406-58.007812 19.632812 1.835937 38.855469 6.839843 57.609375 15.023437 7.222656 13.21875 11.03125 28.019531 11.03125 42.984375 0 49.585938-40.335938 89.929688-89.921875 89.929688zm0 0">
            </path>
        </svg>';
        $svg_cart = '<svg xmlns="http://www.w3.org/2000/svg" class="cart-product-svg"
            xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 450.391 450.391"
            style="enable-background:new 0 0 450.391 450.391;" xml:space="preserve" width="35" height="35">
            <g>
                <g>
                    <g>
                        <path
                            d="M143.673,350.322c-25.969,0-47.02,21.052-47.02,47.02c0,25.969,21.052,47.02,47.02,47.02     c25.969,0,47.02-21.052,47.02-47.02C190.694,371.374,169.642,350.322,143.673,350.322z M143.673,423.465     c-14.427,0-26.122-11.695-26.122-26.122c0-14.427,11.695-26.122,26.122-26.122c14.427,0,26.122,11.695,26.122,26.122     C169.796,411.77,158.1,423.465,143.673,423.465z" />
                        <path
                            d="M342.204,350.322c-25.969,0-47.02,21.052-47.02,47.02c0,25.969,21.052,47.02,47.02,47.02s47.02-21.052,47.02-47.02     C389.224,371.374,368.173,350.322,342.204,350.322z M342.204,423.465c-14.427,0-26.122-11.695-26.122-26.122     c0-14.427,11.695-26.122,26.122-26.122s26.122,11.695,26.122,26.122C368.327,411.77,356.631,423.465,342.204,423.465z" />
                        <path
                            d="M448.261,76.037c-2.176-2.377-5.153-3.865-8.359-4.18L99.788,67.155L90.384,38.42     C83.759,19.211,65.771,6.243,45.453,6.028H10.449C4.678,6.028,0,10.706,0,16.477s4.678,10.449,10.449,10.449h35.004     c11.361,0.251,21.365,7.546,25.078,18.286l66.351,200.098l-5.224,12.016c-5.827,15.026-4.077,31.938,4.702,45.453     c8.695,13.274,23.323,21.466,39.184,21.943h203.233c5.771,0,10.449-4.678,10.449-10.449c0-5.771-4.678-10.449-10.449-10.449     H175.543c-8.957-0.224-17.202-4.936-21.943-12.539c-4.688-7.51-5.651-16.762-2.612-25.078l4.18-9.404l219.951-22.988     c24.16-2.661,44.034-20.233,49.633-43.886l25.078-105.012C450.96,81.893,450.36,78.492,448.261,76.037z M404.376,185.228     c-3.392,15.226-16.319,26.457-31.869,27.69l-217.339,22.465L106.58,88.053l320.261,4.702L404.376,185.228z" />
                    </g>
                </g>
            </g>
        </svg>';
        $svg_search = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" height="20"
            width="20" version="1.1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
            xml:space="preserve">
            <g>
                <g>
                    <path
                        d="M225.474,0C101.151,0,0,101.151,0,225.474c0,124.33,101.151,225.474,225.474,225.474    c124.33,0,225.474-101.144,225.474-225.474C450.948,101.151,349.804,0,225.474,0z M225.474,409.323    c-101.373,0-183.848-82.475-183.848-183.848S124.101,41.626,225.474,41.626s183.848,82.475,183.848,183.848    S326.847,409.323,225.474,409.323z" />
                </g>
            </g>
            <g>
                <g>
                    <path
                        d="M505.902,476.472L386.574,357.144c-8.131-8.131-21.299-8.131-29.43,0c-8.131,8.124-8.131,21.306,0,29.43l119.328,119.328    c4.065,4.065,9.387,6.098,14.715,6.098c5.321,0,10.649-2.033,14.715-6.098C514.033,497.778,514.033,484.596,505.902,476.472z" />
                </g>
            </g>
        </svg>';

        $svg_up = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
            x="0px" y="0px" viewBox="0 0 492.002 492.002" style="enable-background:new 0 0 492.002 492.002;"
            xml:space="preserve" height="25" width="25">
            <g>
                <g>
                    <path
                        d="M484.136,328.473L264.988,109.329c-5.064-5.064-11.816-7.844-19.172-7.844c-7.208,0-13.964,2.78-19.02,7.844    L7.852,328.265C2.788,333.333,0,340.089,0,347.297c0,7.208,2.784,13.968,7.852,19.032l16.124,16.124    c5.064,5.064,11.824,7.86,19.032,7.86s13.964-2.796,19.032-7.86l183.852-183.852l184.056,184.064    c5.064,5.06,11.82,7.852,19.032,7.852c7.208,0,13.96-2.792,19.028-7.852l16.128-16.132    C494.624,356.041,494.624,338.965,484.136,328.473z" />
                </g>
            </g>
        </svg>`;

        $svg_down = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
            x="0px" y="0px" width="451.847px" height="451.847px" viewBox="0 0 451.847 451.847"
            style="enable-background:new 0 0 451.847 451.847;height: 25px;width: 25px;" xml:space="preserve">
            <g>
                <path
                    d="M225.923,354.706c-8.098,0-16.195-3.092-22.369-9.263L9.27,151.157c-12.359-12.359-12.359-32.397,0-44.751   c12.354-12.354,32.388-12.354,44.748,0l171.905,171.915l171.906-171.909c12.359-12.354,32.391-12.354,44.744,0   c12.365,12.354,12.365,32.392,0,44.751L248.292,345.449C242.115,351.621,234.018,354.706,225.923,354.706z" />
            </g>
        </svg>';

        $svg_toTop = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
            class="svg-toTop" x="0px" y="0px" viewBox="0 0 492.002 492.002"
            style="enable-background:new 0 0 492.002 492.002;" xml:space="preserve" height="20" width="20">
            <g>
                <g>
                    <path
                        d="M484.136,328.473L264.988,109.329c-5.064-5.064-11.816-7.844-19.172-7.844c-7.208,0-13.964,2.78-19.02,7.844    L7.852,328.265C2.788,333.333,0,340.089,0,347.297c0,7.208,2.784,13.968,7.852,19.032l16.124,16.124    c5.064,5.064,11.824,7.86,19.032,7.86s13.964-2.796,19.032-7.86l183.852-183.852l184.056,184.064    c5.064,5.06,11.82,7.852,19.032,7.852c7.208,0,13.96-2.792,19.028-7.852l16.128-16.132    C494.624,356.041,494.624,338.965,484.136,328.473z" />
                </g>
            </g>
        </svg>';

        $cartProduct = session('myCart');
        $cartPrice = session('myCartPrice');
        $cartDomain = session('myCartDomain');
        $count = 0;
        $count_product = 0;
        $count_price = 0;
        $count_domain = 0;

        if (!empty($cartProduct)){
        $count_product = count($cartProduct);
        }
        if (!empty($cartPrice)){
        $count_price = count($cartPrice);
        }
        if (!empty($cartDomain)){
        $count_domain = count($cartDomain);
        }

        $count = $count_product + $count_price + $count_domain;

        @endphp
        <input class="count_cart" value="{{$count}}" type="hidden">

        @yield('content')
        @include('frontend.components.footer')
        @include('frontend.components.horizontal-sidebar')
        @include('frontend.search-popup')
        {{--@include('frontend.popup-livechat')--}}

        @include('frontend.modal')
        @include('frontend.temp_global')

        <a class="scrollToTop" href="#" title="Đi đến đầu trang">
            {!!$svg_toTop!!}
        </a>
    </div>
    <!-- {{-- Cart Success --}} -->
    <a href="{{route('cart')}}" class="cart-success" style="display:block !important;">
        <div class="message">Thêm thành công vào giỏ hàng</div>
    </a>
    <!-- <script src="{{asset('assets/frontend/js/bootstrap.bundle.min.js')}}"></script> -->
    <!-- All Plugins Js -->
    <script src="{{asset('assets/frontend/js/plugins.js')}}"></script>
    <!-- Main JS -->
    <script defer src="{{asset('assets/frontend/js/main.js')}}"></script>
    <script defer src="{{asset('assets/frontend/js/cart.js')}}"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script defer src="https://sp.zalo.me/plugins/sdk.js"></script>
    <script src="{{asset('assets/frontend/js/js-item/custom.js')}}"></script>

    {!!$config['script_in_before_close_body_tag']!!}
    @stack("myscript")
    @auth
    @inject('controller', 'App\Http\Controllers\Cms\AdminController')
    {{$controller->renderAdminbar()}}
    @endauth
    <div id="loader" style="display: none;">
        <div class="loading">
            <div></div>
        </div>
    </div>
    <script>
        $(document).ready(function (){
        $('.box-loader').fadeOut();
    });
    </script>
</body>

</html>