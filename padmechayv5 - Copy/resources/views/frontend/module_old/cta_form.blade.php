@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata,false);
        $position = $metadata->content_position ?? 1;
        $media_data = json_decode($metadata->media_data,false);
        $button = $module->module_title_button ?? "Gửi thông tin";
        $button_icon = $module->module_icon_button ?? "";
        $button_url = $module->module_url_button ?? route('homepage');
        $show_name = $metadata->show_name ?? false;
        $show_phone = $metadata->show_phone ?? false;
        $show_email = $metadata->show_email ?? false;
        $show_address = $metadata->show_address ?? false;
        $show_note = $metadata->show_note ?? false;
        $is_required_name = $metadata->is_required_name ?? false;
        $is_required_phone = $metadata->is_required_phone ?? false;
        $is_required_email = $metadata->is_required_email ?? false;
        $is_required_address = $metadata->is_required_address ?? false;
        $is_required_note = $metadata->is_required_note ?? false;
    @endphp
    <div class="about-area bg--dark-3 mt-sm--30" data-module="{{$module->module_id}}"
         @if(!empty($module->module_background_color)) style="background-color: {{$module->module_background_color}} !important;" @endif>
        <div class="container-fluid p-0">
            <div class="row no-gutters align-items-center">
                @if($position == 2)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        @if(count($media_data) > 1)
                            <div class="swiper-container slide-about">
                                <div class="swiper-wrapper">
                                    @foreach($media_data as $key => $value)
                                        @php
                                            $image = $value->image;
                                           $alt = $value->alt;
                                           $title = $value->title;
                                        @endphp
                                        <div class="swiper-slide">
                                            <img class="w-100" src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                        </div>
                                    @endforeach
                                </div>
                                <!-- If we need pagination -->
                                <div class="swiper-pagination"></div>
                                <!-- If we need navigation buttons -->
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        @else
                            @foreach($media_data as $key => $value)
                                @php
                                    if (!isset($value->image) || empty($value->image)) countinue;
                                       $image = $value->image;
                                       $alt = $value->alt ?? '';
                                       $title = $value->title ?? '';
                                @endphp
                                <img src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                            @endforeach
                        @endif
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 pb-4">
                        <div class="row">
                            <div class="col-10 offset-1">
                                <div class="about-text text-center">
                                    <h2 class="heading-secondary mt-3 mb-3">
                                        {{$module->module_title}}
                                    </h2>
                                    @if(!empty($module->module_description))
                                        <div class="desc mb-3">
                                            {!! $module->module_description !!}
                                        </div>
                                    @endif
                                    <form class="form form--contact text-left" action="{{route('send.contact')}}"
                                          id="contact-form-{{$module->module_id}}" method="POST">
                                        @csrf
                                        @if($show_name)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_name">Họ Tên @if($is_required_name)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_name" id="customer_name"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_phone)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_phone">Số điện thoại @if($is_required_phone)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_phone" id="customer_phone"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_email)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_email">Email @if($is_required_email)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="email" name="customer_email" id="customer_email"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_address)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_address">Địa chỉ@if($is_required_address)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_address" id="customer_address"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_note)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_message">Lời nhắn @if($is_required_note)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                            <textarea name="customer_message" id="customer_message"
                                                      class="form__input form__input--3 form__input--textarea"></textarea>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="form-row">
                                            <div class="col-md-3"></div>
                                            <div class="col-md-9">
                                                <div class="g-recaptcha"
                                                     data-sitekey="{{env("GOOGLE_CAPCHA_KEY", "")}}"></div>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-12 text-center">
                                                <button type="submit" class="form__submit font-weight-bold"
                                                        style="background-color: #fdb866;color: #231d1d">{!! $button_icon !!}{{$button}}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 pb-4">
                        <div class="row">
                            <div class="col-10 offset-1">
                                <div class="about-text text-center">
                                    <h2 class="heading-secondary mt-3 mb-3">
                                        {{$module->module_title}}
                                    </h2>
                                    @if(!empty($module->module_description))
                                        <div class="desc mb-3">
                                            {!! $module->module_description !!}
                                        </div>
                                    @endif
                                    <form class="form form--contact text-left" action="{{route('send.contact')}}"
                                          id="contact-form-{{$module->module_id}}" method="POST">
                                        @csrf
                                        @if($show_name)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_name">Họ Tên @if($is_required_name)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_name" id="customer_name"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_phone)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_phone">Số điện thoại @if($is_required_phone)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_phone" id="customer_phone"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_email)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_email">Email @if($is_required_email)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="email" name="customer_email" id="customer_email"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_address)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_address">Địa chỉ@if($is_required_address)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_address" id="customer_address"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if($show_note)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_message">Lời nhắn @if($is_required_note)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                            <textarea name="customer_message" id="customer_message"
                                                      class="form__input form__input--3 form__input--textarea"></textarea>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="form-row">
                                            <div class="col-md-3"></div>
                                            <div class="col-md-9">
                                                <div class="g-recaptcha"
                                                     data-sitekey="{{env("GOOGLE_CAPCHA_KEY", "")}}"></div>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-12 text-center">
                                                <button type="submit" class="form__submit font-weight-bold"
                                                        style="background-color: #fdb866;color: #231d1d">{!! $button_icon !!}{{$button}}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        @if(count($media_data) > 1)
                            <div class="swiper-container slide-about">
                                <div class="swiper-wrapper">
                                    @foreach($media_data as $key => $value)
                                        @php
                                            $image = $value->image;
                                           $alt = $value->alt;
                                           $title = $value->title;
                                        @endphp
                                        <div class="swiper-slide">
                                            <img class="w-100" src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                                        </div>
                                    @endforeach
                                </div>
                                <!-- If we need pagination -->
                                <div class="swiper-pagination"></div>
                                <!-- If we need navigation buttons -->
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>

                        @else
                            @foreach($media_data as $key => $value)
                                @php
                                    if (!isset($value->image) || empty($value->image)) countinue;
                                       $image = $value->image;
                                       $alt = $value->alt ?? '';
                                       $title = $value->title ?? '';
                                @endphp
                                <img src="{{$image}}" alt="{{$alt}}" title="{{$title}}">
                            @endforeach
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
    @push('myscript')
        <script>
            $('#contact-form-{{$module->module_id}}').validate({
                rules: {
                    @if($is_required_name)
                    "customer_name": {
                        required: true,
                    },
                    @endif
                        @if($is_required_phone)
                    "customer_phone": {
                        required: true,
                        phoneUK: true
                    },
                    @endif
                        @if($is_required_email)
                    "customer_email": {
                        required: true,
                    },
                    @endif
                        @if($is_required_note)
                    "customer_message": {
                        required: true,
                    },
                    @endif
                        @if($is_required_address)
                    "customer_address": {
                        required: true,
                    },
                    @endif
                },
                messages: {
                    "customer_name": {
                        required: "* Vui lòng nhập họ tên",
                    },
                    "customer_phone": {
                        required: "* Vui lòng nhập số điện thoại"
                    },
                    "customer_email": {
                        required: "* Vui lòng nhập địa chỉ Email"
                    },
                    "customer_message": {
                        required: "* Vui lòng nhập lời nhắn"
                    },
                    "customer_address": {
                        required: "* Vui lòng nhập địa chỉ"
                    },
                }, submitHandler: function (form) {
                    form.submit();
                }
            });
        </script>
    @endpush
@endif
