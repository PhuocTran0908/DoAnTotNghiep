@extends('cms.layout')
@php
    $urlPost = route('post.config.contact');
    if(!empty($data)){
        $id = $data['id'];
        $urlPost = route('post.config.update',['contact',$id]);
        $raw = json_decode($data['value']);
        $company_name = $raw->company_name;
        $company_intro = $raw->company_intro;
        $address = $raw->address ?? '';
        $address2 = $raw->address2 ?? '';
        $email_address = $raw->email_address;
        $phone_number = $raw->phone_number;
        $fax_number = $raw->fax_number;
        $facebook = $raw->facebook;
        $message = $raw->message;
        $zalo = $raw->zalo;
        $youtube = $raw->youtube;
        $instagram = $raw->instagram;
        $map = $raw->map;
        $facebook_icon = $raw->facebook_icon;
        $is_show_icon_facebook = $raw->is_show_icon_facebook ?? null ;
        $is_show_icon_facebook_pc = $raw->is_show_icon_facebook_pc ?? null ;
        $message_icon = $raw->message_icon;
        $is_show_icon_message = $raw->is_show_icon_message ?? null ;
        $is_show_icon_message_pc = $raw->is_show_icon_message_pc ?? null ;
        $zalo_icon = $raw->zalo_icon;
        $is_show_icon_zalo = $raw->is_show_icon_zalo ?? null ;
        $is_show_icon_zalo_pc = $raw->is_show_icon_zalo_pc ?? null ;
        $youtube_icon = $raw->youtube_icon;
        $is_show_icon_youtube = $raw->is_show_icon_youtube ?? null ;
        $is_show_icon_youtube_pc = $raw->is_show_icon_youtube_pc ?? null ;
        $instagram_icon = $raw->instagram_icon;
        $is_show_icon_instagram = $raw->is_show_icon_instagram ?? null ;
        $is_show_icon_instagram_pc = $raw->is_show_icon_instagram_pc ?? null ;
        
        $tiktok = $raw->tiktok ?? '';
        $tiktok_icon = $raw->tiktok_icon ?? '';
        $is_show_icon_tiktok = $raw->is_show_icon_tiktok ?? null ;
        $is_show_icon_tiktok_pc = $raw->is_show_icon_tiktok_pc ?? null ;
        
        $register = $raw->register ?? null;
        $register_icon = $raw->register_icon ?? null;
        $is_show_icon_register = $raw->is_show_icon_register ?? null ;
        $is_show_icon_register_pc = $raw->is_show_icon_register_pc ?? null ;
        $call = $raw->call ?? null;
        $call_icon = $raw->call_icon ?? null;
        $is_show_icon_call = $raw->is_show_icon_call ?? null ;
        $is_show_icon_call_pc = $raw->is_show_icon_call_pc ?? null ;
        $map_icon = $raw->map_icon;
        $is_show_icon_map= $raw->is_show_icon_map ?? null ;
        $is_show_icon_map_pc= $raw->is_show_icon_map_pc ?? null ;
    }
        
    $data_business = '';
    
    if(!empty($schema_bussiness))
    {
        $data_business = $schema_bussiness->data;
        
        //dd($data_business);
        
        //BUSSINESS
        
        $val_name = $metadata->url ?? '';
        $val_image_url = $metadata->image_url ?? '';
        $val_id = $metadata->id ?? '';
        $val_url = $metadata->url ?? '';
        $val_phone = $metadata->phone ?? '';
        $val_price_range = $metadata->price_range ?? '';
        $val_street = $metadata->street ?? '';
        $val_city = $metadata->city ?? '';
        $val_zip_code = $metadata->zip_code ?? '';
        $val_country_code = $metadata->country_code ?? '';
        $val_region_code = $metadata->region_code ?? '';
    }
    
@endphp
@push('myscript')
    <script src="{{asset('assets/cms/libs/ace.js')}}"></script>
    <script src="{{asset('assets/cms/js/config.js')}}"></script>
@endpush
@push('mystyle')
    <style type="text/css">
        .icon-social img{
            max-width: 40px;
            height: 40px;
        }
    </style>
@endpush

