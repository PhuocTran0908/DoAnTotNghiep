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
        //dd($content_data);
    @endphp
    @if(!empty($metadata))
        <section class="fact-area history-block" id="statistic-block-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <div class="row">
                    <div class="col-lg-6 col-md-6 left">
                    @foreach($content_data as $key => $item)
                        @if($key % 2 == 0)
                        @php
                        $stt = $key + 1
                        //dd($item);
                        @endphp
                        <div class="history-item">
                            <div class="history-thumb animated" data-animate="fadeInUp" data-duration=".1s" data-delay="0.2s">
                                @if(!empty($item->item_slide_icon))
                                    {!! $item->item_slide_icon !!}
                                @else
                                    <img src="{{$item->item_slide_image}}" alt="{{$item->item_slide_image_alt}}"
                                         title="{{$item->item_slide_image_title}}">
                                @endif
                            </div>
                            <div class="history-content animated" data-animate="fadeInUp" data-duration=".1s" data-delay="0.2s">
                                <span>{{(!empty($item->item_slide_value)) ? $item->item_slide_value : ''}}</span>
                                <h4 class="title">{{(!empty($item->item_slide_title)) ? $item->item_slide_title : ''}}</h4>
                            </div>
                            <div class="number-box">
                                <span>{{($stt < 10) ? '0' . $stt : $stt}}</span>
                            </div>
                        </div>
                        @endif
                    @endforeach
                    </div>
                    <div class="col-lg-6 col-md-6 right">
                    @foreach($content_data as $key => $item)
                        @if($key % 2 != 0)
                        @php
                        $stt = $key + 1
                        @endphp
                        <div class="history-item pt-240 history-item-2">
                            <div class="animated history-thumb" data-animate="fadeInUp" data-duration=".1s" data-delay="0.2s">
                                @if(!empty($item->item_slide_icon))
                                    {!! $item->item_slide_icon !!}
                                @else
                                    <img src="{{$item->item_slide_image}}" alt="{{$item->item_slide_image_alt}}"
                                         title="{{$item->item_slide_image_title}}">
                                @endif
                            </div>
                            <div class="animated history-content" data-animate="fadeInUp" data-duration=".1s" data-delay="0.2s">
                                <span>{{(!empty($item->item_slide_value)) ? $item->item_slide_value : ''}}</span>
                                <h4 class="title">{{(!empty($item->item_slide_title)) ? $item->item_slide_title : ''}}</h4>
                            </div>
                            <div class="number-box">
                                <span>{{($stt < 10) ? '0' . $stt : $stt}}</span>
                            </div>
                        </div>
                        @endif
                    @endforeach
                    </div>
                </div>
            </div>
            {!! renderCTAButton($module) !!}
        </section>
    @endif
@endif