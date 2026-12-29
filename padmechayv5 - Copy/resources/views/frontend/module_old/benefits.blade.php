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
    @endphp
    @if(!empty($metadata))
        <section class="benefits-section background-css" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
            <div class="row animated" data-animate="fadeInUp" data-delay="1.5" data-duration="2">
                @foreach($content_data as $item)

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

                    @if(!empty($image) || !empty($title) || !empty($desc))

                        <div class="item-benefits col-md-6 col-xl-4">
                          <div class="tm-sc-services services-style-current-theme mb-lg-30">
                            <div class="tm-service">
                                @if(!empty($image))
                              <div class="thumb">
                                @if(!empty($image))
                                    <img class="w-100" src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                @endif
                                @if(!empty($icon))
                                    @if(!empty($url))
                                    <a href="{{$url}}" title="{{$title ?? ''}}">
                                    @endif
                                    <div class="icon">
                                      {!!$icon!!}
                                    </div>

                                    @if(!empty($url))
                                    </a>
                                    @endif
                                @endif
                              </div>
                                @endif
                              <div class="details">
                                @if(!empty($title))
                                <h4 class="title">
                                    @if(!empty($url))
                                    <a href="{{$url}}" title="{{$title ?? ''}}">
                                    @endif

                                        {{$title}}

                                    @if(!empty($url))
                                    </a>
                                    @endif
                                </h4>
                                @endif

                                @if(!empty($desc))
                                <div class="three-text-line">
                                    {!!$desc!!}
                                </div>
                                @endif
                              </div>
                            </div>
                          </div>
                        </div>

                    @endif

                @endforeach
            </div>
                            
            @if(!empty($module->module_title_button) && !empty($module->module_url_button))
            {!!renderCTAButton($module)!!}
            @endif
        </div>
    </section>
    @endif
@endif