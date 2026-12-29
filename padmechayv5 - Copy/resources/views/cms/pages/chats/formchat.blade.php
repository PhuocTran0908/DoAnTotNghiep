@extends('cms.pages.chats.layout')

@section('content')

@push('mystyle')
    <script type="text/javascript">
        const urlFormchat = '{{route("post.chats.form")}}';
    </script>
@endpush

@push('myscript')
@endpush

@php
    
    //Template Chat

    $title_online = null;
    $title_offline = null;

    $background_form = null;
    $color_gradient = array(
        'background: linear-gradient(315deg, rgb(0, 10, 204) 15.28%, rgb(2, 120, 255) 84.72%);',
        'background: linear-gradient(315deg, rgb(245, 61, 87) 0%, rgb(247, 133, 108) 100%);',
        'background: linear-gradient(315deg, rgb(51, 191, 204) 0%, rgb(66, 204, 51) 100%);', 
        'background: linear-gradient(135deg, rgb(13, 223, 169) 0%, rgb(41, 183, 248) 100%);',
        'background: linear-gradient(315deg, rgb(243, 78, 139) 0%, rgb(255, 213, 0) 100%);',
        'background: linear-gradient(315deg, rgb(97, 5, 189) 0%, rgb(80, 46, 250) 100%);',
        'background: linear-gradient(135deg, rgb(249, 191, 102) 0%, rgb(249, 92, 129) 100%);',
        'background: linear-gradient(315deg, rgb(239, 95, 15) 0%, rgb(246, 63, 183) 100%);',
        'background: linear-gradient(315deg, rgb(255, 0, 22) 0%, rgb(167, 2, 27) 100%);',
        'background: linear-gradient(315deg, rgb(128, 134, 255) 0%, rgb(179, 208, 255) 100%);',
        'background: linear-gradient(315deg, rgb(250, 158, 171) 0%, rgb(254, 246, 231) 100%);',
        'background: linear-gradient(315deg, rgb(153, 229, 196) 0%, rgb(251, 252, 219) 100%);',
        'background: linear-gradient(315deg, rgb(172, 224, 249) 0%, rgb(255, 241, 235) 100%);'
    );
    
    $color_single = array(
        'background: rgb(2, 101, 255);', 'background: rgb(245, 61, 87);', 'background: rgb(46, 184, 78);', 'background: rgb(15, 220, 174);', 
        'background: rgb(245, 171, 61);', 'background: rgb(31, 18, 175);', 'background: rgb(20, 123, 148);', 'background: rgb(224, 31, 111);',
        'background: rgb(179, 195, 255);', 'background: rgb(251, 182, 192);', 'background: rgb(173, 235, 198);'
    );
    
    $show_btn_chat_laptop = 1;
    $type_icon_laptop = null;
    $icon_chat_laptop = null;
    $index_laptop = null;
    $margin_lr_laptop = null;
    $margin_bottom_laptop = null;
    
    $show_btn_chat_mobile = 1;
    $type_icon_mobile = null;
    $icon_chat_mobile = null;
    $index_mobile = null;
    $margin_lr_mobile = null;
    $margin_bottom_mobile = null;
    
    //Data Form

    $arrDayWeek = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    
    $check_type = null;
    $timeworks = null;
    $data_timeworks = null;
    $dayweeks_timework = null;
    
    $text = '';
    $name = 'Họ và tên';
    $email = 'Email';
    $phone = 'Điện thoại';
    
    $require_name = $require_email = $require_phone = true;
    $type_box_chat = 1;
    
    if(!empty($form_chat))
    {
        if($form_chat->status == 1)
        {
            $type_box_chat = 2;
        }
        
        $metadata = json_decode($form_chat->metadata, false);
        
        $template_chat = $metadata->temp_chat;

        $title_online = $template_chat->title_online ?? '';
        $title_offline = $template_chat->title_offline ?? '';
        
        $background_form = $template_chat->color;
        
        $laptop = $template_chat->laptop;
        $show_btn_chat_laptop = $laptop->show_btn;

        $icon_chat = $laptop->icon_chat;

        $type_icon_laptop = $icon_chat->type;
        if($type_icon_laptop == 'image')
        {
            $icon_chat_laptop = $icon_chat->image;
            $image_height_laptop = $icon_chat->height;
            $image_width_laptop = $icon_chat->width;
        }
        else{
            $icon_chat_laptop = $icon_chat->svg;
            $svg_color_laptop = $icon_chat->color_svg;
            $svg_height_laptop = $icon_chat->height_svg;
            $svg_width_laptop = $icon_chat->width_svg;
        }

        $index_laptop = $laptop->index;
        $margin_lr_laptop = $laptop->margin_lr;
        $margin_bottom_laptop = $laptop->margin_bottom;
        
        $mobile = $template_chat->mobile;
        $show_btn_chat_mobile = $mobile->show_btn;
        $icon_chat_mobile = $mobile->icon_chat;

        $icon_chat_mb = $mobile->icon_chat;

        $type_icon_mobile = $icon_chat_mb->type;

        if($type_icon_mobile == 'image')
        {
            $icon_chat_mobile = $icon_chat_mb->image;
            $image_height_mobile = $icon_chat_mb->height;
            $image_width_mobile = $icon_chat_mb->width;
        }
        else{
            $icon_chat_mobile = $icon_chat_mb->svg;
            $svg_color_mobile = $icon_chat_mb->color_svg;
            $svg_height_mobile = $icon_chat_mb->height_svg;
            $svg_width_mobile = $icon_chat_mb->width_svg;
        }

        $index_mobile = $mobile->index;
        $margin_lr_mobile = $mobile->margin_lr;
        $margin_bottom_mobile = $mobile->margin_bottom;
        
        $data_form = $metadata->data;
        
        $check_type = $data_form->type_form;
        
        if(isset($data_form->timeworks))
        {
            $timeworks = json_decode($data_form->timeworks, false);
            $data_timeworks = $data_form->timeworks;
        }
        
        $text = $data_form->text;
        $name = $data_form->name;
        $email = $data_form->email;
        $phone = $data_form->phone;
        
        $require_name = $data_form->name_required;
        $require_email = $data_form->name_required;
        $require_phone = $data_form->name_required;
        
    }
    
    if(isset($_GET['db_formchat']))
    {
        //dd($data_form);
    }
