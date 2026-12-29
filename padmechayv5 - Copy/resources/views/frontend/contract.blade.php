@extends('frontend.layout.layout')
@push('mystyle')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/new/contact.css') }}">
    @if (!empty($schema))
        {!! $schema->data !!}
    @endif

@endpush
@section('content')
    @php

        $contact = json_decode($info->value, false);
        $metadata = null;
        $background = '';
        if (!empty($contact->banner_pc->image)) {
            $background = $contact->banner_pc->image;
        }

        $breadrum_title = 'Liên hệ';
        $breadrum_current = session('lang') && session('lang') != '1' ? 'Contact Us' : 'Liên Hệ Với Chúng Tôi';
    @endphp

    <!-- Section: page title -->
    @include('frontend.temp_breadrum')
    <!-- Breadcumb area End -->

    <!-- Main Content Wrapper Start -->
    <div class="main-content-wrapper">
        <div id="content-main">
            <div class="size_fixed colelem shared_content" id="u22256" data-sizepolicy="fixed"
                data-pintopage="page_fixedCenter" data-content-guid="u22256_content">
                <!-- custom html -->
                {!! $contact->map ?? '' !!}


            </div>
            <style>
                input.wrapped-input,
                textarea.wrapped-input {
                    background: #fff;
                    border-radius: 12px;
                    position: relative !important;
                    margin-bottom: 10px;
                }

                button {
                    margin-top: 200px !important;
                }
            </style>
            <div class="clearfix colelem contact-main" id="pu20765">
                <div class="clearfix grpelem contact-content" id="pu20219-4">

                    <div class="h2 clearfix colelem shared_content contact-content-head" id="u20219-4"
                        data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u20219-4_content">

                        <h2 id="u20219-2">{{ $breadrum_current }}</h2>
                    </div>
                    @if (!empty(session('success')))
                        <script>
                            alert('Thông tin ca bạn đã được gửi.')
                        </script>
                    @endif
                    <form style="text-align: center" class="form-grp clearfix colelem contact-content-content"
                        id="form-contact" method="post" enctype="multipart/form-data" action="{{ route('send.contact') }}"
                        data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                        @csrf
                        <input required
                            placeholder="{{ session('lang') && session('lang') != '1' ? 'Full name' : 'Họ tên' }}"
                            class="wrapped-input shared_content" type="text" id="widgetu20228_input" name="customer_name"
                            value="{{ request('customer_name') }}">
                        <input required placeholder="{{ session('lang') && session('lang') != '1' ? 'Phone' : 'Số điện thoại' }}" class="wrapped-input shared_content" type="text"
                            id="widgetu20228_input" name="customer_phone" value="{{ request('customer_phone') }}">
                        <input required placeholder="Email" class="wrapped-input shared_content" type="text"
                            id="widgetu20228_input" name="customer_email" value="{{ request('customer_email') }}">
                        <textarea required placeholder="{{ session('lang') && session('lang') != '1' ? 'Messages' : 'Lời nhắn' }}" class="wrapped-input shared_content" id="widgetu20234_input"
                            name="customer_message">{{ request('customer_message') }}</textarea>
                        <div id="contact-button">
                            <button class="submit-btn NoWrap transition museBGSize button-1 clearfix grpelem" id="u20239-4"
                                type="submit" value="Submit" tabindex="5" data-sizepolicy="fixed"
                                data-pintopage="page_fixedLeft">

                                <div class="shared_content" data-content-guid="u20239-4_0_content">
                                    <p>{{ session('lang') && session('lang') != '1' ? 'Send' : 'Gửi' }}</p>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
