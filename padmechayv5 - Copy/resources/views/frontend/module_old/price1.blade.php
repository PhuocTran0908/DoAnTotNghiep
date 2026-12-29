@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata,false);
        $position = $metadata->content_position ?? '';
        $content_type = $metadata->content_type;
        if ($content_type == 'editor'){
            $content = $metadata->content_data ?? '';
        }else{
            $content = json_decode($metadata->content_data,false);
        }
        $media_type = $metadata->media_type ?? '';
        $media_data = null;
        if ($media_type == 'image'){
            $media_data = json_decode($metadata->media_data,false);
        }elseif($media_type == 'video'){
            $media_data = $metadata->media_data;
        }
        $button = $module->module_title_button;
        $button_icon = $module->module_icon_button ?? "";
        $button_url = $module->module_url_button ?? route('homepage');
    @endphp
    <section id="about-block-{{$module->module_id}}" class="about-area about-block bg--dark-3 mt-sm--30"
             data-module="{{$module->module_id}}"
             @if(!empty($module->module_background_color)) style="background-color: {{$module->module_background_color}} !important;" @endif>
        <div class="container container-fluid p-0">
            <div class="row no-gutters align-items-center">
                @if($position == 2)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        @if($media_type == 'image')
                            @if(count($media_data) > 1)
                                <div class="swiper-container slide-about">
                                    <div class="swiper-wrapper">
                                        @foreach($media_data as $key => $value)
                                            @php
                                                $image = $value->image;
                                               $alt = $value->alt;
                                               $title = $value->title;
                                            @endphp
                                            <div class="swiper-slide">
                                                <img class="w-100" src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- If we need pagination -->
                                    <div class="swiper-pagination"></div>
                                    <!-- If we need navigation buttons -->
                                    <div class="swiper-button-prev"></div>
                                    <div class="swiper-button-next"></div>
                                </div>

                            @else

                                @foreach($media_data as $key => $value)
                                    @php
                                        if (!isset($value->image) || empty($value->image)) countinue;
                                      $image = $value->image;
                                       $alt = $value->alt ?? '';
                                       $title = $value->title ?? '';
                                    @endphp
                                    <img src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                @endforeach
                            @endif

                        @else
                            {!! $media_data !!}
                        @endif
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        <div class="row">
                            <div class="col-10 offset-1">
                                <div class="about-text text-center">
                                    <h2 class="heading-secondary mb--40 mb-sm--30">
                                        {{$module->module_title}}
                                    </h2>
                                    @if(!empty($content))
                                        @if($content_type == 'editor')
                                            <div class="mb--40 mb-sm--30 text-left">
                                                {!! $content !!}
                                            </div>
                                        @else
                                            @if(is_array($content) && count($content) > 0)
                                                <div class="list-item-template">
                                                    @foreach($content as $item)
                                                        <div class="item-template">
                                                            <div class="icon">{!! $item->icon !!}</div>
                                                            <div class="content">
                                                                <div class="title">{{$item->title}}</div>
                                                                <div class="desc">{{$item->desc}}</div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endif
                                    @endif
                                    @if(!empty($button))
                                        <div class="about-btn-group text-center">
                                            <a href="{{$button_url}}"
                                               class="btn btn-style-3">{!! $button_icon !!}{{$button}}</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        <div class="row">
                            <div class="col-10 offset-1">
                                <div class="about-text text-center">
                                    <h2 class="heading-secondary mb--40 mb-sm--30">
                                        {{$module->module_title}}
                                    </h2>
                                    @if(!empty($content))
                                        @if($content_type == 'editor')
                                            <div class="mb--40 mb-sm--30 text-left">
                                                {!! $content !!}
                                            </div>
                                        @else
                                            @if(is_array($content) && count($content) > 0)
                                                <div class="list-item-template">
                                                    @foreach($content as $item)
                                                        <div class="item-template">
                                                            <div class="icon">{!! $item->icon !!}</div>
                                                            <div class="content">
                                                                <div class="title">{{$item->title}}</div>
                                                                <div class="desc">{{$item->desc}}</div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                            @endif
                                        @endif
                                    @endif
                                    @if(!empty($button))
                                        <div class="about-btn-group text-center">
                                            <a href="{{$button_url}}" class="btn btn-style-3">{{$button}}</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        @if($media_type == 'image')
                            @if(count($media_data) > 1)
                                <div class="swiper-container slide-about">
                                    <div class="swiper-wrapper">
                                        @foreach($media_data as $key => $value)
                                            @php
                                                $image = $value->image;
                                               $alt = $value->alt;
                                               $title = $value->title;
                                            @endphp
                                            <div class="swiper-slide">
                                                <img class="w-100" src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- If we need pagination -->
                                    <div class="swiper-pagination"></div>
                                    <!-- If we need navigation buttons -->
                                    <div class="swiper-button-prev"></div>
                                    <div class="swiper-button-next"></div>
                                </div>
                            @else
                                @foreach($media_data as $key => $value)
                                    @php
                                        $image = $value->image;
                                       $alt = $value->alt;
                                       $title = $value->title;
                                    @endphp
                                    <img src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                @endforeach
                            @endif
                        @else
                            {!! $media_data !!}
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
