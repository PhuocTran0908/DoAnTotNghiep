@push('myscript')
  <!-- Begin emoji-picker JavaScript -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="{{asset('assets/emoji/css/emoji.css')}}" rel="stylesheet">
  <script src="{{asset('assets/emoji/js/config.js')}}"></script>
  <script src="{{asset('assets/emoji/js/util.js')}}"></script>
  <script src="{{asset('assets/emoji/js/jquery.emojiarea.js')}}"></script>
  <script src="{{asset('assets/emoji/js/emoji-picker.js')}}"></script>
  <!-- End emoji-picker JavaScript -->

  <script>
    $(function() {
      window.emojiPicker = new EmojiPicker({
        emojiable_selector: '[data-emojiable=true]',
        assetsPath: "{{asset('assets/emoji/img/')}}",
        popupButtonClasses: 'fa fa-smile-o'
      });
      window.emojiPicker.discover();
    });
  </script>
@endpush

@php

    if(Request::cookie('userchat') && !empty($chat))
    {
        $messages = $chat->messages;
    }

    $svg_image = '<svg xmlns="http://www.w3.org/2000/svg" class="image-svg" height="511pt" viewBox="0 -21 511.98744 511" width="511pt"><path d="m377.652344 469.828125c-4.03125 0-8.148438-.511719-12.226563-1.578125l-329.898437-88.34375c-25.449219-7.019531-40.617188-33.34375-33.960938-58.773438l36.265625-139.070312c2.21875-8.535156 10.945313-13.71875 19.519531-11.433594 8.535157 2.21875 13.675782 10.964844 11.4375 19.519532l-36.269531 139.09375c-2.238281 8.574218 2.859375 17.425781 11.394531 19.773437l329.707032 88.300781c8.46875 2.238282 17.214844-2.796875 19.433594-11.222656l11.261718-45.441406c2.136719-8.574219 10.796875-13.78125 19.371094-11.6875 8.578125 2.132812 13.804688 10.792968 11.691406 19.367187l-11.304687 45.65625c-5.699219 21.609375-25.152344 35.839844-46.421875 35.839844zm0 0"/><path d="m463.988281 341.828125h-330.667969c-26.472656 0-48-21.527344-48-48v-245.335937c0-26.472657 21.527344-48 48-48h330.667969c26.472657 0 48 21.527343 48 48v245.335937c0 26.472656-21.527343 48-48 48zm-330.667969-309.335937c-8.832031 0-16 7.167968-16 16v245.335937c0 8.832031 7.167969 16 16 16h330.667969c8.832031 0 16-7.167969 16-16v-245.335937c0-8.832032-7.167969-16-16-16zm0 0"/><path d="m191.988281 149.828125c-23.53125 0-42.667969-19.136719-42.667969-42.667969s19.136719-42.667968 42.667969-42.667968 42.664063 19.136718 42.664063 42.667968-19.132813 42.667969-42.664063 42.667969zm0-53.335937c-5.890625 0-10.667969 4.78125-10.667969 10.667968 0 5.886719 4.777344 10.667969 10.667969 10.667969 5.886719 0 10.664063-4.78125 10.664063-10.667969 0-5.886718-4.777344-10.667968-10.664063-10.667968zm0 0"/><path d="m101.746094 320.066406c-4.09375 0-8.191406-1.558594-11.304688-4.691406-6.25-6.25-6.25-16.386719 0-22.636719l96.425782-96.425781c14.59375-14.59375 38.335937-14.59375 52.90625 0l25.792968 25.792969 79.230469-95.105469c7.082031-8.492188 17.472656-13.398438 28.503906-13.460938 11.859375-.660156 21.460938 4.734376 28.605469 13.121094l106.199219 123.902344c5.757812 6.699219 4.96875 16.8125-1.730469 22.570312-6.71875 5.761719-16.808594 4.972657-22.570312-1.726562l-106.238282-123.945312c-1.410156-1.6875-3.136718-1.601563-4.097656-1.902344-.914062 0-2.6875.277344-4.09375 1.941406l-90.453125 108.589844c-2.882813 3.453125-7.082031 5.546875-11.5625 5.738281-4.566406.253906-8.875-1.496094-12.035156-4.671875l-38.183594-38.1875c-2.710937-2.710938-4.949219-2.710938-7.660156 0l-96.425781 96.40625c-3.117188 3.132812-7.210938 4.691406-11.308594 4.691406zm0 0"/></svg>';
    
    $svg_attachmentfile = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="attachment-svg" x="0px" y="0px" viewBox="0 0 52.623 52.623" style="enable-background:new 0 0 52.623 52.623;" xml:space="preserve">
    <path d="M14.371,52.623c-3.535,0-6.849-1.368-9.332-3.852s-3.852-5.797-3.852-9.332c0-3.534,1.368-6.848,3.852-9.331L32.333,2.814  c3.905-3.903,9.973-3.728,14.114,0.413c4.141,4.141,4.319,10.208,0.414,14.114L21.22,42.982c-2.407,2.407-6.327,2.411-8.738,0  c-2.409-2.41-2.408-6.33,0-8.738l17.369-17.369c0.586-0.586,1.535-0.586,2.121,0c0.586,0.586,0.586,1.535,0,2.121L14.603,36.365  c-1.239,1.239-1.239,3.256,0,4.496c1.241,1.239,3.257,1.237,4.496,0L44.74,15.22c2.695-2.696,2.518-6.94-0.414-9.872  s-7.176-3.109-9.872-0.413L7.16,32.229c-1.917,1.917-2.973,4.478-2.973,7.21c0,2.733,1.056,5.294,2.973,7.211  s4.478,2.973,7.211,2.973c2.732,0,5.293-1.056,7.21-2.973l27.294-27.294c0.586-0.586,1.535-0.586,2.121,0s0.586,1.535,0,2.121  L23.702,48.771C21.219,51.254,17.905,52.623,14.371,52.623z"/>
    </svg>';

    $svg_send = '<svg xmlns="http://www.w3.org/2000/svg" class="send-svg" enable-background="new 0 0 24 24" height="512" viewBox="0 0 24 24" width="512"><path d="m20.5 20c-.082 0-.164-.014-.242-.04l-19.75-6.75c-.284-.098-.482-.354-.506-.653-.022-.299.135-.583.4-.722l22.5-11.75c.251-.129.554-.109.782.054.23.164.349.442.308.722l-2.75 18.5c-.033.22-.162.414-.353.53-.118.072-.253.109-.389.109zm-17.854-7.645 17.244 5.894 2.401-16.152z"/><path d="m9.5 23c-.078 0-.157-.012-.233-.037-.309-.102-.517-.389-.517-.713v-6.75c0-.189.072-.373.201-.512l13.75-14.75c.282-.304.759-.319 1.061-.037.303.282.319.757.037 1.061l-13.549 14.533v4.168l2.503-3.407c.245-.332.715-.406 1.049-.16.334.245.405.715.16 1.049l-3.857 5.25c-.145.195-.371.305-.605.305z"/></svg>';
    $svg_icon_chat = '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512.012 512.012" height="512" viewBox="0 0 512.012 512.012" width="512" class="chat-svg"><g><path d="m333.201 115.038c-28.905-59.021-89.37-98.042-157.193-98.042-97.047 0-176 78.505-176 175 0 26.224 5.63 51.359 16.742 74.794l-16.451 82.265c-2.094 10.472 7.144 19.728 17.618 17.656l83.279-16.465c11.213 5.319 22.813 9.364 34.732 12.151-26.717-126.541 69.199-245.321 197.273-247.359z"/><path d="m495.266 394.79c2.874-6.061 5.373-12.237 7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148 75.486-183.148 174.804 0 96.414 78.361 174.857 174.743 174.997 26.143-.035 51.201-5.663 74.568-16.747 91.207 18.032 84.094 16.75 86.189 16.75 9.479 0 16.56-8.686 14.709-17.941z"/></g>
    </svg>';
  
    $chat_infor = false;
    $overtime = false;
    $title_chat = 'Chat với chúng tôi';
    $title_btn_send = 'Bắt đầu Chat';
    
    $check_type = 0;
        
    if(isset($_GET['db_online']))
    {
        dd($usersOnline);
    }
    
    //Template Form
    
    $background_form = null;
    
    $show_btn_chat_laptop = 1;
    $icon_chat_laptop = null;
    $index_laptop = null;
    $margin_lr_laptop = null;
    $margin_bottom_laptop = null;
    
    $show_btn_chat_mobile = 1;
    $icon_chat_mobile = null;
    $icon_chat_mobile = null;
    $index_mobile = null;
    $margin_lr_mobile = null;
    $margin_bottom_mobile = null;
    
    $data_style_form_lap = '';
    $data_style_form_mb = '';

    $data_icon_chat_lap = null;
    $data_icon_chat_mb = null;
    
    if(!empty($form_chat))
    {
        //Template
        
        $metadata = json_decode($form_chat->metadata, false);
        
        $template_chat = $metadata->temp_chat;

        $title_online = $template_chat->title_online ?? 'Chat với chúng tôi';
        $title_offline = $template_chat->title_offline ?? 'Gửi yêu cầu tư vấn';

        $title_chat = $title_online;
        
        $background_form = $template_chat->color;
        
        $laptop = $template_chat->laptop;
        $show_btn_chat_laptop = $laptop->show_btn;

        $icon_chat = $laptop->icon_chat;

        $type_icon_laptop = $icon_chat->type;

        if($type_icon_laptop == 'image')
        {
            $icon_chat_laptop = $icon_chat->image;
            $data_icon_chat_lap = '<img src="' . $icon_chat_laptop . '" alt="chat ' . $config["name_website"] . '">';
            $height_laptop = $icon_chat->height;
            $width_laptop = $icon_chat->width;
        }
        else{
            $icon_chat_laptop = $icon_chat->svg;
            $svg_color_laptop = $icon_chat->color_svg;
            $height_laptop = $icon_chat->height_svg;
            $width_laptop = $icon_chat->width_svg;
            $data_icon_chat_lap = $icon_chat_laptop;
        }

        $index_laptop = $laptop->index;
        $margin_lr_laptop = $laptop->margin_lr;
        $margin_bottom_laptop = $laptop->margin_bottom;
        
        $data_style_form_lap = $index_laptop . ': ' . $margin_lr_laptop . 'px; bottom: ' . $margin_bottom_laptop . 'px';
        
        $mobile = $template_chat->mobile;
        $show_btn_chat_mobile = $mobile->show_btn;

        $icon_chat_mb = $mobile->icon_chat;

        $type_icon_mobile = $icon_chat_mb->type;
        
        if($type_icon_mobile == 'image')
        {
            $icon_chat_mobile = $icon_chat_mb->image;
            $data_icon_chat_mb = '<img src="' . $icon_chat_mobile . '" alt="chat ' . $config["name_website"] . '">';
            $height_mobile = $icon_chat_mb->height;
            $width_mobile = $icon_chat_mb->width;
        }
        else{
            $icon_chat_mobile = $icon_chat_mb->svg;
            $svg_color_mobile = $icon_chat_mb->color_svg;
            $height_mobile = $icon_chat_mb->height_svg;
            $width_mobile = $icon_chat_mb->width_svg;
            $data_icon_chat_mb = $icon_chat_laptop;
        }
        $index_mobile = $mobile->index;
        $margin_lr_mobile = $mobile->margin_lr;
        $margin_bottom_mobile = $mobile->margin_bottom;
        
        $data_style_form_mb = $index_mobile . ': ' . $margin_lr_mobile . 'px; bottom: ' . $margin_bottom_mobile . 'px';
        
        if($form_chat->status == 1)
        {
            
            //Data
            $title_chat = $title_online;
            $title_btn_send = 'Gửi yêu cầu';
            
            $data_form = $metadata->data;
            
            $check_type = $data_form->type_form;

            if($check_type == 3)
            {
                $chat_infor = true;
                $title_btn_send = 'Bắt đầu Chat';
            }
            else if($check_type == 2 && empty($usersOnline))
            {
                $chat_infor = true;
                $title_chat = $title_offline;
            }
            else{
            
                $overtime = true;
                
                if(isset($data_form->timeworks))
                {
                
                    $today = date("l");
                    $nextday = date("l", strtotime('+1 days'));
                    $hour_curent = date('H');
                    $minute_curent = date('i');
                
                    $timeworks = json_decode($data_form->timeworks, false);
                    
                    foreach($timeworks as $keyT => $valueT)
                    {
                        $dayweeks_timework = $valueT->dayweeks;
                            
                        $hours_open = $valueT->hours_open;
                        $minutes_open = $valueT->minutes_open;
                        
                        $hours_close = $valueT->hours_close;
                        $minutes_close = $valueT->minutes_close;
                        
                        if(in_array($today, $dayweeks_timework))
                        {
                            if($hour_curent == $hours_close && $minute_curent > $minutes_close || $hour_curent > $hours_close)
                            {
                                $chat_infor = true;
                            }
                        }
                    }
                }
            }
            
            $text = $data_form->text ?? '';
            $name = $data_form->name ?? 'Họ tên';
            $email = $data_form->email ?? 'Email';
            $phone = $data_form->phone ?? 'Điện thoại';
            
            $require_name = $data_form->name_required;
            $require_email = $data_form->name_required;
            $require_phone = $data_form->name_required;
            
            if($require_name == true)
            {
                $name .= ' *';
            }
            
            if($require_email == true)
            {
                $email .= ' *';
            }
            
            if($require_phone == true)
            {
                $phone .= ' *';
            }
        }
    }
    
    if(!empty($useBot) && $overtime == true)
    {
        $title_chat = 'Click Bot';
    }
    
    $send_offline = '';
    $show_menu = 'display-none';
    
    if(Session::get('sendsupport') == true){
        $send_offline = 'send-offline';
    }
    
    if(Request::cookie('userchat') != null)
    {
        $show_menu = '';
    }

    $svg_dropdown = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="svg-dropdown" version="1.1" x="0px" y="0px" viewBox="0 0 240.811 240.811" style="enable-background:new 0 0 240.811 240.811;" xml:space="preserve" height="15" width="15">
    <g>
    	<path id="Expand_More" d="M220.088,57.667l-99.671,99.695L20.746,57.655c-4.752-4.752-12.439-4.752-17.191,0   c-4.74,4.752-4.74,12.451,0,17.203l108.261,108.297l0,0l0,0c4.74,4.752,12.439,4.752,17.179,0L237.256,74.859   c4.74-4.752,4.74-12.463,0-17.215C232.528,52.915,224.828,52.915,220.088,57.667z"/>
    </g>
    </svg>';

    $svg_dropdown = '<svg xmlns="http://www.w3.org/2000/svg" class="close-chat-svg svg-dropdown cursor" height="15" viewBox="0 0 311 311.07733" width="15"><path d="m16.035156 311.078125c-4.097656 0-8.195312-1.558594-11.308594-4.695313-6.25-6.25-6.25-16.382812 0-22.632812l279.0625-279.0625c6.25-6.25 16.382813-6.25 22.632813 0s6.25 16.382812 0 22.636719l-279.058594 279.058593c-3.136719 3.117188-7.234375 4.695313-11.328125 4.695313zm0 0"></path><path d="m295.117188 311.078125c-4.097657 0-8.191407-1.558594-11.308594-4.695313l-279.082032-279.058593c-6.25-6.253907-6.25-16.386719 0-22.636719s16.382813-6.25 22.636719 0l279.058594 279.0625c6.25 6.25 6.25 16.382812 0 22.632812-3.136719 3.117188-7.230469 4.695313-11.304687 4.695313zm0 0"></path></svg>';
    
    $svg_menu = '
      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="list-svg cursor menu-livechat-js ' . $show_menu . '" height="15" width="15" version="1.1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
        <g>
          <g>
            <path d="M492,236H144.262c-11.046,0-20,8.954-20,20s8.954,20,20,20H492c11.046,0,20-8.954,20-20C512,244.954,503.046,236,492,236z    "></path>
          </g>
        </g>
        <g>
          <g>
            <path d="M492,86H144.262c-11.046,0-20,8.954-20,20s8.954,20,20,20H492c11.046,0,20-8.954,20-20S503.046,86,492,86z"></path>
          </g>
        </g>
        <g>
          <g>
            <path d="M492,386H144.262c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20H492c11.046,0,20-8.954,20-20    C512,394.954,503.046,386,492,386z"></path>
          </g>
        </g>
      </svg>';
    
    if(isset($_GET['db_condition']))
    {
        //dd($form_chat);
    }
    
    if(isset($_GET['form_chat']))
    {
        dd($push_mess);
    }
    
    $avatar = $config['favicon'];
    $avatar_alt = $config['name_website'];
    
    if(!empty($chat))
    {
        if(!empty($chat->admin_manage->avatar))
        {
            $avatar = $chat->admin_manage->avatar;
        }
        $avatar_alt = $chat->admin_manage->name ?? $config['name_website'];
    }
    else
    {
        if($overtime == true)
        {
            if(!empty($useBot)){
                $avatar = asset('assets/frontend/image/bot.gif');
            }
        }
    }
    
    $avatar_header = '<img src="' . $avatar . '" alt="'.$avatar_alt.'" title="'.$avatar_alt.'">';
    $avatar_admin_chat = '<span class="A_avatar"><img src="' . $avatar . '" alt="'.$avatar_alt.'" title="'.$avatar_alt.'"></span>';
    
