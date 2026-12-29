@php

    $show_schema = false;
    $active_schema = '';
    if (
        strpos($_SERVER['REQUEST_URI'], 'cms/config/list-schema') != -1 ||
        strpos($_SERVER['REQUEST_URI'], 'cms/config/create-schema') != -1
    ) {
        $active_schema = 'kt-menu__item--open';
    }

    $active_galleryImg =
        strpos($_SERVER['REQUEST_URI'], 'cms/gallery') > 0 && $_GET['type'] == 'image' ? 'kt-menu__item--active' : '';
    $display_galleryImg =
        strpos($_SERVER['REQUEST_URI'], 'cms/gallery') > 0 && $_GET['type'] == 'image'
            ? 'display:
block'
            : 'display: none';

    $active_galleryVideo =
        strpos($_SERVER['REQUEST_URI'], 'cms/gallery') > 0 && $_GET['type'] == 'video' ? 'kt-menu__item--active' : '';
    $display_galleryVideo =
        strpos($_SERVER['REQUEST_URI'], 'cms/gallery') > 0 && $_GET['type'] == 'video'
            ? 'display:
block'
            : 'display: none';

    $active_media_editor = isset($_GET['layout']) && $_GET['layout'] == 'intro_editor' ? 'kt-menu__item--active' : '';
    $display_media_editor =
        isset($_GET['layout']) && $_GET['layout'] == 'intro_editor'
            ? 'display: block'
            : 'display:
none';

    $active_media = isset($_GET['layout']) && $_GET['layout'] == 'intro' ? 'kt-menu__item--active' : '';
    $display_media = isset($_GET['layout']) && $_GET['layout'] == 'intro' ? 'display: block' : 'display: none';

    $active_price = isset($_GET['layout']) && $_GET['layout'] == 'price' ? 'kt-menu__item--active' : '';
    $display_price = isset($_GET['layout']) && $_GET['layout'] == 'price' ? 'display: block' : 'display: none';

    $active_commit = isset($_GET['layout']) && $_GET['layout'] == 'commit' ? 'kt-menu__item--active' : '';
    $display_commit = isset($_GET['layout']) && $_GET['layout'] == 'commit' ? 'display: block' : 'display: none';

    $active_thanks = isset($_GET['layout']) && $_GET['layout'] == 'thanks' ? 'kt-menu__item--active' : '';
    $display_thanks = isset($_GET['layout']) && $_GET['layout'] == 'thanks' ? 'display: block' : 'display: none';

    $active_mission = isset($_GET['layout']) && $_GET['layout'] == 'mission' ? 'kt-menu__item--active' : '';
    $display_mission = isset($_GET['layout']) && $_GET['layout'] == 'mission' ? 'display: block' : 'display: none';

    $active_detailPro = isset($_GET['layout']) && $_GET['layout'] == 'cta' ? 'kt-menu__item--active' : '';
    $display_detailPro = isset($_GET['layout']) && $_GET['layout'] == 'cta' ? 'display: block' : 'display: none';

    $active_moduleList = isset($_GET['layout']) ? 'kt-menu__item--active' : '';

    $active_doitac = $active_customer_list = $active_history = $active_benefits = $active_features = $active_coresvalue = $active_warranty = $active_product = $active_news = $active_gallery = $active_domain = $active_bannerSlider = $active_bannerCat = $active_statistic = $active_afterSaler = $active_customer = $active_catHot = $active_showcase =
        '';

    $display_doitac = $display_customer_list = $display_history = $display_benefits = $display_features = $display_coresvalue = $display_warranty = $display_product = $display_news = $display_gallery = $display_domain = $display_bannerSlider = $display_bannerCat = $display_statistic = $display_afterSaler = $display_customer = $display_catHot = $display_showcase =
        'display: none';

    if (isset($_GET['layout']) && $_GET['layout'] == 'slides') {
        if (isset($_GET['subtype'])) {
            switch ($_GET['subtype']) {
                case 'domain':
                    $active_domain = 'kt-menu__item--active';
                    $display_domain = 'display: block';
                    break;

                case 'banner':
                    $active_bannerSlider = 'kt-menu__item--active';
                    $display_bannerSlider = 'display: block';
                    break;

                case 'banner-category':
                    $active_bannerCat = 'kt-menu__item--active';
                    $display_bannerCat = 'display: block';
                    break;

                case 'statistic':
                    $active_statistic = 'kt-menu__item--active';
                    $display_statistic = 'display: block';
                    break;

                case 'after-sale':
                    $active_afterSaler = 'kt-menu__item--active';
                    $display_afterSaler = 'display: block';
                    break;

                case 'partner':
                    $active_doitac = 'kt-menu__item--active';
                    $display_doitac = 'display: block';
                    break;

                case 'customer_list':
                    $active_customer_list = 'kt-menu__item--active';
                    $display_customer_list = 'display: block';
                    break;

                case 'customer':
                    $active_customer = 'kt-menu__item--active';
                    $display_customer = 'display: block';
                    break;

                case 'category':
                    $active_catHot = 'kt-menu__item--active';
                    $display_catHot = 'display: block';
                    break;

                case 'history':
                    $active_history = 'kt-menu__item--active';
                    $display_history = 'display: block';
                    break;

                case 'benefits':
                    $active_benefits = 'kt-menu__item--active';
                    $display_benefits = 'display: block';
                    break;

                case 'features':
                    $active_features = 'kt-menu__item--active';
                    $display_features = 'display: block';
                    break;

                case 'cores_value':
                    $active_coresvalue = 'kt-menu__item--active';
                    $display_coresvalue = 'display: block';
                    break;

                case 'warranty':
                    $active_warranty = 'kt-menu__item--active';
                    $display_warranty = 'display: block';
                    break;

                case 'showcase':
                    $active_showcase = 'kt-menu__item--active';
                    $display_showcase = 'display: block';
                    break;

                default:
                    # code...
                    break;
            }
        } else {
            switch ($_GET['type']) {
                case 'price':
                    $active_price = 'kt-menu__item--active';
                    $display_price = 'display: block';
                    break;
                case 'product':
                    $active_product = 'kt-menu__item--active';
                    $display_product = 'display: block';
                    break;
                case 'post':
                    $active_news = 'kt-menu__item--active';
                    $display_news = 'display: block';
                    break;
                case 'gallery':
                    $active_gallery = 'kt-menu__item--active';
                    $display_gallery = 'display: block';
                    break;
                case 'commit':
                    $active_commit = 'kt-menu__item--active';
                    $display_commit = 'display: block';
                    break;
                case 'thanks':
                    $active_thanks = 'kt-menu__item--active';
                    $display_thanks = 'display: block';
                    break;
                case 'mission':
                    $active_mission = 'kt-menu__item--active';
                    $display_mission = 'display: block';
                    break;

                default:
                    # code...
                    break;
            }
        }
    }

