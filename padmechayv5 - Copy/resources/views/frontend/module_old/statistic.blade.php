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
        
        $class_right = 'col-md-12';
        $class_item = 'col-md-3 col-sm-6';
        
        $back_color = $back_img = '';
        
        //if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
        
    @endphp
    @if(!empty($content_data))
    <section class="background-css fact-area statistic-block" id="statistic-block-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
        <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')

            <div class="row no-gutters animated" data-animate="fadeInDown" data-delay="1" data-duration="1">
                @if(!empty($module->module_background) || !empty($module->module_avatar))
                    @php
                    $class_right = $class_item = 'col-md-6 col-sm-12';
                    @endphp
                   <div class="col-md-6 col-sm-12">
                      <div class="counter-image">
                        @if(!empty($module->module_background))
                         <div class="rotmate-image rotateme">
                            <img src="{{$module->module_background}}" title="{{$module->module_name}}" alt="{{$module->module_name}}">
                        </div>
                        @endif
                        @if(!empty($module->module_avatar))
                        <div class="top-img">
                            <img src="{{$module->module_avatar}}" alt="{{$module->module_name}}" title="{{$module->module_name}}">
                        </div>
                        @endif
                      </div>
                   </div>
                @endif
                <div class="{{$class_right}} col-xs-12">
                    <div class="grid grid-4_lg grid-2_md grid-2_sm grid-30" data-animate="fadeInDown" data-delay="1" data-duration="2">
                    @foreach($content_data as $item)
                        @php
                            //if (empty($item->item_slide_image)) continue;

                            $imgorsvg = $item->imgorsvg ?? '';
                            $image = $item->item_slide_image ?? '';
                            $alt = $item->item_slide_image_alt ?? '';
                            $image_title = $item->item_slide_image_title ?? "";
                            $svg = $item->item_slide_svg ?? '';

                            $title = $item->item_slide_title ?? '';
                            $desc = $item->item_slide_desc ?? '';
                            $url = $item->item_slide_url ?? '#';
                            $title_url = $item->item_slide_title_url ?? '';

                            $value = $item->item_slide_value ?? '';
                            $unit = '';

                            if($value > 1000000000)
                            {
                                $num = $value / 1000000000;
                                $unit = 'Tỷ';
                            }

                            if($value > 1000000)
                            {
                                $num = $value / 1000000;
                                $unit = 'Triệu';
                            }else
                            {
                                if($value > 1000)
                                {

                                    $num = $value / 1000;
                                    $unit = 'Nghìn';
                                }
                            }
                        @endphp
                        
                        @if(!empty($image) || !empty($svg) || !empty($value) || !empty($title))
                        <div class="grid-item grid-item-statistic">
                          <div class="tm-sc-funfact-current-style funfact">
                            @if(!empty($image) || !empty($svg))
                                <div class="funfact-icon">
                                @if($item->imgorsvg == 'svg')
                                    {!! $svg !!}
                                @else
                                    @if(!empty($image))
                                    <img class="mb-20" src="{{$image}}" alt="{{$item->item_slide_image_alt}}"
                                         title="{{$item->item_slide_image_title}}">
                                    @endif
                                @endif
                                </div>
                            @endif
                            @if(!empty($value))
                            <h2 class="counter">
                              <span class="animate-number" data-value="{{$value}}" data-animation-duration="1000">0</span>
                            </h2>
                            @endif
                            @if(!empty($title))
                            <p class="title">{{$title}}</p>
                            @endif
                          </div>
                        </div>
                        @endif
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
        {!! renderCTAButton($module) !!}
    </section>
    @endif
@endif