@endphp

@push('mystyle')
    <style>
        .live-chat-popup .item-message.isUmess, .live-chat-popup .fileU{
            {{$background_form}}
        }
    </style>
@endpush

@if(!empty($usersOnline))
<div class="has-admin-online"></div>
@endif

<div class="live-chat-popup" data-type="@if(!empty($useBot)) bot @endif">
  <div class="modal-content {{$send_offline}}" data-style_form_lap="{{$data_style_form_lap}}" data-style_form_mb="{{$data_style_form_mb}}">
    <div class="modal-header relative" style="{{$background_form}}">
        <div class="avatars">
            <div class="avatar-item">
                {!!$avatar_header!!}
            </div>
        </div>
        
      <h5 class="modal-title">{{$title_chat}}</h5>

      {!!$svg_dropdown!!}
      {!!$svg_menu!!}

      <div class="box-mnlivechat" style="{{$background_form}}; display: none">
        <ul class="">
          <li class="exit cursor">Thoát cuộc trò chuyện</li>
        </ul>
      </div>

    </div>
    <div class="box-chat" @if(Request::cookie('userchat') != null) data-id="{{ Request::cookie('userchat') }}" @if(!empty($chat)) data-chat="{{ $chat->id }}" @endif @endif>

      @if(Session::get('sendsupport') == true)
        <div class="modal-body">
          <p class="success">Gửi yêu cầu tư vấn thành công. Chúng tôi sẽ liên hệ với bạn sớm nhất</p>
        </div>
      @else
          @if(Request::cookie('userchat') != null && !empty($messages) || !empty($useBot))
            <div class="modal-body">
              <div class="scroll-messages">
                @if(!empty($messages))
                    @foreach($messages as $key => $item)
                        @php //echo Request::cookie('userchat') . ', ' .$item->user_reply' @endphp
                      {!!$item->message!!}
                      <br/>
                    @endforeach
                @endif
              </div>
            </div>
            <div class="modal-footer">
                <div class="list-images"></div>
              <div class="box-btn-livechat">
                <p class="lead emoji-picker-container">
                  <input type="text" class="form-control message" placeholder="Lời nhắn" data-emojiable="true">
                </p>
                <button type="button" class="btn-upload-image cursor" style="display: none">{!! $svg_image !!}</button>
                <button type="button" class="btn-upload-file cursor">{!! $svg_attachmentfile !!}</button>
                <button type="button" class="btn-send-message cursor" style="{{$background_form}}">Gửi</button>
              </div>
            </div>
            <div class="error"></div>
    
          @else
            
            @if($chat_infor == true)
                <div class="modal-body">
                    <p class="text">{{$text}}</p>
                    <label class="txt_contact mt-3">{{$name}}</label>
                    <input type="text" name="fullname" placeholder="{{--$name--}}" class="form-control fullname @if($require_name == true) required @endif">
                    <label class="txt_contact mb-0 mt-3">{{$email}}</label>
                    <input type="text" name="email" placeholder="{{--$email--}}" class="form-control email @if($require_email == true) required @endif">
                    <label class="txt_contact mb-0 mt-3">{{$phone}}</label>
                    <input type="text" name="phone" placeholder="{{--$phone--}}" class="form-control phone @if($require_phone == true) required @endif">
                    <div class="error"></div>
                </div>
                <div class="modal-footer" style="text-align: center">
                    <button type="button" class="btn btn-primary btn-start-chat cursor" data-type="{{$check_type}}" style="border: none; {{$background_form}}">{{$title_btn_send}}</button>
                </div>
            @else
            
            <div class="modal-body">
                <div class="scroll-messages">
                    
                    {{--@if(!empty($content_greeting))--}}
                        <!--<div class="item-message isAmess">{{--!!$content_greeting!!--}}</div>-->
                    {{--@endif--}}
                    
                    @if(!empty($push_mess) && !empty($push_mess['message']))
                    <p class="AAA">
                        {!!$avatar_admin_chat!!}
                        <label class="item-message isAmess">
                            {{$push_mess['message']}}
                        </label>
                    </p>
                    @endif
    
                    @if(!empty($serviceChat))
                    <div class="list-services">
                    @foreach($serviceChat as $key => $item)
                    <span class="service-item" data-id="{{$item->id}}">{{$item->name}}</span>
                    @endforeach
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <div class="list-images"></div>
                <div class="flex">
                  <p class="lead emoji-picker-container">
                    <input type="text" class="form-control message" placeholder="Lời nhắn" data-emojiable="true">
                  </p>
                  <button type="button" class="btn-upload-image cursor" style="display: none">{!! $svg_image !!}</button>
                  <button type="button" class="btn-upload-file cursor">{!! $svg_attachmentfile !!}</button>
                  <button type="button" class="btn-send-message cursor" style="{{$background_form}}">Gửi</button>
                </div>
            </div>
            <div class="error"></div>
            @endif
    
          @endif
      @endif
    </div>
  </div>
