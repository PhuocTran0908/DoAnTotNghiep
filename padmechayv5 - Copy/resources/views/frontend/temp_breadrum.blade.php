<!--
<section class="page-title layer-overlay overlay-dark-9 section-typo-light bg-img-center" data-tm-bg-img="" data-tm-bg-color="#732027">
  <div class="container">
    <div class="section-content">
      <div class="row">
        <div class="col-md-12 text-center">
          <h2 class="title">{!! $breadrum_title !!}</h2>
          @if (!empty($categories) || !empty($breadrum_current) || !empty($breadrum_parent))
          <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <div class="breadcrumbs">
              <span><a href="/" rel="home">Trang chủ</a></span>
              @if (!empty($categories))
@foreach ($categories as $category)
<span>
                      <i class="fa fa-angle-right"></i>
                    </span>
                    <span>
                      <a href="{{ category_link($category->category_id, $category->category_slug) }}">
                        {{ $category->category_title }}
                      </a>
                    </span>
@endforeach
@else
@if (isset($breadrum_parent))
<span><i class="fa fa-angle-right"></i></span>
                    <span>
                        <a href="{{ $breadrum_parent_url }}">
                        {{ $breadrum_parent }}
                        </a>
                    </span>
@endif

                    <span><i class="fa fa-angle-right"></i></span>
                    <span class="active">{{ $breadrum_current }}</span>
@endif
            </div>
          </nav>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
-->

<div id="breadcrumb">
    {{-- <div class="h1 clearfix colelem shared_content" id="u17523-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u17523-4_content">
        <h1 id="u17523-2">{{$breadrum_title}}</h1>
    </div> --}}
    <div class="breadcrumb-content text-4 Link-Style-2 clearfix colelem shared_content" id="u17532-10"
        data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u17532-10_content">
        <p>
            <span>
                <a class="nonblock" data-savepage-href="index.html"
                    href="{{ route('homepage') }}">{{ session('lang') && session('lang') != '1' ? 'Home' : 'Trang chủ' }}</a>
            </span> /
            <span>
                <a class="nonblock" data-savepage-href="events.html"
                    href="">{{ session('lang') && session('lang') != '1' && $breadrum_title == 'Liên hệ' ? 'Contact' : $breadrum_title }}</a>
            </span>
        </p>
    </div>
</div>
