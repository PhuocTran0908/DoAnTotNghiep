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


// -------------------------------
$module_name_second = '';
if(isset($module->module_name_second)) $module_name_second = $module->module_name_second;

@endphp
@if(!empty($metadata))
<section class="customer-review_section slideshow_section" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
    <div class="clearfix colelem" id="pu8760">
        <div class="PamphletWidget clearfix grpelem" id="pamphletu8640" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-contentlayout="stack" data-transitionstyle="fading">
            <div class="popup_anchor" id="u8645popup" style="width: max-content;">
                <div class="slideshow-container ContainerGroup clearfix anchor-parent" id="u8645" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                    @if (!empty($content_data))
                    @foreach($content_data as $key => $item)
                        @php
                            $imgorsvg = $item->imgorsvg ?? '';
                            $image = $item->item_slide_image ?? '';
                            $svg = $item->item_slide_svg ?? '';
                            $title = $item->item_slide_title ?? '';
                            $role = $item->item_slide_role ?? 'Khách hàng';
                            $alt = $item->item_slide_alt ?? '';
                            $desc = $item->item_slide_desc ?? '';
                            $title_url = $item->item_slide_title_url ?? '';
                            $url = $item->item_slide_url ?? '';
                            $icon = $item->item_slide_icon ?? '';
                            $image_title = $item->item_slide_image_title ?? '';
                            $image_alt = $item->item_slide_image_alt ?? '';
                        @endphp
                        <div class="mySlides fade Container clearfix grpelem wp-panel" id="u8647" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tabpanel"  @if ($key == 0) style="display: block;" @else  style="display: none;"  @endif>
                            <div class="clearfix grpelem shared_content" id="u8632" data-content-guid="u8632_content">
                                <div class="review h4 clearfix colelem relative" id="u11059-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                                    <div class="thumb-review">
                                        <img width="30px" height="30px" loading="lazy" src="{{ $image }}" alt="{{ $image_alt }}" title="{{ $image_title }}">
                                    </div>
                                    <h4>{{ $title }}</h4>
                                </div>
                                <div class="text-4 clearfix colelem" id="u8616-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                                    <p>{{ $role }}</p>
                                </div>
                                <div class="text-1 clearfix colelem" id="u8624-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                                    {{ $desc }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="anchor-item-circle ThumbGroup clearfix grpelem" id="u8641" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tablist">
                        @for ($i = 0; $i < count($content_data); $i++)
                        <div class="popup_anchor" id="u10972popup">
                            <div onclick="currentSlide({{ $i + 1 }})" class="dot Thumb popup_element transition rounded-corners wp-tab-active @if ($i==0) PamphletThumbSelected @endif" id="u10972" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="0" style="">
                                <!-- simple frame -->
                            </div>
                        </div>
                        @endfor
                    </div>
                    @endif
                </div>
                <a title="Slide trước" class="prev" onclick="plusSlides(-1)">❮</a>
                <a title="Slide sau" class="next" onclick="plusSlides(1)">❯</a>
            </div>
        </div>
    </div>
</section>
@endif
@endif