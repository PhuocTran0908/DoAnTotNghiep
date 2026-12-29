@php

if (!empty($menu['menu_header'])){

$menu_header = json_decode($menu['menu_header']->menu_data,false);

}

$svg_down = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px"
    y="0px" viewBox="0 0 490.688 490.688" style="enable-background:new 0 0 490.688 490.688;height: 10px;width: 10px;"
    xml:space="preserve">

    <path style="fill:#FFC107;height: 20px;width: 20px;"
        d="M472.328,120.529L245.213,347.665L18.098,120.529c-4.237-4.093-10.99-3.975-15.083,0.262  c-3.992,4.134-3.992,10.687,0,14.82l234.667,234.667c4.165,4.164,10.917,4.164,15.083,0l234.667-234.667  c4.237-4.093,4.354-10.845,0.262-15.083c-4.093-4.237-10.845-4.354-15.083-0.262c-0.089,0.086-0.176,0.173-0.262,0.262  L472.328,120.529z" />

    <path
        d="M245.213,373.415c-2.831,0.005-5.548-1.115-7.552-3.115L2.994,135.633c-4.093-4.237-3.975-10.99,0.262-15.083  c4.134-3.992,10.687-3.992,14.82,0l227.136,227.115l227.115-227.136c4.093-4.237,10.845-4.354,15.083-0.262  c4.237,4.093,4.354,10.845,0.262,15.083c-0.086,0.089-0.173,0.176-0.262,0.262L252.744,370.279  C250.748,372.281,248.039,373.408,245.213,373.415z" />
</svg>`;



$url_query = explode('?', trim($_SERVER['REQUEST_URI'],'/'));

$current_url = (!empty($url_query)) ? '/'.$url_query[0] : '';



@endphp

<style>
    li.close-menu{
        position: fixed;
        bottom: 0;
        left: calc(50% - 20px);
        padding: 10px 13px;
        background: red;
        color: #fff;
        border-radius: 9999px;
    }   

</style>

@if(isset($menu_header) and !empty($menu_header))
<input type="checkbox" id="menu-toggle" />
<label for="menu-toggle" class="overlay"></label>
<nav class="nav-mobile">
    <div class="logo-mobile"
        style="background-image: url('{{ $config['logo_header']??''}}');">

    </div>
    <ul class="nav-mobile-list">
        @foreach($menu_header as $key => $item)
        @if(isset($item->children))
            <li class="sub-menu">
                <label for="sub-menu-mobile"
                    style="display:flex; justify-content: space-between; align-items: center; gap:8px">
                    <a href="{{ $item->url }}" class="">{{ $item->title }}</a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-chevron-down">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </label>
            </li>
            @if(isset($item->children) and !empty($item->children))
            <input type="checkbox" id="sub-menu-mobile" />
            <ul class="sub-menu-mobile">
                @foreach($item->children as $keyC => $child)
                <li class="sub-menu-item"><a class="@if($current_url == $item->url) active @endif" href="{{ $child->url }}">{{ $child->title }}</a></li>
                @endforeach
            </ul>
            @endif
        @else
            <li><a href="{{ $item->url }}" class="@if($current_url == $item->url) active @endif">{{ $item->title }}</a></li>
        @endif
        @endforeach
    </ul>
</nav>
@endif




