@push('myscript')
@endpush

@push('mystyle')
<script>
    var urlCheckDomain = "{{route('domain.register_vietnam')}}";
    var urlCheckWhois = "{{route('domain.checkWhois')}}";
    var urlDomainList = "{{route('post.domain.domainList')}}";
    
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
</script>
<style>
    .main-header{
        /*display: none;*/
    }
</style>
@endpush

@php

    $svg_search = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 451 451" width="20" height="20" style="" class="svg-search_domain" xml:space="preserve">
       <g>
          <path d="M447.05,428l-109.6-109.6c29.4-33.8,47.2-77.9,47.2-126.1C384.65,86.2,298.35,0,192.35,0C86.25,0,0.05,86.3,0.05,192.3   s86.3,192.3,192.3,192.3c48.2,0,92.3-17.8,126.1-47.2L428.05,447c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4   C452.25,441.8,452.25,433.2,447.05,428z M26.95,192.3c0-91.2,74.2-165.3,165.3-165.3c91.2,0,165.3,74.2,165.3,165.3   s-74.1,165.4-165.3,165.4C101.15,357.7,26.95,283.5,26.95,192.3z"></path>
       </g>
    </svg>';

    $svg_addToCart = '<svg xmlns="http://www.w3.org/2000/svg" id="svg-addToCart" height="30" viewBox="0 0 24 24" width="30"><circle cx="10.5" cy="22.5" r="1.5"/><circle cx="18.5" cy="22.5" r="1.5"/><path d="m24 6.5c0 3.584-2.916 6.5-6.5 6.5s-6.5-2.916-6.5-6.5 2.916-6.5 6.5-6.5 6.5 2.916 6.5 6.5zm-3 0c0-.552-.448-1-1-1h-1.5v-1.5c0-.552-.448-1-1-1s-1 .448-1 1v1.5h-1.5c-.552 0-1 .448-1 1s.448 1 1 1h1.5v1.5c0 .552.448 1 1 1s1-.448 1-1v-1.5h1.5c.552 0 1-.448 1-1z"/><path d="m9 6.5c0-.169.015-.334.025-.5h-2.666l-.38-1.806c-.266-1.26-1.392-2.178-2.679-2.183l-2.547-.011c-.001 0-.002 0-.003 0-.413 0-.748.333-.75.747s.333.751.747.753l2.546.011c.585.002 1.097.42 1.218.992l.505 2.401 1.81 8.596h-.576c-1.241 0-2.25 1.009-2.25 2.25s1.009 2.25 2.25 2.25h15c.414 0 .75-.336.75-.75s-.336-.75-.75-.75h-15c-.414 0-.75-.336-.75-.75s.336-.75.75-.75h1.499.001 13.5c.354 0 .661-.249.734-.596l.665-3.157c-1.431 1.095-3.213 1.753-5.149 1.753-4.687 0-8.5-3.813-8.5-8.5z"/></svg>';
    $svg_add = '<svg xmlns="http://www.w3.org/2000/svg" class="svg-add text-success" height="30" viewBox="0 0 512 512" width="30"><path d="m256 0c-141.164062 0-256 114.835938-256 256s114.835938 256 256 256 256-114.835938 256-256-114.835938-256-256-256zm112 277.332031h-90.667969v90.667969c0 11.777344-9.554687 21.332031-21.332031 21.332031s-21.332031-9.554687-21.332031-21.332031v-90.667969h-90.667969c-11.777344 0-21.332031-9.554687-21.332031-21.332031s9.554687-21.332031 21.332031-21.332031h90.667969v-90.667969c0-11.777344 9.554687-21.332031 21.332031-21.332031s21.332031 9.554687 21.332031 21.332031v90.667969h90.667969c11.777344 0 21.332031 9.554687 21.332031 21.332031s-9.554687 21.332031-21.332031 21.332031zm0 0"/></svg>';
    $svg_no = '<svg xmlns="http://www.w3.org/2000/svg" class="svg-no text-danger" height="30" viewBox="0 0 512 512" width="30"><path d="m437.019531 74.980469c-48.351562-48.351563-112.640625-74.980469-181.019531-74.980469s-132.667969 26.628906-181.019531 74.980469c-48.351563 48.351562-74.980469 112.640625-74.980469 181.019531 0 68.382812 26.628906 132.667969 74.980469 181.019531 48.351562 48.351563 112.640625 74.980469 181.019531 74.980469s132.667969-26.628906 181.019531-74.980469c48.351563-48.351562 74.980469-112.636719 74.980469-181.019531 0-68.378906-26.628906-132.667969-74.980469-181.019531zm-70.292969 256.386719c9.761719 9.765624 9.761719 25.59375 0 35.355468-4.882812 4.882813-11.28125 7.324219-17.679687 7.324219s-12.796875-2.441406-17.679687-7.324219l-75.367188-75.367187-75.367188 75.371093c-4.882812 4.878907-11.28125 7.320313-17.679687 7.320313s-12.796875-2.441406-17.679687-7.320313c-9.761719-9.765624-9.761719-25.59375 0-35.355468l75.371093-75.371094-75.371093-75.367188c-9.761719-9.765624-9.761719-25.59375 0-35.355468 9.765624-9.765625 25.59375-9.765625 35.355468 0l75.371094 75.367187 75.367188-75.367187c9.765624-9.761719 25.59375-9.765625 35.355468 0 9.765625 9.761718 9.765625 25.589844 0 35.355468l-75.367187 75.367188zm0 0"/></svg>';
    
    $show_tab = false;
    $text_domain = '';
    $class_hidden = '';
    $text_domain_multiple = '';
    $status_domain = true;
    
    if(!empty($get_domain))
    {
        $status_domain = $get_domain->status_domain;
        
        if($status_domain == 0)
        {
            $text_domain = 'text-danger';
        }else if($status_domain == 1)
        {
            $text_domain = 'text-success';
        }
    }
    
    $arr_domain_multiple = json_decode(Request::get('text_domain'));
    
    if(!empty($arr_domain_multiple))
    {
        //$text_domain_multiple = implode('\n', $arr_domain_multiple);
        foreach($arr_domain_multiple as $key => $value)
        {
            $text_domain_multiple .= $value;
        }
    }
    
    $urlPost = route('post.domain.domainList');
    
    //dd($list_domain_search);
    $background = '';
    
    $show_mul = true;
