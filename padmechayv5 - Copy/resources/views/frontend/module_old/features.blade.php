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

        $db = false;
    @endphp
    @if(!empty($metadata))
        <section class="feature-section background-css ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
        @if($back_color != '' && $back_img != '')
            <div class="background-over" style="{{$back_color}}"></div>
        @endif
        <div class="container">
            @include('frontend.components.title_des_module')
            <div class="row align-items-center justify-content-md-center animated" data-animate="fadeInLeft" data-delay=".4">
                @foreach($content_data as $key => $item)
                  <div class="col-lg-6 col-xl-3">
                    <div class="feature-current-item mb-lg-90">
                      <div class="feature-icon">
                        <i class="flaticon-contact-004-mail-3"></i>
                      </div>
                      <div class="inner-box">
                        <h4 class="title">Business Management</h4>
                        <div class="link"><a href="page-service-details.html"><i class="fas fa-angle-right"></i></a></div>
                        <div class="light-icon"><i class="flaticon-contact-004-mail-3"></i></div>
                      </div>
                    </div>
                  </div>
                @endforeach
                @if($db == true)
                <div class="col-lg-4 col-md-12 animated" data-animate="fadeInLeft" data-delay=".4">
                    <div class="row">
                    @foreach($content_data as $key => $item)
                        @if($key < 3)
                        <div class="col-md-12">
                            <div class="d-flex align-items-start mb-sm-0 mb-md-3 mb-lg-3">
                                <span class="ti-face-smile icon-size-md color-secondary mr-4">
                                    @if(!empty($item->imgorsvg == 'svg'))
                                    <a href="{{ (!empty($item->item_slide_url)) ? $item->item_slide_url : '#' }}" title="{{ (!empty($item->item_slide_desc)) ? $item->item_slide_desc : ''}}">{!! $item->item_slide_svg !!}
                                    </a>
                                    @else
                                        @if(!empty($item->item_slide_image))
                                        <img src="{{$item->item_slide_image}}" alt="$item->item_slide_alt" title="$item->item_slide_title">
                                        @endif
                                    @endif
                                </span>
                                <div class="icon-text">
                                    <h5 class="mb-2">
                                        {{ (!empty($item->item_slide_title)) ? $item->item_slide_title : ''}}
                                    </h5>
                                    <p>{{ (!empty($item->item_slide_desc)) ? $item->item_slide_desc : ''}}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="btn-active">
                {!! renderCTAButton($module) !!}
            </div>
        </div>
        </section>
    @endif
@endif