@extends('frontend.layout.layout')
@php
    $text = $news->post_sapo;
    $tags = array( 'h2','p', 'span');
    $sapo = strip_tags($text, 'h2');
    $sapo = strip_tags($sapo, 'p');
@endphp
@push('mystyle')
    <link rel="stylesheet" href="{{asset('assets/frontend/css/new/event-detail.css')}}">
    @if(!empty($schema)) {!!$schema->data!!} @endif
    @if(!empty($schema_faq_article)) {!!$schema_faq_article->data!!} @endif
    @if(!empty($schema_breadrum_detail_post)) {!!$schema_breadrum_detail_post->data!!} @endif

@endpush
@section('content')
@php
    $metadata = null;
    $background = '';
    if (!empty($news->post_thumbnail)){
        $background = $news->post_thumbnail;
    }

    $svg_start_is = '<svg xmlns="http://www.w3.org/2000/svg" class="start-product-svg" width="20" height="20" viewBox="0 0 32 32"><path fill="#FDD835" fill-rule="evenodd" stroke="#FFB500" stroke-width="1.5" d="M16 1.695l-4.204 8.518-9.401 1.366 6.802 6.631-1.605 9.363L16 23.153l8.408 4.42-1.605-9.363 6.802-6.63-9.4-1.367L16 1.695z"></path></svg>';
    $svg_start = '<svg xmlns="http://www.w3.org/2000/svg" class="start-product-svg" width="20" height="20" viewBox="0 0 32 32"><path fill="none" fill-rule="evenodd" stroke="#FFB500" stroke-width="1.5" d="M16 1.695l-4.204 8.518-9.401 1.366 6.802 6.631-1.605 9.363L16 23.153l8.408 4.42-1.605-9.363 6.802-6.63-9.4-1.367L16 1.695z"></path></svg>';

    $breadrum_show = false;

    $breadrum_title = $news->post_title;
    $breadrum_current = $news->post_title;
    $date = timestamp2string($news->updated_at, 'd/m/Y');
    $title = $news->post_title;
    //@dump()
@endphp
<style>
    .post-detail-content > div{
        z-index: 77;
        background-color: #FFFFFF;
        width: 100%;
        border-radius: 10px;
        padding: 60px;
    }
    @media (max-width: 540px){
        .post-detail-content{
            padding-right: 16px!important;
        }
        .post-detail-content > div{
            padding: 20px
        }
    }
    .post-detail-content ul > li{
        list-style: disc outside none;
        display: list-item;
        margin-left: 1em;
    }
    /* H1: 32 pt (30–34pt) H2: 26 pt (24–28pt) H3: 22 pt (20–24pt) H4: 20 pt (18–22pt) */
    .post-detail-content h1{
        font-weight: 700;
        text-align: center;
        font-size: 26px!important;
        line-height: 26px;
    }
    .post-detail-content h2{
        font-weight: 700;
        line-height: 20px;
        font-size: 20px!important;
    }
    .post-detail-content h3{
        font-weight: 700;
        line-height: 18px;
        font-size: 18px!important;
    }
    .post-detail-content .post-content-detail p, .post-detail-content .post-content-detail h2, .post-detail-content .post-content-detail h3, .post-detail-content .post-content-detail ul{
        margin-bottom: 10px;
    }
    .post-detail-info > div{
        padding: 0 20px;
        border-right: 1px solid #c9c0c0;
    }
    .post-detail-info > div:first-child{
        padding-left: 0;
    }
    .post-detail-info > div:last-child{
        padding-right: 0;
    }
    .post-content-detail ul{
        margin-left: 10px;
        border-right: unset;

    }
    .toc-block {
    background-color: #f3f8ff;
    padding: 10px;
    border: 1px solid #c8dfff;
    border-radius: 5px;
    margin-bottom: 20px;
  	margin-top: 20px;
    position: relative;
    height: auto;
}

.title-toc-block {
    display: flex;
    align-items: center;
    margin-bottom: 5px;
    position: relative;
    gap: 16px;
}

.toc-block ul.menu_level_1 {
    list-style: disc;
    padding-left: 6px;
    color: #462c20;
}
.toc-block > ul > li {
    list-style: unset!important;
    display: unset!important;
    margin-left: unset!important;
}
.toc-block a{
    color: unset!important
}
.toggle-button {
    position: absolute;
    top: 8px;
    right: 8px;
    background-color: #F32121;
    color: #fff;
    width: 30px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.2s ease;
}
</style>
<script>
    $(document).ready(function(){
        $('.toggle-button').click(function(){
            $('.toc-block > ul').slideToggle();
        });
    })

