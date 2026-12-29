@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata,false);
        $position = $metadata->content_position ?? '';
        $content_type = $metadata->content_type;

        $content_data = $metadata->content_data;

        $data_percent = $data_text = null;

        if(!empty($content_data))
        {
            $data_percent = $content_data->data_percent;
            $data_text = $content_data->data_text;
        }
        //dd($data_percent);
        $video_url = '';
        
        $media_type = $metadata->media_type ?? '';
        $media_data = null;
        if ($media_type == 'image'){
            $media_data = json_decode($metadata->media_data->image,false);
            $video_url = $metadata->media_data->video_url;
        }elseif($media_type == 'video'){
            $media_data = $metadata->media_data;
        }
        $button = $module->module_title_button;
        $button_icon = $module->module_icon_button ?? "";
        $button_url = $module->module_url_button ?? route('homepage');
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;

        $db = false;
        
        $show_video = false;
    @endphp
    @if(!empty($metadata))
        <section class="intro_editor-section background-css ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
            <div class="container">
                <div class="row">
                    @if(!empty($module->module_avatar))
                  <div class="col-lg-12 col-xl-6 animated" data-animate="" data-delay="1" data-duration="2">
                    <img src="{{$module->module_avatar}}" alt="">
                  </div>
                  @endif
                  <div class="col-lg-12 col-xl-6 mt-lg-50 animated" data-animate="fadeInRight" data-delay="1" data-duration="2">
                    @if(!empty($module->module_name_second))
                    <h6 class="mt-0 font-italic sub-title-icon">{{$module->module_name_second}}</h6>
                    @endif
                    @if(!empty($module->module_title))
                    <h2 class="mb-40">{{$module->module_title}}</h2>
                    @endif
                    @if(!empty($module->module_description))
                    {!!$module->module_description!!}
                    @endif

                    @if(!empty($data_percent))
                        @foreach($data_percent as $key => $item)

                        @php
                        $percent = $item->percent ?? '';
                        $text = $item->text ?? '';
                        @endphp

                        <div class="tm-sc tm-sc-progress progress-item theme-style mb-30">
                            @if(!empty($text))
                              <div class="progress-title">
                                <h6>{{$text}}</h6>
                              </div>
                            @endif
                            @if(!empty($percent))
                              <div class="tm-sc-progress-bar progress-bar-floating-percent" data-percent="{{$percent}}" data-bar-height="">
                                <div class="progress-title-holder">
                                  <span class="percent"><span class="symbol-left"></span><span class="value">{{$percent}}</span><span class="symbol-right">%</span></span>
                                </div>
                                <div class="progress-holder">
                                  <div class="progress-content" data-width="{{$percent}}%"></div>
                                </div>
                              </div>
                            @endif
                        </div>
                        @endforeach
                    @endif

                    
                    <div class="row">
                      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                        @if(!empty($data_text))
                        <div class="tm-sc tm-sc-unordered-list list-style5 mb-50">
                          <ul>
                            @foreach($data_text as $key => $item)
                                @if(!empty($item))
                                <li>{{$item}}</li>
                                @endif
                            @endforeach
                          </ul>
                        </div>
                        @endif
                            
                        @if(!empty($module->module_title_button) && !empty($module->module_url_button))
                        {!!renderCTAButton($module)!!}
                        @endif
                      </div>
                      @if($show_video == true)
                        @php

                        $thumbnail = $media_data->video_avatar ?? '';
                        $thumbnail_view = (!empty($thumbnail)) ? $thumbnail : getThumbnailYoutube($media_data->video);

                        $linkEmbed = str_replace(' ', '&nbsp;', htmlentities(htmlspecialchars(getLinkEmbedYoutube($media_data->video), ENT_COMPAT)));

                        $video_title = $media_data->video_title ?? '';

                        @endphp
                        @if(!empty($media_data->video))
                          <div class="col-sm-12 col-md-6 col-lg-6 col-xl-5">
                            <div class="about-style-current-theme">
                              <div class="layer-content">
                                @if(!empty($thumbnail_view))
                                <img src="{{$thumbnail_view}}" alt="Image">
                                @endif
                                <div class="content-inner">
                                  <h3 class="title-video mt-0 text-white">{{$video_title}}</h3>
                                </div>
                                <div class="box-hover-effect play-video-button tm-sc-video-popup tm-sc-video-popup-button-with-text-right">
                                  <div class="effect-wrapper">
                                    <div class="icon">
                                      <i class="fa fa-play"></i>
                                    </div>
                                    <div class="video-button-text"></div>
    
                                    <a rel="fancybox-media" class="btn-play-video fancybox-media hover-link" data-lightbox-gallery="youtube-video" href="{{$linkEmbed}}" title=""></a>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        @endif
                    @endif
                    </div>
                  </div>
                </div>

            </div>
        </section>
    @endif
@endif