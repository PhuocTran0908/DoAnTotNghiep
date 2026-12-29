@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))

    @php
        $metadata = null;
        if (!empty($module->module_metadata)){
            $metadata = json_decode($module->module_metadata,false);
        }
        
        $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
        $media_data = (isset($metadata) && !empty($metadata)) ? json_decode($metadata->media_data,false) : [];
        
        $back_color = $back_img = '';
        $back_img = 'background-image: url(' . asset('assets/frontend/image/footer-bg.png') . ');';
        //if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;

        $db = false;
    @endphp
    @if(!empty($metadata))
    <section class="background-css mission-section" id="mission-block-{{$module->module_id}}" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}" data-tm-bg-img="{{$module->module_background}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            <div class="row flex-center animated" data-animate="fadeInLeft" data-delay="0" data-duration="2">
                @if(!empty($module->module_description))
                <div class="col-md-12 col-lg-6 col-xl-6 text-white p-md-60 p-xs-30" style="font-size:16px">
                    {!!$module->module_description!!}
                </div>
                @endif

                @if(!empty($module->module_description) || !empty($module->module_title))
                <div class="col-md-12 col-lg-6 col-xl-3">
                  <div class="free-counsulting-icon-box">
                    @if(!empty($module->module_avatar_small))
                    <img src="{{$module->module_avatar_small}}" alt="">
                    @endif
                    @if(!empty($module->module_title))
                    <h4 class="title mb-0">{{$module->module_title}}</h4>
                    @endif
                  </div>
                </div>
                @endif

                @if(!empty($module->module_background))
                <div class="col-xl-3">
                  <img class="divider-right-col-img" src="{{$module->module_avatar}}" alt="">
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif
@endif