</script>
    <div class="main-content-wrapper">
        <div class="single-post-area pt--40 pb--80 pt-md--30 pb-md--60">

            @include('frontend.temp_breadrum')

            <div id="content-main">
                <div style="width: 100%!important;">
                    <div style="width: 100%;">
                        <div class="w-1000">
                            <div class="list-post post-detail-content">
                                <!-- group -->
                                <div>
                                    <!-- column -->
                                    <div style="font-size:16px;margin-bottom: 10px!important;display:flex;margin-left: 0!important;left: 0!important;width: 100%!important;" class="post-detail-info text-4 clearfix colelem shared_content" id="u18195-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u18195-4_content">
                                        <!-- content -->
                                        <div><p>{{$date}}</p></div>
                                        <div style="display:flex; gap:4px;" class="post-views">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                            <span>{{ $news->post_view }}</span>
                                        </div>
                                        <div style="display:flex; gap:2px;" class="post-rate">
                                            @for ($i = 1; $i <= 5; $i++)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="@if ($i <= $news->post_rate) orange @else none @endif" stroke="#000000" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <div style="margin-bottom: 10px!important;margin-left: 0!important;left: 0!important;width: 100%!important;" class="h4 clearfix colelem shared_content" id="u18198-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u18198-4_content">
                                        <!-- content -->
                                        <h1 style="text-align: center; font-size:26px !important">{{$title}}</h1>
                                    </div>
                                    <div style="margin-bottom: 10px!important;margin-left: 0!important;left: 0!important;width: 100%!important;" class="text-2 clearfix colelem shared_content" id="u18198-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u18198-4_content">
                                        <!-- content -->
                                        <b>{!! $sapo !!}</b>
                                    </div>
                                    <div style="margin-bottom: 10px!important;margin-left: 0!important;left: 0!important;width: 100%!important;" class="text-2 clearfix colelem shared_content" id="u18198-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u18198-4_content">
                                        <div class="toc-block">
                                            <div class="title-toc-block">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px"
                                                    viewBox="0 0 60.123 60.123"
                                                    style="enable-background: new 0 0 60.123 60.123" xml:space="preserve"
                                                    class="svg-list_toc" height="20" width="20" fill="currentcolor"
                                                    color="#212121">
                                                    <g>
                                                        <path
                                                            d="M57.124,51.893H16.92c-1.657,0-3-1.343-3-3s1.343-3,3-3h40.203c1.657,0,3,1.343,3,3S58.781,51.893,57.124,51.893z">
                                                        </path>
                                                        <path
                                                            d="M57.124,33.062H16.92c-1.657,0-3-1.343-3-3s1.343-3,3-3h40.203c1.657,0,3,1.343,3,3 C60.124,31.719,58.781,33.062,57.124,33.062z">
                                                        </path>
                                                        <path
                                                            d="M57.124,14.231H16.92c-1.657,0-3-1.343-3-3s1.343-3,3-3h40.203c1.657,0,3,1.343,3,3S58.781,14.231,57.124,14.231z">
                                                        </path>
                                                        <circle cx="4.029" cy="11.463" r="4.029"></circle>
                                                        <circle cx="4.029" cy="30.062" r="4.029"></circle>
                                                        <circle cx="4.029" cy="48.661" r="4.029"></circle>
                                                    </g>
                                                </svg>
                                                Mục lục
                                            </div>
                                            <label class="toggle-button toggle-show-toc-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down"><polyline points="6 9 12 15 18 9"/></svg>
                                            </label>
                                            @if (!empty($news->post_toc))
                                            {!! $news->post_toc !!}
                                            @endif
                                        </div>
                                    </div>

                                    <div style="    line-height: 24px!important;font-size:16px!important;margin-bottom: 10px!important;margin-left: 0!important;left: 0!important;width: 100%!important;" class="post-content-detail clearfix colelem shared_content" id="u18196-24" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u18196-24_content">
                                        {!! $news->post_content !!}
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    @if($news->is_top_position && !empty($modules))
                        @foreach($modules as $module)
                            @php
                                $blade = $module->module_blade;
                            @endphp
                            @include('frontend.components.'.$blade)
                        @endforeach
                    @endif

                        @include('frontend.related.post_related')
                        @php $relatedProducts = $relatedProduct; @endphp
                        @include('frontend.related.product_related')
                        @include('frontend.related.gallery_related')

                    @if(!$news->is_top_position && !empty($modules))
                        @foreach($modules as $module)
                            @php
                                $blade = $module->module_blade;
                            @endphp
                            @include('frontend.components.'.$blade)
                        @endforeach
                    @endif
                </div>

            </div>


        </div>
    </div>
@endsection
