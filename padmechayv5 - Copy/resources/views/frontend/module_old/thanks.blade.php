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
        <section class="background-css thanks-section" id="mission-block-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <div class="row animated" data-animate="fadeInUp" data-delay=".5" data-duration="2">
                    <div class="col-md-6 box-content">
                        <div class="row relative one-slider">
                            @foreach($content_data as $key => $item)
                                @php
                                    $item_slide_title = $item->item_slide_title ?? '';
                                    $item_slide_desc = $item->item_slide_desc ?? '';
                                    $item_slide_image = $item->item_slide_image ?? '';
                                    $item_slide_image_alt = $item->item_slide_image_alt ?? '';
                                    $item_slide_image_title = $item->item_slide_image_title ?? '';
                                    $item_slide_value = $item->item_slide_value ?? '';
                                    $item_slide_role = $item->item_slide_role ?? '';
                                    $item_slide_url = $item->item_slide_url ?? '' ;
                                    $item_slide_title_url = $item->item_slide_title_url ?? "";
                                    $item_slide_icon = $item->item_slide_icon ?? "";
                                    $imgorsvg  = (!empty($item->imgorsvg)) ? $item->imgorsvg : '';
                                    $item_slide_svg  = (!empty($item->item_slide_svg)) ? $item->item_slide_svg : '';
                                @endphp
                                <div class="content">
                                    <div class="desc">{{$item_slide_desc}}</div>
                                    <div class="staff flex-center">
                                        <img src="{{$item_slide_image}}" title="{{$item_slide_image_title}}" alt="{{$item_slide_image_alt}}">
                                        <div class="name text-center">
                                            <h5>{{$item_slide_title}}</h5>
                                            <span>{{$item_slide_role}}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if(!empty($module->module_avatar))
                    <div class="col-md-6">
                        <div class="image-thanks relative">
                            <img src="{{$module->module_avatar}}" title="{{$module->module_name}}" alt="{{$module->module_name}}">
                        </div>
                    </div>
                    @endif
                </div>
                <div class="flex-center mt-5 btn-active">{!! renderCTAButton($module) !!}</div>
            </div>
        </section>
    @endif
@endif