@endphp

<div class="kt-aside-menu-wrapper kt-grid__item kt-grid__item--fluid" id="kt_aside_menu_wrapper">
    <div id="kt_aside_menu" class="kt-aside-menu " data-ktmenu-vertical="1" data-ktmenu-scroll="1"
        data-ktmenu-dropdown-timeout="500">
        <ul class="kt-menu__nav ">
            @can('dashboard')
                <li class="kt-menu__item  {{ Request::is('cms') ? 'kt-menu__item--active' : '' }}" aria-haspopup="true">
                    <a href="{{ route('cms') }}" class="kt-menu__link ">
                        <span class="kt-menu__link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <polygon id="Bound" points="0 0 24 0 24 24 0 24" />
                                    <path
                                        d="M12.9336061,16.072447 L19.36,10.9564761 L19.5181585,10.8312381 C20.1676248,10.3169571 20.2772143,9.3735535 19.7629333,8.72408713 C19.6917232,8.63415859 19.6104327,8.55269514 19.5206557,8.48129411 L12.9336854,3.24257445 C12.3871201,2.80788259 11.6128799,2.80788259 11.0663146,3.24257445 L4.47482784,8.48488609 C3.82645598,9.00054628 3.71887192,9.94418071 4.23453211,10.5925526 C4.30500305,10.6811601 4.38527899,10.7615046 4.47382636,10.8320511 L4.63,10.9564761 L11.0659024,16.0730648 C11.6126744,16.5077525 12.3871218,16.5074963 12.9336061,16.072447 Z"
                                        id="Shape" fill="#000000" fill-rule="nonzero" />
                                    <path
                                        d="M11.0563554,18.6706981 L5.33593024,14.122919 C4.94553994,13.8125559 4.37746707,13.8774308 4.06710397,14.2678211 C4.06471678,14.2708238 4.06234874,14.2738418 4.06,14.2768747 L4.06,14.2768747 C3.75257288,14.6738539 3.82516916,15.244888 4.22214834,15.5523151 C4.22358765,15.5534297 4.2250303,15.55454 4.22647627,15.555646 L11.0872776,20.8031356 C11.6250734,21.2144692 12.371757,21.2145375 12.909628,20.8033023 L19.7677785,15.559828 C20.1693192,15.2528257 20.2459576,14.6784381 19.9389553,14.2768974 C19.9376429,14.2751809 19.9363245,14.2734691 19.935,14.2717619 L19.935,14.2717619 C19.6266937,13.8743807 19.0546209,13.8021712 18.6572397,14.1104775 C18.654352,14.112718 18.6514778,14.1149757 18.6486172,14.1172508 L12.9235044,18.6705218 C12.377022,19.1051477 11.6029199,19.1052208 11.0563554,18.6706981 Z"
                                        id="Path" fill="#000000" opacity="0.3" />
                                </g>
                            </svg>
                        </span>
                        <span class="kt-menu__link-text">Bảng điều khiển</span>
                    </a>
                </li>
            @endcan

            @can('contact')
                <li class="kt-menu__item {{ Request::is('cms/contact') ? 'kt-menu__item--active' : '' }}"
                    aria-haspopup="true">
                    <a href="{{ route('contact.list') }}" class="kt-menu__link ">
                        <span class="kt-menu__link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                    <circle id="Combined-Shape" fill="#000000" opacity="0.3" cx="12" cy="12"
                                        r="10" />
                                    <path
                                        d="M12,11 C10.8954305,11 10,10.1045695 10,9 C10,7.8954305 10.8954305,7 12,7 C13.1045695,7 14,7.8954305 14,9 C14,10.1045695 13.1045695,11 12,11 Z M7.00036205,16.4995035 C7.21569918,13.5165724 9.36772908,12 11.9907452,12 C14.6506758,12 16.8360465,13.4332455 16.9988413,16.5 C17.0053266,16.6221713 16.9988413,17 16.5815,17 L7.4041679,17 C7.26484009,17 6.98863236,16.6619875 7.00036205,16.4995035 Z"
                                        id="Combined-Shape" fill="#000000" opacity="0.3" />
                                </g>
                            </svg>
                        </span>
                        <span class="kt-menu__link-text">Khách hàng liên hệ</span>
                    </a>
                </li>
            @endcan

            @can('contact')
                <li class="kt-menu__item {{ Request::is('cms/order') ? 'kt-menu__item--active' : '' }}"
                    aria-haspopup="true">
                    <a href="{{ route('order.list') }}" class="kt-menu__link ">
                        <span class="kt-menu__link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                    <circle id="Combined-Shape" fill="#000000" opacity="0.3" cx="12" cy="12"
                                        r="10" />
                                    <path
                                        d="M12,11 C10.8954305,11 10,10.1045695 10,9 C10,7.8954305 10.8954305,7 12,7 C13.1045695,7 14,7.8954305 14,9 C14,10.1045695 13.1045695,11 12,11 Z M7.00036205,16.4995035 C7.21569918,13.5165724 9.36772908,12 11.9907452,12 C14.6506758,12 16.8360465,13.4332455 16.9988413,16.5 C17.0053266,16.6221713 16.9988413,17 16.5815,17 L7.4041679,17 C7.26484009,17 6.98863236,16.6619875 7.00036205,16.4995035 Z"
                                        id="Combined-Shape" fill="#000000" opacity="0.3" />
                                </g>
                            </svg>
                        </span>
                        <span class="kt-menu__link-text">Đơn hàng</span>
                    </a>
                </li>
            @endcan

            @if (auth()->user()->can('view news') ||
                    auth()->user()->can('view libimage') ||
                    auth()->user()->can('view
                        libvideo'))
                <li class="kt-menu__section ">
                    <h4 class="kt-menu__section-text">Quản lý Nội dung</h4>
                    <i class="kt-menu__section-icon flaticon-more-v2"></i>
                </li>
                @can('view news')
                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                        data-ktmenu-submenu-toggle="hover">
                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24"></rect>
                                        <path
                                            d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z"
                                            id="Combined-Shape" fill="#000000"></path>
                                        <rect id="Rectangle-Copy-2" fill="#000000" opacity="0.3"
                                            transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519) "
                                            x="16.3255682" y="2.94551858" width="3" height="18" rx="1">
                                        </rect>
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Bài viết</span>
                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="kt-menu__submenu ">
                            <span class="kt-menu__arrow"></span>
                            <ul class="kt-menu__subnav">
                                <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span class="kt-menu__link">
                                        <span class="kt-menu__link-text">Bài viết</span>
                                    </span>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/post') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('post.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Danh sách bài viết</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/post/create') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('post.create') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Tạo bài viết mới</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan
            @endif

            @can('view category')
                <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                    data-ktmenu-submenu-toggle="hover">
                    <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                        <span class="kt-menu__link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M15.9956071,6 L9,6 C7.34314575,6 6,7.34314575 6,9 L6,15.9956071 C4.70185442,15.9316381 4,15.1706419 4,13.8181818 L4,6.18181818 C4,4.76751186 4.76751186,4 6.18181818,4 L13.8181818,4 C15.1706419,4 15.9316381,4.70185442 15.9956071,6 Z"
                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                    <path
                                        d="M10.1818182,8 L17.8181818,8 C19.2324881,8 20,8.76751186 20,10.1818182 L20,17.8181818 C20,19.2324881 19.2324881,20 17.8181818,20 L10.1818182,20 C8.76751186,20 8,19.2324881 8,17.8181818 L8,10.1818182 C8,8.76751186 8.76751186,8 10.1818182,8 Z"
                                        id="Rectangle-19-Copy-3" fill="#000000" />
                                </g>
                            </svg>
                        </span>
                        <span class="kt-menu__link-text">Quản lý sản phẩm</span>
                        <i class="kt-menu__ver-arrow la la-angle-right"></i>
                    </a>
                    <div class="kt-menu__submenu ">
                        <span class="kt-menu__arrow"></span>
                        <ul class="kt-menu__subnav">
                           
                            <li class="kt-menu__item {{ Request::is('cms/product') ? 'kt-menu__item--active' : '' }}"
                                aria-haspopup="true">
                                <a href="{{ route('product.list') }}" class="kt-menu__link ">
                                    <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                        <span></span>
                                    </i>
                                    <span class="kt-menu__link-text">Danh sách sản phẩm</span>
                                </a>
                            </li>
                          
                            <li class="kt-menu__item {{ Request::is('cms/product/create') ? 'kt-menu__item--active' : '' }}"
                                aria-haspopup="true">
                                <a href="{{ route('product.create') }}" class="kt-menu__link ">
                                    <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                        <span></span>
                                    </i>
                                    <span class="kt-menu__link-text">Tạo sản phẩm</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endcan

            @can('module')
                <li class="kt-menu__section ">
                    <h4 class="kt-menu__section-text">Quản lý Module</h4>
                    <i class="kt-menu__section-icon flaticon-more-v2"></i>
                </li>
                <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                    data-ktmenu-submenu-toggle="hover">
                    <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                        <span class="kt-menu__link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                    <polygon id="Path-15" fill="#000000" opacity="0.3" points="8 20 16 20 12 15" />
                                </g>
                            </svg>
                        </span>
                        <span class="kt-menu__link-text">Quản lý Module</span>
                        <i class="kt-menu__ver-arrow la la-angle-right"></i>
                    </a>
                    <div class="kt-menu__submenu" kt-hidden-height="680">
                        <span class="kt-menu__arrow"></span>
                        <ul class="kt-menu__subnav">
                            {{-- Media giới thiu - intro_editor --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_media_editor }}"
                                aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <rect id="Rectangle-7-Copy" fill="#000000" x="2" y="5" width="13"
                                                    height="14" rx="1.5" />
                                                <rect id="Rectangle-7-Copy-2" fill="#000000" opacity="0.3" x="17" y="5"
                                                    width="5" height="14" rx="1" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Media Giới thiệu</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40"
                                    style=" {{ $display_media_editor }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=intro_editor&subtype=intro_editor') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=intro_editor&subtype=intro_editor') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách</span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=intro_editor&subtype=intro_editor') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=intro_editor&subtype=intro_editor') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Banner Slideshow --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerSlider }}"
                                aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Banner</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerSlider }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=banner') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=banner') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module</span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=banner') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=banner') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Banner Video --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerSlider }}"
                                aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Banner video</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerSlider }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=banner-video') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=banner-video') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module</span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=banner-video') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=banner-video') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Banner - Slider | type normal | subtype banner gallery --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerCat }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Banner thư viện</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerCat }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=banner-gallery') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=banner-gallery') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module
                                                </span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=banner-gallery') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=banner-gallery') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Banner - Slider | type normal | subtype banner menu --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerCat }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Banner menu</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerCat }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=banner-menu') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=banner-menu') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module
                                                </span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=banner-menu') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=banner-menu') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Ku gọi hành động --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_detailPro }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Kêu gọi hành động</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_detailPro }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=cta_form&subtype=cta_form') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=cta_form&&subtype=cta_form') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module
                                                </span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=cta_form&subtype=cta_form') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=cta_form&subtype=cta_form') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Khách hàng đánh giá - Slider | type normal | subtype customer-review --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_doitac }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M12,3 C16.418278,3 20,6.581722 20,11 L20,21 C20,21.5522847 19.5522847,22 19,22 L5,22 C4.44771525,22 4,21.5522847 4,21 L4,11 C4,6.581722 7.581722,3 12,3 Z M9,10 C7.34314575,10 6,11.3431458 6,13 C6,14.6568542 7.34314575,16 9,16 L15,16 C16.6568542,16 18,14.6568542 18,13 C18,11.3431458 16.6568542,10 15,10 L9,10 Z"
                                                    id="Combined-Shape" fill="#000000" />
                                                <path
                                                    d="M15,14 C14.4477153,14 14,13.5522847 14,13 C14,12.4477153 14.4477153,12 15,12 C15.5522847,12 16,12.4477153 16,13 C16,13.5522847 15.5522847,14 15,14 Z M9,14 C8.44771525,14 8,13.5522847 8,13 C8,12.4477153 8.44771525,12 9,12 C9.55228475,12 10,12.4477153 10,13 C10,13.5522847 9.55228475,14 9,14 Z"
                                                    id="Combined-Shape" fill="#000000" opacity="0.3" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Cảm nhận khách hàng</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_doitac }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=customer-review') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=customer-review') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module</span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=customer-review') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=customer-review') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Bài viết xem nhiều , nổi bật , liên quan - Slider type post --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_news }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7.10343995,21.9419885 L6.71653855,8.03551821 C6.70507204,7.62337518 6.86375628,7.22468355 7.15529818,6.93314165 L10.2341093,3.85433055 C10.8198957,3.26854411 11.7696432,3.26854411 12.3554296,3.85433055 L15.4614112,6.9603121 C15.7369117,7.23581259 15.8944065,7.6076995 15.9005637,7.99726737 L16.1199293,21.8765672 C16.1330212,22.7048909 15.4721452,23.3869929 14.6438216,23.4000848 C14.6359205,23.4002097 14.6280187,23.4002721 14.6201167,23.4002721 L8.60285976,23.4002721 C7.79067946,23.4002721 7.12602744,22.7538546 7.10343995,21.9419885 Z"
                                                    id="Path-11" fill="#000000" fill-rule="nonzero"
                                                    transform="translate(11.418039, 13.407631) rotate(-135.000000) translate(-11.418039, -13.407631) " />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Bài viết Mới | Xem Nhiều | Nổi Bật</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_news }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=post') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=post') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module</span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&type=post') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&type=post') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Cam kết --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerSlider }}"
                                aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Cam kết</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerSlider }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=commit') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=commit') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module</span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=commit') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=commit') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Menu - Slider | type normal | subtype menu --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerCat }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Thực đơn</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerCat }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=menu') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=menu') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Thực đơn chi tiết
                                                </span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=special-menu') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=special-menu') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Thực đơn đặc biệt
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- Menu - Slider | type normal | subtype menu --}}
                            <li class="kt-menu__item kt-menu__item--submenu {{ $active_bannerCat }}" aria-haspopup="true"
                                data-ktmenu-submenu-toggle="hover">
                                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                                    id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                <polygon id="Path-15" fill="#000000" opacity="0.3"
                                                    points="8 20 16 20 12 15" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Danh mục nổi bật</span>
                                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                </a>
                                <div class="kt-menu__submenu" kt-hidden-height="40" style="{{ $display_bannerCat }}">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module?layout=slides&type=normal&subtype=menu_home') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.list', 'layout=slides&type=normal&subtype=menu_home') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Danh sách module
                                                </span>
                                            </a>
                                        </li>
                                        <li class="kt-menu__item {{ url()->full() == url('cms/module/create?layout=slides&subtype=menu_home') ? 'kt-menu__item--active' : '' }}"
                                            aria-haspopup="true">
                                            <a href="{{ route('module.create', 'layout=slides&subtype=menu_home') }}"
                                                class="kt-menu__link ">
                                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                    <span></span>
                                                </i>
                                                <span class="kt-menu__link-text">Tạo module</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            {{-- Danh sách module --}}
                            <li class="kt-menu__item {{ $active_moduleList }}" aria-haspopup="true">
                                <a href="{{ route('module.list') }}" class="kt-menu__link ">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect id="bound" x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M12.7442084,3.27882877 L19.2473374,6.9949025 C19.7146999,7.26196679 20.003129,7.75898194 20.003129,8.29726722 L20.003129,15.7027328 C20.003129,16.2410181 19.7146999,16.7380332 19.2473374,17.0050975 L12.7442084,20.7211712 C12.2830594,20.9846849 11.7169406,20.9846849 11.2557916,20.7211712 L4.75266256,17.0050975 C4.28530007,16.7380332 3.99687097,16.2410181 3.99687097,15.7027328 L3.99687097,8.29726722 C3.99687097,7.75898194 4.28530007,7.26196679 4.75266256,6.9949025 L11.2557916,3.27882877 C11.7169406,3.01531506 12.2830594,3.01531506 12.7442084,3.27882877 Z M12,14.5 C13.3807119,14.5 14.5,13.3807119 14.5,12 C14.5,10.6192881 13.3807119,9.5 12,9.5 C10.6192881,9.5 9.5,10.6192881 9.5,12 C9.5,13.3807119 10.6192881,14.5 12,14.5 Z"
                                                    id="Combined-Shape" fill="#000000" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Danh sách Module</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endcan

            @php
                $url_cta = url('/') . '/cms/cta';
            @endphp
            <li class="kt-menu__item {{ Request::is('cms/cta') ? 'kt-menu__item--active' : '' }}"
                aria-haspopup="true">
                <a href="{{ $url_cta }}" target="_blank" class="kt-menu__link ">
                    <i class="kt-menu__link-bullet kt-menu__link-bullet--dot"><span></span></i>
                    <span class="kt-menu__link-text">Quản lý CTA</span>
                </a>
            </li>

            @if (auth()->user()->can('config website') ||
                    auth()->user()->can('view category') ||
                    auth()->user()->can('view landingpage') ||
                    auth()->user()->can('view contact') ||
                    auth()->user()->can('view
                        menu') ||
                    auth()->user()->can('view website') ||
                    auth()->user()->can('view user'))
                <li class="kt-menu__section ">
                    <h4 class="kt-menu__section-text">Quản lý Website</h4>
                    <i class="kt-menu__section-icon flaticon-more-v2"></i>
                </li>
                @can('view menu')
                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                        data-ktmenu-submenu-toggle="hover">
                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                    class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24" />
                                        <rect id="Rectangle-20" fill="#000000" x="4" y="5" width="16" height="3"
                                            rx="1.5" />
                                        <path
                                            d="M5.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 Z M5.5,10 L18.5,10 C19.3284271,10 20,10.6715729 20,11.5 C20,12.3284271 19.3284271,13 18.5,13 L5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 Z"
                                            id="Combined-Shape" fill="#000000" opacity="0.3" />
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Quản lý Menu</span>
                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="kt-menu__submenu ">
                            <span class="kt-menu__arrow"></span>
                            <ul class="kt-menu__subnav">
                                <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span class="kt-menu__link">
                                        <span class="kt-menu__link-text">Danh sách menu</span>
                                    </span>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/menu') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('menu.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Danh sách menu</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/menu/create') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('menu.create') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Tạo Menu mới</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item" aria-haspopup="true">
                                    <a href="{{ route('sitemap') }}" target="_blank" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Xem Sitemap</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan
                @can('view category')
                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                        data-ktmenu-submenu-toggle="hover">
                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                    class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M15.9956071,6 L9,6 C7.34314575,6 6,7.34314575 6,9 L6,15.9956071 C4.70185442,15.9316381 4,15.1706419 4,13.8181818 L4,6.18181818 C4,4.76751186 4.76751186,4 6.18181818,4 L13.8181818,4 C15.1706419,4 15.9316381,4.70185442 15.9956071,6 Z"
                                            id="Combined-Shape" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                        <path
                                            d="M10.1818182,8 L17.8181818,8 C19.2324881,8 20,8.76751186 20,10.1818182 L20,17.8181818 C20,19.2324881 19.2324881,20 17.8181818,20 L10.1818182,20 C8.76751186,20 8,19.2324881 8,17.8181818 L8,10.1818182 C8,8.76751186 8.76751186,8 10.1818182,8 Z"
                                            id="Rectangle-19-Copy-3" fill="#000000" />
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Quản lý danh mục</span>
                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="kt-menu__submenu ">
                            <span class="kt-menu__arrow"></span>
                            <ul class="kt-menu__subnav">
                                <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span class="kt-menu__link">
                                        <span class="kt-menu__link-text">Danh sách danh mục</span>
                                    </span>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/category') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('category.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Danh sách danh mục</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/category/types') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true" style="display: none;">
                                    <a href="{{ route('category.type.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Loại danh mục</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/category/create') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('category.create') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Tạo danh mục</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan
                @can('view landingpage')
                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                        data-ktmenu-submenu-toggle="hover">
                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                    class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                            id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                        <polygon id="Path-15" fill="#000000" opacity="0.3"
                                            points="8 20 16 20 12 15" />
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Quản lý Landing Page</span>
                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="kt-menu__submenu ">
                            <span class="kt-menu__arrow"></span>
                            <ul class="kt-menu__subnav">
                                <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span class="kt-menu__link">
                                        <span class="kt-menu__link-text">Danh Sách Landing Page</span>
                                    </span>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/page') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('page.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Danh Sách Landing Page</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/page/create') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('page.create') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Tạo Landing Page</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan
                @can('config contact')
                    <li class="kt-menu__item {{ Request::is('cms/config/contact') ? 'kt-menu__item--active' : '' }}"
                        aria-haspopup="true">
                        <a href="{{ route('config.contact') }}" class="kt-menu__link ">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                    class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M6,2 L18,2 C19.6568542,2 21,3.34314575 21,5 L21,19 C21,20.6568542 19.6568542,22 18,22 L6,22 C4.34314575,22 3,20.6568542 3,19 L3,5 C3,3.34314575 4.34314575,2 6,2 Z M12,11 C13.1045695,11 14,10.1045695 14,9 C14,7.8954305 13.1045695,7 12,7 C10.8954305,7 10,7.8954305 10,9 C10,10.1045695 10.8954305,11 12,11 Z M7.00036205,16.4995035 C6.98863236,16.6619875 7.26484009,17 7.4041679,17 C11.463736,17 14.5228466,17 16.5815,17 C16.9988413,17 17.0053266,16.6221713 16.9988413,16.5 C16.8360465,13.4332455 14.6506758,12 11.9907452,12 C9.36772908,12 7.21569918,13.5165724 7.00036205,16.4995035 Z"
                                            id="Combined-Shape" fill="#000000" />
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Quản lý Trang Liên Hệ</span>
                        </a>
                    </li>
                @endcan
                @can('view menu')
                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                        data-ktmenu-submenu-toggle="hover">
                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                    class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24" />
                                        <rect id="Rectangle-20" fill="#000000" x="4" y="5" width="16" height="3"
                                            rx="1.5" />
                                        <path
                                            d="M5.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 Z M5.5,10 L18.5,10 C19.3284271,10 20,10.6715729 20,11.5 C20,12.3284271 19.3284271,13 18.5,13 L5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 Z"
                                            id="Combined-Shape" fill="#000000" opacity="0.3" />
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Quản lý Footer</span>
                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="kt-menu__submenu ">
                            <span class="kt-menu__arrow"></span>
                            <ul class="kt-menu__subnav">
                                <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                                    <span class="kt-menu__link">
                                        <span class="kt-menu__link-text">Danh sách Footer</span>
                                    </span>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/footer') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('footer.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Danh sách Footer</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/footer/create') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('footer.create') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Tạo Footer mới</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/edit/1') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('payment.edit', 1) }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Phương thức thanh toán</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                @can('config website')
                    <li class="kt-menu__section ">
                        <h4 class="kt-menu__section-text">Cấu hình Website</h4>
                        <i class="kt-menu__section-icon flaticon-more-v2"></i>
                    </li>

                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu {{ $active_schema }}"
                        aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                            <span class="kt-menu__link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                    class="kt-svg-icon">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect id="bound" x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M7,15 C7.55228475,15 8,15.4477153 8,16 C8,16.5522847 7.55228475,17 7,17 L6,17 C4.34314575,17 3,15.6568542 3,14 L3,7 C3,5.34314575 4.34314575,4 6,4 L18,4 C19.6568542,4 21,5.34314575 21,7 L21,14 C21,15.6568542 19.6568542,17 18,17 L17,17 C16.4477153,17 16,16.5522847 16,16 C16,15.4477153 16.4477153,15 17,15 L18,15 C18.5522847,15 19,14.5522847 19,14 L19,7 C19,6.44771525 18.5522847,6 18,6 L6,6 C5.44771525,6 5,6.44771525 5,7 L5,14 C5,14.5522847 5.44771525,15 6,15 L7,15 Z"
                                            id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                        <polygon id="Path-15" fill="#000000" opacity="0.3"
                                            points="8 20 16 20 12 15" />
                                    </g>
                                </svg>
                            </span>
                            <span class="kt-menu__link-text">Cấu hình website</span>
                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                        </a>
                        <div class="kt-menu__submenu ">
                            <span class="kt-menu__arrow"></span>
                            <ul class="kt-menu__subnav">
                                <li class="kt-menu__item" aria-haspopup="true">
                                    <a href="{{ route('cms') . '/laravel-filemanager?type=image' }}" target="_blank"
                                        class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                        id="Combined-Shape" fill="#000000" opacity="0.3" />
                                                    <path
                                                        d="M10.782158,17.5100514 L15.1856088,14.5000448 C15.4135806,14.3442132 15.4720618,14.0330791 15.3162302,13.8051073 C15.2814587,13.7542388 15.2375842,13.7102355 15.1868178,13.6753149 L10.783367,10.6463273 C10.5558531,10.489828 10.2445489,10.5473967 10.0880496,10.7749107 C10.0307022,10.8582806 10,10.9570884 10,11.0582777 L10,17.097272 C10,17.3734143 10.2238576,17.597272 10.5,17.597272 C10.6006894,17.597272 10.699033,17.566872 10.782158,17.5100514 Z"
                                                        id="Path-10" fill="#000000" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Quản lý Ảnh & Tài liệu</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview/logo') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overview', 'logo') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <polygon id="Shape" points="0 0 24 0 24 24 0 24" />
                                                    <path
                                                        d="M6,5 L18,5 C19.6568542,5 21,6.34314575 21,8 L21,17 C21,18.6568542 19.6568542,20 18,20 L6,20 C4.34314575,20 3,18.6568542 3,17 L3,8 C3,6.34314575 4.34314575,5 6,5 Z M5,17 L14,17 L9.5,11 L5,17 Z M16,14 C17.6568542,14 19,12.6568542 19,11 C19,9.34314575 17.6568542,8 16,8 C14.3431458,8 13,9.34314575 13,11 C13,12.6568542 14.3431458,14 16,14 Z"
                                                        id="Rectangle-25" fill="#000000" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Logo Website</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview#logo_tab') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.contact') . '#social_tab' }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <polygon id="Shape" points="0 0 24 0 24 24 0 24" />
                                                    <path
                                                        d="M6,5 L18,5 C19.6568542,5 21,6.34314575 21,8 L21,17 C21,18.6568542 19.6568542,20 18,20 L6,20 C4.34314575,20 3,18.6568542 3,17 L3,8 C3,6.34314575 4.34314575,5 6,5 Z M5,17 L14,17 L9.5,11 L5,17 Z M16,14 C17.6568542,14 19,12.6568542 19,11 C19,9.34314575 17.6568542,8 16,8 C14.3431458,8 13,9.34314575 13,11 C13,12.6568542 14.3431458,14 16,14 Z"
                                                        id="Rectangle-25" fill="#000000" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Logo Mạng Xã Hội</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview/header') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overview', 'header') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                    <rect id="Rectangle-28" fill="#000000" opacity="0.3"
                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                        x="11" y="4" width="2" height="16" rx="1" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Chèn Code Header</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview/body') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overview', 'body') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                    <rect id="Rectangle-28" fill="#000000" opacity="0.3"
                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                        x="11" y="4" width="2" height="16" rx="1" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Chèn Code Body</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview/footer') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overview', 'footer') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                    <rect id="Rectangle-28" fill="#000000" opacity="0.3"
                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                        x="11" y="4" width="2" height="16" rx="1" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Chèn Code Footer</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview-rbsite/robot') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overviewRobot', 'robot') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                    <rect id="Rectangle-28" fill="#000000" opacity="0.3"
                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                        x="11" y="4" width="2" height="16" rx="1" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Robot.txt</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ Request::is('cms/config/overview-rbsite/sitemap') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overviewRobot', 'sitemap') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero" />
                                                    <rect id="Rectangle-28" fill="#000000" opacity="0.3"
                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                        x="11" y="4" width="2" height="16" rx="1" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Sitemap.xml</span>
                                    </a>
                                </li>
                                @if ($show_schema == true)
                                    <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                                        data-ktmenu-submenu-toggle="hover">
                                        <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                            <span class="kt-menu__link-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                    height="24px" viewBox="0 0 24 24" version="1.1"
                                                    class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none"
                                                        fill-rule="evenodd">
                                                        <polygon id="Shape" points="0 0 24 0 24 24 0 24" />
                                                        <path
                                                            d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                                            id="Mask" fill="#000000" fill-rule="nonzero"
                                                            opacity="0.3" />
                                                        <path
                                                            d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                                            id="Mask-Copy" fill="#000000" fill-rule="nonzero" />
                                                    </g>
                                                </svg>
                                            </span>
                                            <span class="kt-menu__link-text">Quản lý Schema</span>
                                            <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                        </a>
                                        <div class="kt-menu__submenu" kt-hidden-height="40">
                                            <span class="kt-menu__arrow"></span>
                                            <ul class="kt-menu__subnav">
                                                <li class="kt-menu__item {{ Request::is('cms/config/list-schema') ? 'kt-menu__item--active' : '' }}"
                                                    aria-haspopup="true">
                                                    <a href="{{ route('config.schema') }}" class="kt-menu__link ">
                                                        <span class="kt-menu__link-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                width="24px" height="24px" viewBox="0 0 24 24"
                                                                version="1.1" class="kt-svg-icon">
                                                                <g stroke="none" stroke-width="1" fill="none"
                                                                    fill-rule="evenodd">
                                                                    <rect id="bound" x="0" y="0" width="24"
                                                                        height="24" />
                                                                    <path
                                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                                        id="Combined-Shape" fill="#000000"
                                                                        fill-rule="nonzero" />
                                                                    <rect id="Rectangle-28" fill="#000000"
                                                                        opacity="0.3"
                                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                                        x="11" y="4" width="2" height="16"
                                                                        rx="1" />
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <span class="kt-menu__link-text">Schema</span>
                                                    </a>
                                                </li>
                                                <li class="kt-menu__item {{ Request::is('cms/config/create-schema') ? 'kt-menu__item--active' : '' }}"
                                                    aria-haspopup="true">
                                                    <a href="{{ route('config.schema.create') }}"
                                                        class="kt-menu__link ">
                                                        <span class="kt-menu__link-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                width="24px" height="24px" viewBox="0 0 24 24"
                                                                version="1.1" class="kt-svg-icon">
                                                                <g stroke="none" stroke-width="1" fill="none"
                                                                    fill-rule="evenodd">
                                                                    <rect id="bound" x="0" y="0" width="24"
                                                                        height="24" />
                                                                    <path
                                                                        d="M17.2718029,8.68536757 C16.8932864,8.28319382 16.9124644,7.65031935 17.3146382,7.27180288 C17.7168119,6.89328641 18.3496864,6.91246442 18.7282029,7.31463817 L22.7282029,11.5646382 C23.0906029,11.9496882 23.0906029,12.5503176 22.7282029,12.9353676 L18.7282029,17.1853676 C18.3496864,17.5875413 17.7168119,17.6067193 17.3146382,17.2282029 C16.9124644,16.8496864 16.8932864,16.2168119 17.2718029,15.8146382 L20.6267538,12.2500029 L17.2718029,8.68536757 Z M6.72819712,8.6853647 L3.37324625,12.25 L6.72819712,15.8146353 C7.10671359,16.2168091 7.08753558,16.8496835 6.68536183,17.2282 C6.28318808,17.6067165 5.65031361,17.5875384 5.27179713,17.1853647 L1.27179713,12.9353647 C0.909397125,12.5503147 0.909397125,11.9496853 1.27179713,11.5646353 L5.27179713,7.3146353 C5.65031361,6.91246155 6.28318808,6.89328354 6.68536183,7.27180001 C7.08753558,7.65031648 7.10671359,8.28319095 6.72819712,8.6853647 Z"
                                                                        id="Combined-Shape" fill="#000000"
                                                                        fill-rule="nonzero" />
                                                                    <rect id="Rectangle-28" fill="#000000"
                                                                        opacity="0.3"
                                                                        transform="translate(12.000000, 12.000000) rotate(-345.000000) translate(-12.000000, -12.000000) "
                                                                        x="11" y="4" width="2" height="16"
                                                                        rx="1" />
                                                                </g>
                                                            </svg>
                                                        </span>
                                                        <span class="kt-menu__link-text">Tạo Schema</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                @endif
                                <li class="kt-menu__item {{ Request::is('cms/config/overview/general') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('config.overview', 'general') }}" class="kt-menu__link ">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24" />
                                                    <path
                                                        d="M18.6225,9.75 L18.75,9.75 C19.9926407,9.75 21,10.7573593 21,12 C21,13.2426407 19.9926407,14.25 18.75,14.25 L18.6854912,14.249994 C18.4911876,14.250769 18.3158978,14.366855 18.2393549,14.5454486 C18.1556809,14.7351461 18.1942911,14.948087 18.3278301,15.0846699 L18.372535,15.129375 C18.7950334,15.5514036 19.03243,16.1240792 19.03243,16.72125 C19.03243,17.3184208 18.7950334,17.8910964 18.373125,18.312535 C17.9510964,18.7350334 17.3784208,18.97243 16.78125,18.97243 C16.1840792,18.97243 15.6114036,18.7350334 15.1896699,18.3128301 L15.1505513,18.2736469 C15.008087,18.1342911 14.7951461,18.0956809 14.6054486,18.1793549 C14.426855,18.2558978 14.310769,18.4311876 14.31,18.6225 L14.31,18.75 C14.31,19.9926407 13.3026407,21 12.06,21 C10.8173593,21 9.81,19.9926407 9.81,18.75 C9.80552409,18.4999185 9.67898539,18.3229986 9.44717599,18.2361469 C9.26485393,18.1556809 9.05191298,18.1942911 8.91533009,18.3278301 L8.870625,18.372535 C8.44859642,18.7950334 7.87592081,19.03243 7.27875,19.03243 C6.68157919,19.03243 6.10890358,18.7950334 5.68746499,18.373125 C5.26496665,17.9510964 5.02757002,17.3784208 5.02757002,16.78125 C5.02757002,16.1840792 5.26496665,15.6114036 5.68716991,15.1896699 L5.72635306,15.1505513 C5.86570889,15.008087 5.90431906,14.7951461 5.82064513,14.6054486 C5.74410223,14.426855 5.56881236,14.310769 5.3775,14.31 L5.25,14.31 C4.00735931,14.31 3,13.3026407 3,12.06 C3,10.8173593 4.00735931,9.81 5.25,9.81 C5.50008154,9.80552409 5.67700139,9.67898539 5.76385306,9.44717599 C5.84431906,9.26485393 5.80570889,9.05191298 5.67216991,8.91533009 L5.62746499,8.870625 C5.20496665,8.44859642 4.96757002,7.87592081 4.96757002,7.27875 C4.96757002,6.68157919 5.20496665,6.10890358 5.626875,5.68746499 C6.04890358,5.26496665 6.62157919,5.02757002 7.21875,5.02757002 C7.81592081,5.02757002 8.38859642,5.26496665 8.81033009,5.68716991 L8.84944872,5.72635306 C8.99191298,5.86570889 9.20485393,5.90431906 9.38717599,5.82385306 L9.49484664,5.80114977 C9.65041313,5.71688974 9.7492905,5.55401473 9.75,5.3775 L9.75,5.25 C9.75,4.00735931 10.7573593,3 12,3 C13.2426407,3 14.25,4.00735931 14.25,5.25 L14.249994,5.31450877 C14.250769,5.50881236 14.366855,5.68410223 14.552824,5.76385306 C14.7351461,5.84431906 14.948087,5.80570889 15.0846699,5.67216991 L15.129375,5.62746499 C15.5514036,5.20496665 16.1240792,4.96757002 16.72125,4.96757002 C17.3184208,4.96757002 17.8910964,5.20496665 18.312535,5.626875 C18.7350334,6.04890358 18.97243,6.62157919 18.97243,7.21875 C18.97243,7.81592081 18.7350334,8.38859642 18.3128301,8.81033009 L18.2736469,8.84944872 C18.1342911,8.99191298 18.0956809,9.20485393 18.1761469,9.38717599 L18.1988502,9.49484664 C18.2831103,9.65041313 18.4459853,9.7492905 18.6225,9.75 Z"
                                                        id="Combined-Shape" fill="#000000" fill-rule="nonzero"
                                                        opacity="0.3" />
                                                    <path
                                                        d="M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                                        id="Path" fill="#000000" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Cấu hình Tổng quan</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                data-ktmenu-submenu-toggle="hover">
                <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                    <span class="kt-menu__link-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect id="bound" x="0" y="0" width="24" height="24"></rect>
                                <path
                                    d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z"
                                    id="Combined-Shape" fill="#000000"></path>
                                <rect id="Rectangle-Copy-2" fill="#000000" opacity="0.3"
                                    transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519) "
                                    x="16.3255682" y="2.94551858" width="3" height="18" rx="1">
                                </rect>
                            </g>
                        </svg>
                    </span>
                    <span class="kt-menu__link-text">Quản lý ngôn ngữ</span>
                    <i class="kt-menu__ver-arrow la la-angle-right"></i>
                </a>
                <div class="kt-menu__submenu ">
                    <span class="kt-menu__arrow"></span>
                    <ul class="kt-menu__subnav">
                        <li class="kt-menu__item  kt-menu__item--parent" aria-haspopup="true">
                            <span class="kt-menu__link">
                                <span class="kt-menu__link-text">Quản lý ngôn ngữ</span>
                            </span>
                        </li>
                        <li class="kt-menu__item {{ Request::is('cms/language') ? 'kt-menu__item--active' : '' }}"
                            aria-haspopup="true">
                            <a href="{{ route('language.list') }}" class="kt-menu__link ">
                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                    <span></span>
                                </i>
                                <span class="kt-menu__link-text">Danh sách ngôn ngữ</span>
                            </a>
                        </li>
                        <li class="kt-menu__item {{ Request::is('cms/language/create') ? 'kt-menu__item--active' : '' }}"
                            aria-haspopup="true">
                            <a href="{{ route('language.create') }}" class="kt-menu__link ">
                                <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                    <span></span>
                                </i>
                                <span class="kt-menu__link-text">Tạo ngôn ngữ mới</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

                <li class="kt-menu__item kt-menu-parent kt-menu__item--submenu" aria-haspopup="true"
                    data-ktmenu-submenu-toggle="hover">
                    <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                        <span class="kt-menu__link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                class="kt-svg-icon">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <polygon id="Shape" points="0 0 24 0 24 24 0 24" />
                                    <path
                                        d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                        id="Mask" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                    <path
                                        d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                        id="Mask-Copy" fill="#000000" fill-rule="nonzero" />
                                </g>
                            </svg>
                        </span>
                        <span class="kt-menu__link-text">Quản lý User</span>
                        <i class="kt-menu__ver-arrow la la-angle-right"></i>
                    </a>
                    <div class="kt-menu__submenu" kt-hidden-height="40">
                        <span class="kt-menu__arrow"></span>
                        <ul class="kt-menu__subnav">
                            <li class="kt-menu__item  {{ Request::is('cms/account/infor') ? 'kt-menu__item--active' : '' }}"
                                aria-haspopup="true">
                                <a href="{{ route('account.infor') }}" class="kt-menu__link ">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                            height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none"
                                                fill-rule="evenodd">
                                                <polygon id="Shape" points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                                    id="Mask" fill="#000000" fill-rule="nonzero"
                                                    opacity="0.3"></path>
                                                <path
                                                    d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                                    id="Mask-Copy" fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Thông tin tài khoản</span>
                                </a>
                            </li>
                            <li class="kt-menu__item  {{ Request::is('cms/account/reset-password') ? 'kt-menu__item--active' : '' }}"
                                aria-haspopup="true" style="display:none">
                                <a href="{{ route('account.reset') }}" class="kt-menu__link ">
                                    <span class="kt-menu__link-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                            height="24px" viewBox="0 0 24 24" version="1.1"
                                            class="kt-svg-icon">
                                            <g stroke="none" stroke-width="1" fill="none"
                                                fill-rule="evenodd">
                                                <polygon id="Shape" points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                                    id="Mask" fill="#000000" fill-rule="nonzero"
                                                    opacity="0.3"></path>
                                                <path
                                                    d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                                    id="Mask-Copy" fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="kt-menu__link-text">Đổi mật khẩu</span>
                                </a>
                            </li>

                            @can('view user')
                                <li class="kt-menu__item {{ url()->full() == url('cms/admin') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('admin.list') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Danh sách user</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item {{ url()->full() == url('cms/admin/list') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('admin.create') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Tạo user</span>
                                    </a>
                                </li>
                                <li class="kt-menu__item kt-menu__item--submenu @if (url()->full() == url('cms/admin/list-role') || url()->full() == url('cms/admin/create-role')) kt-menu__item--active @endif"
                                    aria-haspopup="true" data-ktmenu-submenu-toggle="hover">
                                    <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                                        <span class="kt-menu__link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1"
                                                class="kt-svg-icon">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect id="bound" x="0" y="0" width="24" height="24">
                                                    </rect>
                                                    <path
                                                        d="M20.4061385,6.73606154 C20.7672665,6.89656288 21,7.25468437 21,7.64987309 L21,16.4115967 C21,16.7747638 20.8031081,17.1093844 20.4856429,17.2857539 L12.4856429,21.7301984 C12.1836204,21.8979887 11.8163796,21.8979887 11.5143571,21.7301984 L3.51435707,17.2857539 C3.19689188,17.1093844 3,16.7747638 3,16.4115967 L3,7.64987309 C3,7.25468437 3.23273352,6.89656288 3.59386153,6.73606154 L11.5938615,3.18050598 C11.8524269,3.06558805 12.1475731,3.06558805 12.4061385,3.18050598 L20.4061385,6.73606154 Z"
                                                        id="Combined-Shape" fill="#000000" opacity="0.3"></path>
                                                    <polygon id="Combined-Shape-Copy" fill="#000000"
                                                        points="14.9671522 4.22441676 7.5999999 8.31727912 7.5999999 12.9056825 9.5999999 13.9056825 9.5999999 9.49408582 17.25507 5.24126912">
                                                    </polygon>
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="kt-menu__link-text">Quản lý chức vụ</span>
                                        <i class="kt-menu__ver-arrow la la-angle-right"></i>
                                    </a>
                                    <div class="kt-menu__submenu" kt-hidden-height="40"
                                        style="@if (url()->full() == url('cms/admin/list-role') || url()->full() == url('cms/admin/create-role')) display: block; @endif">
                                        <span class="kt-menu__arrow"></span>
                                        <ul class="kt-menu__subnav">
                                            <li class="kt-menu__item {{ url()->full() == url('cms/admin/list-role') ? 'kt-menu__item--active' : '' }}"
                                                aria-haspopup="true">
                                                <a href="{{ route('admin.listRole') }}" class="kt-menu__link ">
                                                    <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                        <span></span>
                                                    </i>
                                                    <span class="kt-menu__link-text">Danh sách chức vụ</span>
                                                </a>
                                            </li>
                                            <li class="kt-menu__item {{ url()->full() == url('cms/admin/create-role') ? 'kt-menu__item--active' : '' }}"
                                                aria-haspopup="true">
                                                <a href="{{ route('admin.createRole') }}" class="kt-menu__link ">
                                                    <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                                        <span></span>
                                                    </i>
                                                    <span class="kt-menu__link-text">Tạo chức vụ</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="kt-menu__item {{ url()->full() == url('cms/admin/create') ? 'kt-menu__item--active' : '' }}"
                                    aria-haspopup="true">
                                    <a href="{{ route('admin.permission') }}" class="kt-menu__link ">
                                        <i class="kt-menu__link-bullet kt-menu__link-bullet--dot">
                                            <span></span>
                                        </i>
                                        <span class="kt-menu__link-text">Phân quyền</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endif
        </ul>
    </div>
</div>
