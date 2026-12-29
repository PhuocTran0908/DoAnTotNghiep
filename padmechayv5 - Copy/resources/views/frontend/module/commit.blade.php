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
    <style>
        .funfact {
            width: 277.5px !important;
        }

        .funfact:nth-child(1) {
            left: -585px !important;
        }

        .funfact:nth-child(2) {
            left: -285px !important;
        }

        .funfact:nth-child(3) {
            left: 0px !important;
        }

        .funfact:nth-child(4) {
            left: 285px !important;
        }
    </style>
    @if (!empty($content_data))    
    <section class="commit_section" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        <div class="clearfix colelem shared_content" id="pu4923" data-content-guid="pu4923_content">
            
            @foreach($content_data as $key => $item)
                @php
                    $imgorsvg = $item->imgorsvg ?? '';
                    $image = $item->item_slide_image ?? '';
                    $alt = $item->item_slide_image_alt ?? '';
                    $image_title = $item->item_slide_image_title ?? "";
                    $svg = $item->item_slide_svg ?? '';
                    $svg_color = $item->item_slide_svg_color ?? '';
                    $svg_height = !empty($item->item_slide_svg_height) ? $item->item_slide_svg_height : '50';
                    $svg_width = !empty($item->item_slide_svg_width) ? $item->item_slide_svg_width : '50';

                    $title = $item->item_slide_title ?? '';
                    $desc = $item->item_slide_desc ?? '';
                    $url = $item->item_slide_url ?? '#';
                    $title_url = $item->item_slide_title_url ?? '';

                    $value = $item->item_slide_value ?? '';
                    $unit = '';
                @endphp
                <div class="funfact">
                    <div>
                        <div style="width: 142px; height: 130px;background-image: url({{ asset('assets/frontend/image/global/circle-commit.png') }})!important;" class="museBGSize">
                            @if($item->imgorsvg == 'svg')
                            <style>
                                .svg-item-{{ $key }} > svg{
                                    fill: {{ $svg_color }};
                                    width: {{ $svg_width }}px;
                                    height: {{ $svg_height }}px;
                                    color: {{ $svg_color }};
                                }
                            </style>
                            <div style="background-image: unset!important;" class="svg-item-{{ $key }} museBGSize">
                                {!! $svg !!}
                            </div>
                            @else
                                <div style="background-image: url({{ $image }})!important;border-radius: 9999px; width: 50px; height: 50px;">
                                </div>
                            @endif
        
                        </div>
                    </div>
                    <div class="h4">
                        <h4>{{ $title }}</h4>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif
@endif
@endif