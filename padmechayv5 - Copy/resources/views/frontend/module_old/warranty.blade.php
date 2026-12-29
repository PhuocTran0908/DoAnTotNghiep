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
        <section class="benefits three-col background-css" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
                <div class="row animated" data-animate="fadeIn" data-delay=".6" data-duration="2">
                    @foreach($content_data as $item)
                        <div class="col-lg-4">
                            <!-- <div class="row"> -->
                                <div class="benefits-card-three media align-items-stretch flex-column flex-sm-row overflow-hidden mb-30">
                                    @if(!empty($item->imgorsvg == 'svg'))
                                    <div class="col-md-4 benefits-icon d-flex align-items-center justify-content-center">
                                        <span class="icon-wrapper">
                                            <a href="{{ (!empty($item->item_slide_url)) ? $item->item_slide_url : '#' }}" title="{{ (!empty($item->item_slide_desc)) ? $item->item_slide_desc : ''}}">{!! $item->item_slide_svg !!}
                                            </a>
                                        </span>
                                    </div>
                                    @else
                                        @if(!empty($item->item_slide_image))
                                        <div class="col-md-4 benefits-icon d-flex align-items-center justify-content-center" style="
                                        background: url({{ (!empty($item->item_slide_image)) ? $item->item_slide_image : ''}}); background-size: cover; background-repeat: no-repeat;
                                        ">
                                        </div>
                                        @endif
                                    @endif
                                    <a href="{{ (!empty($item->item_slide_url)) ? $item->item_slide_url : '#' }}" title="{{ (!empty($item->item_slide_desc)) ? $item->item_slide_desc : ''}}">
                                    <div class="col-md-7 media-body">
                                        <h3>{{ (!empty($item->item_slide_title)) ? $item->item_slide_title : ''}}</h3>
                                        <div class="two-text-line">{{ (!empty($item->item_slide_desc)) ? $item->item_slide_desc : ''}}</div>
                                    </div>
                                    </a>
                                </div>
                            <!-- </div> -->
                        </div>
                    @endforeach
                </div>
                <div class="btn-active">
                    {!! renderCTAButton($module) !!}
                </div>
            </div>
        </section>
    @endif
@endif

