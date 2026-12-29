@php

    $module = \App\Models\Cms_module::getModule(265);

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
    <section class="banner-blade-php banner-section banner_section slideshow_section popup_anchor" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
    <div class="slideshow-container anchor-parent">
      @if (!empty($content_data))
            @foreach($content_data as $key => $banner)
              @php
                $image = $banner->item_slide_image ?? '';
                $image_title = $banner->item_slide_image_title;
                $image_alt = $banner->item_slide_image_alt ?? '';
                $title = $banner->item_slide_title ?? '';
                $desc = $banner->item_slide_desc ?? '';
                $title_url = $banner->item_slide_title_url ?? '';
                $url = $banner->item_slide_url ?? '';
                $icon = $banner->item_slide_icon ?? '';
              @endphp
              <div class="clearfix colelem mySlidesBanner fade Container" id="pu1939">
                      {{-- <div class="museBGSize grpelem shared_content" id="u1939" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u1939_content">
                      </div> --}}
                      @if(!empty($desc) || !empty($title_url) || !empty($title))
                        <div class="banner-section-content clearfix grpelem shared_content" id="pu4788-4" data-content-guid="pu4788-4_content">
                          <div class="h1 clearfix colelem shared_content" id="u4788-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u4788-4_content">
                              <h1 id="u4788-2">{{ $title }}</h1>
                          </div>
                          <div class="text-1 clearfix colelem shared_content" id="u4796-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u4796-4_content">
                            {!! $desc !!}
                          </div>
                          <a title="{{ $title_url ?? 'Padmechay' }}"  style="background-image: url(https://povarkova.com/sakura/images/button_r.png?crc=4017578943)!important" href="{{ $url }}" class="nonblock nontext anim_swing transition museBGSize clearfix colelem shared_content" id="u4804-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u4804-4_content">
                            <p class="button-1" id="u4804-2">{{ $title_url }}</p>
                          </a>
                        </div>
                      @endif
                      <div class="museBGSize grpelem shared_content" id="u4836" data-sizepolicy="fluidWidth" data-pintopage="page_fixedCenter" data-content-guid="u4836_content">
                          <img width="340px" height="135px" src="{{ $image }}" title="{{ $image_title }}" alt="{{ $image_alt }}">
                      </div>
              </div>
            @endforeach
      @endif
      </div>
      <span title="Slide trước" href-"javascript:void(0)" class="prev" onclick="plusSlidesBanner(-1)">❮</span>
      <span title="Slide sau" href="javascript:void(0)" class="next" onclick="plusSlidesBanner(1)">❯</span>
    </section>
@endif