@php

$module = \App\Models\Cms_module::getModule(266);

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
<section class="banner-video_section myGallery" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
  @if (!empty($content_data))
    @foreach($content_data as $key => $banner)
    @php
      $image = $banner->item_slide_image ?? '';
      $image_title = $banner->item_slide_image_title ?? '';
      $image_alt = $banner->item_slide_image_alt ?? '';
      $url = $banner->item_slide_title_url ?? '';
    @endphp
    <div class="clearfix colelem" id="pu8354">
      <div class="banner-video-thumb browser_width grpelem shared_content" id="u8354-bw" data-content-guid="u8354-bw_content" style="height: 700px;">
        <div title="{{ $image_title }}" alt="{{ $image_alt }}" style="background-image: url({{ $image }})!important;" class="museBGSize" id="u8354">
          <!-- simple frame -->
        </div>
      </div>
      <div class="banner-video-content browser_width grpelem" id="u8370-bw" style="height: 700px;">
        <div class="rgba-background" id="u8370" style="padding: 0;height: inherit;">
          <div class="clearfix" id="u8370_align_to_page">
            <div class="PamphletWidget clearfix allow_click_through grpelem" id="pamphletu8474" style=""
              data-islightbox="true" data-sizepolicy="fluidWidth" data-pintopage="page_fixedCenter"
              data-contentlayout="lightbox" data-transitionstyle="fading">
              <div class="ThumbGroup clearfix grpelem" data-col-pos="0" id="u8475" data-sizepolicy="fluidWidth"
                data-pintopage="page_fixedCenter"
                style="pointer-events: none; width: 100%; margin-left: 0%; left: 0px; height: 122px;">
                <!-- none box -->
                <div class="popup_anchor allow_click_through grpelem" data-col-pos="0" id="u8477popup"
                  style="height: 122px; pointer-events: none;">
                  <a title="Padmechay" href="https://www.youtube.com/watch?v={{ $url }}" data-id="{{ $url }}" class="scpopiframe Thumb popup_element transition museBGSize wp-tab-active" data-col-pos="0" id="u8477"
                    data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-leftadjustmentdoneby="u8477popup"
                    role="button" tabindex="0" style="height: 122px;">
                    <!-- simple frame -->
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
  @endif
</section>
@endif