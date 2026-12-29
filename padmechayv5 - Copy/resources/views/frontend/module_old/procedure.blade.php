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
        <section class="background-css procedure-section ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <div class="row align-items-center justify-content-md-center animated" data-animate="fadeInUp" data-delay="1" data-duration="2">
                    <div class="col-md-12 col-lg-6">
                        <div class="work-process-wrap">
                        @foreach($content_data as $key => $item)
                            @if($key % 2 == 0)
                                @php
                                    $classImg = 'left-shape';
                                    $classText = 'text-left';
                                    $classMargin = 'mr-4';
                                @endphp
                            @else
                                @php
                                    $classImg = 'right-shape';
                                    $classText = 'text-right';
                                    $classMargin = 'ml-4';
                                @endphp
                            @endif

                            <div class="process-icon-item {{$classImg}}">
                                <div class="d-flex align-items-center">
                                    <div class="process-icon {{$classMargin}}">
                                        @if(!empty($item->imgorsvg == 'svg'))
                                        <a href="{{ (!empty($item->item_slide_url)) ? $item->item_slide_url : '#' }}" title="{{ (!empty($item->item_slide_title)) ? $item->item_slide_title : ''}}">{!! $item->item_slide_svg !!}
                                        </a>
                                        @else
                                            @if(!empty($item->item_slide_image))
                                            <img src="{{$item->item_slide_image}}" alt="$item->item_slide_alt" title="$item->item_slide_title">
                                            @else
                                            <i class="fas fa-project-diagram color-primary"></i>
                                            @endif
                                        @endif
                                        
                                    </div>
                                    <div class="process-content {{$classText}}">
                                        <h5>{{ (!empty($item->item_slide_title)) ? $item->item_slide_title : ''}}</h5>
                                        <p>{{ (!empty($item->item_slide_desc)) ? $item->item_slide_desc : ''}}</p>
                                    </div>
                                </div>

                                @if($key == 0)
                                    @if($key < 2)
                                    <svg class="svg-line" x="0px" y="0px" width="312px" height="130px"><path fill="none" stroke="rgb(95, 93, 93)" stroke-width="1" stroke-dasharray="1300" stroke-dashoffset="0" d="M3.121,2.028 C3.121,2.028 1.003,124.928 99.352,81.226 C99.352,81.226 272.319,21.200 310.000,127.338" class="dashed1"></path><path fill="none" stroke="#ffffff" stroke-width="2" stroke-dasharray="6" stroke-dashoffset="1300" d="M3.121,2.028 C3.121,2.028 1.003,124.928 99.352,81.226 C99.352,81.226 272.319,21.200 310.000,127.338 " class="dashed2"></path></svg>
                                    @endif
                                @else
                                    @if($key < 2)
                                    <svg class="svg-line" x="0px" y="0px" width="312px" height="130px"><path fill="none" stroke="rgb(95, 93, 93)" stroke-width="1" stroke-dasharray="1300" stroke-dashoffset="0" d="M311.000,0.997 C311.000,0.997 313.123,123.592 214.535,79.996 C214.535,79.996 41.149,20.122 3.377,125.996" class="dashed1"></path><path fill="none" stroke="#ffffff" stroke-width="2" stroke-dasharray="6" stroke-dashoffset="1300" d="M311.000,0.997 C311.000,0.997 313.123,123.592 214.535,79.996 C214.535,79.996 41.149,20.122 3.377,125.996" class="dashed2"></path></svg>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="img-wrap">
                            @if(!empty($module->module_avatar))
                            <img title="{{$module->module_title}}" alt="{{$module->module_title}}" src="{{$module->module_avatar}}" class="img-center img-fluid">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="btn-active">
                    {!! renderCTAButton($module) !!}
                </div>
            </div>
        </section>
    @endif
@endif

