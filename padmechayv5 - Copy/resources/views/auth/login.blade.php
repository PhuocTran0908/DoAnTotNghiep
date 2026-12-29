<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->
<head>
    <!--begin::Base Path (base relative path for assets of this page) -->
    <base href="../../../../">
    <!--end::Base Path -->
    <meta charset="utf-8"/>
    <title>ClickCMS | Login</title>
    <meta name="description" content="Login">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--begin::Fonts -->
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
    <script>
    //var base_url = "";
        WebFont.load({
            google: {
                "families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700"]
            },
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!--end::Fonts -->

    <!--begin::Page Custom Styles(used by this page) -->
    <link href="assets/cms/css/demo1/pages/general/login/login-6.css" rel="stylesheet" type="text/css"/>

    <!--end::Page Custom Styles -->

    <!--begin:: Global Mandatory Vendors -->
    <link href="assets/cms/vendors/general/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet"
          type="text/css"/>

    <!--end:: Global Mandatory Vendors -->

    <!--begin:: Global Optional Vendors -->
    <link href="assets/cms/vendors/general/tether/dist/css/tether.css" rel="stylesheet" type="text/css"/>


    <link href="assets/cms/vendors/general/animate.css/animate.css" rel="stylesheet" type="text/css"/>

    <link href="assets/cms/vendors/general/socicon/css/socicon.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/vendors/custom/vendors/line-awesome/css/line-awesome.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/vendors/custom/vendors/flaticon/flaticon.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/vendors/custom/vendors/flaticon2/flaticon.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/vendors/general/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet"
          type="text/css"/>

    <!--end:: Global Optional Vendors -->

    <!--begin::Global Theme Styles(used by all pages) -->
    <link href="assets/cms/css/demo1/style.bundle.css" rel="stylesheet" type="text/css"/>

    <!--end::Global Theme Styles -->

    <!--begin::Layout Skins(used by all pages) -->
    <link href="assets/cms/css/demo1/skins/header/base/light.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/css/demo1/skins/header/menu/light.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/css/demo1/skins/brand/dark.css" rel="stylesheet" type="text/css"/>
    <link href="assets/cms/css/demo1/skins/aside/dark.css" rel="stylesheet" type="text/css"/>

    <!--end::Layout Skins -->
    <link rel="shortcut icon" href="{{ asset('assets/frontend/images/favicon.ico') }}"/>
</head>

<!-- end::Head -->

<!-- begin::Body -->
<body class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--fixed kt-subheader--enabled kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading">

<!-- begin:: Page -->
<script type="text/javascript">
    var url_login = '{{route("check.Login")}}';
    var url_forgot = '{{route("forgot")}}';
    var token = "{{ csrf_token() }}";
    var redirect = '{{route("cms")}}';
</script>

<div class="kt-grid kt-grid--ver kt-grid--root">
    <div class="kt-grid kt-grid--hor kt-grid--root  kt-login kt-login--v6 kt-login--signin" id="kt_login">
        <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--desktop kt-grid--ver-desktop kt-grid--hor-tablet-and-mobile">
            <div class="kt-grid__item  kt-grid__item--order-tablet-and-mobile-2  kt-grid kt-grid--hor kt-login__aside">
                <div class="kt-login__wrapper">
                    <div class="kt-login__container">
                        <div class="kt-login__body">
                            <div class="kt-login__logo" style="font-size: 30px;">
                                ClickCMS
                            </div>
                            <div class="kt-login__signin">
                                {{-- <div class="kt-login__head">
                                    <h3 class="kt-login__title">Sign In</h3>
                                </div> --}}
                                <div class="kt-login__form">
                                    <form class="kt-form" id="form_login" action="{{ route('login') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <input class="form-control email-ip" type="text" placeholder="Email"
                                                   name="email" value="" autocomplete="off">
                                            @error('email')
                                            <span class="form-text mess-error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <input class="form-control form-control-last pwd-ip" type="password"
                                                   placeholder="Password" name="password" value="">
                                                   <?php $countErrPass = 0; ?>
                                            @error('password')
                                            <span class="form-text mess-error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <span class="form-text mess-error"></span>
                                        <div class="kt-login__extra">
                                            <label class="kt-checkbox">
                                                <input type="checkbox" name="remember" checked> Remember me.
                                                <span></span>
                                            </label>
                                            <a href=":javascript;" id="kt_login_forgot">Forget Password ?</a>
                                        </div>
                                        <div class="kt-login__actions">
                                            <button id="kt_login_signin_submit" type="button"
                                                    class="btn btn-brand btn-pill btn-elevate kt-spinner--brand kt-spinner--v2 signin_submit">Sign In
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="kt-login__forgot">
                                <div class="kt-login__form">
                                    <form class="kt-form" id="form_forgot" action="{{ route('forgot') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <input class="form-control email-ip" type="text" placeholder="Nhập email đã đăng ký"
                                                   name="email" value="" autocomplete="off">
                                            <span class="form-text mess-error text-danger"></span>
                                        </div>
                                        <div class="kt-login__actions">
                                            <button id="kt_login_forgot_cancel" type="button"
                                                    class="btn kt-spinner--brand kt-spinner--v2 btn-pill btn-elevate">Trở lại
                                            </button>
                                            <button id="" type="button"
                                                    class="btn kt-spinner--brand kt-spinner--v2 btn-brand btn-pill btn-elevate forgot_submit">Gửi
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-grid__item kt-grid__item--fluid kt-grid__item--center kt-grid kt-grid--ver kt-login__content"
                 style="background-position: center;background-image: url('{{ asset('assets/cms/media/bg/background-login.jpg') }}');">
            </div>
        </div>
    </div>
</div>

<!--begin:: Global Mandatory Vendors -->
<script src="assets/cms/vendors/general/jquery/dist/jquery.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/popper.js/dist/umd/popper.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/js-cookie/src/js.cookie.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/moment/min/moment.min.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/tooltip.js/dist/umd/tooltip.min.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/perfect-scrollbar/dist/perfect-scrollbar.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/sticky-js/dist/sticky.min.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/wnumb/wNumb.js" type="text/javascript"></script>

<!--end:: Global Mandatory Vendors -->

<!--begin:: Global Optional Vendors -->

<script src="assets/cms/vendors/general/jquery-validation/dist/jquery.validate.js" type="text/javascript"></script>
<script src="assets/cms/vendors/general/jquery-validation/dist/additional-methods.js" type="text/javascript"></script>
<script src="assets/cms/vendors/custom/js/vendors/jquery-validation.init.js" type="text/javascript"></script>


<!--end:: Global Optional Vendors -->

<!--begin::Global Theme Bundle(used by all pages) -->
<script src="assets/cms/js/demo1/scripts.bundle.js" type="text/javascript"></script>

<!--end::Global Theme Bundle -->

<!--begin::Page Scripts(used by this page) -->
<script src="assets/cms/js/demo1/pages/login/login-general.js" type="text/javascript"></script>

<!--end::Page Scripts -->
</body>

<!-- end::Body -->
</html>