</div>

<template id="is-chat">
      <div class="modal-body">
        <div class="scroll-messages"></div>
      </div>
      <div class="list-images"></div>
      <div class="modal-footer">
        <div class="flex">
          <p class="lead emoji-picker-container">
            <input type="text" class="form-control message" placeholder="Lời nhắn" data-emojiable="true">
          </p>
          <button type="button" class="btn-upload-image cursor" style="display: none">{!! $svg_image !!}</button>
          <button type="button" class="btn-upload-file cursor">{!! $svg_attachmentfile !!}</button>
          <button type="button" class="btn-send-message cursor" style="{{$background_form}}">Gửi</button>
        </div>
      </div>
      <div class="error"></div>
</template>

<template id="start-chat">
    @if($chat_infor == true)
        <div class="modal-body">
            <p class="text">{{$text}}</p>
            <label class="txt_contact mt-3">{{$name}}</label>
            <input type="text" name="fullname" placeholder="{{--$name--}}" class="form-control fullname @if($require_name == true) required @endif">
            <label class="txt_contact mb-0 mt-3">{{$email}}</label>
            <input type="text" name="email" placeholder="{{--$email--}}" class="form-control email @if($require_email == true) required @endif">
            <label class="txt_contact mb-0 mt-3">{{$phone}}</label>
            <input type="text" name="phone" placeholder="{{--$phone--}}" class="form-control phone @if($require_phone == true) required @endif">
            <div class="error"></div>
        </div>
        <div class="modal-footer" style="text-center">
            <button type="button" class="btn btn-primary btn-start-chat cursor" data-type="{{$check_type}}" style="border: none; {{$background_form}}">{{$title_btn_send}}</button>
        </div>
    @else
        <div class="modal-body">
            <div class="scroll-messages">
                
                @if(!empty($content_greeting))
                    <div class="item-message isAmess">{!!$content_greeting!!}</div>
                @endif

                @if(!empty($serviceChat))
                <div class="list-services">
                @foreach($serviceChat as $key => $item)
                <span class="service-item" data-id="{{$item->id}}">{{$item->name}}</span>
                @endforeach
                </div>
                @endif
            </div>
        </div>
        <div class="modal-footer">
            <div class="list-images"></div>
            <div class="flex">
              <p class="lead emoji-picker-container">
                <input type="text" class="form-control message" placeholder="Lời nhắn" data-emojiable="true">
              </p>
              <button type="button" class="btn-upload-image cursor" style="display: none">{!! $svg_image !!}</button>
              <button type="button" class="btn-upload-file cursor">{!! $svg_attachmentfile !!}</button>
              <button type="button" class="btn-send-message cursor" style="{{$background_form}}">Gửi</button>
            </div>
        </div>
        <div class="error"></div>
    @endif
