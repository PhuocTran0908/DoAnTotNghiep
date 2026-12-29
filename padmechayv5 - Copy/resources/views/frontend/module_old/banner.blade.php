@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
 @if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata,false);
        
        $imageconcern = (isset($metadata) && !empty($metadata->imageconcern)) ? json_decode($metadata->imageconcern,true) : [];
        $media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
        $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
        if(!empty($module->module_background) && !empty($module->module_avatar))
        {
            $back_img = '';
        }
        if(isset($_GET['db_slider'])) dd($list_banner);
    @endphp
    
    <section class="main-banner background-css position-relative slider-section" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
      @if(count($content_data) > 0)
        <h2 class="display-none">Banner slider</h2>
      <div class="container">
        <!-- <div class="row row-slider banner-slider"> -->
        <div class="row">
          <div class="col">
            <!-- START Sesom HTML RevSlider REVOLUTION SLIDER 6.2.19 -->
            <p class="rs-p-wp-fix"></p>
            <rs-module-wrap id="rev_slider_1_1_wrapper" data-alias="sesom-html-revslider" data-source="gallery" style="background:transparent;padding:0;margin:0px auto;margin-top:0;margin-bottom:0;">
              <rs-module id="rev_slider_1_1" style="" data-version="6.2.19">
                <rs-slides>
                @php
                $slide = 1;
                @endphp

                @foreach($content_data as $key => $banner)
                  @php
                    $image = $banner->item_slide_image ?? '';
                    $title = $banner->item_slide_title ?? '';
                    $desc = $banner->item_slide_desc ?? '';
                    $title_url = $banner->item_slide_title_url ?? '';
                    $url = $banner->item_slide_url ?? '';
                    $icon = $banner->item_slide_icon ?? '';
                  @endphp

                  @if(!empty($image))
                    <rs-slide data-key="rs-{{$key+1}}" data-title="{{$title ?? ''}}" data-thumb="{{$image}}" data-anim="ei:d;eo:d;s:d;r:0;t:slotslide-horizontal;sl:d;">
                      <img src="{{$image}}" title="slide12" width="1920" height="1280" data-parallax="off" class="rev-slidebg" data-no-retina>
                      @if(!empty($title))
                      <rs-layer
                        id="slider-{{$key+1}}-slide-{{$key+1}}-layer-{{$slide}}"
                        data-type="text"
                        data-rsp_ch="on"
                        data-xy="x:c;xo:0,50px,0,0;yo:200px,178px,147px,165px;"
                        data-text="w:normal;s:22,18,20,18;l:30,25,24,25;ls:0px,0px,0px,1px;fw:500;a:center;"
                        data-dim="w:380px,386px,400px,450px;"
                        data-frame_1="st:500;sp:1000;sR:500;"
                        data-frame_999="o:0;st:w;sR:7500;"
                        class="title-slider font-current-theme1"
                        style="z-index:11;text-transform:uppercase;"
                        >{{$title}}
                      </rs-layer>
                      @endif
                      @if(!empty($desc))
                      <rs-layer
                        id="slider-{{$key+1}}-slide-{{$key+1}}-layer-{{$slide+1}}"
                        class="desc-slider font-current-theme1"
                        data-type="text"
                        data-rsp_ch="on"
                        data-xy="x:c;xo:0,48px,0,0;yo:258px,239px,194px,215px;"
                        data-text="w:normal;s:90,72,72,42;l:95,85,85,55;ls:0px,0px,-1px,0px;fw:800;a:center;"
                        data-dim="w:auto,auto,auto,455px;"
                        data-frame_1="st:1100;sp:1000;sR:1100;"
                        data-frame_999="o:0;st:w;sR:6900;"
                        style="z-index:10;"
                        >{!!$desc!!}
                      </rs-layer>
                      @endif
                      @if(!empty($title_url) && !empty($url))
                      <rs-layer
                        id="slider-{{$key+1}}-slide-{{$key+1}}-layer-{{$slide+2}}"
                        class="btn-slider icon-slider font-current-theme1"
                        data-type="text"
                        data-rsp_ch="on"
                        data-xy="x:c;xo:0,50px,0,-8px;yo:500px,470px,410px,350px;"
                        data-text="w:normal;s:20,16,16,15;l:22,20,18,20;a:center;"
                        data-frame_1="st:1700;sp:1000;sR:1700;"
                        data-frame_999="o:0;st:w;sR:6300;"
                        style="z-index:9;"
                        >
                        @if(!empty($url))
                        <a href="{{$url}}" class="btn btn-lg btn-bordered btn-theme-colored1 text-white">
                        @endif

                          @if(!empty($icon))
                          <span class="icon">{!!$icon!!}</span>
                          @endif
                          {{$title_url}}

                        @if(!empty($url))
                        </a>
                        @endif
                      </rs-layer>
                      @endif
                      <rs-layer
                        id="slider-{{$key+1}}-slide-{{$key+1}}-layer-{{$slide+3}}"
                        data-type="shape"
                        data-rsp_ch="on"
                        data-text="w:normal;s:20,15,11,6;l:0,19,14,8;"
                        data-dim="w:100%;h:100%;"
                        data-basealign="slide"
                        data-frame_1="st:500;sp:1000;"
                        data-frame_999="o:0;st:w;sR:8000;"
                        style="z-index:3;background-color:rgba(0,0,0,0.5);"
                      >
                      </rs-layer>
                    </rs-slide>
                    @php
                    $slide++;
                    @endphp
                  @endif
                @endforeach
                </rs-slides>
              </rs-module>
            </rs-module-wrap>
          </div>
        </div>
      </div>
      @endif
    </section>
@endif