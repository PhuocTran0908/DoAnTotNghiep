@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        }
        
        $imageconcern = (isset($metadata) && !empty($metadata->imageconcern)) ? json_decode($metadata->imageconcern,true) : [];
        $media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
        $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;

        $db = false;
        
        $class_col = 'col-lg-4 col-xl-4';
        
        if(!empty($content_data) && count($content_data) > 3)
        {
            $class_col = 'col-lg-6 col-xl-3';
        }
    @endphp
    @if(!empty($metadata))
        <section class="banner_category-section background-css ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            {{--@include('frontend.components.title_des_module')--}}
            <div class="row align-items-center justify-content-md-center animated" data-animate="" data-delay=".4">
                @foreach($content_data as $key => $item)

                  @php
                    $imgorsvg = $item->imgorsvg ?? '';
                    $image = $item->item_slide_image ?? '';
                    $svg = $item->item_slide_svg ?? '';
                    $title = $item->item_slide_title ?? '';
                    $alt = $item->item_slide_alt ?? '';
                    $desc = $item->item_slide_desc ?? '';
                    $title_url = $item->item_slide_title_url ?? '';
                    $url = $item->item_slide_url ?? '';
                    $icon = $item->item_slide_icon ?? '';
                  @endphp

                  <div class="{{$class_col}} item-banner-cat">
                    <div class="feature-current-item mb-lg-90">

                    @if(!empty($image) || !empty($svg))
                        <div class="feature-icon">
                        @if(!empty($imgorsvg == 'svg'))
                            {!! $item->item_slide_svg !!}
                        @else
                            @if(!empty($image))
                            <img src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                            @endif
                        @endif
                        </div>
                    @endif

                      @if(!empty($title) || !empty($icon))
                      <div class="inner-box">
                        @if(!empty($title))
                        <h4 class="title">{{$title}}</h4>
                        @endif
                        <div class="link">
                            @if(!empty($url))
                            <a href="{{$url}}">
                                <i class="fas fa-angle-right"></i>
                            </a>
                            @endif
                        </div>
                        @if(!empty($icon))
                        <div class="light-icon">
                          <span class="icon">{!!$icon!!}</span>
                        </div>
                        @endif
                      </div>
                      @endif

                    </div>
                  </div>
                @endforeach
            </div>
            <div class="btn-active">
                {!! renderCTAButton($module) !!}
            </div>
        </div>
        </section>
    @endif
@endif