@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <form class="kt-form" id="form-config" method="POST" action="{{$urlPost}}">
        @csrf
        <!-- begin:: Subheader -->
            <div class="kt-subheader kt-grid__item" id="kt_subheader">
                <div class="kt-subheader__main">
                    <h3 class="kt-subheader__title">
                        Cấu hình Liên hệ
                    </h3>
                    <span class="kt-subheader__separator kt-hidden"></span>
                </div>

                <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                    <a href="#" class="btn btn-clean kt-margin-r-10">
                        <i class="la la-arrow-left"></i>
                        <span class="kt-hidden-mobile">Quay lại</span>
                    </a>
                    <div class="btn-group">
                        <button type="submit"
                                class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand">
                            <i class="la la-check"></i>Lưu
                        </button>
                    </div>
                </div>
            </div>
            <!-- end:: Subheader -->
            <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
                <div class="row">
                    <div class="col-md-12">
                        @if(!empty(session('message')))
                            @php
                                $text = session('message')['message'];
                                $status = (session('message')['sucess']) ? "alert-success" : "alert-danger"
                            @endphp
                            <div class="alert {{$status}} fade show" role="alert">
                                <div class="alert-icon"><i class="flaticon-warning"></i></div>
                                <div class="alert-text">{{$text}}</div>
                                <div class="alert-close">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true"><i class="la la-close"></i></span>
                                    </button>
                                </div>
                            </div>
                    @endif
                    <!--begin::Portlet-->
                        <div class="kt-portlet kt-portlet--tabs">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-toolbar">
                                    <ul class="nav nav-tabs nav-tabs-line nav-tabs-line-brand nav-tabs-line-2x nav-tabs-line-right nav-tabs-bold"
                                        role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#overview_tab" role="tab"
                                               aria-selected="true">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1"
                                                     class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect id="bound" x="0" y="0" width="24" height="24"/>
                                                        <path
                                                            d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                                            id="Combined-Shape" fill="#000000"/>
                                                    </g>
                                                </svg>
                                                Thông tin cơ bản
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab"
                                               href="#social_tab" role="tab"
                                               aria-selected="false">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                     height="24px" viewBox="0 0 24 24" version="1.1"
                                                     class="kt-svg-icon">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect id="bound" x="0" y="0" width="24" height="24"/>
                                                        <path
                                                            d="M13,9 L13,6 C9.04563815,7.48814977 6.78867438,8.99350441 5,13 L8,13 C8.7428521,12.2 9.98856336,10 13,9 Z"
                                                            id="Oval" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                        <circle id="Oval-7" fill="#000000" cx="18" cy="7.5" r="3"/>
                                                        <circle id="Oval-7-Copy" fill="#000000" cx="6" cy="18" r="3"/>
                                                    </g>
                                                </svg>
                                                Mạng xã hội
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="overview_tab" role="tabpanel">
                                        <div class="kt-section kt-section--first">
                                            <div class="form-group row">
                                                <label for="company_name" class="col-4 col-form-label font-weight-bold">Tên
                                                    doanh nghiệp</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$company_name ?? ''}}" name="company_name"
                                                           id="company_name" placeholder="Tên doanh nghiệp">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="company_intro"
                                                       class="col-4 col-form-label font-weight-bold">Giới thiệu</label>
                                                <div class="col-8">
                                                    <textarea name="company_intro" class="form-control"
                                                              id="company_intro" rows="5"
                                                              placeholder="Mô tả ngắn">{{$company_intro ?? ''}}</textarea>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="address"
                                                       class="col-4 col-form-label font-weight-bold">Trụ sở chính</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$address ?? ''}}" name="address"
                                                           id="address" placeholder="Trụ sở chính">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="address"
                                                       class="col-4 col-form-label font-weight-bold">Văn phòng đại diện</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$address2 ?? ''}}" name="address2"
                                                           id="address2" placeholder="Văn phòng đại diện">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="email_address"
                                                       class="col-4 col-form-label font-weight-bold">Địa chỉ
                                                    Email</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$email_address ?? ''}}" name="email_address"
                                                           id="email_address" placeholder="Địa chỉ Email">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="phone_number"
                                                       class="col-4 col-form-label font-weight-bold">Số điện
                                                    thoại</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$phone_number ?? ''}}" name="phone_number"
                                                           id="phone_number" placeholder="Số điện thoại">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="fax_number"
                                                       class="col-4 col-form-label font-weight-bold">Mã số thuế</label>
                                                <div class="col-8">
                                                    <input class="form-control" type="text"
                                                           value="{{$fax_number ?? ''}}" name="fax_number"
                                                           id="fax_number" placeholder="Mã số thuế">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="kt-portlet__head">
                                            <div class="kt-portlet__head-label">
                                                <h3 class="kt-portlet__head-title">
                                                    Schema FAQ
                                                </h3>
                                            </div>
                                            <div class="kt-portlet__head-toolbar">
                                                <div class="kt-portlet__head-group">
                                                    <a href="#" data-ktportlet-tool="toggle"
                                                       class="btn btn-sm btn-icon btn-clean btn-icon-md"
                                                       aria-describedby="tooltip_mfedwpahsw"><i class="la la-angle-down"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="kt-portlet__body" style="">
                                            <div class="kt-portlet__content">
                                                <div class="row box-schema box-localbusiness" id="box_schema">
                                                    <div class="col-lg-7 template-schema template-localbusiness"></div>
                                                    <div class="col-lg-5">
                                                        <div class="row" style="display: none;">
                                                            <div class="col-lg-12">
                                                                <div class="copy_script btn-schema" data-hintname="smg-copy" >Copy</div>
                                                            </div>
                                                        </div>
                                                        <textarea id="schema" class="schema" style="display: none;">{{$data_business}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="social_tab" role="tabpanel">
                                        <div class="kt-section">
                                            <div class="form-group row">
                                                <label for="facebook" class="col-2 col-form-label font-weight-bold">Facebook</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$facebook ?? ''}}" name="facebook"
                                                           id="facebook" placeholder="Đường dẫn Facebook">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="facebook_icon" data-preview="holder_fb"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="facebook_icon" class="form-control" type="text" name="facebook_icon" value="{{$facebook_icon ?? ''}}" placeholder="Icon Facebook">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_fb" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($facebook_icon) == true && !empty($facebook_icon) == true)
                                                                    <img src="{{$facebook_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox"
                                                                       @if($is_show_icon_facebook) checked
                                                                       @endif value="1" name="is_show_icon_facebook">
																<span></span>
															</label>
                                                    </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox"
                                                                       @if($is_show_icon_facebook_pc) checked
                                                                       @endif value="1" name="is_show_icon_facebook_pc">
																<span></span>
															</label>
                                                    </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="message" class="col-2 col-form-label font-weight-bold">Message</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$message ?? ''}}" name="message"
                                                           id="message" placeholder="Đường dẫn Message">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="message_icon" data-preview="holder_message"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="message_icon" class="form-control" type="text" name="message_icon" value="{{$message_icon ?? ''}}" placeholder="Icon Message">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_message" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($message_icon) == true && !empty($message_icon) == true)
                                                                    <img src="{{$message_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox"
                                                                       @if($is_show_icon_message) checked
                                                                       @endif value="1" name="is_show_icon_message">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox"
                                                                       @if($is_show_icon_message_pc) checked
                                                                       @endif value="1" name="is_show_icon_message_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="zalo"
                                                       class="col-2 col-form-label font-weight-bold">Zalo</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$zalo ?? ''}}" name="zalo"
                                                           id="zalo" placeholder="Số điện thoại">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="zalo_icon" data-preview="holder_zalo"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="zalo_icon" class="form-control" type="text" name="zalo_icon" value="{{$zalo_icon ?? ''}}" placeholder="Icon Zalo">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_zalo" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($zalo_icon) == true && !empty($zalo_icon) == true)
                                                                    <img src="{{$zalo_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_zalo) checked
                                                                       @endif name="is_show_icon_zalo">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_zalo_pc) checked
                                                                       @endif name="is_show_icon_zalo_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="youtube" class="col-2 col-form-label font-weight-bold">Youtube</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$youtube ?? ''}}" name="youtube"
                                                           id="youtube" placeholder="Đường dẫn Youtube">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="youtube_icon" data-preview="holder_youtube"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="youtube_icon" class="form-control" type="text" name="youtube_icon" value="{{$youtube_icon ?? ''}}" placeholder="Icon Youtube">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_youtube" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($youtube_icon) == true && !empty($youtube_icon) == true)
                                                                    <img src="{{$youtube_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_youtube) checked
                                                                       @endif name="is_show_icon_youtube">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_youtube_pc) checked
                                                                       @endif name="is_show_icon_youtube_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="instagram" class="col-2 col-form-label font-weight-bold">Instagram</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$instagram ?? ''}}" name="instagram"
                                                           id="instagram" placeholder="Đường dẫn Instagram">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="instagram_icon" data-preview="holder_instagram"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="instagram_icon" class="form-control" type="text" name="instagram_icon" value="{{$instagram_icon ?? ''}}" placeholder="Icon Instagram">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_instagram" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($instagram_icon) == true && !empty($instagram_icon) == true)
                                                                    <img src="{{$instagram_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_instagram) checked
                                                                       @endif name="is_show_icon_instagram">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_instagram_pc) checked
                                                                       @endif name="is_show_icon_instagram_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="tiktok" class="col-2 col-form-label font-weight-bold">Tiktok</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$tiktok ?? ''}}" name="tiktok"
                                                           id="tiktok" placeholder="Đường dẫn tiktok">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="tiktok_icon" data-preview="holder_tiktok"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="tiktok_icon" class="form-control" type="text" name="tiktok_icon" value="{{$tiktok_icon ?? ''}}" placeholder="Icon Tiktok">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_tiktok" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($tiktok_icon) == true && !empty($tiktok_icon) == true)
                                                                    <img src="{{$tiktok_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_tiktok) checked
                                                                       @endif name="is_show_icon_tiktok">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_tiktok_pc) checked
                                                                       @endif name="is_show_icon_tiktok_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="instagram" class="col-2 col-form-label font-weight-bold">Đăng
                                                    ký ngay</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$register ?? ''}}" name="register"
                                                           id="register" placeholder="Đường dẫn Đăng ký ngay">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="register_icon" data-preview="holder_register"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="register_icon" class="form-control" type="text" name="register_icon" value="{{$register_icon ?? ''}}" placeholder="Icon Đăng ký">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_register" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($register_icon) == true && !empty($register_icon) == true)
                                                                    <img src="{{$register_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_register) checked
                                                                       @endif name="is_show_icon_register">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_register_pc) checked
                                                                       @endif name="is_show_icon_register_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="instagram" class="col-2 col-form-label font-weight-bold">Gọi
                                                    ngay</label>
                                                <div class="col-3">
                                                    <input class="form-control" type="text"
                                                           value="{{$call ?? ''}}" name="call"
                                                           id="call" placeholder="Đường dẫn Gọi ngay">
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="call_icon" data-preview="holder_call"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="call_icon" class="form-control" type="text" name="call_icon" value="{{$call_icon ?? ''}}" placeholder="Icon Gọi ngay">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_call" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($call_icon) == true && !empty($call_icon) == true)
                                                                    <img src="{{$call_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_call) checked
                                                                       @endif name="is_show_icon_call">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_call_pc) checked
                                                                       @endif name="is_show_icon_call_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="map" class="col-2 col-form-label font-weight-bold">Google
                                                    Map</label>
                                                <div class="col-3">
                                                    <textarea class="form-control" rows="8"
                                                              name="map"
                                                              id="map"
                                                              placeholder="Đường dẫn Google Map">{{$map ?? ''}}</textarea>

                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group row">
                                                        <div class="input-group col-8">
                                                            <span class="input-group-btn">
                                                                <a id="lfm" data-input="map_icon" data-preview="holder_map"
                                                                class="btn lfm-upload-image btn-primary">
                                                                    <i class="flaticon-upload"></i>
                                                                </a>
                                                            </span>
                                                            <input id="map_icon" class="form-control" type="text" name="map_icon" value="{{$map_icon ?? ''}}" placeholder="Icon Map">
                                                        </div>
                                                        <div class="col-4">
                                                            <div id="holder_map" class="icon-social"
                                                                 class="pt-0 pb-1 text-center preview-image">
                                                                @if(isset($map_icon) == true && !empty($map_icon) == true)
                                                                    <img src="{{$map_icon}}" alt="">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar MB
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_map) checked
                                                                       @endif name="is_show_icon_map">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-md-6 kt-font-sm">
                                                        Hiển thị trên sidebar PC
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="kt-switch kt-switch--icon">
															<label>
																<input type="checkbox" value="1"
                                                                       @if($is_show_icon_map_pc) checked
                                                                       @endif name="is_show_icon_map_pc">
																<span></span>
															</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
    
<!--Temp SCHEMA-->
@include('cms.pages.config.schema.template_bussiness')

@endsection