</template>

@if(!empty($content_greeting))
<!--<div class="greeting-txt" style="display: none">-->
<!--    <div class="item-message isAmess">{!!$content_greeting!!}</div>-->
<!--</div>-->
@endif

@if(!empty($push_mess) && !empty($push_mess['message']))
<div class="greeting-txt" style="display: none">
    <p class="AAA">
        {!!$avatar_admin_chat!!}
        <label class="item-message isAmess">
            {{$push_mess['message']}}
        </label>
    </p>
</div>
@endif

@if(Request::cookie('userchat') == null)

<div class="popup-chaomung" style="display: none">
  <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
  </div>
  <div class="modal-body">
    <div class="header-popup">
        <div class="box-image">
          <div class="image">
            <img src="{{$config['logo_header']}}" title="{{$config['name_website']}}" alt="{{$config['name_website']}}">
          </div>
        </div>
        <p class="name">{{$config['name_website']}}</p>
    </div>
    <div class="content">
        <p class="text">
            {{--!!$avatar_admin_chat!!--}}
        @if(!empty($push_mess) && !empty($push_mess['message']))
            {{$push_mess['message']}}
        @else
            Chào mừng bạn đến website của chúng tôi
        @endif
        </p>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-primary btn-open-chat cursor" style="border: none; {{$background_form}}">Gửi Tin nhắn</button>
  </div>