@endphp

@extends('frontend.layout.layout')

@section('content')
    <div class="breadcrumb-area" style="{{$background}}">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="page-title">Kiểm tra Domain</h1>
                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{route('homepage')}}">Trang chủ</a></li>
                        <li class="current">Domain</li>
                    </ul>
                </div>
            </div>
        </div>
        <canvas id="d" height="421" width="747"></canvas>
    </div>
    <!-- Breadcumb area End -->
    <!--<div class="main-content-wrapper pt-5 contact-page">-->
    <section class="background-css section domain-section-detail background-css" style="">
        <div class="container">
            
            @if($show_mul == true)
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12 btn-type-search-domain">
                        <div class="btn-search-domain btn-search-one active cursor">
                            Kiểm tra 1 tên miền
                        </div>
                        <div class="btn-search-domain btn-search-multiple cursor">
                            Kiểm tra nhiều tên miền
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="active col-md-12 form_one">
            
                <form action="{{$urlPost}}" method="post" class="form-domain" id="one_domain">
                    
                    @csrf
                    
                    <div class="main-domain checkdomain">
                        <input name="one_domain" id="domain" class="form-control text_one_domain" value="{{Request::get('one_domain')}}"
                        style="background:none;position:relative;z-index:2;line-height:20px;" placeholder="Mời bạn nhập tên miền cần tìm">
                        @if(!empty($list_domains))
                        <select class="list-domains" name="duoi_domain">
                            @foreach($list_domains as $key => $item)
                                <option value="{{$item->domain}}">
                                    {{$item->domain}}
                                </option>
                            @endforeach
                        </select>
                        @endif
                        <button type="button" id="btn_checkdomain" class="btn btn-checkone-domain btn-check-domain">Kiểm tra {!!$svg_search!!}</button>
                    </div>
                </form>
            </div>
            @if($show_mul == true)
            <div class="col-md-12 form_multiple">
                <form action="{{route('post.domain.domainList')}}" method="post" class="form-domain">
                    @csrf
                    <div class="main-domain box-check-mul-domain">
                        <textarea placeholder="Nhập tên miền từng dòng để kiểm tra nhiều tên miền (Mỗi tên miền chỉ 63 ký tự, có thể đăng ký tối đa 30 tên miền)" required="required" name="text_mul_domain" class="listdomain text_mul_domain" rows="2" col="10" style=""></textarea>
                        <button type="button" class="btn btn-domain-module btn-check-domain btn-checkmul-domain">Kiểm tra {{--!!$svg_search!!--}}</button>
                    </div>
                    <input type="hidden" name="duoi_domain" class="list_duoi">
                    <input type="hidden" name="text_domain" class="text_domain">
                </form>
            </div>
            @endif
                
                @if(!empty($get_domain))
                
                    <div class="text-message-domain mt-3">{!!$message!!}</div>
                    
                    @if($status_domain == true)
                    <div class="row result_find">
                        <div class="col-lg-4 domain-name {{$text_domain}}">{{$get_domain->txt_domain}}.<strong>{{$get_domain->domain}}</strong></div>
                        <div class="col-lg-4 domain-price">{{number_format($get_domain->price)}}đ</div>
                        <div class="col-lg-4 domain-addCart" data-id="{{$get_domain->id}}">
                            
                            <div class="btn-addCart">Thêm vào giỏ hàng</div>
                            
                            <div class="btn-whois"></div>
    
                        </div>
                    </div>
                    @endif
                
                @endif
                
                @if(!empty($list_domain_search))
                
                    @if($show_tab == true)
                    
                        <ul class="tab-domain nav nav-tabs">
                            @if(isset($list_domain_search['phobien']) && !empty($list_domain_search['phobien']))
                            <li class="nav-item cursor">
                                <span class="nav-link tab-phobien active" data-toggle="tab" href="#tab_phobien">Tên miền phổ biến</span>
                            </li>
                            @endif
                            @if(isset($list_domain_search['phobien']) && !empty($list_domain_search['goiy']))
                            <li class="nav-item cursor">
                                <span class="nav-link tab-goiy" data-toggle="tab" href="#tab_goiy">Tên miền gợi ý</span>
                            </li>
                            @endif
                        </ul>
                        
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_phobien">
                                <div class="list_domain grid grid_2">
                                </div>
                            </div>
                            <div class="tab-pane" id="tab_goiy">
                                <div class="list_domain grid grid_2">
                                </div>
                            </div>
                        </div>
                        
                    @else
                    
                        <div class="list_domain">
                            @foreach($arr_text_domain as $key => $domain)
                            <div class="box_domain_search hide-sm">
                                <div class="title_box">
                                    <div class="header_title">Tên miền</div>
                                    <div class="header_title">Giá bán</div>
                                    <div class="header_title">Giá khuyến mãi</div>
                                    <div class="header_title">Mua hàng</div>
                                </div>
                                @if(!empty($list_domain_search[$domain]))
                                <div class="content_box">
                                    @if(!empty($list_domain_search[$domain]['chuamua']))

                                        @foreach($list_domain_search[$domain]['chuamua'] as $key => $item)
                                            @php
                                        
                                                $text_domain = '';
                                                $status_domain = $item->status_domain;
                                                
                                                if($status_domain == 0)
                                                {
                                                    $text_domain = 'text-danger';
                                                }else if($status_domain == 1)
                                                {
                                                    $text_domain = 'text-success';
                                                }
                                            
                                            @endphp
                                        
                                            <div class="one_domain grid_4" data-id="{{$item['id']}}" data-price="{{$item['price']}}">
                                                <div class="domain-name">
                                                    {!!$svg_add!!}
                                                    <span class="{{$text_domain}}">{{$item['txt_domain']}}.<strong>{{$item['domain']}}</strong></span>
                                                </div>
                                                <div class="domain-price @if($item['sale_off'] > 0) domain-price_old @endif">
                                                    {{number_format($item['price'])}}đ / năm
                                                </div>
                                                <div class="domain-sale_off">
                                                    @if($item['sale_off'] > 0)
                                                    {{number_format($item['sale_off'])}}đ / năm
                                                    @else
                                                    -
                                                    @endif
                                                </div>
                                                <div class="domain-addCart add-domain-toCart cursor" data-id="{{$item['id']}}" data-text_domain="{{$item['txt_domain']}}" data-qty="1">
                                                    @if($status_domain == true)
                                                    <div class="btn-addCart text-white">{!!$svg_addToCart!!} Thêm vào giỏ hàng</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach

                                    @endif

                                    @if(!empty($list_domain_search[$domain]['damua']))

                                        @foreach($list_domain_search[$domain]['damua'] as $key => $item)
                                
                                            @php
                                                
                                                $text_domain = '';
                                                
                                                if($item->status_domain == 0)
                                                {
                                                    $text_domain = 'text-danger';
                                                }else if($item->status_domain == 1)
                                                {
                                                    $text_domain = 'text-success';
                                                }
                                            
                                            @endphp
                                        
                                            <div class="one_domain grid_4 domain-owner" data-id="{{$item['id']}}" data-price="{{$item['price']}}">
                                                <div class="domain-name">
                                                    {!!$svg_no!!}
                                                    <span class="{{$text_domain}}">{{$item['txt_domain']}}.<strong>{{$item['domain']}}</strong></span>
                                                </div>
                                                <div class="domain-price @if($item['sale_off'] > 0) domain-price_old @endif">
                                                    {{number_format($item['price'])}}đ / năm
                                                </div>
                                                <div class="domain-sale_off">
                                                    @if($item['sale_off'] > 0)
                                                    {{number_format($item['sale_off'])}}đ / năm
                                                    @else
                                                    -
                                                    @endif
                                                </div>
                                                <div class="domain-addCart" data-id="{{$item['id']}}" data-qty="1">
                                                    <div class="domain-user">Tên miền đã có chủ</div>
                                                </div>
                                            </div>
                                        
                                        @endforeach
                                    @endif
                                </div>
                                @endif
                            </div>
                            <div class="box_domain_search show-sm">
                                <div class="title_box">
                                    <div class="header_title">Tên miền</div>
                                    <div class="header_title">{{$domain}}</div>
                                </div>
                                @if(!empty($list_domain_search[$domain]))
                                <div class="content_box">
                                    @if(!empty($list_domain_search[$domain]['chuamua']))

                                        @foreach($list_domain_search[$domain]['chuamua'] as $key => $item)
                                            @php
                                        
                                                $text_domain = '';
                                                $status_domain = $item->status_domain;
                                                
                                                if($status_domain == 0)
                                                {
                                                    $text_domain = 'text-danger';
                                                }else if($status_domain == 1)
                                                {
                                                    $text_domain = 'text-success';
                                                }
                                            
                                            @endphp
                                        
                                            <div class="one_domain" data-id="{{$item['id']}}" data-price="{{$item['price']}}">
                                                <div class="domain-name">
                                                    {!!$svg_add!!}
                                                    <span class="{{$text_domain}}">{{$item['txt_domain']}}.<strong>{{$item['domain']}}</strong></span>
                                                </div>
                                                <div class="domain-price @if($item['sale_off'] > 0) domain-price_old @endif">
                                                    <strong>Giá bán:</strong>{{number_format($item['price'])}}đ / năm
                                                </div>
                                                @if($item['sale_off'] > 0)
                                                <div class="domain-sale_off">
                                                    <strong>Giá khuyến mãi:</strong>
                                                    {{number_format($item['sale_off'])}}đ / năm
                                                </div>
                                                @endif
                                                <div class="domain-addCart add-domain-toCart cursor" data-id="{{$item['id']}}" data-text_domain="{{$item['txt_domain']}}" data-qty="1">
                                                    @if($status_domain == true)
                                                    <div class="btn-addCart text-white">{!!$svg_addToCart!!} Thêm vào giỏ hàng</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach

                                    @endif

                                    @if(!empty($list_domain_search[$domain]['damua']))

                                        @foreach($list_domain_search[$domain]['damua'] as $key => $item)
                                
                                            @php
                                                
                                                $text_domain = '';
                                                
                                                if($item->status_domain == 0)
                                                {
                                                    $text_domain = 'text-danger';
                                                }else if($item->status_domain == 1)
                                                {
                                                    $text_domain = 'text-success';
                                                }
                                            
                                            @endphp
                                        
                                            <div class="one_domain domain-owner" data-id="{{$item['id']}}" data-price="{{$item['price']}}">
                                                <div class="domain-name">
                                                    {!!$svg_no!!}
                                                    <span class="{{$text_domain}}">{{$item['txt_domain']}}.<strong>{{$item['domain']}}</strong></span>
                                                </div>
                                                <div class="domain-price @if($item['sale_off'] > 0) domain-price_old @endif">
                                                    {{number_format($item['price'])}}đ / năm
                                                </div>
                                                @if($item['sale_off'] > 0)
                                                <div class="domain-sale_off">
                                                    <strong>Giá khuyến mãi:</strong>
                                                    {{number_format($item['sale_off'])}}đ / năm
                                                </div>
                                                @endif
                                                <div class="domain-addCart" data-id="{{$item['id']}}" data-qty="1">
                                                    <div class="domain-user">Tên miền đã có chủ</div>
                                                </div>
                                            </div>
                                        
                                        @endforeach
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>

                        <div class="list_domain display-none">
                        @if(!empty($list_domain_search['chuamua']))
                            @foreach($list_domain_search['chuamua'] as $key => $item)
                            
                                @php
                                    
                                    $text_domain = '';
                                    $status_domain = $item->status_domain;
                                    
                                    if($status_domain == 0)
                                    {
                                        $text_domain = 'text-danger';
                                    }else if($status_domain == 1)
                                    {
                                        $text_domain = 'text-success';
                                    }
                                
                                @endphp
                            
                                <div class="one_domain" data-id="{{$item['id']}}" data-price="{{$item['price']}}">
                                    <div class="domain-name">
                                        {!!$svg_add!!}
                                        <span class="{{$text_domain}}">{{$item['txt_domain']}}.<strong>{{$item['domain']}}</strong></span>
                                    </div>
                                    <div class="domain-price">
                                        @if(!empty($item['sale_off']))
                                        <span class="price">{{number_format($item['sale_off'])}}đ / năm</span>
                                        <span class="price-sale_off">{{number_format($item['price'])}}đ / năm</span>
                                        @else
                                        <span class="price">{{number_format($item['price'])}}đ / năm</span>
                                        @endif
                                    </div>
                                    <div class="domain-addCart add-domain-toCart cursor" data-id="{{$item['id']}}" data-text_domain="{{$item['txt_domain']}}" data-qty="1">
                                        @if($status_domain == true)
                                        <div class="btn-addCart">{!!$svg_addToCart!!} Thêm vào giỏ hàng</div>
                                        @endif
                                    </div>
                                </div>
                            
                            @endforeach
                        @endif
                        @if(!empty($list_domain_search['damua']))
                            @foreach($list_domain_search['damua'] as $key => $item)
                            
                                @php
                                    
                                    $text_domain = '';
                                    
                                    if($item->status_domain == 0)
                                    {
                                        $text_domain = 'text-danger';
                                    }else if($item->status_domain == 1)
                                    {
                                        $text_domain = 'text-success';
                                    }
                                
                                @endphp
                            
                                <div class="one_domain grid_2 domain-owner" data-id="{{$item['id']}}" data-price="{{$item['price']}}">
                                    <div class="domain-name">
                                        {!!$svg_no!!}
                                        <span class="{{$text_domain}}">{{$item['txt_domain']}}.<strong>{{$item['domain']}}</strong></span>
                                    </div>
                                    <div class="domain-price">{{number_format($item['price'])}}đ / năm</div>
                                    <div class="domain-addCart" data-id="{{$item['id']}}" data-qty="1">
                                        <div class="domain-user">Tên miền đã có chủ</div>
                                    </div>
                                </div>
                            
                            @endforeach
                        @endif
                        </div>
                    
                    @endif
                
                @endif
            
            @php
                $qty_domain = 0;
                $total_domain = 0;
                $cartDomain = session('myCartDomain');
                
            @endphp
            
            @if(!empty($cartDomain))
            
                @php
                    $qty_domain = count($cartDomain);
                @endphp
            
                @foreach($cartDomain as $key => $item)
                    @php
                        $total_domain += $qty_domain * $item['price'];
                    @endphp
                @endforeach
            
            @endif
            
            <div class="list_domain domain_addcart" style="@if(empty($cartDomain)) display: none @endif">
                <div class="title_box">
                    <input class="val_qty_domain" value="{{$qty_domain}}" type="hidden">
                    <input class="val_total_domain" value="{{$total_domain}}" type="hidden">
                    <div class="header_title">Số Domain đã thêm vào giỏ: <span class="qty_domain">{{$qty_domain}}</span></div>
                    <div class="header_title">Tổng đơn: <span class="total_domain">{{number_format($total_domain)}}</span>đ</div>
                    <div class="header_title"><a href="/gio-hang" class="text-white">{!!$svg_addToCart!!} Tới trang giỏ hàng</a></div>
                </div>
            </div>
            
            <form action="{{$urlPost}}" method="post" id="multiple_domain">
                
                @csrf
                
                <div class="row box-check-mul-domain">
                    <div class="col-lg-4 col-left">
                        <div class="form-group">
                            <label class="title-check-domain">Nhập tên miền</label>
                            <textarea placeholder="Nhập danh sách Tên miền đăng ký
                            Ví dụ
                            domain1
                            domain2
                            domain3" required="required" name="text_mul_domain" class="listdomain" rows="5" col="10" style="width: 100%">{{Request::get('text_mul_domain')}}</textarea>
                            <button type="button" class="btn btn-check-domain btn-checkmul-domain select-duoi-domain">Kiểm tra</button>
                        </div>
                    </div>
                        
                    <div class="col-lg-8 col-right">
                        <div class="form-group">
                            <label class="title-check-domain">Chọn đuôi</label>
                    
                            <ul class="tab-domain nav nav-tabs">
                                @if(isset($list_domain['phobien']) && !empty($list_domain['phobien']))
                                <li class="nav-item cursor">
                                    <span class="nav-link tab-phobien active" data-toggle="tab" href="#tab_phobien">Tên miền phổ biến</span>
                                </li>
                                @endif
                                @if(isset($list_domain['vietnam']) && !empty($list_domain['vietnam']))
                                <li class="nav-item cursor">
                                    <span class="nav-link tab-vietnam" data-toggle="tab" href="#tab_vietnam">Tên miền Việt Nam</span>
                                </li>
                                @endif
                                @if(isset($list_domain['quocte']) && !empty($list_domain['quocte']))
                                <li class="nav-item cursor">
                                    <span class="nav-link tab-quocte" data-toggle="tab" href="#tab_quocte">Tên miền Quốc tế</span>
                                </li>
                                @endif
                            </ul>
                            
                            <div class="tab-content">
                                
                                <input type="hidden" name="duoi_domain" class="list_duoi">
                                <input type="hidden" name="text_domain" class="text_domain">
                                
                                @if(!empty($list_domain['phobien']))
                                <div class="tab-pane active" id="tab_phobien">
                                    <div class="list_domain grid grid_5">
                                    @foreach($list_domain['phobien'] as $key => $item)
                                        <label><input name="input_domain" class="domain" type="checkbox" value="{{$item['domain']}}" @if(empty($arr_duoi_domain) || (is_array($arr_duoi_domain) && in_array($item['domain'], $arr_duoi_domain))) checked @endif>{{$item['domain']}}</label>
                                    @endforeach
                                    </div>
                                </div>
                                @endif
                                @if(!empty($list_domain['vietnam']))
                                <div class="tab-pane @if(empty($list_domain['phobien']) && !empty($list_domain['vietnam'])) active @endif" id="tab_vietnam">
                                    <div class="list_domain grid grid_5">
                                    @foreach($list_domain['vietnam'] as $key => $item)
                                        <label><input name="input_domain" class="domain" type="checkbox" value="{{$item['domain']}}" @if(empty($arr_duoi_domain) || (is_array($arr_duoi_domain) && in_array($item['domain'], $arr_duoi_domain))) checked @endif>{{$item['domain']}}</label>
                                    @endforeach
                                    </div>
                                </div>
                                @endif
                                @if(!empty($list_domain['quocte']))
                                <div class="tab-pane @if(empty($list_domain['phobien']) && empty($list_domain['vietnam']) && !empty($list_domain['quocte'])) active @endif" id="tab_quocte">
                                    <div class="list_domain grid grid_5">
                                    @foreach($list_domain['quocte'] as $key => $item)
                                        <label><input name="input_domain" class="domain" type="checkbox" value="{{$item['domain']}}" @if(empty($arr_duoi_domain) || (is_array($arr_duoi_domain) && in_array($item['domain'], $arr_duoi_domain))) checked @endif>{{$item['domain']}}</label>
                                    @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    
                    </div>
                </div>
                
            </form>
        </div>
    </section>
    <!--</div>-->


@endsection