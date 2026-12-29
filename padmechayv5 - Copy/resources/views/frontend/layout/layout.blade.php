<!doctype html>
<html itemscope itemtype="http://schema.org/WebPage" class="no-js html css_verticalspacer mdl-js" lang="zxx">

<head>
    @php
        $title = $config['seo_title'] ?? $config['name_website'];
        $seo_description = $config['seo_description'] ?? '';
        $seo_key = $config['seo_key'] ?? '';
        $seo_image = $config['logo_header'] ?? '';
        if (isset($config_custom)) {
            $title = !empty($config_custom->meta_title) ? $config_custom->meta_title : $config['seo_title'];
            $seo_description = !empty($config_custom->meta_description)
                ? $config_custom->meta_description
                : $config['seo_description'];
            $seo_key = !empty($config_custom->meta_key) ? $config_custom->meta_key : $config['seo_key'];
            $seo_image = !empty($config_custom->meta_image) ? $config_custom->meta_image : $config['logo_header'];
        }
        $cta_list = App\Models\Cta\Cta_list::orderBy('sort', 'DESC')->get();
    @endphp
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $seo_description }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keyword" content="{{ $seo_key }}">
    <title>{{ $title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicons -->
    @if (!empty($config['favicon']))
        <link rel="shortcut icon" href="{{ $config['favicon'] }}" type="image/x-icon">
        <link rel="apple-touch-icon" href="{{ $config['favicon'] }}">
    @endif
    <!-- Google / Search Engine Tags -->
    <meta itemprop="name" content="{{ $title }}">
    <meta itemprop="description" content="{{ $seo_description }}">
    <meta itemprop="image" content="{{ $seo_image }}">

    <!-- Facebook Meta Tags -->
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $seo_description }}">
    <meta property="og:image" content="{{ $seo_image }}">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="{{ $seo_image }}">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $seo_description }}">
    <meta name="twitter:image" content="{{ $seo_image }}">

    {{-- Start CSS --}}
    <link rel="stylesheet" href="assets/frontend/css/new/compress.css">

    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/new/home.css') }}">-->
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/new/menu.css') }}">-->
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/new/about.css') }}">-->

    <!--<link rel="stylesheet" href="assets/frontend/css/new/events.css">-->
    <!--<link rel="stylesheet" href="assets/frontend/css/new/event-detail.css"> -->
    <!--<link rel="stylesheet" href="assets/frontend/css/new/contact.css">-->
    @stack('mystyle')
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/horizontal-sidebar.css') }}">-->
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/js/scpop-main/scpop/scpop.css') }}">-->
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/new/slide.css') }}">-->
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/new/global.css') }}">-->
    <!--<link rel="stylesheet" href="{{ asset('assets/frontend/css/new/custom.css') }}">-->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/new/responsive.css') }}">
    {{-- End CSS --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
        crossorigin="anonymous"></script>


    {!! $config['script_in_head'] !!}

    <style>
        .cart-success {
            font-weight: 600;
            position: fixed;
            background-color: #FFB500;
            border-radius: 10px;
            padding: 10px 15px;
            top: 75px;
            right: 20px;
            display: flex;
            justify-content: space-between;
            color: #fff !important;
            transition: .2s;
            z-index: 999;
            display: none;
        }
    </style>
</head>

<body class="initialized" data-whatinput="mouse">
    <div id="main-header-wrapper">
        @include('frontend.layout.header')
        @include('frontend.layout.menu-mobile')
    </div>
    @yield('content')
    <a href="{{ route('cart') }}" class="cart-success">
        <div class="message">Thêm thành công vào giỏ hàng</div>
    </a>
    {{-- @include('frontend.layout.contact') --}}
    @include('frontend.layout.footer')
    <a id="buttonu22179" data-sizepolicy="fixed" data-pintopage="page_fluidx" data-content-guid="buttonu22179_content"
        class="Button up transition grpelem shared_content active scrollToTop" href="#" title="Đi n ầu trang">
    </a>

    <script>
        const urlAddToCart = "{{ route('cart.add') }}";

        const urlGetCartComponent = "{{ route('cart.component') }}";

        const urlRemoveCart = "{{ route('cart.remove') }}";
        const urlRemoveCartItem = "{{ route('cart.removeItem') }}";
        const urlUpdateCart = "{{ route('cart.update') }}";
        const urlLanguage = "{{ route('update.language') }}";
    </script>
    <script src="{{ asset('assets/frontend/js/header.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/cart.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/slide.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/script.minify.js') }}"></script>
    {{-- <script src="{{ asset('assets/frontend/js/scpop-main/scpop/scpop.js') }}"></script> --}}
    <script>
        var token_homepage = $('meta[name="csrf-token"]').attr('content');
        window.addEventListener('load', function() {
            scpopLoad('.myGallery');
        });
    </script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script> --}}

    {{-- <script src="{{asset('assets/frontend/js/plugins.js')}}"></script>
    <script defer src="{{asset('assets/frontend/js/main.js')}}"></script>
    <script defer src="{{asset('assets/frontend/js/cart.js')}}"></script>

    <script defer src="https://sp.zalo.me/plugins/sdk.js"></script>
    <script src="{{asset('assets/frontend/js/js-item/custom.js')}}"></script> --}}

    {!! $config['script_in_before_close_body_tag'] !!}
    @stack('myscript')
    {{-- @auth --}}
    @inject('controller', 'App\Http\Controllers\Cms\AdminController')
    @if (!empty($cta_list))
        <div class="show-desktop">
            <div class="tab-fixed-bottom tab-fixed-cta">
                @foreach ($cta_list as $cta)
                    @php
                        $svg_data = !empty($cta->metadata) ? json_decode($cta->metadata) : null;
                        $svg = !empty($svg_data) ? $svg_data->svg : '';
                        $svg_color = !empty($svg_data) ? $svg_data->svg_color : '';
                        $svg_width = !empty($svg_data) ? $svg_data->svg_width : '';
                        $svg_height = !empty($svg_data) ? $svg_data->svg_height : '';
                        $svg_background = !empty($svg_data) ? $svg_data->svg_background : '';

                        $image = $cta->image;
                        $image_title = $cta->image_title;
                        $image_alt = $cta->image_alt;

                        $id = $cta->id;
                        $url = $cta->url;
                        $url_type = $cta->url_type;
                        $url_title = $cta->url_title;

                        $title_lap = $cta->title_lap;
                        $title_color_lap = $cta->title_color_lap;
                        $title_background_lap = $cta->title_background_lap;

                        $type_icon = $cta->type_icon;

                        if ($url_type == 'zalo') {
                            $full_url = 'https://zalo.me/' . $url;
                        } elseif ($url_type == 'hotline') {
                            $full_url = 'tel:' . $url;
                        } else {
                            $full_url = $url;
                        }
                    @endphp
                    @if ($cta->show_lap == true)
                        <a href="{{ $full_url }}" target="_blank" class="item-cm icon-social-cl "
                            data-id="{{ $cta->id }}" data-url="{{ $full_url }}">
                            <div class="block ">
                                <div class="icon" style="padding: 0">
                                    <span class="icon-svg">
                                        <span class="svg"
                                            style="color: {{ $svg_color }};height: {{ $svg_height }};width: {{ $svg_width }};">
                                            @if ($type_icon == 'svg')
                                                {!! $svg !!}
                                            @else
                                                <img style="height: 40px;width: 40px; border-radius: 9999px;"
                                                    src="{{ $image }}" alt="{{ $image_alt }}"
                                                    title="{{ $image_title }}">
                                            @endif
                                        </span>
                                    </span>
                                </div>
                                <div class="desc"
                                    style="color: {{ $title_color_lap }}; background: {{ $title_background_lap }}">
                                    {{ $cta->title_lap }} </div>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="show-mobile">
            <div class="tab-fixed-bottom">
                @foreach ($cta_list as $cta)
                    @php
                        $svg_data = !empty($cta->metadata) ? json_decode($cta->metadata) : null;
                        $svg = !empty($svg_data) ? $svg_data->svg : '';
                        $svg_color = !empty($svg_data) ? $svg_data->svg_color : '';
                        $svg_width = !empty($svg_data) ? $svg_data->svg_width : '';
                        $svg_height = !empty($svg_data) ? $svg_data->svg_height : '';
                        $svg_background = !empty($svg_data) ? $svg_data->svg_background : '';

                        $image = $cta->image;
                        $image_title = $cta->image_title;
                        $image_alt = $cta->image_alt;

                        $id = $cta->id;
                        $url = $cta->url;
                        $url_type = $cta->url_type;
                        $url_title = $cta->url_title;

                        $title_lap = $cta->title_mb;
                        $title_color_lap = $cta->title_color_mb;
                        $title_background_lap = $cta->title_background_mb;

                        $type_icon = $cta->type_icon;

                        if ($url_type == 'zalo') {
                            $full_url = 'https://zalo.me/' . $url;
                        } elseif ($url_type == 'hotline') {
                            $full_url = 'tel:' . $url;
                        } else {
                            $full_url = $url;
                        }
                    @endphp
                    @if ($cta->show_mb == true)
                        <a href="{{ $full_url }}" target="_blank" class="item-cm icon-social-cl "
                            data-id="{{ $cta->id }}" data-url="{{ $full_url }}">
                            <div class="block ">
                                <div class="icon" style="padding: 0">
                                    <span class="icon-svg">
                                        <span
                                            @if ($type_icon != 'svg') style="display: inline-block;width: 40px; height: 40px;background-image: url({{ $image }});background-size: cover;" @endif
                                            class="@if ($type_icon == 'svg') svg @endif"
                                            style="color: {{ $svg_color }};height: {{ $svg_height }};width: {{ $svg_width }};">
                                            @if ($type_icon == 'svg')
                                                {!! $svg !!}
                                            @else
                                                <!--<img width="1px" height="1px" style="width: 60px!important; height: 60px!important;" src="{{ $image }}" alt="{{ $image_alt }}" title="{{ $image_title }}">-->
                                            @endif
                                        </span>
                                    </span>
                                </div>
                                <div class="desc"
                                    style="color: {{ $title_color_lap }}; background: {{ $title_background_lap }}">
                                    {{ $cta->title_lap }} </div>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif


</body>

</html>
