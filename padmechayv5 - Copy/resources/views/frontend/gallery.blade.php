@extends('frontend.layout.layout')
@push('mystyle')

    @if(!empty($schema_breadrum_detail_gallery)) {!!$schema_breadrum_detail_gallery->data!!} @endif
    
    @if(!empty($schema_video) && count($schema_video) > 0)
        @foreach($schema_video as $keyS => $itemS)
            {!!$itemS->data!!}
        @endforeach
    @endif
    
    @if(!empty($schema)) {!!$schema->data!!} @endif
@endpush
@section('content')
    @php
        $content = json_decode($gallery->gallery_content,false);
        $type = $gallery->gallery_type;
        $sapo = $gallery->gallery_sapo;
        $desc = $gallery->gallery_description;
        $background = '';
        if (!empty($gallery->gallery_thumbnail)){
            $background = 'background:url(' . $gallery->gallery_thumbnail . '); background-size: cover; background-position: center;';
        }
    @endphp
    <div class="breadcrumb-area" style="{{$background}}">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="page-title">{{$gallery->gallery_title}}</h1>
                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{route('homepage')}}">Trang chủ / </a></li>
                        @if(!empty($categories))
                        <li>
                            @foreach ($categories as $key => $item)
                            <a href="/{{$item->category_slug}}-ca{{$item->category_id}}.html" title="{{$item->category_title}}">
                                @if($key < (count($categories) - 1))
                                    {{$item->category_title . ', '}}
                                @else
                                    {{$item->category_title}}
                                @endif
                            </a>
                            @endforeach
                            <span class ="text-white"> / </span>
                        </li>
                        @endif
                        <li class="current">{{$gallery->gallery_title}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content-wrapper">
        <div class="single-post-area pt--30 pb--80 pt-md--30 pb-md--60">
            <div class="container">
                @if(!empty($content) && count($content) > 0)
                    <div class="row">
                        @foreach($content as $item)
                            @if($type == 'image')
                                @if(!empty($item->image))
                                    <div class="col-md-4 flex-center item-gallery-detail col-6">
                                        <a class="fancybox-thumb" rel="fancybox-thumb" href="{{$item->image}}"
                                           title="{{$item->title}}">
                                            <img class="d-block w-100" src="{{$item->image}}" title="{{$item->title}}"
                                                 alt="{{$item->alt}}">
                                        </a>
                                        <div class="text-center mt-2">{{$item->title ?? $item->alt}}</div>
                                    </div>
                                @endif
                            @elseif($type == 'video')
                                @if(!empty($item->video))
                                    <div class="col-md-4 flex-center item-gallery-detail col-6">
                                        <a class="fancybox-media" href="{{getLinkEmbedYoutube($item->video)}}">
                                            @php
                                                $image = getThumbnailYoutube($item->video)
                                            @endphp
                                            @if(!empty($item->image))
                                                @php $image = $item->image @endphp
                                            @endif
                                            <img src="{{$image}}"
                                                 alt="{{$item->title ?? ''}}">
                                        </a>
                                        <div class="title text-center mt-2">{{$item->title ?? ''}}</div>
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    </div>
                @else
                    <h2 class="text-center d-block">Không có hình ảnh</h2>
                @endif
            </div>
            @if(!empty($desc) || !empty($sapo))
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-12 order-lg-2 order-1 mb-md--30">
                            <div class="single-post-wrapper">
                                <article class="post post-details">
                                    <h2 style="display: none">Chi tiết {{$gallery->gallery_title}}</h2>
                                    <div class="post-info">
                                        <div class="post-content">
                                            <div style="word-break: break-all;font-weight: bold;">
                                                {!! $sapo !!}
                                            </div>
                                            <div>{!! $desc !!}</div>
                                        </div>
                                        <div class="social__sharing mb--30">
                                            <ul class="social social-round">
                                                <li class="social__item">
                                                    <iframe
                                                        src="https://www.facebook.com/plugins/share_button.php?href={{urlencode(url()->current())}}&layout=button_count&size=small&appId=242142420396341&width=119&height=20"
                                                        width="119" height="20" style="border:none;overflow:hidden" allow="encrypted-media"></iframe>
                                                </li>
                                                <li class="social__item">
                                                    <div class="zalo-share-button" data-href="{{url()->current()}}"
                                                         data-oaid="579745863508352884" data-layout="1"
                                                         data-color="blue"
                                                         data-customize=false></div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="footer-meta" style="background-color: white">
                                            <div class="fb-comments" data-href="{{url()->current()}}" data-lazy="true"
                                                 data-numposts="5" data-width="100%"></div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
            
            
        <div class="container">
            @php 
                $relatedProducts = $related_product;
                $relatedPost = $related_post;
            @endphp
            @include('frontend.related.post_related')
            @include('frontend.related.product_related')
            @include('frontend.related.gallery_related')
        </div>
    </div>
@endsection
