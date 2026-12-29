{{--@extends('frontend.layout.layout')--}}

@push('mystyle')
<link href="{{asset('assets/cta/style.css')}}" rel="stylesheet" type="text/css"/>
@endpush

@push('myscript')
<script>
    const urlClickCTA = "{{route('cta.click')}}";
</script>
@endpush

@if(!empty($showCta))

    @php
        $svg_phone = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50" zoomAndPan="magnify" viewBox="0 0 37.5 37.499999" height="50" preserveAspectRatio="xMidYMid meet" version="1.0"><defs><clipPath data-key="7de5bea346"><path d="M 0 0 L 37.007812 0 L 37.007812 37.007812 L 0 37.007812 Z M 0 0 " clip-rule="nonzero"></path></clipPath><clipPath data-key="134635a3eb"><path d="M 3.414062 3.414062 L 34.164062 3.414062 L 34.164062 34.164062 L 3.414062 34.164062 Z M 3.414062 3.414062 " clip-rule="nonzero"></path></clipPath><clipPath data-key="91aad5ba1c"><path d="M 0.75 0.75 L 36.75 0.75 L 36.75 36.75 L 0.75 36.75 Z M 0.75 0.75 " clip-rule="nonzero"></path></clipPath></defs><g clip-path="url(#7de5bea346)"><path fill="#ffffff" d="M 28.792969 20.382812 C 28.78125 20.382812 28.765625 20.382812 28.753906 20.382812 C 28.417969 20.382812 28.136719 20.121094 28.117188 19.78125 C 27.964844 17.183594 26.894531 14.71875 25.109375 12.832031 C 23.320312 10.945312 20.914062 9.746094 18.328125 9.457031 C 17.976562 9.414062 17.726562 9.097656 17.765625 8.75 C 17.804688 8.398438 18.125 8.144531 18.472656 8.183594 C 21.355469 8.511719 24.042969 9.847656 26.035156 11.953125 C 28.027344 14.054688 29.222656 16.808594 29.394531 19.707031 C 29.414062 20.058594 29.144531 20.359375 28.792969 20.382812 Z M 18.15625 12.800781 C 18.199219 12.449219 18.511719 12.199219 18.867188 12.234375 C 20.582031 12.429688 22.183594 13.226562 23.367188 14.480469 C 24.554688 15.734375 25.265625 17.371094 25.367188 19.097656 C 25.390625 19.449219 25.121094 19.753906 24.769531 19.773438 C 24.753906 19.773438 24.742188 19.773438 24.730469 19.773438 C 24.394531 19.773438 24.113281 19.511719 24.09375 19.171875 C 24.007812 17.75 23.421875 16.394531 22.441406 15.359375 C 21.460938 14.324219 20.140625 13.667969 18.71875 13.507812 C 18.371094 13.46875 18.117188 13.148438 18.15625 12.800781 Z M 27.765625 28.625 C 27.746094 28.648438 27.003906 29.347656 26.984375 29.367188 C 25.609375 30.6875 23.449219 30.953125 21.65625 30.53125 C 21 30.378906 20.363281 30.160156 19.746094 29.890625 C 16.96875 28.683594 14.328125 26.542969 12.210938 24.296875 C 10.078125 22.058594 8.085938 19.3125 7.027344 16.46875 C 6.792969 15.839844 6.609375 15.191406 6.488281 14.53125 C 6.164062 12.71875 6.542969 10.574219 7.9375 9.273438 C 7.957031 9.253906 8.699219 8.550781 8.71875 8.53125 C 10.097656 7.320312 11.277344 8.859375 12.378906 10.039062 C 13.320312 11.050781 14.898438 12.710938 14.636719 14.226562 C 14.492188 15.070312 13.59375 15.6875 13.285156 16.511719 C 12.886719 17.566406 13.074219 18.617188 13.738281 19.519531 C 14.183594 20.121094 14.726562 20.765625 15.308594 21.359375 C 15.871094 21.96875 16.484375 22.546875 17.0625 23.023438 C 17.925781 23.738281 18.964844 23.980469 20.039062 23.640625 C 20.882812 23.375 21.542969 22.511719 22.394531 22.414062 C 23.921875 22.230469 25.496094 23.898438 26.453125 24.890625 C 27.574219 26.054688 29.046875 27.3125 27.765625 28.625 Z M 18.75 -0.0078125 C 8.394531 -0.0078125 0 8.386719 0 18.742188 C 0 29.097656 8.394531 37.492188 18.75 37.492188 C 29.105469 37.492188 37.5 29.097656 37.5 18.742188 C 37.5 8.386719 29.105469 -0.0078125 18.75 -0.0078125 " fill-opacity="1" fill-rule="nonzero"></path></g><g clip-path="url(#134635a3eb)"><path fill="#ffffff" d="M 18.789062 3.414062 C 10.296875 3.414062 3.414062 10.296875 3.414062 18.789062 C 3.414062 27.277344 10.296875 34.164062 18.789062 34.164062 C 27.277344 34.164062 34.164062 27.277344 34.164062 18.789062 C 34.164062 10.296875 27.277344 3.414062 18.789062 3.414062 " fill-opacity="1" fill-rule="nonzero"></path></g><g clip-path="url(#91aad5ba1c)"><path fill="#00b951" d="M 28.390625 20.316406 C 28.378906 20.316406 28.367188 20.316406 28.355469 20.316406 C 28.03125 20.316406 27.761719 20.066406 27.742188 19.738281 C 27.59375 17.246094 26.566406 14.878906 24.851562 13.070312 C 23.136719 11.257812 20.828125 10.109375 18.34375 9.828125 C 18.007812 9.789062 17.765625 9.484375 17.804688 9.148438 C 17.84375 8.8125 18.148438 8.566406 18.484375 8.609375 C 21.25 8.921875 23.828125 10.207031 25.742188 12.222656 C 27.65625 14.242188 28.800781 16.886719 28.96875 19.667969 C 28.988281 20.007812 28.730469 20.296875 28.390625 20.316406 Z M 18.179688 13.035156 C 18.21875 12.699219 18.523438 12.460938 18.859375 12.496094 C 20.507812 12.683594 22.042969 13.449219 23.183594 14.652344 C 24.324219 15.851562 25.003906 17.425781 25.105469 19.082031 C 25.125 19.421875 24.867188 19.710938 24.527344 19.730469 C 24.515625 19.734375 24.503906 19.734375 24.492188 19.734375 C 24.167969 19.734375 23.898438 19.480469 23.878906 19.15625 C 23.796875 17.789062 23.234375 16.488281 22.292969 15.496094 C 21.351562 14.503906 20.085938 13.871094 18.722656 13.714844 C 18.386719 13.679688 18.144531 13.375 18.179688 13.035156 Z M 27.402344 28.230469 C 27.386719 28.25 26.671875 28.925781 26.652344 28.941406 C 25.332031 30.210938 23.261719 30.464844 21.539062 30.058594 C 20.910156 29.914062 20.300781 29.703125 19.707031 29.445312 C 17.039062 28.285156 14.503906 26.234375 12.472656 24.074219 C 10.425781 21.925781 8.511719 19.289062 7.496094 16.5625 C 7.269531 15.957031 7.09375 15.335938 6.980469 14.699219 C 6.667969 12.960938 7.03125 10.902344 8.371094 9.652344 C 8.390625 9.632812 9.097656 8.960938 9.121094 8.941406 C 10.445312 7.777344 11.578125 9.253906 12.632812 10.386719 C 13.535156 11.355469 15.050781 12.953125 14.800781 14.410156 C 14.660156 15.21875 13.800781 15.808594 13.503906 16.601562 C 13.121094 17.613281 13.300781 18.621094 13.941406 19.488281 C 14.367188 20.066406 14.890625 20.683594 15.445312 21.257812 C 15.988281 21.84375 16.574219 22.394531 17.128906 22.851562 C 17.960938 23.539062 18.957031 23.769531 19.988281 23.445312 C 20.796875 23.1875 21.433594 22.363281 22.246094 22.265625 C 23.714844 22.09375 25.226562 23.691406 26.148438 24.644531 C 27.222656 25.761719 28.636719 26.96875 27.402344 28.230469 Z M 18.75 0.746094 C 8.808594 0.746094 0.75 8.804688 0.75 18.742188 C 0.75 28.683594 8.808594 36.742188 18.75 36.742188 C 28.691406 36.742188 36.75 28.683594 36.75 18.742188 C 36.75 8.804688 28.691406 0.746094 18.75 0.746094 " fill-opacity="1" fill-rule="nonzero"></path></g></svg>';
        $svg_bottom = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 32 32"> <defs> <style>.cls-1{fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:2px;}</style> </defs> <title></title> <g id="chevron-bottom"> <line class="cls-1" x1="16" x2="7" y1="20.5" y2="11.5"></line> <line class="cls-1" x1="25" x2="16" y1="11.5" y2="20.5"></line> </g> </svg>';

        $text = false;
        if(isset($_GET['db_cta']))
        {
            dd($showCta);
        }
        
        $resultLap = $showCta['resultLap'] ?? null;
        $resultMb = $showCta['resultMb'] ?? null;
        
        $script_head = '';
        $script_body = '';
    @endphp
    
    {{--@section('content')--}}

    <div class="box-cta">
        <div class="js-cta">
            <div class="icon-ct">
                {!!$svg_phone!!}
            </div>
        </div>

        <div class="ctn-cta">
            @if(!empty($conversions))
                @php
                    $conversions = explode(',', $conversions->metadata);
                    $aw_conversion_id = $conversions[0];
                    $conversion_label = $conversions[1];
                @endphp
                <input type="hidden" name="aw_conversion_id" value="{{$aw_conversion_id}}">
                <input type="hidden" name="conversion_label" value="{{$conversion_label}}">
            @endif
            
            @if(!empty($resultLap))
                <div class="show-desktop">
                    <div class="tab-fixed-bottom">
                        <div class="tab-fixed-cta">
                            <?php
                            foreach ($resultLap as $key => $value) {
                                
                                $url = $value->url;
                                $target = 'target="_blank"';
                                $class_el = '';
                                $data_url = '';
                                
                                if($value->url_type == 'hotline')
                                {
                                    $url = 'tel:' . $value->url;
                                    $class_el = 'hotline_conversion';
                                    $data_url = "tel:" . $value->url;
                                    $target = ' id="number" onclick="gtag_report_conversion(' . "'tel:" . $value->url . "', '" . $value->title_lap . "'" . ')"';
                                    //$target = ' onclick="goog_report_conversion(' . "'tel:" . $value->url . "'". ')"';
                                }
                                
                                if($value->url_type == 'contact')
                                {
                                    $class_el = 'js-btn_cta_contact';
                                }
                        
                                if($value->url_type == 'zalo')
                                {
                                    $url = 'https://zalo.me/' . $value->url;
                                }
                            
                                $left_r = $value->left_r;
                                $mr_lr = $value->mr_lr;
                                $mr_b = $value->mr_b;
                                
                                $style = '';
                                
                                if($left_r == 'right')
                                {
                                    if($mr_lr != null)
                                    {
                                        //$style .= $left_r . ':' . $mr_lr .'px; left: unset;';
                                    }
                                    
                                }else{
                                    if($mr_lr != null)
                                    {
                                        //$style .= $left_r . ':' . $mr_lr .'px;';
                                    }
                                }
                                
                                if($mr_b != null)
                                {
                                    //$style .= 'bottom:' . $mr_b . 'px;';
                                }
                                
                                $check_http = explode('https://', $value->image);
                                
                                if(count($check_http) > 1)
                                {
                                    $image = $value->image;
                                }else{
                                    $image = url('/') . $value->image;
                                }
                                
                            ?>
                            <a href="<?php echo $url ?>" <?php echo $target;?> class="item-cm icon-social-cl <?php echo $class_el ?>" data-id="<?php echo $value->id ?>" data-url="<?php echo $data_url ?>" style="<?php echo $style;?>">
                                <div class="block ">
                                    <?php
                                    if($value->type_icon == 'image')
                                    {
                                    ?>
                                        <div class="icon">
                                          <img src="<?php echo $image ?>" alt="<?php echo $value->image_alt ?>" title="<?php echo $value->image_title ?>" class="image-social" width="50" height="50">
                                        </div>
                                    <?php
                                    }
                                    else{
                                        $meta = $value->metadata;
                    
                                        $metadata = $type_icon_laptop = $icon_chat_laptop = $svg_color_laptop = $svg_height_laptop = $svg_width_laptop = $background_svg = '';
                    
                                        if(!empty($meta))
                                        {
                                            $metadata = json_decode($meta, true);
                                            $icon_chat_laptop = $metadata['svg'];
                                            $svg_color_laptop = 'color: ' . $metadata['svg_color'] . ';';
                                            $svg_height_laptop = 'height: ' . $metadata['svg_height'] . 'px;';
                                            $svg_width_laptop = 'width: ' . $metadata['svg_width'] . 'px;';
                                            $background_svg = $metadata['svg_background'];
                                        }
                                        $style = $svg_color_laptop . $svg_height_laptop . $svg_width_laptop;
                                        if($background_svg == '')
                                        {
                                            $background_svg = 'padding: 0;';
                                        }
                                    ?>
                                        <div class="icon" style="<?php echo $background_svg;?><?php echo $style;?>">
                                            @if(!empty($metadata['svg_background']))
                                            <span class="has-bk"></span>
                                            @endif
                                            <span class="icon-svg">
                                                <span class="svg" style="">
                                                    <?php echo $icon_chat_laptop;?>
                                                </span>
                                            </span>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                    <?php
                                    if(!empty($value->title_lap))
                                    {
                                        $style_text = '';
                                        $title_color_lap = $value->title_color_lap ?? '';
                                        $title_background_lap = $value->title_background_lap ?? '';
                                        
                                        if(!empty($title_color_lap))
                                        {
                                            $check_color = explode('color:', $title_color_lap);
                                            
                                            if(count($check_color) == 1)
                                            {
                                                $style_text .= 'color: ' . $title_color_lap .';';
                                            }
                                            else{
                                                $style_text .= $title_color_lap;
                                            }
                                        }
                                        
                                        if(!empty($title_background_lap))
                                        {
                                            $check_bk = explode('background:', $title_background_lap);
                                            
                                            if(count($check_bk) == 1)
                                            {
                                                $style_text .= 'background: ' . $title_background_lap .';';
                                            }
                                            else{
                                                $style_text .= $title_background_lap;
                                            }
                                        }
                                        
                                        $text = true;
                                    ?>
                                    <div class="desc" style="<?php echo $style_text;?>">
                                        <?php echo $value->title_lap ?>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </a>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="js-showCta cursor">
                            <i class="fa fa-phone" aria-hidden="true"></i> <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            @endif

            @if(!empty($resultMb))
                <div class="show-mobile">
                    <div class="tab-fixed-bottom">
                        <div class="tab-fixed-cta">
                            @foreach ($resultMb as $key => $value)
                                @php
                                    $url = $value->url;
                                    $target = 'target="_blank"';
                                    $class_hotline = '';
                                    $data_url = '';
                                    
                                    if($value->url_type == 'hotline')
                                    {
                                        $url = 'tel:' . $value->url;
                                        $class_hotline = 'hotline_conversion';
                                        $data_url = "tel:" . $value->url;
                                        //$target = ' onclick="goog_report_conversion(' . "'tel:" . $value->url . "'". ')"';
                                    }
                            
                                    if($value->url_type == 'zalo')
                                    {
                                        $url = 'https://zalo.me/' . $value->url;
                                    }
                                
                                    $left_r = $value->left_r;
                                    $mr_lr = $value->mr_lr;
                                    $mr_b = $value->mr_b;
                                    
                                    $style = '';
                                    
                                    if($left_r == 'right')
                                    {
                                        if($mr_lr != null)
                                        {
                                            $style .= $left_r . ':' . $mr_lr .'px; left: unset;';
                                        }
                                        
                                    }else{
                                        if($mr_lr != null)
                                        {
                                            $style .= $left_r . ':' . $mr_lr .'px;';
                                        }
                                    }
                                    
                                    if($mr_b != null)
                                    {
                                        $style .= 'bottom:' . $mr_b . 'px;';
                                    }
                                    
                                    $check_http = explode('https://', $value->image);
                                    
                                    if(count($check_http) > 1)
                                    {
                                        $image = $value->image;
                                    }else{
                                        $image = url('/') . $value->image;
                                    }
                                    
                                    
                                    $style_text = '';
                                    $title_color_mb = $value->title_color_mb ?? '';
                                    $title_background_mb = $value->title_background_mb ?? '';
                                    
                                    if(!empty($title_background_mb))
                                    {
                                        $check_background_a = explode('background:', $title_background_mb);
                                        
                                        if(count($check_background_a) > 1)
                                        {
                                            $style .= $title_background_mb .';';
                                        }
                                        else{
                                            $style .= 'background: ' . $title_background_mb .';';
                                        }
                                    }
                                    
                                    if(!empty($title_color_mb))
                                    {
                                        $check_color = explode('color:', $title_color_mb);
                                        
                                        if(count($check_color) == 1)
                                        {
                                            $style_text .= 'color: ' . $title_color_mb .';';
                                        }
                                        else{
                                            $style_text .= $title_color_mb;
                                        }
                                    }                            
                                @endphp
                                <a href="{{$url}}" {{$target}} class="item-cm icon-social-cl {{$class_hotline}}" data-id="{{$value->id}}" data-url="{{$data_url}}" style="{{$style}}">
                                    <div class="block ">
                                        @if($value->type_icon == 'image')
                                            <div class="icon">
                                              <img src="{{$image}}" alt="{{$value->image_alt}}" title="{{$value->image_title}}" class="image-social" width="50" height="50">
                                            </div>
                                        @else
                                            @php
                                                $meta = $value->metadata;
                            
                                                $metadata = $type_icon_laptop = $icon_chat_laptop = $svg_color_laptop = $svg_height_laptop = $svg_width_laptop = $background_svg = '';
                            
                                                if(!empty($meta))
                                                {
                                                    $metadata = json_decode($meta, true);
                                                    $icon_chat_laptop = $metadata['svg'];
                                                    $svg_color_laptop = 'color: ' . $metadata['svg_color'] . ';';
                                                    $svg_height_laptop = 'height: ' . $metadata['svg_height'] . 'px;';
                                                    $svg_width_laptop = 'width: ' . $metadata['svg_width'] . 'px;';
                                                    $background_svg = $metadata['svg_background'];
                                                }
                                                $style = $svg_color_laptop . $svg_height_laptop . $svg_width_laptop;
                                                $style_box_svg = '';
                                                if($background_svg == '')
                                                {
                                                    $style_box_svg = 'padding: 0;';
                                                }
                                            @endphp
                                            <div class="icon" style="{{$background_svg}}">
                                                @if(!empty($metadata['svg_background']))
                                                    <span class="has-bk"></span>
                                                @endif
                                                <span class="icon-svg" style="{{$style_box_svg}}">
                                                    <span class="svg" style="{{$style}}">
                                                        {!!$icon_chat_laptop!!}
                                                    </span>
                                                </span>
                                            </div>
                                        @endif

                                        @if(!empty($value->title_mb))
                                            <div class="desc" style="{{$style_text}}">
                                                {{$value->title_mb}}
                                            </div>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="js-showCta cursor">
                            <i class="fa fa-phone" aria-hidden="true"></i> <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            @endif

            @if(!empty($resultJs))
                @foreach($resultJs as $key => $value)
                    @php
                        $script_head .= $value->script_head;
                        $script_body .= $value->script_body;
                    @endphp

                    @if(!empty($script_head))
                        @push('mystyle')
                            {!!$script_head!!}
                        @endpush
                    @endif
                    @if(!empty($script_body))
                        @push('myscript')
                            {!!$script_body!!}
                        @endpush
                    @endif
                @endforeach
            @endif
            
            {{--endsection--}}
            
            @if(!empty($text))
                @php
                    $height_text = '45px';
                @endphp
            
                @push('mystyle')
                    <style>
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(2) {
                            bottom: calc(60px + 20px);
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(3) {
                            bottom: calc(120px + 40px);
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(4) {
                            bottom: calc(180px + 60px);
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(5) {
                            bottom: calc(240px + 80px);
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(6) {
                            bottom: calc(300px + 100px);
                        }
                    </style>
                @endpush
            
            @else
            
                @push('mystyle')
                    <style>
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(2) {
                            bottom: 60px;
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(3) {
                            bottom: 120px;
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(4) {
                            bottom: 180px;
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(5) {
                            bottom: 240px;
                        }
                        
                        .tab-fixed-cta.laptop .icon-social-cl:nth-child(6) {
                            bottom: 300px;
                        }
                    </style>
                @endpush
            
            @endif
        </div>
    </div>
@endif