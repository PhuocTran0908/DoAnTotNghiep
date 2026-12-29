@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = $imagecorner = $media_data = $content_data = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        
            $imagecorner = (isset($metadata) && !empty($metadata->imagecorner)) ? json_decode($metadata->imagecorner,true) : [];
            $media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
            $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
        }
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
    @endphp
    @if(!empty($metadata))
        <section class="background-css showcase-section ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                @if(is_array($media_data))
                <div class="row five-sliders animated" data-animate="fadeInLeft" data-delay=".5" data-duration="3">
                    @foreach($media_data as $key => $item)
                        @php
                            if (!isset($item->image) && empty($item->image)) continue;
                            $image = (!empty($item->image)) ? $item->image : '';
                            $alt = (!empty($item->alt)) ? $item->alt : '';
                            $title = (!empty($item->title)) ? $item->title : '';
                            $url = (!empty($item->url)) ? $item->url : '';
                        @endphp
                        <div class="image-item">
                            <img src="{{$image}}" alt="{{$alt}}" class="img-screen">
                            <img class="box-phone" src="{{asset('assets/frontend/image/iphone-12-pro-max.png')}}" alt="box">
                        </div>
                    @endforeach
                </div>
                <div class="btn-active">
                    {!! renderCTAButton($module) !!}
                </div>
                @endif
            </div>
        </section>
    @endif
@endif