</div>
<div class="no_login"></div>
@endif

@if(!empty($push_mess) && !empty($push_mess['message']))
<div class="popup-push" style="display: none" data-time_push="{{$push_mess['time_push']}}">
  <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
  </div>
  <div class="modal-body">
    <div class="header-popup">
        <div class="box-image">
          <div class="image">
            <img src="{{$config['logo_header']}}" title="{{$config['name_website']}}" alt="{{$config['name_website']}}">
          </div>
        </div>
        <p class="name">{{$config['name_website']}}</p>
    </div>
    <div class="content">
      <p class="text">
          {{$push_mess['message']}}
      </p>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-primary btn-open-chat-push cursor" style="border: none; {{$background_form}}">Gửi Tin nhắn</button>
  </div>
</div>
@endif

@if($show_btn_chat_mobile == 1)

<div class="icon-chat" 
style="{{$background_form}}" 
data-type_icon_laptop="{{$type_icon_laptop ?? ''}}" data-color_laptop="{{$svg_color_laptop ?? ''}}" data-height_laptop="{{$height_laptop ?? ''}}"  data-width_laptop="{{$width_laptop ?? ''}}" data-icon_chat_lap="{{$data_icon_chat_lap ?? ''}}"

data-type_icon_mobile="{{$type_icon_mobile ?? ''}}" data-color_mobile="{{$svg_color_mobile ?? ''}}" data-height_mobile="{{$height_mobile ?? ''}}" data-width_mobile="{{$width_mobile ?? ''}}" data-icon_chat_mb="{{$data_icon_chat_mb ?? ''}}"

data-background="{{$background_form}}">
  <span class="count-chat" style="display: none"></span>
  <div class="icon"></div>
</div>
@endif