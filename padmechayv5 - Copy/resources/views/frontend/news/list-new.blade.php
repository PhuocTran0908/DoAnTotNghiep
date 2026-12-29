@extends('frontend.layout.layout')
@section('content')

<div class="main-content-wrapper">
    <div class="blog-area pt--40 pb--80 pt-md--30 pb-md--60">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        @foreach($listNews as $news)
                            <div class="col-12 mb--30">
                                <article class="post listview sticky single-post format-image">
                                    <div class="post-media">
                                        <div class="image">
                                            <a href="blog-details-image.html">
                                                <img src="assets/img/blog/blog1.jpg" alt="blog">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="post-info">
                                        <header class="entry-header">
                                            <div class="entry-meta">
                                                <span class="post-author">
                                                    <span class="post-by">Post By:</span>
                                                    {!! $news->post_author_name !!}
                                                </span>

                                                <span class="post-date">{!! date('d-m-Y', strtotime($news->created_at)) !!}</span>
                                            </div>
                                            <h2 class="post-title"><a href="blog-details-image.html">{!! $news->post_title !!}</a></h2>
                                        </header>
                                        <div class="post-content">
                                            <p>{!! $news->post_title !!}</p>
                                        </div>
                                        <a href="{!! $news->post_slug !!}" class="btn btn-read-more btn-style-2">Continue Reading</a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
