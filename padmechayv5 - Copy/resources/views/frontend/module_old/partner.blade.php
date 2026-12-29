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
    @endphp
    @if(!empty($metadata))
        <section class="background-css partner" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            {{--@include('frontend.components.title_des_module')--}}
            <h2 class="display-none">Đối tác</h2>
            <div class="animated" data-animate="zoomOut" data-delay="0" data-duration="2">
                <div class="row six-slider">
                    @foreach($content_data as $item)
                        @php
                            if (empty($item->item_slide_image)) continue;
                            $title = $item->item_slide_title ?? '';
                            $desc = $item->item_slide_desc ?? '';
                            $image = $item->item_slide_image ?? '';
                            $alt = $item->item_slide_image_alt ?? '';
                            $image_title = $item->item_slide_image_title ?? "";
                            $url = $item->item_slide_url ?? route('homepage');
                            $title_url = $item->item_slide_title_url ?? "";
                        @endphp
                            <div class="brand-card-two d-flex align-items-center justify-content-center p-3">
                                <a href="{{$url}}" title="{{$title_url}}">
                                    <img src="{{$image}}" alt="{{$alt}}" title="{{$image_title}}" class="filter-gray">
                                </a>
                            </div>
                    @endforeach
                </div>
                <div class="btn-active">
                    {!! renderCTAButton($module) !!}
                </div>
            </div>
        </div>
    </section>
    @endif
@endif