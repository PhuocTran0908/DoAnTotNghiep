@php
$module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
@php
$metadata = json_decode($module->module_metadata,false);
$position = $metadata->content_position ?? '';
$content_type = $metadata->content_type;

$content_data = $metadata->content_data;
//dd($data_percent);
$video_url = '';

$media_type = $metadata->media_type ?? '';
$media_data = null;
if ($media_type == 'image'){
$media_data = json_decode($metadata->media_data->image,false);
}elseif($media_type == 'video'){
$media_data = $metadata->media_data;
$video_url = $metadata->media_data->video_url;
}
$button = $module->module_title_button;
$button_icon = $module->module_icon_button ?? "";
$button_url = $module->module_url_button ?? route('homepage');

$back_color = $back_img = '';

if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;

$db = false;

$show_video = false;
@endphp
@if(!empty($metadata))

@php
    $image = !empty($media_data) ? 'background-image: url(' . $media_data[0]->image . ')!important;' : "";
    $url = !empty($media_data) ? $media_data[0]->url : "";
    $title = !empty($media_data) ? $media_data[0]->title : "";
@endphp
<section class="intro-editor_section" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
  <div class="clearfix colelem" id="pu15843">
    <a @if (!empty($url)) href="{{ $url }}" @endif title="{{ $title ?? 'Padmechay' }}" style="{{ $image }}"
      class="intro-editor_section-image museBGSize rounded-corners grpelem shared_content" id="u15843" data-sizepolicy="fixed"
      data-pintopage="page_fixedCenter" data-content-guid="u15843_content">
    </a>
    <div class="intro-editor_section-content intro_editor-content rounded-corners clearfix grpelem" id="u16138">
      <div style="margin-top: 0!important" class="transition clearfix colelem shared_content" id="u15872-4"
        data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u15872-4_content">
        {!! $content_data !!}
      </div>
    </div>
  </div>
</section>
@endif
@endif