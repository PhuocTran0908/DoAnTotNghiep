@extends('frontend.layout.layout')
@section('content')
    @php
        $isNullProduct = true;
        $isNullPost = true;

        $breadrum_title = 'Tìm kiếm: ' . $search;
        $breadrum_current = 'Tìm kiếm';

    @endphp

    @include('frontend.temp_breadrum')

    @if(!empty($posts) && count($posts) > 0)

        <section class="blog-area pt--80 pb--40 pt-md--60 pb-md--30">
        <div class="container">
            <div class="row animated" data-animate="fadeInUp" data-relay="0" data-duration="1">
                @foreach($posts as $post)
                    @include('frontend.news.news-item')
                @endforeach
            </div>
        </div>
            
        @if(!empty($posts) && count($posts) > 0)
            @if($posts->hasPages())
                <div class="container">
                    <div class="pagination-wrap mt--15 mt-md--10">
                        <p class="page-ammount">Trang {{$posts->currentPage()}}/{{$posts->lastPage()}}</p>
                        <ul class="pagination">
                            @if(!$posts->onFirstPage())
                                <li><a href="{{"?page_post=1"}}"
                                       class="first">|&lt;</a></li>
                                <li><a href="{{$posts->previousPageUrl()}}" class="prev">&lt;</a></li>
                            @endif
                            @for($i = 1;$i <= $posts->lastPage();$i++)
                                @php
                                    $item_per_page = Request::get('item_per_page');
                                    $sorted_by = Request::get('sorted_by');
                                    $url =  request()->fullUrlWithQuery([
                                        'item_per_page_post' => $item_per_page,
                                        'sorted_by' => $sorted_by,
                                        'page_post' => $i
                                    ]);
                                @endphp
                                <li><a href="{{$url}}"
                                       @if($i == $posts->currentPage()) class="current" @endif>{{$i}}</a></li>
                            @endfor
                            <li><a href="{{$posts->nextPageUrl() . '?q=' . $_GET['q']}}" class="next">&gt;</a></li>
                            <li><a href="{{"?page_post=".$posts->lastPage() . '?q=' . $_GET['q']}}" class="next">&gt;|</a>
                            </li>
                        </ul>
                    </div>
                </div>
            @endif
        @endif
    </section>
    @else
        <section class="text-center no-result-search" style="font-size: 24px">Không tìm thấy kết quả cho
            "{{$search}}"
        </section>
    @endif
@endsection
