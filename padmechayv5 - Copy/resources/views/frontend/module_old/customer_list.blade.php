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
        <section class="background-css customer_list-section ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <div class="row one-sliders animated" data-animate="zoomIn" data-delay=".5" data-duration="2">
                    <!--<div class="col-md-12">-->
                    @php
                    $index = 0;
                    @endphp
                        <div class="row item-customer_list">
                        <div class="row">
                        @foreach($content_data as $key => $item)
                        @php
                            $index++
                        @endphp
                            @if(!empty($item->item_slide_image))
                                <div class="col-md-3 item-image-customer_list">
                                    <img src="{{$item->item_slide_image}}" alt="{{$item->item_slide_image_alt}}" title="{{$item->item_slide_image_title}}">
                                </div>
                            @endif
                        {{--@if($index % 8 == 0 && $index > 1)--}}
                        @if($index % 9 == 0)
                            </div>
                        </div>
                        <div class="row item-customer_list">
                            <div class="row">
                        @endif
                        @endforeach
                        </div>
                        </div>
                    <!--</div>-->
                </div>
                <div class="btn-active mt-4">
                    {!! renderCTAButton($module) !!}
                </div>
            </div>
        </section>
    @endif
@endif