@endphp

    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Cài đặt hộp thoại chat
            </h3>
            <span class="kt-subheader__separator kt-hidden"></span>
        </div>
        <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
            <div class="btn-group">
                <button type="button" class="btn btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand form_chat" data-status="published">
                    <i class="la la-check"></i>Lưu
                </button>
            </div>
        </div>
    </div>
    
    <div class="box-form pt-50px">
        <span class="kt-switch kt-switch--icon" style="display: none">
            <label>
                <input type="checkbox" value="1" name="online" id="status_online" checked="">
                <span></span>
            </label>
        </span>
        <form id="form_chat">
            
            @csrf
            <div class="kt-portlet box-template-chat">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cài đặt giao diện
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first mb-0">
                        
                        <div class="row">
                            <div class="col-md-3 url-input">
                                <div class="form-group">
                                    <label for="category_title"><b>Tiêu đề hộp thoại Online</b></label>
                                </div>
                            </div>
                            <div class="col-md-9 url-input">
                                <div class="form-group">
                                    <input type="text" name="title_online" id="title_online" class="form-control" placeholder="Tiêu để hộp thoại Online" value='{{$title_online}}'>
                                </div>
                            </div>
                            <div class="col-md-3 url-input">
                                <div class="form-group">
                                    <label for="category_title"><b>Tiêu đề hộp thoại Offline</b></label>
                                </div>
                            </div>
                            <div class="col-md-9 url-input">
                                <div class="form-group">
                                    <input type="text" name="title_offline" id="title_offline" class="form-control" placeholder="Tiêu để hộp thoại Offline" value='{{$title_offline}}'>
                                </div>
                            </div>
                            <div class="col-md-12 url-input">
                                <div class="form-group">
                                    <label for="category_title"><b>Màu sắc</b></label>
                                </div>
                            </div>
                            <div class="col-md-2 url-input">
                                <div class="form-group">
                                    <label for="category_title">Màu gradient</label>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="form-group">
                                    <div class="color_picker__colors">
                                        @foreach($color_gradient as $key => $background)
                                           <div class="color_picker__color" style="{{$background}}">
                                              <svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" style="@if($background_form == $background) opacity: 1 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check color_picker__icon">
                                                 <polyline points="20 6 9 17 4 12"></polyline>
                                              </svg>
                                           </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-2 url-input">
                                <div class="form-group">
                                    <label for="category_title">Màu đơn</label>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="form-group mb-0">
                                    <div class="color_picker__colors">
                                        @foreach($color_single as $key => $background)
                                           <div class="color_picker__color" style="{{$background}}">
                                              <svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" style="@if($background_form == $background) opacity: 1 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check color_picker__icon">
                                                 <polyline points="20 6 9 17 4 12"></polyline>
                                              </svg>
                                           </div>
                                        @endforeach
                                       <div class="form-group">
                                            <input class="" type="color" name="color_formchat" id="color_formchat">Chọn
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-2 url-input">
                                <div class="form-group">
                                    <label for="category_title">Nhập Màu</label>
                                </div>
                            </div>
                            <div class="col-md-10 url-input">
                                <div class="form-group">
                                    <input type="text" name="background_formchat" id="background_formchat" class="form-control" value='{{$background_form}}'>
                                </div>
                            </div>
                            <div class="col-md-10 url-input">
                                <div class="form-group">
                                </div>
                            </div>
                            
                        </div>
                        
                        <div class="row template-chat template-laptop">
                            <input type="hidden" name="show_btn_chat_laptop" id="show_btn_chat_laptop" value="{{$show_btn_chat_laptop}}">
                            <div class="col-md-3 url-input">
                                <div class="form-group">
                                    <label for="category_title"><b>Chat button trên laptop</b></label>
                                </div>
                            </div>
                            <div class="col-md-2 url-input">
                                <div class="form-group">
                                    <label for="category_title txt_show_laptop" class="txt_show_laptop">Hiển thị</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span class="kt-switch kt-switch--icon temp-chat">
                                        <label>
                                            <input type="checkbox" value="1" name="show_button_laptop" id="show_button_laptop" @if($show_btn_chat_laptop == 1 || empty($show_btn_chat_laptop)) checked @endif>
                                            <span></span>
                                        </label>
                                    </span>
                                </div>
                            </div>
                            

                            <div class="col-md-4 icon-laptop">
                                <label for="category_title">Vị trí</label>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="lr_laptop">
                                        <option value="left" @if($index_laptop == 'left') selected @endif>Bên trái</option>
                                        <option value="right" @if($index_laptop == 'right') selected @endif>Bên phải</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 icon-laptop">
                                <label for="category_title">Cách lề</label>
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-sm" id="pd_lr_laptop" placeholder="đơn vị px" value="{{$margin_lr_laptop}}">
                                </div>
                            </div>
                            
                            <div class="col-md-4 icon-laptop">
                                <label for="category_title">Cách chân</label>
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-sm" id="pd_bottom_laptop" placeholder="đơn vị px" value="{{$margin_bottom_laptop}}">
                                </div>
                            </div>
                            <div class="col-md-12 icon-laptop">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label>
                                            <input type="radio" name="type_icon_laptop" value="image" @if($type_icon_laptop == 'image' || $type_icon_laptop == null) checked @endif> Ảnh
                                        </label>
                                    </div>
                                    <div class="col-md-12 value_type_image" style="@if($type_icon_laptop == 'svg') display: none @endif">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                       <span class="input-group-btn">
                                                          <a data-input="image_laptop" data-preview="image_laptop-preview" class="btn lfm-upload-image btn-primary">
                                                                <i class="flaticon-upload"></i>
                                                          </a>
                                                       </span>
                                                        <input id="image_laptop" class="form-control" type="text" name="image" placeholder="Ảnh đại diện" value="{{$icon_chat_laptop}}">
                                                        <div id="image_laptop-preview" class="text-center preview-image_laptop" style="width: 5rem; padding-top: 0">
                                                            @if($type_icon_laptop == 'image' && !empty($icon_chat_laptop))
                                                            <img src="{{$icon_chat_laptop}}" alt="avatar">
                                                            
                                                            <div class="close remove-image cursorPointer" data-id="image_laptop" style="float: right; margin-right: 10px">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="height" placeholder="height" value="{{$image_height_laptop ?? ''}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="width" placeholder="width" value="{{$image_width_laptop ?? ''}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label>
                                            <input type="radio" name="type_icon_laptop" value="svg"@if($type_icon_laptop == 'svg') checked @endif> Svg
                                        </label>
                                    </div>
                                    <div class="col-md-12 value_type_svg" style="@if($type_icon_laptop == 'image' || $type_icon_laptop == null) display: none @endif">

                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="svg" placeholder="link svg" value="{{$icon_chat_laptop}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="color_svg" placeholder="màu svg" value="{{$svg_color_laptop ?? ''}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="height_svg" placeholder="height svg" value="{{$svg_height_laptop ?? ''}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="width_svg" placeholder="width svg" value="{{$svg_width_laptop ?? ''}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row template-chat template-mobile">
                            <input type="hidden" name="show_btn_chat_mobile" id="show_btn_chat_mobile" value="{{$show_btn_chat_mobile}}">
                            <div class="col-md-3 url-input">
                                <div class="form-group">
                                    <label for="category_title"><b>Chat button trên mobile</b></label>
                                </div>
                            </div>
                            <div class="col-md-2 url-input">
                                <div class="form-group">
                                    <label for="category_title txt_show_mobile" class="txt_show_mobile">Hiển thị</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span class="kt-switch kt-switch--icon temp-chat">
                                        <label>
                                            <input type="checkbox" value="1" name="show_button_mobile" id="show_button_mobile" @if($show_btn_chat_mobile == 1 || empty($show_btn_chat_mobile)) checked @endif>
                                            <span></span>
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 icon-mobile">
                                <label for="category_title">Vị trí</label>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="lr_mobile">
                                        <option value="left" @if($index_mobile == 'left') selected @endif>Bên trái</option>
                                        <option value="right" @if($index_mobile == 'right') selected @endif>Bên phải</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 icon-mobile">
                                <label for="category_title">Cách lề</label>
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-sm" id="pd_lr_mobile" placeholder="đơn vị px" value="{{$margin_lr_mobile}}">
                                </div>
                            </div>
                            <div class="col-md-3 icon-mobile">
                                <label for="category_title">Cách chân</label>
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-sm" id="pd_bottom_mobile" placeholder="đơn vị px" value="{{$margin_bottom_mobile}}">
                                </div>
                            </div>
                            
                            <div class="col-md-12 icon-mobile">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label>
                                            <input type="radio" name="type_icon_mobile" value="image" @if($type_icon_mobile == 'image' || $type_icon_mobile == null) checked @endif> Ảnh
                                        </label>
                                    </div>
                                    <div class="col-md-12 value_type_image" style="@if($type_icon_mobile == 'svg') display: none @endif">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                       <span class="input-group-btn">
                                                          <a data-input="image_mobile" data-preview="image_mobile-preview" class="btn lfm-upload-image btn-primary">
                                                                <i class="flaticon-upload"></i>
                                                          </a>
                                                       </span>
                                                        <input id="image_mobile" class="form-control" type="text" name="image" placeholder="Ảnh đại diện" value="{{$icon_chat_mobile}}">
                                                        <div id="image_mobile-preview" class="text-center preview-image_mobile" style="width: 5rem; padding-top: 0">
                                                            @if($type_icon_mobile == 'image' && !empty($icon_chat_mobile))
                                                            <img src="{{$icon_chat_mobile}}" alt="avatar">
                                                            
                                                            <div class="close remove-image cursorPointer" data-id="image_mobile" style="float: right; margin-right: 10px">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="height" placeholder="height" value="{{$image_height_mobile ?? ''}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="width" placeholder="width" value="{{$image_width_mobile ?? ''}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <label>
                                            <input type="radio" name="type_icon_mobile" value="svg"@if($type_icon_mobile == 'svg') checked @endif> Svg
                                        </label>
                                    </div>
                                    <div class="col-md-12 value_type_svg" style="@if($type_icon_mobile == 'image' || $type_icon_mobile == null) display: none @endif">

                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="svg" placeholder="link svg" value="{{$icon_chat_laptop}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="color_svg" placeholder="màu svg" value="{{$svg_color_mobile ?? ''}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="height_svg" placeholder="height svg" value="{{$svg_height_mobile ?? ''}}">
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input id="image_laptop" class="form-control" type="text" name="width_svg" placeholder="width svg" value="{{$svg_width_mobile ?? ''}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
            </div>
            <div class="kt-portlet box-customer-new">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Cài đặt
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first mb-0">
                        <div class="row select-type-boxchat">
                            <div class="col-lg-6 input">
                                <label class="cursorPointer"><input type="radio" name="type_box_chat" id="type_box_chat" value="1" @if($type_box_chat == 1) checked @endif>Khung chat không hỏi thông tin</label>
                            </div>
                            <div class="col-lg-6 input">
                                <label class="cursorPointer"><input type="radio" name="type_box_chat" id="type_box_chat" value="2" @if($type_box_chat == 2) checked @endif>Khung chat hỏi thông tin</label>
                            </div>
                        </div>
                        
                        <div class="row box-infor-chat" style="@if($type_box_chat == 1 ) display: none @endif">
                            <div class="col-lg-12 input mb-5">
                                <h4>Cài đặt khung chat</h4>
                                <div class="box-type-form">
                                    <label class="cursorPointer"><input type="radio" name="type_form" id="type_form" value="3" @if($check_type == 3 || $check_type == null) checked @endif>Luôn hiển thị</label>
                                    <br>
                                    <label class="cursorPointer"><input type="radio" name="type_form" id="type_form" value="2" @if($check_type == 2 ) checked @endif>Hiển thị khi tất cả tư vấn viên Offline</label>
                                    <br>
                                    <label class="cursorPointer" style="display: none;"><input type="radio" name="type_form" id="type_form" value="1" @if($check_type == 1) checked @endif>Hiển thị ngoài giờ làm việc</label>
                               </div>
                                    
                                <div class="col-md-12" style="display: none;overflow: hidden;">
                                    <input class="form-control" type="hidden" name="reviews" id="reviews" class="" placeholder="" value="{{$data_timeworks}}">
                                    <div class="form-group">
                                        <div class="btn-schema mb-0 js-add-timework" data-hintname="smg-copy">+ Thêm giờ làm việc</div>
                                    </div>
                                </div>
                                
                                <div class="setting-timework-chat mt-3 box-add-timework" style="@if($check_type == 2 || $check_type == 3 ) display: none @endif">
                                    <strong>Khung giờ làm việc (Hộp thoại hỏi thông tin sẽ hiển thị ngoài khung giờ này):</strong>
                                    
                                    @if(!empty($timeworks))
                                    
                                        @foreach($timeworks as $keyT => $valueT)
                                        
                                            @php
                                            
                                                $stt = $keyT + 1;
                                                
                                                $dayweeks_timework = $valueT->dayweeks;
                                                
                                                $hours_open = $valueT->hours_open;
                                                $minutes_open = $valueT->minutes_open;
                                                
                                                $hours_close = $valueT->hours_close;
                                                $minutes_close = $valueT->minutes_close;
                                                
                                            @endphp
                                            
                                            <div class="row js-root-item item-timework item-timework-{{$stt}} mt-3">
                                                
                                                <div class="col-lg-4 dayweeks">
                                                    @foreach($arrDayWeek as $key => $value)
                                                    <label class="dayweek"><input type="checkbox" value="{{$value}}" name="input_dayweek" class="input_dayweek" @if(!empty($dayweeks_timework) && in_array($value, $dayweeks_timework)) checked @endif>{{$value}}</label>
                                                    @endforeach
                                                </div>
                                                
                                                <div class="col-lg-3 flex-center">
                                                    <select name="hours_open" class="time-open form-control">
                                                        @for($i = 1; $i <= 23; $i++)
                                                            @php
                                                                if($i < 10)
                                                                {
                                                                  $i = '0'.$i;  
                                                                }
                                                            @endphp
                                                            <option value="{{$i}}" @if($i == $hours_open) selected @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                    
                                                    <div class="col-lg-1 flex-center">:</div>
                                                    
                                                    <select name="minutes_open" class="time-open form-control">
                                                        @for($i = 0; $i <= 59; $i++)
                                                            @php
                                                                if($i < 10)
                                                                {
                                                                  $i = '0'.$i;  
                                                                }
                                                            @endphp
                                                            <option value="{{$i}}" @if($i == $minutes_open) selected @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                
                                                <div class="col-lg-1 flex-center">
                                                    Đến
                                                </div>
                                                
                                                <div class="col-lg-3 flex-center">
                                                    <select name="hours_close" class="time-close form-control">
                                                        @for($i = 1; $i <= 23; $i++)
                                                            @php
                                                                if($i < 10)
                                                                {
                                                                  $i = '0'.$i;  
                                                                }
                                                            @endphp
                                                            <option value="{{$i}}" @if($i == $hours_close) selected @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                    
                                                    <div class="col-lg-1 flex-center">:</div>
                                                    
                                                    <select name="minutes_close" class="time-close form-control">
                                                        @for($i = 0; $i <= 59; $i++)
                                                            @php
                                                                if($i < 10)
                                                                {
                                                                  $i = '0'.$i;  
                                                                }
                                                            @endphp
                                                            <option value="{{$i}}" @if($i == $minutes_close) selected @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            
                                                @if($keyT != 0)
                                                <div class="col-md-1 mb-2">
                                                    <div class="close remove-item cursorPointer" data-id="" style="float: right; margin-right: 10px">
                                                        <i class="fas fa-times"></i>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                            
                                        @endforeach
                                        
                                    @else
                                    
                                    <div class="row js-root-item item-timework item-timework-1 mt-3">
                                        
                                        <div class="col-lg-4 dayweeks flex-center">
                                            @foreach($arrDayWeek as $key => $value)
                                            <label><input type="checkbox" value="{{$value}}" name="input_dayweek" class="input_dayweek">{{$value}}</label>
                                            @endforeach
                                        </div>
                                        
                                        <div class="col-lg-3 flex-center">
                                            <select name="hours_open" class="time-open form-control">
                                                @for($i = 1; $i <= 23; $i++)
                                                    @php
                                                        if($i < 10)
                                                        {
                                                          $i = '0'.$i;  
                                                        }
                                                    @endphp
                                                    <option value="{{$i}}">{{$i}}</option>
                                                @endfor
                                            </select>
                                            
                                            <div class="col-lg-1">:</div>
                                            
                                            <select name="minutes_open" class="time-open form-control">
                                                @for($i = 0; $i <= 59; $i++)
                                                    @php
                                                        if($i < 10)
                                                        {
                                                          $i = '0'.$i;  
                                                        }
                                                    @endphp
                                                    <option value="{{$i}}">{{$i}}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        
                                        <div class="col-lg-1 flex-center">Đến</div>
                                        
                                        <div class="col-lg-3 flex-center">
                                            <select name="hours_close" class="time-close form-control">
                                                @for($i = 1; $i <= 23; $i++)
                                                    @php
                                                        if($i < 10)
                                                        {
                                                          $i = '0'.$i;  
                                                        }
                                                    @endphp
                                                    <option value="{{$i}}">{{$i}}</option>
                                                @endfor
                                            </select>
                                                
                                            <div class="col-lg-1">:</div>
                                                
                                            <select name="minutes_close" class="time-close form-control">
                                                @for($i = 0; $i <= 59; $i++)
                                                    @php
                                                        if($i < 10)
                                                        {
                                                          $i = '0'.$i;  
                                                        }
                                                    @endphp
                                                    <option value="{{$i}}">{{$i}}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-1 mb-2">
                                            <div class="close remove-item cursorPointer" data-id="" style="float: right; margin-right: 10px">
                                                <i class="fas fa-times"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-6 input">
                                <label>Lời giới thiệu</label>
                                <div class="form-group">
                                    <textarea class="form-control text">{{$text}}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-6 input">
                                <span>Hỏi Họ tên <span class="text-danger">(*)</span></span>
                                <label class="float-right"><input type="checkbox" name="name_chat" value="required" @if($require_name == true ) checked @endif> Bắt buộc</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" value="{{$name}}">
                                </div>
                            </div>
                            <div class="col-lg-6 input">
                                <span>Hỏi Email <span class="text-danger">(*)</span></span>
                                <label class="float-right"><input type="checkbox" name="email_chat" value="required" @if($require_email == true ) checked @endif> Bắt buộc</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="email" value="{{$email}}">
                                </div>
                            </div>
                            <div class="col-lg-6 input">
                                <span>Hỏi Số điện thoại <span class="text-danger">(*)</span></span>
                                <label class="float-right"><input type="checkbox" name="phone_chat" value="required" @if($require_phone == true ) checked @endif> Bắt buộc</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="phone" value="{{$phone}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
            </div>
        </form>
    </div>

    <template id="temp-add-timework-js">
        <div class="row js-root-item item-timework item-timework-_KEY_ mt-3" data-key="_KEY_">
            
            <div class="col-lg-4 dayweeks flex-center">
                @foreach($arrDayWeek as $key => $value)
                <label><input type="checkbox" value="{{$value}}" name="input_dayweek" class="input_dayweek">{{$value}}</label>
                @endforeach
            </div>
            
            <div class="col-lg-3 flex-center">
                <select name="hours_open" class="time-open form-control">
                    @for($i = 1; $i <= 23; $i++)
                        @php
                            if($i < 10)
                            {
                              $i = '0'.$i;  
                            }
                        @endphp
                        <option value="{{$i}}">{{$i}}</option>
                    @endfor
                </select>
                
                <div class="col-lg-1">:</div>
                
                <select name="minutes_open" class="time-open form-control">
                    @for($i = 0; $i <= 59; $i++)
                        @php
                            if($i < 10)
                            {
                              $i = '0'.$i;  
                            }
                        @endphp
                        <option value="{{$i}}">{{$i}}</option>
                    @endfor
                </select>
            </div>
            
            <div class="col-lg-1 flex-center">Đến</div>
            
            <div class="col-lg-3 flex-center">
                <select name="hours_close" class="time-close form-control">
                    @for($i = 1; $i <= 23; $i++)
                        @php
                            if($i < 10)
                            {
                              $i = '0'.$i;  
                            }
                        @endphp
                        <option value="{{$i}}">{{$i}}</option>
                    @endfor
                </select>
                    
                <div class="col-lg-1">:</div>
                    
                <select name="minutes_close" class="time-close form-control">
                    @for($i = 0; $i <= 59; $i++)
                        @php
                            if($i < 10)
                            {
                              $i = '0'.$i;  
                            }
                        @endphp
                        <option value="{{$i}}">{{$i}}</option>
                    @endfor
                </select>
            </div>
            
            <div class="col-md-1 mb-2">
                <div class="close remove-item cursorPointer" data-id="" style="float: right; margin-right: 10px">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>
    </template>
@endsection