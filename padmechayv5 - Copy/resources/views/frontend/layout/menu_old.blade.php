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



@if(isset($menu_header) and !empty($menu_header))

<div id="menu">
    <nav class="MenuBar clearfix colelem" id="menuu1253" data-sizepolicy="fixed" data-pintopage="page_fixedRight">
        {{-- Menu item --}}
        @foreach($menu_header as $key => $item)
        @if(isset($item->children))
            <div class="MenuItemContainer clearfix grpelem" id="u1502">
                <div class="MenuItem MenuItemWithSubMenu clearfix colelem" id="u1505" aria-haspopup="true">
                    <div class="MenuItemLabel NoWrap menu clearfix grpelem" id="u1506-4" data-sizepolicy="fixed"
                        data-pintopage="page_fixedLeft">
                        <p class="shared_content" data-content-guid="u1506-4_0_content">{{ $item->title}}</p>
                    </div>
                </div>
                @if(isset($item->children))
                    <div class="SubMenu MenuLevel1 clearfix" id="u1503" style="display: none;">
                        <ul class="SubMenuView clearfix colelem" id="u1504">
                            @foreach($item->children as $keyC => $child)
                            <li class="MenuItemContainer clearfix colelem" id="u2721">
                                <a class="nonblock nontext MenuItem MenuItemWithSubMenu submenu-middle clearfix grpelem  @if($current_url == $item->url) MuseMenuActive @endif" id="u2722" href="{{ $child->url }}">
                                    <div class="MenuItemLabel NoWrap submenu clearfix grpelem" id="u2723-4"
                                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                                        <p class="shared_content" data-content-guid="u2723-4_0_content">{{ $child->title }}</p>
                                    </div>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </div>
        @else
            <div class="MenuItemContainer clearfix grpelem" id="u1254">
                <a class="nonblock nontext MenuItem MenuItemWithSubMenu clearfix colelem @if($current_url == $item->url) MuseMenuActive @endif" id="u1257"
                    href="{{$item->url ?? route('homepage')}}">
                    <div class="MenuItemLabel NoWrap menu clearfix grpelem" id="u1260-4" data-sizepolicy="fixed"
                        data-pintopage="page_fixedLeft">
                        <p class="shared_content" data-content-guid="u1260-4_0_content">{{ $item->title}}</p>
                    </div>
                </a>
            </div>
        @endif

        @endforeach
        {{-- Menu item --}}
    </nav>
</div>



@endif



        
