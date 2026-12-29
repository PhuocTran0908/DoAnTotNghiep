@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp

@if (!empty($module))
    @php
        $metadata = json_decode($module->module_metadata, false);
        $position = $metadata->content_position ?? 1;
        $media_data = json_decode($metadata->media_data, false);
        $button = $module->module_title_button ?? 'Đặt bàn';
        $button_icon = $module->module_icon_button ?? '';
        $button_url = $module->module_url_button ?? route('homepage');
        $show_name = $metadata->show_name ?? '';
        $show_phone = $metadata->show_phone ?? '';
        $show_guests = $metadata->show_guests ?? '';
        $show_date = $metadata->show_date ?? '';
        $show_time = $metadata->show_time ?? '';
        $is_required_name = $metadata->is_required_name ?? false;
        $is_required_phone = $metadata->is_required_phone ?? false;
        $is_required_guests = $metadata->is_required_guests ?? false;
        $is_required_date = $metadata->is_required_date ?? false;
        $is_required_time = $metadata->is_required_time ?? false;

        $is_placeholder_name = $metadata->is_placeholder_name ?? 'Họ tên';
        $is_placeholder_phone = $metadata->is_placeholder_phone ?? 'Số điện thoại';
        $is_placeholder_guests = $metadata->is_placeholder_guests ?? 'Số lượng khách';
        $is_placeholder_date = $metadata->is_placeholder_date ?? 'Ngày';
        $is_placeholder_time = $metadata->is_placeholder_time ?? 'Thời gian';
        // -------
        $module_name_second = $module->module_name_second ?? 'Đặt bàn';
    @endphp
    {{-- <div class="about-area bg--dark-3 mt-sm--30" data-module="{{$module->module_id}}"
         @if (!empty($module->module_background_color)) style="background-color: {{$module->module_background_color}} !important;" @endif>
        <div class="container-fluid p-0">
            <div class="row no-gutters align-items-center">
                @if ($position == 2)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        @if (count($media_data) > 1)
                            <div class="swiper-container slide-about">
                                <div class="swiper-wrapper">
                                    @foreach ($media_data as $key => $value)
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
                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        @else
                            @foreach ($media_data as $key => $value)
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
                                    @if (!empty($module->module_description))
                                        <div class="desc mb-3">
                                            {!! $module->module_description !!}
                                        </div>
                                    @endif
                                    <form class="form form--contact text-left" action="{{route('send.contact')}}"
                                          id="contact-form-{{$module->module_id}}" method="POST">
                                        @csrf
                                        @if ($show_name)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_name">Họ Tên @if ($is_required_name)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_name" id="customer_name"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_phone)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_phone">Số điện thoại @if ($is_required_phone)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_phone" id="customer_phone"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_email)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_email">Email @if ($is_required_email)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="email" name="customer_email" id="customer_email"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_address)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_address">Địa chỉ@if ($is_required_address)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_address" id="customer_address"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_note)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_message">Lời nhắn @if ($is_required_note)<sup>*</sup>@endif</label>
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
                                    @if (!empty($module->module_description))
                                        <div class="desc mb-3">
                                            {!! $module->module_description !!}
                                        </div>
                                    @endif
                                    <form class="form form--contact text-left" action="{{route('send.contact')}}"
                                          id="contact-form-{{$module->module_id}}" method="POST">
                                        @csrf
                                        @if ($show_name)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_name">Họ Tên @if ($is_required_name)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_name" id="customer_name"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_phone)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_phone">Số điện thoại @if ($is_required_phone)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_phone" id="customer_phone"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_email)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_email">Email @if ($is_required_email)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="email" name="customer_email" id="customer_email"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_address)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_address">Địa chỉ@if ($is_required_address)<sup>*</sup>@endif</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" name="customer_address" id="customer_address"
                                                           class="form__input form__input--3">
                                                </div>
                                            </div>
                                        @endif
                                        @if ($show_note)
                                            <div class="form-row mb--20">
                                                <div class="col-md-3 text-md-right">
                                                    <label for="customer_message">Lời nhắn @if ($is_required_note)<sup>*</sup>@endif</label>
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
                        @if (count($media_data) > 1)
                            <div class="swiper-container slide-about">
                                <div class="swiper-wrapper">
                                    @foreach ($media_data as $key => $value)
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
                            @foreach ($media_data as $key => $value)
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
    </div> --}}
    <section class="cta-form_section" data-module="{{ $module->module_id }}"
        @if (!empty($module->module_background_color)) style="background-color: {{ $module->module_background_color }} !important;" @endif>
        <a title="Đặt bàn" style="display: unset!important;height: 1px;" href="#"
            class="anchor_item colelem shared_content" id="reservation" data-sizepolicy="fixed" data-pintopage="page_fluidx"
            data-content-guid="reservation_content"></a>
        <div class="clearfix colelem" id="pu20564">
            <div class="h2 clearfix grpelem shared_content" id="u7885-4" data-sizepolicy="fixed"
                data-pintopage="page_fixedCenter" data-content-guid="u7885-4_content">

                <h2 id="u7885-2">{{ $module_name_second }}</h2>
            </div>
            <form method="post" enctype="multipart/form-data" action="{{ route('send.contact') }}"
                class="form-grp clearfix grpelem form form--contact" id="widgetu7903" data-sizepolicy="fixed"
                data-pintopage="page_fixedCenter">
                @csrf
                @if (!empty(session('success')))
                    <script>
                        alert('Thông tin của bạn đã được gửi.')
                    </script>
                @endif
                <input type="hidden" name="type_cta" value="true">
                @if ($show_name)
                    <div class="fld-grp clearfix grpelem empty" id="widgetu7911" data-required="true"
                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u7913-4" for="widgetu7911_input"
                            data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u7913-4_0_content">Name:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                            id="u7912-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input @if ($is_required_name) required @endif
                                class="wrapped-input shared_content" type="text" spellcheck="false"
                                placeholder="{{ $is_placeholder_name }}"
                                oninvalid="this.setCustomValidity('Vui lòng nhập tên')"
                                onchange="this.setCustomValidity('')" id="widgetu7911_input" name="customer_name"
                                data-sizepolicy="fixed" data-pintopage="page_fixedLeft"
                                data-content-guid="widgetu7911_input_content" value=""><label
                                class="wrapped-input fld-prompt" id="widgetu7911_prompt" for="widgetu7911_input"><span
                                    class="actAsPara shared_content"
                                    data-content-guid="widgetu7911_prompt_0_content">Name</span></label>
                        </span>
                    </div>
                @endif
                <div class="clearfix grpelem" id="u7906-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                    <p class="shared_content" data-content-guid="u7906-4_0_content">Submitting Form...</p>
                </div>
                <div class="clearfix grpelem" id="u7915-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                    <p class="shared_content" data-content-guid="u7915-4_0_content">The server encountered an error.</p>
                </div>
                <div class="clearfix grpelem" id="u7905-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                    <p class="shared_content" data-content-guid="u7905-4_0_content">Form received.</p>
                </div>
                <button class="submit-btn NoWrap museBGSize transition button-1 clearfix grpelem" id="u7904-4"
                    type="submit" value="Submit" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                    <div style="margin-top:-32px;height:32px;" class="shared_content"
                        data-content-guid="u7904-4_0_content">
                        <p>{{ $button }}</p>
                    </div>
                </button>
                @if ($show_phone)
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8040" data-required="true"
                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8042-4" for="widgetu8040_input"
                            data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8042-4_0_content">Cell
                                Phone:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                            id="u8043-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input @if ($is_required_phone) required @endif
                                class="wrapped-input shared_content" type="tel" spellcheck="false"
                                placeholder="{{ $is_placeholder_phone }}"
                                oninvalid="this.setCustomValidity('Vui lòng nhập số diện thoi')"
                                onchange="this.setCustomValidity('')" id="widgetu8040_input" name="customer_phone"
                                data-sizepolicy="fixed" data-pintopage="page_fixedLeft"
                                data-content-guid="widgetu8040_input_content" value=""><label
                                class="wrapped-input fld-prompt" id="widgetu8040_prompt"
                                for="widgetu8040_input"><span class="actAsPara shared_content"
                                    data-content-guid="widgetu8040_prompt_0_content">Phone</span></label>
                        </span>
                    </div>
                @endif
                @if ($show_guests)
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8097" data-required="true"
                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4"
                            for="widgetu8149_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8151-4_0_content">Guest:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                            id="u8226-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input @if ($is_required_guests) required @endif
                                class="wrapped-input shared_content" type="number" min="1"
                                id="widgetu8225_input" placeholder="{{ $is_placeholder_guests }}"
                                oninvalid="this.setCustomValidity('Vui lòng nhập số lượng')"
                                onchange="this.setCustomValidity('')" name="customer_guest" data-sizepolicy="fixed"
                                data-pintopage="page_fixedLeft" data-content-guid="widgetu8225_input_content"
                                value="" style="margin-left: 18px; padding-left: 10px !important;">
                            <label class="wrapped-input fld-prompt" id="widgetu8225_prompt" for="widgetu8225_input">
                                <!-- <span class="actAsPara shared_content" data-content-guid="widgetu8225_prompt_0_content">Time</span> -->
                            </label>
                        </span>
                    </div>
                @endif
                @if ($show_date)
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8149" data-required="true"
                        data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4"
                            for="widgetu8225_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8228-4_0_content">Time:</span>
                        </label>

                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                            id="u8152-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input @if ($is_required_date) required @endif
                                class="wrapped-input shared_content" type="date" id="widgetu8149_input"
                                placeholder="{{ $is_placeholder_date }}"
                                oninvalid="this.setCustomValidity('Vui lòng chọn ngày')"
                                onchange="this.setCustomValidity('')" name="date" data-sizepolicy="fixed"
                                data-pintopage="page_fixedLeft" data-content-guid="widgetu8149_input_content"
                                value="" style="margin-left: 18px; padding-left: 10px !important;display:flex;align-items:center;">
                            <label class="wrapped-input fld-prompt" id="widgetu8149_prompt" for="widgetu8149_input">
                                <!-- <span class="actAsPara shared_content" data-content-guid="widgetu8149_prompt_0_content">Date</span> -->
                            </label>
                        </span>
                    </div>
                @endif

                @if ($show_time)
                    <div class="fld-grp clearfix grpelem empty person-widget" id="widgetu8149" data-required="true"
                        style="left: 310px;" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4"
                            for="widgetu8225_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8228-4_0_content">Date:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem"
                            id="u8226-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input @if ($is_required_time) required @endif
                                class="wrapped-input shared_content" type="time" id="widgetu8225_input"
                                placeholder="{{ $is_placeholder_time }}"
                                oninvalid="this.setCustomValidity('Vui lòng chọn giờ')"
                                onchange="this.setCustomValidity('')" name="time" data-sizepolicy="fixed"
                                data-pintopage="page_fixedLeft" data-content-guid="widgetu8225_input_content"
                                value="" style="margin-left: 18px; padding-left: 10px !important;display:flex;align-items:center;gap:3px;">
                            <label class="wrapped-input fld-prompt" id="widgetu8225_prompt" for="widgetu8225_input">
                                <!-- <span class="actAsPara shared_content" data-content-guid="widgetu8225_prompt_0_content">Time</span> -->
                            </label>
                        </span>
                    </div>
                @endif
            </form>
        </div>
    </section>
    @push('myscript')
        <script>
            // $('#contact-form-{{ $module->module_id }}').validate({
            //     rules: {
            //         @if ($is_required_name)
            //         "customer_name": {
            //             required: true,
            //         },
            //         @endif
            //             @if ($is_required_phone)
            //         "customer_phone": {
            //             required: true,
            //             phoneUK: true
            //         },
            //         @endif
            //             @if ($is_required_guests)
            //         "customer_email": {
            //             required: true,
            //         },
            //         @endif
            //             @if ($is_required_date)
            //         "customer_message": {
            //             required: true,
            //         },
            //         @endif
            //             @if ($is_required_time)
            //         "customer_address": {
            //             required: true,
            //         },
            //         @endif
            //     },
            //     messages: {
            //         "customer_name": {
            //             required: "* Vui lòng nhp họ tên",
            //         },
            //         "customer_phone": {
            //             required: "* Vui lòng nhập s điện thoại"
            //         },
            //         "customer_email": {
            //             required: "* Vui lòng nhập địa chỉ Email"
            //         },
            //         "customer_message": {
            //             required: "* Vui lòng nhập lời nhắn"
            //         },
            //         "customer_address": {
            //             required: "* Vui lòng nhập đa chỉ"
            //         },
            //     }, submitHandler: function (form) {
            //         form.submit();
            //     }
            // });
        </script>
    @endpush
@endif
