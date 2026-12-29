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
        
        $back_color = $back_img = '';
        
        if(!empty($module->module_background)) $back_img = 'background-image: url(' . $module->module_background . ');';
        if(!empty($module->module_background_color)) $back_color = 'background-color: '. $module->module_background_color;
                                
        if(isset($_GET['db_intro']))
        {
            //dd($content);
        }

    @endphp
    @if(!empty($metadata))
        <section class="intro-section background-css ptb-100" data-module="{{$module->module_id}}" style="{{$back_img}}{{$back_color}}">
            @if($back_color != '' && $back_img != '')
                <div class="background-over" style="{{$back_color}}"></div>
            @endif
            <div class="container">

                <div class="tm-sc-custom-columns-holder tm-cc-two-columns tm-cc-responsive-mode-1280">
                  <div class="tm-sc-custom-columns-holder-item bg-img-left block-section-left-part animated" data-animate="fadeInLeft" data-delay="1" data-duration="2" data-tm-bg-img="{{$module->module_background ?? ''}}" data-item-class="tm-custom-columns-11" data-1200-up="80px 15% 70px 10%" data-1199-down="80px 10% 70px 10%" data-991-down="80px 10% 70px 10%" data-767-down="80px 10% 70px 10%" data-575-down="80px 10% 70px 10%">
                    <div class="item-inner">
                      <div class="item-content tm-custom-columns-11">
                        @if(!empty($module->module_name_second))
                        <h6 class="text-theme-colored1">{{$module->module_name_second}}</h6>
                        @endif
                        @if(!empty($module->module_title))
                        <h2 class="mb-30">{{$module->module_title}}</h2>
                        @endif
                        @if(!empty($module->module_description))
                        {!!$module->module_description!!}
                        @endif

                        @if(!empty($data_percent))
                        <div class="row mb-60">
                            @foreach($data_percent as $key => $item)

                                @php
                                $percent = $item->percent;
                                $text = $item->text;
                                @endphp
                                <div class="col-sm-3 col-md-3 col-lg-3">
                                    <div class="tm-sc-pie-chart-current-style tm-sc-pie-chart mb-sm-20">
                                      <div class="pie-chart"
                                        data-bar-color="#207447"
                                        data-track-color="#f7f7f7"
                                        data-scale-color="#207447"
                                        data-scale-length="8"
                                        data-line-cap="round"
                                        data-line-width="4"
                                        data-size="120"
                                        data-percent="{{$percent}}">
                                        <span class="percent"></span>
                                      </div>
                                    </div>
                                </div>
                                @if(!empty($text))
                                <div class="col-sm-3 col-md-3 col-lg-3">
                                    <h5 class="mt-20 chart-title text-center text-md-start mb-sm-50">{{$text}}</h5>
                                </div>
                                @endif
                          @endforeach
                        </div>
                        @endif

                        @if(!empty($data_text))

                        <div class="row mb-30">
                            @foreach($data_text as $key => $item)
                                @if(!empty($item))
                                  <div class="col-sm-12 col-md-6 col-lg-6">
                                    <div class="tm-sc-unordered-list display-inline display-block mb-xs-0 list-style9 font-weight-700 text-theme-colored4">
                                      <ul>
                                        <li>{{$item}}</li>
                                      </ul>
                                    </div>
                                  </div>
                                @endif
                            @endforeach
                        </div>

                        @endif
                      </div>
                    </div>
                  </div>
                  <div class="tm-sc-custom-columns-holder-item z-index-1 layer-overlay overlay-theme-colored1-4 animated" data-animate="fadeInRight" data-delay="1" data-duration="2" data-tm-bg-img="{{$module->module_avatar ?? ''}}" data-item-class="tm-custom-columns-12" data-1200-up="50px 15% 50px 15%" data-1199-down="100px 10% 100px 10%" data-991-down="100px 10% 100px 10%" data-767-down="100px 10% 100px 10%" data-575-down="100px 10% 100px 10%">
                    <div class="item-inner">
                      <div class="item-content tm-custom-columns-12">

                      <div class="appointment-style-current-theme mb-md-30 p-xs-30" data-tm-margin-bottom="">
                        <h3 class="title mt-0">Gửi yêu cầu tư vấn</h3>
                        <div class="contact-form pt-15">
                          <!-- Contact Form -->
                          <form id="contact_form" name="contact_form" class="contact-form" action="{{route('send.contact')}}" method="post">
                            @csrf
                            <div class="row">
                                  <div class="col-sm-12">
                                    <div class="mb-3">
                                      <input name="customer_name" id="customer_name" class="form-control required" type="text" placeholder="Họ Tên *">
                                    </div>
                                  </div>

                                  <div class="col-sm-12">
                                    <div class="mb-3">
                                      <input name="customer_email" id="customer_email" class="form-control required" type="text" placeholder="Email ">
                                    </div>
                                  </div>

                                  <div class="col-sm-12">
                                    <div class="mb-3">
                                      <input name="customer_phone" id="customer_phone" class="form-control required" type="text" placeholder="Số điện *">
                                    </div>
                                  </div>

                                <div class="col-sm-12">
                                    <div class="mb-3">
                                      <textarea name="customer_message" id="customer_message" class="form-control required" rows="3" placeholder="Lời nhắn *"></textarea>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="g-recaptcha" data-sitekey="{{env("GOOGLE_CAPCHA_KEY", "")}}" style="display: none"></div>
                                </div>

                                <div class="col-sm-12">
                                  <button type="button" class="w-100 btn btn-md btn-circled btn-dark btn-theme-colored1" data-url="{{route('send.popupcontact')}}" data-type="ajax">Gửi tin</button>
                                </div>
                            </div>
                        </form>
                        </div>
                      </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </section>
    @endif
@endif