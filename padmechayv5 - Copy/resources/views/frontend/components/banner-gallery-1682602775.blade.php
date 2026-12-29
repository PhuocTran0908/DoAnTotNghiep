@php

$module = \App\Models\Cms_module::getModule(267);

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
<section class="banner-category_section myGallery" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
    <div class="h2 clearfix colelem shared_content" id="u7148-4" data-sizepolicy="fixed"
        data-pintopage="page_fixedCenter" data-content-guid="u7148-4_content">

        <h2 id="u7148-2">{{ $module_name_second }}</h2>
    </div>
    @php
        $breakpoint_each = ceil(count($content_data) / 6);
        $start = 0;
        $end = 0;
    @endphp
    @for ($index = 1; $index <= (int)$breakpoint_each; $index++)
    @php
        $j = 0;
    @endphp
    <div class="PamphletWidget clearfix colelem" id="pamphletu7179" data-islightbox="true" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-contentlayout="lightbox" data-transitionstyle="fading">
        <div class="ThumbGroup clearfix grpelem" id="u7190" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tablist">
            @for ($i = $start; $i < $end + 6; $i++)
                @php
                    $imgorsvg = $content_data[$i]->imgorsvg ?? '';
                    $image = $content_data[$i]->item_slide_image ?? '';
                    $image_title = $content_data[$i]->item_slide_image_title ?? '';
                    $image_alt = $content_data[$i]->item_slide_image_alt ?? '';
                    $svg = $content_data[$i]->item_slide_svg ?? '';
                    $title = $content_data[$i]->item_slide_title ?? '';
                    $alt = $content_data[$i]->item_slide_alt ?? '';
                    $desc = $content_data[$i]->item_slide_desc ?? '';
                    $title_url = $content_data[$i]->item_slide_title_url ?? '';
                    $url = $content_data[$i]->item_slide_url ?? '';
                    $icon = $content_data[$i]->item_slide_icon ?? '';
                    $w = "340px";
                    $h = "254px";
                    if($j == 0){
                    $id1 = 'u7193';
                    $id2 = 'u7307';
                    }elseif($j == 1){
                    $id1 = 'u7493';
                    $id2 = 'u7531';
                    $w = "360px";
                    $h = "272px";

                    }elseif($j == 2){
                    $id1 = 'u7570';
                    $id2 = 'u7608';

                    }elseif($j == 3){
                    $id1 = 'u7629';
                    $id2 = 'u7680';
                    $w = "360px";
                    $h = "272px";
                    }elseif($j == 4){
                    $id1 = 'u7693';
                    $id2 = 'u7739';

                    }elseif($j == 5){
                    $id1 = 'u7757';
                    $id2 = 'u7808';
                    $w = "360px";
                    $h = "272px";
                    }else{
                    $id1 = 'u7757';
                    $id2 = 'u7808';
                    }
                @endphp
                <div class="popup_anchor" id="{{ $id1 }}popup">
                    <div title="{{ $image_title }}"
                        class="Thumb popup_element sh museBGSize clearfix" id="{{ $id1 }}" data-sizepolicy="fixed"
                        data-pintopage="page_fixedLeft" role="tab" tabindex="0" style="">
                        <img width="{{ $w }}" height="{{ $h }}" loading="lazy" src="{{ $image }}"  title="{{ $image_title ?? 'Padmechay' }}" alt="{{ $image_alt ?? 'Padmechay' }}">
                        <a title="{{ $image_title ?? 'Padmechay' }}"   href="{{ $image }}" class="transition rgba-background grpelem shared_content" id="{{ $id2 }}"
                            data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="{{ $id2 }}_content">
                            <!-- simple frame -->
                        </a>
                    </div>
                </div>

                @php
                    $start++;
                    $j++;
                @endphp
            @endfor
            @php
                $end = $start;
            @endphp
        </div>
    </div>
    @endfor
</section>
@endif
@endif