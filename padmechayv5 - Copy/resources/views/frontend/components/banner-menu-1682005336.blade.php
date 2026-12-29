@php
$module = \App\Models\Cms_module::getModule(259);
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
<section class="banner-menu_section" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
    <div class="h2 clearfix colelem shared_content" id="u5095-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u5095-4_content">
        <h2 id="u5095-2">{{ $module_name_second }}</h2>
    </div>
    @php
        $breakpoint_each = ceil(count($content_data) / 3);
        $start = 0;
        $end = 0;
    @endphp
    @for ($index = 1; $index <= (int)$breakpoint_each; $index++)
    @php
        $j = 0;
    @endphp
    <div class="clearfix colelem shared_content" id="pbuttonu5326" data-content-guid="pbuttonu5326_content">
            @for ($i = $start; $i < $end + 3; $i++)
                @php
                    $imgorsvg = $content_data[$i]->imgorsvg ?? '';
                    $image = $content_data[$i]->item_slide_image ?? '';
                    $image_title = $content_data[$i]->item_slide_image_title ?? '';
                    $image_alt = $content_data[$i]->item_slide_image_alt ?? '';

                    $svg = $content_data[$i]->item_slide_svg ?? '';
                    $title = $content_data[$i]->item_slide_title ?? '';
                    $alt = $content_data[$i]->item_slide_alt ?? '';
                    $desc = $content_data[$i]->item_slide_desc ?? '';
                    $title_url = !empty($content_data[$i]->item_slide_title_url) ? $content_data[$i]->item_slide_title_url : 'Padmechay';
                                        $url = !empty($content_data[$i]->item_slide_url) ? $content_data[$i]->item_slide_url : '#';
                    $icon = $content_data[$i]->item_slide_icon ?? '';
                    if($j == 0){
                    $id1 = 'buttonu5891';
                    $id2 = 'u5892-4';
                    }elseif($j == 1){
                    $id1 = 'buttonu5865';
                    $id2 = 'u5866-4';

                    }elseif($j == 2){
                    $id1 = 'buttonu5834';
                    $id2 = 'u5835-4';

                    }
                @endphp
               <a title="{{ $image_title ?? 'Padmechay' }}" style="overflow: hidden;" href="{{ $url }}" class="nonblock nontext Button sh museBGSize clearfix grpelem shared_content" id="{{ $id1 }}" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="buttonu5891_content">
                    <img width="340px" height="254px" loading="lazy" src="{{ $image }}"  title="{{ $image_title ?? 'Padmechay' }}" alt="{{ $image_alt ?? 'Padmechay' }}">
                    <!-- container box -->
                    <div style="background-image: unset!important; width:auto !important"  class="bl rgba-background rounded-corners transition h4 clearfix grpelem" id="{{ $id2 }}" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <h4 id="u5892-2">{{ $title }}</h4>
                    </div>
                </a>
                @php
                    $start++;
                    $j++;
                @endphp
            @endfor
            
            @php
                $end = $start;
            @endphp
    </div>
    @endfor
</section>
@endif
@endif