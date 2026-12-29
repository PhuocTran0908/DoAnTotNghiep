@php
    $langSessionID = session('lang') ?? $language_primary->id;

    if (!empty($menu['menu_header'])) {
        $menu_header = json_decode($menu['menu_header']->menu_data, false);
    }

    $svg_down = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 490.688 490.688" style="enable-background:new 0 0 490.688 490.688;height: 10px;width: 10px;"
                                                                                                                                                                                            xml:space="preserve">

                                                                                                                                                                                            <path style="fill:#FFC107;height: 20px;width: 20px;"
                                                                                                                                                                                                d="M472.328,120.529L245.213,347.665L18.098,120.529c-4.237-4.093-10.99-3.975-15.083,0.262  c-3.992,4.134-3.992,10.687,0,14.82l234.667,234.667c4.165,4.164,10.917,4.164,15.083,0l234.667-234.667  c4.237-4.093,4.354-10.845,0.262-15.083c-4.093-4.237-10.845-4.354-15.083-0.262c-0.089,0.086-0.176,0.173-0.262,0.262  L472.328,120.529z" />

                                                                                                                                                                                            <path
                                                                                                                                                                                                d="M245.213,373.415c-2.831,0.005-5.548-1.115-7.552-3.115L2.994,135.633c-4.093-4.237-3.975-10.99,0.262-15.083  c4.134-3.992,10.687-3.992,14.82,0l227.136,227.115l227.115-227.136c4.093-4.237,10.845-4.354,15.083-0.262  c4.237,4.093,4.354,10.845,0.262,15.083c-0.086,0.089-0.173,0.176-0.262,0.262L252.744,370.279  C250.748,372.281,248.039,373.408,245.213,373.415z" />
                                                                                                                                                                                        </svg>`;

    $url_query = explode('?', trim($_SERVER['REQUEST_URI'], '/'));

    $current_url = !empty($url_query) ? '/' . $url_query[0] : '';
    $myCart = session('myCart');
    $langSession = session('lang');

@endphp

<style>
    li.close-menu {
        position: fixed;
        bottom: 0;
        left: calc(50% - 20px);
        padding: 10px 13px;
        background: red;
        color: #fff;
        border-radius: 9999px;
    }

    .hover-cart {
        display: none;
    }

    /* .cart-icon:hover+.hover-cart {
        display: block;
    }

    .hover-cart:hover {
        display: block;
        cursor: pointer;
    } */
</style>

@if (isset($menu_header) and !empty($menu_header))
    <nav>
        <ul class="menu">
            @foreach ($menu_header as $key => $item)
                <li
                    class="menu-item @if (isset($item->children)) dropdown @endif @if ($current_url == $item->url) menu-item-active @endif">
                    <a title="{{ $item->title }}" href="{{ $item->url ?? route('homepage') }}">{{ $item->title }}</a>
                    @if (isset($item->children) and !empty($item->children))
                        <ul class="dropdown-content">
                            @foreach ($item->children as $keyC => $child)
                                <li class="sub-menu-item"><a title="{{ $child->title }}"
                                        href="{{ $child->url }}">{{ $child->title }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
        {{-- Cart --}}
        <a style="margin-left:15px;cursor: pointer;" href="/gio-hang" class="cart-icon">
            <span style="position: relative;">
                <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none" style="width:22px;"
                    class="svg-cart-icon" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M7.5 18C8.32843 18 9 18.6716 9 19.5C9 20.3284 8.32843 21 7.5 21C6.67157 21 6 20.3284 6 19.5C6 18.6716 6.67157 18 7.5 18Z"
                            stroke="#333" stroke-width="1.5"></path>
                        <path
                            d="M16.5 18.0001C17.3284 18.0001 18 18.6716 18 19.5001C18 20.3285 17.3284 21.0001 16.5 21.0001C15.6716 21.0001 15 20.3285 15 19.5001C15 18.6716 15.6716 18.0001 16.5 18.0001Z"
                            stroke="#333" stroke-width="1.5"></path>
                        <path
                            d="M2 3L2.26121 3.09184C3.5628 3.54945 4.2136 3.77826 4.58584 4.32298C4.95808 4.86771 4.95808 5.59126 4.95808 7.03836V9.76C4.95808 12.7016 5.02132 13.6723 5.88772 14.5862C6.75412 15.5 8.14857 15.5 10.9375 15.5H12M16.2404 15.5C17.8014 15.5 18.5819 15.5 19.1336 15.0504C19.6853 14.6008 19.8429 13.8364 20.158 12.3075L20.6578 9.88275C21.0049 8.14369 21.1784 7.27417 20.7345 6.69708C20.2906 6.12 18.7738 6.12 17.0888 6.12H11.0235M4.95808 6.12H7"
                            stroke="#333" stroke-width="1.5" stroke-linecap="round"></path>
                    </g>
                </svg>

                <span class="cart-number"
                    style="position: absolute;
                        text-align: center;
                        color:#dd2121;
                        bottom: 35px;
                        right:-10px;
                        background: #fff;
                        position: absolute;
                        min-width: 0.6875rem;
                        padding: 3px;
                        border-radius: 2.75rem;">
                    {{ $myCart ? count(session('myCart')) : 0 }}
                </span>
            </span>
        </a>
        <div class="hover-cart" style="padding:15px;position: absolute;right:0;top:40px;">
            @include('frontend.cart.cartHeaderComponent')
        </div>

        @foreach ($languages as $keyLang => $lang)
            @if ($lang->id == $langSessionID)
                <img src="{{ $lang->image }}" name="pictures" id="image-language" width="30" height="30"
                    style="margin-left:20px; border-radius:50%;">
            @endif
        @endforeach

        @if (!empty($languages))
            <div class="language-dropdown lang" style="margin-right:5px;">
                <select name="language" id="language"
                    style="font-size:16px; border:none; background:transparent;color:#333;cursor:pointer;">
                    @foreach ($languages as $keyLang => $lang)
                        @php
                            $langID = $lang->id;
                            $langName = $lang->name;
                            $langImage = $lang->image;
                            $langUrl = $lang->url;
                        @endphp
                        <option value="{{ $langID }}" data-img="{{ $langImage }}"
                            data-url="{{ $langUrl }}" @if ($langSession == $langID) selected @endif
                            @if (!empty($allLangOfpage) && in_array($langID, $allLangOfpage)) {{ 'data-pagelang=true' }} @endif>{{ $langName }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
    </nav>
@endif
