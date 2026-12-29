@extends('frontend.layout.layout')
@push('mystyle')
    @if(!empty($schema)) {!!$schema->data!!} @endif

    <style>
        .map-frame {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .map-content {
            z-index: 10;
            position: absolute;
            top: 50px;
            left: 50px;
            width: 390px;
            background-color: black;
            color: #FFF;
        }

        .footer-classic{
            margin-top: 0 !important;
        }
    </style>
@endpush
@section('content')
@php

    $svg_email = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve" class="svg-email" height="71" width="40">
        <g>
            <g>
                <path d="M467,61H45c-6.927,0-13.412,1.703-19.279,4.51L255,294.789l51.389-49.387c0,0,0.004-0.005,0.005-0.007    c0.001-0.002,0.005-0.004,0.005-0.004L486.286,65.514C480.418,62.705,473.929,61,467,61z"/>
            </g>
        </g>
        <g>
            <g>
                <path d="M507.496,86.728L338.213,256.002L507.49,425.279c2.807-5.867,4.51-12.352,4.51-19.279V106    C512,99.077,510.301,92.593,507.496,86.728z"/>
            </g>
        </g>
        <g>
            <g>
                <path d="M4.51,86.721C1.703,92.588,0,99.073,0,106v300c0,6.923,1.701,13.409,4.506,19.274L173.789,256L4.51,86.721z"/>
            </g>
        </g>
        <g>
            <g>
                <path d="M317.002,277.213l-51.396,49.393c-2.93,2.93-6.768,4.395-10.605,4.395s-7.676-1.465-10.605-4.395L195,277.211    L25.714,446.486C31.582,449.295,38.071,451,45,451h422c6.927,0,13.412-1.703,19.279-4.51L317.002,277.213z"/>
            </g>
        </g>
    </svg>';

    $svg_phone = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="svg-phone" height="71" width="40" version="1.1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
    <g>
        <g>
            <g>
                <path d="M503.28,129.021C437.251,59.583,349.428,21.333,256,21.333S74.749,59.583,8.72,129.021     c-11.626,12.229-11.626,32.115,0,44.344l49.194,51.729c11.585,12.146,32.046,12.146,43.63,0     c16.481-17.323,35.171-31.583,55.507-42.333c10.189-5.26,16.773-16.313,16.69-26.75l7.418-56.062     c54.423-17.396,95.824-17.385,149.706-0.01l7.334,54.667c0,11.823,6.272,22.615,16.523,28.25     c20.419,10.802,39.13,25.063,55.611,42.375c5.772,6.094,13.523,9.438,21.815,9.438c8.293,0,16.044-3.344,21.815-9.427     l49.319-51.875C514.907,161.135,514.907,141.25,503.28,129.021z"/>
                <path d="M394.792,220.229C385.5,202.813,367.458,192,347.729,192H164.271c-19.729,0-37.771,10.813-47.063,28.229L48.938,348.24     c-4.104,7.708-6.271,16.385-6.271,25.094V448c0,23.531,19.146,42.667,42.667,42.667h341.333     c23.521,0,42.667-19.135,42.667-42.667v-74.667c0-8.708-2.167-17.385-6.271-25.104L394.792,220.229z M191.979,426.667     c-11.771,0-21.333-9.573-21.333-21.333c0-11.76,9.563-21.333,21.333-21.333c11.771,0,21.333,9.573,21.333,21.333     C213.313,417.094,203.75,426.667,191.979,426.667z M191.979,362.667c-11.771,0-21.333-9.573-21.333-21.333     c0-11.76,9.563-21.333,21.333-21.333c11.771,0,21.333,9.573,21.333,21.333C213.313,353.094,203.75,362.667,191.979,362.667z      M191.979,298.667c-11.771,0-21.333-9.573-21.333-21.333c0-11.76,9.563-21.333,21.333-21.333     c11.771,0,21.333,9.573,21.333,21.333C213.313,289.094,203.75,298.667,191.979,298.667z M256,426.667     c-11.771,0-21.333-9.573-21.333-21.333c0-11.76,9.563-21.333,21.333-21.333s21.333,9.573,21.333,21.333     C277.333,417.094,267.771,426.667,256,426.667z M256,362.667c-11.771,0-21.333-9.573-21.333-21.333     c0-11.76,9.563-21.333,21.333-21.333s21.333,9.573,21.333,21.333C277.333,353.094,267.771,362.667,256,362.667z M256,298.667     c-11.771,0-21.333-9.573-21.333-21.333c0-11.76,9.563-21.333,21.333-21.333s21.333,9.573,21.333,21.333     C277.333,289.094,267.771,298.667,256,298.667z M319.979,426.667c-11.771,0-21.333-9.573-21.333-21.333     c0-11.76,9.563-21.333,21.333-21.333c11.771,0,21.333,9.573,21.333,21.333C341.313,417.094,331.75,426.667,319.979,426.667z      M319.979,362.667c-11.771,0-21.333-9.573-21.333-21.333c0-11.76,9.563-21.333,21.333-21.333     c11.771,0,21.333,9.573,21.333,21.333C341.313,353.094,331.75,362.667,319.979,362.667z M319.979,298.667     c-11.771,0-21.333-9.573-21.333-21.333c0-11.76,9.563-21.333,21.333-21.333c11.771,0,21.333,9.573,21.333,21.333     C341.313,289.094,331.75,298.667,319.979,298.667z"/>
            </g>
        </g>
    </g>
    </svg>';

    $svg_hotline = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 322 322" style="enable-background:new 0 0 322 322;" xml:space="preserve" class="svg-phone" height="71" width="40">
        <g>
            <path d="M275.445,135.123c0.387-45.398-38.279-87.016-86.192-92.771c-0.953-0.113-1.991-0.285-3.09-0.467   c-2.372-0.393-4.825-0.797-7.3-0.797c-9.82,0-12.445,6.898-13.136,11.012c-0.672,4-0.031,7.359,1.902,9.988   c3.252,4.422,8.974,5.207,13.57,5.836c1.347,0.186,2.618,0.359,3.682,0.598c43.048,9.619,57.543,24.742,64.627,67.424   c0.173,1.043,0.251,2.328,0.334,3.691c0.309,5.102,0.953,15.717,12.365,15.717h0.001c0.95,0,1.971-0.082,3.034-0.244   c10.627-1.615,10.294-11.318,10.134-15.98c-0.045-1.313-0.088-2.555,0.023-3.381C275.429,135.541,275.444,135.332,275.445,135.123z   "/>
            <path d="M176.077,25.688c1.275,0.092,2.482,0.18,3.487,0.334c70.689,10.871,103.198,44.363,112.207,115.605   c0.153,1.211,0.177,2.688,0.202,4.252c0.09,5.566,0.275,17.145,12.71,17.385l0.386,0.004c3.9,0,7.002-1.176,9.221-3.498   c3.871-4.049,3.601-10.064,3.383-14.898c-0.053-1.186-0.104-2.303-0.091-3.281C318.481,68.729,255.411,2.658,182.614,0.201   c-0.302-0.01-0.59,0.006-0.881,0.047c-0.143,0.021-0.408,0.047-0.862,0.047c-0.726,0-1.619-0.063-2.566-0.127   C177.16,0.09,175.862,0,174.546,0c-11.593,0-13.797,8.24-14.079,13.152C159.817,24.504,170.799,25.303,176.077,25.688z"/>
            <path d="M288.36,233.703c-1.503-1.148-3.057-2.336-4.512-3.508c-7.718-6.211-15.929-11.936-23.87-17.473   c-1.648-1.148-3.296-2.297-4.938-3.449c-10.172-7.145-19.317-10.617-27.957-10.617c-11.637,0-21.783,6.43-30.157,19.109   c-3.71,5.621-8.211,8.354-13.758,8.354c-3.28,0-7.007-0.936-11.076-2.783c-32.833-14.889-56.278-37.717-69.685-67.85   c-6.481-14.564-4.38-24.084,7.026-31.832c6.477-4.396,18.533-12.58,17.679-28.252c-0.967-17.797-40.235-71.346-56.78-77.428   c-7.005-2.576-14.365-2.6-21.915-0.06c-19.02,6.394-32.669,17.623-39.475,32.471C2.365,64.732,2.662,81.578,9.801,99.102   c20.638,50.666,49.654,94.84,86.245,131.293c35.816,35.684,79.837,64.914,130.839,86.875c4.597,1.978,9.419,3.057,12.94,3.844   c1.2,0.27,2.236,0.5,2.991,0.707c0.415,0.113,0.843,0.174,1.272,0.178l0.403,0.002c0.001,0,0,0,0.002,0   c23.988,0,52.791-21.92,61.637-46.91C313.88,253.209,299.73,242.393,288.36,233.703z"/>
            <path d="M186.687,83.564c-4.107,0.104-12.654,0.316-15.653,9.021c-1.403,4.068-1.235,7.6,0.5,10.498   c2.546,4.252,7.424,5.555,11.861,6.27c16.091,2.582,24.355,11.48,26.008,28c0.768,7.703,5.955,13.082,12.615,13.082h0.001   c0.492,0,0.995-0.029,1.496-0.09c8.01-0.953,11.893-6.838,11.542-17.49c0.128-11.117-5.69-23.738-15.585-33.791   C209.543,88.98,197.574,83.301,186.687,83.564z"/>
        </g>
    </svg>';

    $svg_truso = '<svg xmlns="http://www.w3.org/2000/svg" class="placeholder" height="71" width="40" viewBox="0 0 464 464"><path d="m248 48c0 8.835938-7.164062 16-16 16s-16-7.164062-16-16 7.164062-16 16-16 16 7.164062 16 16zm0 0"/><path d="m336 224h16v176h-16zm0 0"/><path d="m112 224h16v176h-16zm0 0"/><path d="m112 416h240v16h-240zm0 0"/><path d="m200 288h64v80h56v-224h-66.527344l-2.625 4.808594c-3.757812 6.902344-10.984375 11.191406-18.847656 11.191406s-15.089844-4.289062-18.847656-11.191406l-2.625-4.808594h-66.527344v224h56zm48-96h56v16h-56zm0 32h56v16h-56zm0 32h56v16h-56zm-88-64h56v16h-56zm0 32h56v16h-56zm0 32h56v16h-56zm0 0"/><path d="m144 384h176v16h-176zm0 0"/><path d="m216 304h32v64h-32zm0 0"/><path d="m48 384h16v48h-16zm0 0"/><path d="m384 368h48v64h16v-208h-80v208h16zm32-128h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm-32-96h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm0 0"/><path d="m32 368h48v64h16v-208h-80v208h16zm32-128h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm-32-96h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm0 32h16v16h-16zm0 0"/><path d="m227.191406 141.152344c1.921875 3.511718 7.6875 3.511718 9.609375 0l37.335938-68.441406c3.839843-7.03125 5.863281-14.984376 5.863281-22.992188v-1.71875c0-26.472656-21.527344-48-48-48s-48 21.527344-48 48v1.71875c0 8.007812 2.023438 15.960938 5.855469 22.992188zm4.808594-125.152344c17.648438 0 32 14.351562 32 32s-14.351562 32-32 32-32-14.351562-32-32 14.351562-32 32-32zm0 0"/><path d="m0 448h464v16h-464zm0 0"/><path d="m400 384h16v48h-16zm0 0"/></svg>';

    $svg_vpdd = '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512 512" height="71" width="40" viewBox="0 0 512 512" class="svg-pin"><g><path d="m407.579 87.677c-31.073-53.624-86.265-86.385-147.64-87.637-2.62-.054-5.257-.054-7.878 0-61.374 1.252-116.566 34.013-147.64 87.637-31.762 54.812-32.631 120.652-2.325 176.123l126.963 232.387c.057.103.114.206.173.308 5.586 9.709 15.593 15.505 26.77 15.505 11.176 0 21.183-5.797 26.768-15.505.059-.102.116-.205.173-.308l126.963-232.387c30.304-55.471 29.435-121.311-2.327-176.123zm-151.579 144.323c-39.701 0-72-32.299-72-72s32.299-72 72-72 72 32.299 72 72-32.298 72-72 72z"/></g></svg>';

    $contact = json_decode($info->value,false);
    $metadata = null;
    $background = '';
    if (!empty($contact->banner_pc->image)){
        $background = $contact->banner_pc->image;
    }

    $breadrum_title = 'Liên hệ';
    $breadrum_current = 'Liên hệ';
@endphp

    <!-- Section: page title -->
    @include('frontend.temp_breadrum')
    <!-- Breadcumb area End -->

    <!-- Main Content Wrapper Start -->
    <div class="main-content-wrapper">
        @if(!empty(session('success')))
            <div class="text-center pt-5 pb-5" style="font-size: 24px">Thông tin của bạn đã được gửi.
            </div>
        @else
            @if(!empty($contact))
            <section class="divider">
              <div class="container">
                <div class="section-title mb-30">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="esc-heading small-border text-center">
                        <h3>{{$contact->company_name}}</h3>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="section-content">
                    <div class="grid grid-3_lg grid-2_md grid-2_sm grid-30">
                        @if(!empty($contact->phone_number))
                        <div class="grid-item grid-item-contact">
                          <div class="icon-box text-center iconbox-theme-colored1 animate-icon-on-hover animate-icon-rotate">
                            <div class="icon-box-wrapper">
                              <div class="icon-wrapper mb-30">
                                <a class="icon icon-type-font-icon icon-dark icon-circled">{!!$svg_hotline!!}</a>
                              </div>
                              <div class="icon-text">
                                <h5 class="icon-box-title mt-0">Điện thoại</h5>
                                <div class="content">
                                    <a href="tel:{{$contact->phone_number}}">{{$contact->phone_number}}</a>
                                </div>
                              </div>
                              <div class="clearfix"></div>
                            </div>
                          </div>
                        </div>
                        @endif
                        @if(!empty($contact->email_address))
                        <div class="grid-item grid-item-contact">
                          <div class="icon-box text-center iconbox-theme-colored1 animate-icon-on-hover animate-icon-rotate">
                            <div class="icon-box-wrapper">
                              <div class="icon-wrapper mb-30">
                                <a class="icon icon-type-font-icon icon-dark icon-circled">{!!$svg_email!!}</a>
                              </div>
                              <div class="icon-text">
                                <h5 class="icon-box-title mt-0">Email</h5>
                                <div class="content">
                                    <a href="mailto:{{$contact->email_address}}">{{$contact->email_address}}</a>
                                </div>
                              </div>
                              <div class="clearfix"></div>
                            </div>
                          </div>
                        </div>
                        @endif
                        @if(!empty($contact->address))
                        <div class="grid-item grid-item-contact">
                          <div class="icon-box text-center iconbox-theme-colored1 animate-icon-on-hover animate-icon-rotate">
                            <div class="icon-box-wrapper">
                              <div class="icon-wrapper mb-30">
                                <a class="icon icon-type-font-icon icon-dark icon-circled">{!!$svg_truso!!}</a>
                              </div>
                              <div class="icon-text">
                                <h5 class="icon-box-title mt-0">Trụ sở chnh</h5>
                                <div class="content">
                                    {{$contact->address}}
                                </div>
                              </div>
                              <div class="clearfix"></div>
                            </div>
                          </div>
                        </div>
                        @endif
                        @if(!empty($contact->address2))
                        <div class="grid-item grid-item-contact">
                          <div class="icon-box text-center iconbox-theme-colored1 animate-icon-on-hover animate-icon-rotate">
                            <div class="icon-box-wrapper">
                              <div class="icon-wrapper mb-30">
                                <a class="icon icon-type-font-icon icon-dark icon-circled">{!!$svg_vpdd!!}</a>
                              </div>
                              <div class="icon-text">
                                <h5 class="icon-box-title mt-0">VPDD</h5>
                                <div class="content">
                                    {{$contact->address2}}
                                </div>
                              </div>
                              <div class="clearfix"></div>
                            </div>
                          </div>
                        </div>
                        @endif
                    </div>
                </div>
              </div>
            </section>
            @endif

            <section data-tm-bg-img="{{asset('assets/frontend/image/pattern/p4.png')}}">
                <h2 class="display-none">Liên hệ</h2>
                <div class="container">
                  <form id="contact_form" name="contact_form" class="contact-form contact-form-transparent" action="{{route('send.contact')}}" method="post">
                    @csrf
                    <div class="row">
                      <div class="col-sm-6">
                        <div class="mb-3">
                          <label>Họ tên <small>*</small></label>
                          <input name="customer_name" class="form-control" type="text" placeholder="Nhập Họ tên" required>
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="mb-3">
                          <label>Email <small>*</small></label>
                          <input name="customer_email" class="form-control required email" type="email" placeholder="Nhp Email" aria-invalid="true" required>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-6">
                        <div class="mb-3">
                          <label>Tiêu đề <small>*</small></label>
                          <input name="title_contact" class="form-control required" type="text" placeholder="Nhập Tiêu đề" required>
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="mb-3">
                          <label>Điện thoại</label>
                          <input name="customer_phone" class="form-control" type="text" placeholder="Điện thoại">
                        </div>
                      </div>
                    </div>
                    <div class="mb-3">
                      <label>Nội dung</label>
                      <textarea name="customer_message" id="customer_message" class="form-control required" rows="5" placeholder="Nhập Nội dung" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_CAPCHA_KEY', '')}}" style="display: none"></div>
                        </div>
                        <div class="col-lg-12 col-sm-12 flex-center">
                            <button type="button" class="btn btn-theme-colored1 btn-flat btn-block">Gửi</button>
                        </div>
                    </div>
                  </form>
               </div>
            </section>
            <div class="about-page about-area bg--dark-3">
                <div class="container-fluid p-0">
                    <div class="row no-gutters align-items-center">
                        <div class="col-xl-12">
                            @if(!empty($contact->map))
                                <div class="img-box text-center map">
                                    {!! $contact->map !!}
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
