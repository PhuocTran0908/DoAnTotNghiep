@extends('cms.pages.chats.layout')
@section('content')
@push('mystyle')<!-- Add mousewheel plugin (this is optional) -->
    <script src="{{ asset('assets/cms/vendors/ckeditor/ckeditor.js') }}"></script>
    
    <script type="text/javascript">
        const urlListChat = '{{route("chats.list")}}';
        const urlReplyChat = '{{route("chats.sendMessage")}}';
        const urlReply = '{{route("chats.reply")}}';
        const urlFinish = '{{route("chats.finish")}}';
        const urlBlock = '{{route("chats.block")}}';
        const urlUpdateStatusMess = '{{route("chats.updateStatusMess")}}';
        const urlSearchGroup = '{{route("post.chats.searchGroup")}}';
        const urlFindProduct = '{{route("ajax.post.product.get")}}';
        const urlCreateOrder = '{{route("ajax.post.order")}}';
    </script>
@endpush

@push('myscript')
  <!-- Begin emoji-picker JavaScript -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="{{asset('assets/cms/css/custom.css')}}" rel="stylesheet">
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
    <!--<script type="text/javascript" src="{{asset('assets/cms/js/live-chat.js')}}"></script>-->
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@endpush

@if(!empty($users))
    @php

    $svg_image = '<svg xmlns="http://www.w3.org/2000/svg" class="image-svg" height="511pt" viewBox="0 -21 511.98744 511" width="511pt"><path d="m377.652344 469.828125c-4.03125 0-8.148438-.511719-12.226563-1.578125l-329.898437-88.34375c-25.449219-7.019531-40.617188-33.34375-33.960938-58.773438l36.265625-139.070312c2.21875-8.535156 10.945313-13.71875 19.519531-11.433594 8.535157 2.21875 13.675782 10.964844 11.4375 19.519532l-36.269531 139.09375c-2.238281 8.574218 2.859375 17.425781 11.394531 19.773437l329.707032 88.300781c8.46875 2.238282 17.214844-2.796875 19.433594-11.222656l11.261718-45.441406c2.136719-8.574219 10.796875-13.78125 19.371094-11.6875 8.578125 2.132812 13.804688 10.792968 11.691406 19.367187l-11.304687 45.65625c-5.699219 21.609375-25.152344 35.839844-46.421875 35.839844zm0 0"/><path d="m463.988281 341.828125h-330.667969c-26.472656 0-48-21.527344-48-48v-245.335937c0-26.472657 21.527344-48 48-48h330.667969c26.472657 0 48 21.527343 48 48v245.335937c0 26.472656-21.527343 48-48 48zm-330.667969-309.335937c-8.832031 0-16 7.167968-16 16v245.335937c0 8.832031 7.167969 16 16 16h330.667969c8.832031 0 16-7.167969 16-16v-245.335937c0-8.832032-7.167969-16-16-16zm0 0"/><path d="m191.988281 149.828125c-23.53125 0-42.667969-19.136719-42.667969-42.667969s19.136719-42.667968 42.667969-42.667968 42.664063 19.136718 42.664063 42.667968-19.132813 42.667969-42.664063 42.667969zm0-53.335937c-5.890625 0-10.667969 4.78125-10.667969 10.667968 0 5.886719 4.777344 10.667969 10.667969 10.667969 5.886719 0 10.664063-4.78125 10.664063-10.667969 0-5.886718-4.777344-10.667968-10.664063-10.667968zm0 0"/><path d="m101.746094 320.066406c-4.09375 0-8.191406-1.558594-11.304688-4.691406-6.25-6.25-6.25-16.386719 0-22.636719l96.425782-96.425781c14.59375-14.59375 38.335937-14.59375 52.90625 0l25.792968 25.792969 79.230469-95.105469c7.082031-8.492188 17.472656-13.398438 28.503906-13.460938 11.859375-.660156 21.460938 4.734376 28.605469 13.121094l106.199219 123.902344c5.757812 6.699219 4.96875 16.8125-1.730469 22.570312-6.71875 5.761719-16.808594 4.972657-22.570312-1.726562l-106.238282-123.945312c-1.410156-1.6875-3.136718-1.601563-4.097656-1.902344-.914062 0-2.6875.277344-4.09375 1.941406l-90.453125 108.589844c-2.882813 3.453125-7.082031 5.546875-11.5625 5.738281-4.566406.253906-8.875-1.496094-12.035156-4.671875l-38.183594-38.1875c-2.710937-2.710938-4.949219-2.710938-7.660156 0l-96.425781 96.40625c-3.117188 3.132812-7.210938 4.691406-11.308594 4.691406zm0 0"/></svg>';

    $svg_attachmentfile = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="attachment-svg" x="0px" y="0px" viewBox="0 0 52.623 52.623" style="enable-background:new 0 0 52.623 52.623;" xml:space="preserve">
    <path d="M14.371,52.623c-3.535,0-6.849-1.368-9.332-3.852s-3.852-5.797-3.852-9.332c0-3.534,1.368-6.848,3.852-9.331L32.333,2.814  c3.905-3.903,9.973-3.728,14.114,0.413c4.141,4.141,4.319,10.208,0.414,14.114L21.22,42.982c-2.407,2.407-6.327,2.411-8.738,0  c-2.409-2.41-2.408-6.33,0-8.738l17.369-17.369c0.586-0.586,1.535-0.586,2.121,0c0.586,0.586,0.586,1.535,0,2.121L14.603,36.365  c-1.239,1.239-1.239,3.256,0,4.496c1.241,1.239,3.257,1.237,4.496,0L44.74,15.22c2.695-2.696,2.518-6.94-0.414-9.872  s-7.176-3.109-9.872-0.413L7.16,32.229c-1.917,1.917-2.973,4.478-2.973,7.21c0,2.733,1.056,5.294,2.973,7.211  s4.478,2.973,7.211,2.973c2.732,0,5.293-1.056,7.21-2.973l27.294-27.294c0.586-0.586,1.535-0.586,2.121,0s0.586,1.535,0,2.121  L23.702,48.771C21.219,51.254,17.905,52.623,14.371,52.623z"/>
    </svg>';

    $svg_threeDots = '<svg xmlns="http://www.w3.org/2000/svg" class="threeDots-svg" enable-background="new 0 0 515.555 515.555" height="512" viewBox="0 0 515.555 515.555" width="512"><path d="m303.347 18.875c25.167 25.167 25.167 65.971 0 91.138s-65.971 25.167-91.138 0-25.167-65.971 0-91.138c25.166-25.167 65.97-25.167 91.138 0"/><path d="m303.347 212.209c25.167 25.167 25.167 65.971 0 91.138s-65.971 25.167-91.138 0-25.167-65.971 0-91.138c25.166-25.167 65.97-25.167 91.138 0"/><path d="m303.347 405.541c25.167 25.167 25.167 65.971 0 91.138s-65.971 25.167-91.138 0-25.167-65.971 0-91.138c25.166-25.167 65.97-25.167 91.138 0"/></svg>';

    $svg_bookmark = '<svg xmlns="http://www.w3.org/2000/svg" height="30" viewBox="-58 0 404 404.54235" width="30"><path d="m277.527344 0h-267.257813c-5.519531 0-10 4.476562-10 10v374.527344c-.007812 7.503906 4.183594 14.378906 10.855469 17.808594 6.675781 3.425781 14.707031 2.828124 20.796875-1.550782l111.976563-80.269531 111.980468 80.265625c6.09375 4.371094 14.117188 4.964844 20.789063 1.539062 6.667969-3.425781 10.863281-10.296874 10.863281-17.792968v-374.527344c0-5.523438-4.480469-10-10.003906-10zm-10 384.523438-117.796875-84.441407c-3.484375-2.496093-8.171875-2.496093-11.652344 0l-117.800781 84.445313v-364.527344h247.25zm0 0"/></svg>';

    $svg_dropdown = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="dropdown-svg" x="0px" y="0px" viewBox="0 0 512.011 512.011" style="enable-background:new 0 0 512.011 512.011;" xml:space="preserve">
    <g>
        <g>
            <path d="M505.755,123.592c-8.341-8.341-21.824-8.341-30.165,0L256.005,343.176L36.421,123.592c-8.341-8.341-21.824-8.341-30.165,0    s-8.341,21.824,0,30.165l234.667,234.667c4.16,4.16,9.621,6.251,15.083,6.251c5.462,0,10.923-2.091,15.083-6.251l234.667-234.667    C514.096,145.416,514.096,131.933,505.755,123.592z"/>
        </g>
    </g>
    </svg>';

    $svg_view = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-view" height="20" width="20" x="0px" y="0px" viewBox="0 0 461.312 461.312" style="enable-background:new 0 0 461.312 461.312;" xml:space="preserve">
    <g>
      <g>
        <path d="M230.656,156.416c-40.96,0-74.24,33.28-74.24,74.24s33.28,74.24,74.24,74.24s74.24-33.28,74.24-74.24    S271.616,156.416,230.656,156.416z M225.024,208.64c-9.216,0-16.896,7.68-16.896,16.896h-24.576    c0.512-23.04,18.944-41.472,41.472-41.472V208.64z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M455.936,215.296c-25.088-31.232-114.688-133.12-225.28-133.12S30.464,184.064,5.376,215.296    c-7.168,8.704-7.168,21.504,0,30.72c25.088,31.232,114.688,133.12,225.28,133.12s200.192-101.888,225.28-133.12    C463.104,237.312,463.104,224.512,455.936,215.296z M230.656,338.176c-59.392,0-107.52-48.128-107.52-107.52    s48.128-107.52,107.52-107.52s107.52,48.128,107.52,107.52S290.048,338.176,230.656,338.176z"/>
      </g>
    </g>
    </svg>';

    $svg_print = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-print" height="20" width="20" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
    <g>
      <g>
        <path d="M329.956,399.834H182.044c-9.425,0-17.067,7.641-17.067,17.067s7.641,17.067,17.067,17.067h147.911    c9.425,0,17.067-7.641,17.067-17.067S339.381,399.834,329.956,399.834z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M329.956,346.006H182.044c-9.425,0-17.067,7.641-17.067,17.067s7.641,17.067,17.067,17.067h147.911    c9.425,0,17.067-7.641,17.067-17.067S339.381,346.006,329.956,346.006z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M472.178,133.907h-54.303V35.132c0-9.425-7.641-17.067-17.067-17.067H111.192c-9.425,0-17.067,7.641-17.067,17.067v98.775    H39.822C17.864,133.907,0,151.772,0,173.73v171.702c0,21.958,17.864,39.822,39.822,39.822h54.306v91.614    c0,9.425,7.641,17.067,17.067,17.067h289.61c9.425,0,17.067-7.641,17.067-17.067v-91.614h54.306    c21.958,0,39.822-17.864,39.822-39.822V173.73C512,151.773,494.136,133.907,472.178,133.907z M128.258,52.199h255.483v81.708    H128.258V52.199z M383.738,459.801H128.262c0-3.335,0-135.503,0-139.628h255.477C383.738,324.402,383.738,456.594,383.738,459.801    z M400.808,234.122h-43.443c-9.425,0-17.067-7.641-17.067-17.067s7.641-17.067,17.067-17.067h43.443    c9.425,0,17.067,7.641,17.067,17.067S410.234,234.122,400.808,234.122z"/>
      </g>
    </g>
    </svg>';

    $svg_save = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-save" x="0px" y="0px" height="20" width="20" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
    <g>
      <g>
        <path d="M346,422H166c-8.284,0-15,6.716-15,15s6.716,15,15,15h180c8.284,0,15-6.716,15-15S354.284,422,346,422z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M346,302H166c-8.284,0-15,6.716-15,15s6.716,15,15,15h180c8.284,0,15-6.716,15-15S354.284,302,346,302z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M346,362H166c-8.284,0-15,6.716-15,15s6.716,15,15,15h180c8.284,0,15-6.716,15-15S354.284,362,346,362z"/>
      </g>
    </g>
    <g>
      <g>
        <rect x="121" width="210" height="130"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M507.606,84.394l-80-80C424.793,1.581,420.978,0,417,0h-56v145c0,8.284-6.716,15-15,15H106c-8.284,0-15-6.716-15-15V0H15    C6.716,0,0,6.716,0,15v482c0,8.284,6.716,15,15,15c4.645,0,475.762,0,482,0c8.284,0,15-6.716,15-15V95    C512,91.022,510.419,87.207,507.606,84.394z M391,482H121V272h270V482z"/>
      </g>
    </g>
    </svg>';

    $svg_excel = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-excel" height="20" width="20" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
    <path style="fill:#ECEFF1;" d="M496,432.011H272c-8.832,0-16-7.168-16-16s0-311.168,0-320s7.168-16,16-16h224  c8.832,0,16,7.168,16,16v320C512,424.843,504.832,432.011,496,432.011z"/>
    <g>
      <path style="fill:#388E3C;" d="M336,176.011h-64c-8.832,0-16-7.168-16-16s7.168-16,16-16h64c8.832,0,16,7.168,16,16   S344.832,176.011,336,176.011z"/>
      <path style="fill:#388E3C;" d="M336,240.011h-64c-8.832,0-16-7.168-16-16s7.168-16,16-16h64c8.832,0,16,7.168,16,16   S344.832,240.011,336,240.011z"/>
      <path style="fill:#388E3C;" d="M336,304.011h-64c-8.832,0-16-7.168-16-16s7.168-16,16-16h64c8.832,0,16,7.168,16,16   S344.832,304.011,336,304.011z"/>
      <path style="fill:#388E3C;" d="M336,368.011h-64c-8.832,0-16-7.168-16-16s7.168-16,16-16h64c8.832,0,16,7.168,16,16   S344.832,368.011,336,368.011z"/>
      <path style="fill:#388E3C;" d="M432,176.011h-32c-8.832,0-16-7.168-16-16s7.168-16,16-16h32c8.832,0,16,7.168,16,16   S440.832,176.011,432,176.011z"/>
      <path style="fill:#388E3C;" d="M432,240.011h-32c-8.832,0-16-7.168-16-16s7.168-16,16-16h32c8.832,0,16,7.168,16,16   S440.832,240.011,432,240.011z"/>
      <path style="fill:#388E3C;" d="M432,304.011h-32c-8.832,0-16-7.168-16-16s7.168-16,16-16h32c8.832,0,16,7.168,16,16   S440.832,304.011,432,304.011z"/>
      <path style="fill:#388E3C;" d="M432,368.011h-32c-8.832,0-16-7.168-16-16s7.168-16,16-16h32c8.832,0,16,7.168,16,16   S440.832,368.011,432,368.011z"/>
    </g>
    <path style="fill:#2E7D32;" d="M282.208,19.691c-3.648-3.04-8.544-4.352-13.152-3.392l-256,48C5.472,65.707,0,72.299,0,80.011v352  c0,7.68,5.472,14.304,13.056,15.712l256,48c0.96,0.192,1.952,0.288,2.944,0.288c3.712,0,7.328-1.28,10.208-3.68  c3.68-3.04,5.792-7.584,5.792-12.32v-448C288,27.243,285.888,22.731,282.208,19.691z"/>
    <path style="fill:#FAFAFA;" d="M220.032,309.483l-50.592-57.824l51.168-65.792c5.44-6.976,4.16-17.024-2.784-22.464  c-6.944-5.44-16.992-4.16-22.464,2.784l-47.392,60.928l-39.936-45.632c-5.856-6.72-15.968-7.328-22.56-1.504  c-6.656,5.824-7.328,15.936-1.504,22.56l44,50.304L83.36,310.187c-5.44,6.976-4.16,17.024,2.784,22.464  c2.944,2.272,6.432,3.36,9.856,3.36c4.768,0,9.472-2.112,12.64-6.176l40.8-52.48l46.528,53.152  c3.168,3.648,7.584,5.504,12.032,5.504c3.744,0,7.488-1.312,10.528-3.968C225.184,326.219,225.856,316.107,220.032,309.483z"/>
    </svg>';

    @endphp
    
    <div class="box-chats-gallery">

        <div class="temp-chats">
            <div class="header">
                @if(!empty($users))
                  @foreach($users as $key => $item)
                    @if($key == 0)
                      <div class="user cursor" data-id="{{$item->id}}">
                          <div class="col-lg-1 avatar">
                              <img src="{{ asset('assets/frontend/image/avatar.png') }}">
                          </div>
                          <div class="col-lg-9">
                            <span class="txt_fullname"></span>
                            <p class="box-status-search">
                                <label class="user-status">
                                    <span class="status-chat"></span>
                                    <span class="text-status"></span>
                                </label>
                                <span class="search-mesage">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="search-mess-svg" x="0px" y="0px" viewBox="0 0 512.005 512.005" style="enable-background:new 0 0 512.005 512.005;" xml:space="preserve">
                                      <g>
                                        <g>
                                          <path d="M505.749,475.587l-145.6-145.6c28.203-34.837,45.184-79.104,45.184-127.317c0-111.744-90.923-202.667-202.667-202.667    S0,90.925,0,202.669s90.923,202.667,202.667,202.667c48.213,0,92.48-16.981,127.317-45.184l145.6,145.6    c4.16,4.16,9.621,6.251,15.083,6.251s10.923-2.091,15.083-6.251C514.091,497.411,514.091,483.928,505.749,475.587z     M202.667,362.669c-88.235,0-160-71.765-160-160s71.765-160,160-160s160,71.765,160,160S290.901,362.669,202.667,362.669z"></path>
                                        </g>
                                      </g>
                                    </svg>
                                    Tìm kiếm
                                </span>
                            </p>
                          </div>
                          <div class="col-lg-2 box-menuChat">
                              <div class="menu-user-chat">
                                  {!!$svg_threeDots!!}
                                  <ul class="menuChat">
                                      <li class="btn-block">Chặn user</li>
                                      <li class="btn-finish">Hoàn tất hội thoại</li>
                                      <li class="btn-share">Chuyển tiếp hội thoại</li>
                                  </ul>
                              </div>
                          </div>
                          <div class="box-search-mess">
                              <div class="search-input search-mess">
                                  <input class="form-control input-search-message" placeholder="Tìm kiếm tin nhắn">
                                  <div class="search-in-message cursor">
                                      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="search-svg" x="0px" y="0px" viewBox="0 0 512.005 512.005" style="enable-background:new 0 0 512.005 512.005;" xml:space="preserve">
                                      <g>
                                        <g>
                                          <path d="M505.749,475.587l-145.6-145.6c28.203-34.837,45.184-79.104,45.184-127.317c0-111.744-90.923-202.667-202.667-202.667    S0,90.925,0,202.669s90.923,202.667,202.667,202.667c48.213,0,92.48-16.981,127.317-45.184l145.6,145.6    c4.16,4.16,9.621,6.251,15.083,6.251s10.923-2.091,15.083-6.251C514.091,497.411,514.091,483.928,505.749,475.587z     M202.667,362.669c-88.235,0-160-71.765-160-160s71.765-160,160-160s160,71.765,160,160S290.901,362.669,202.667,362.669z"></path>
                                        </g>
                                      </g>
                                      </svg>
                                  </div>
                              </div>
                              <div class="hide-popup-search-message">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="up-svg" x="0px" y="0px" width="15px" height="15px" viewBox="0 0 284.929 284.929" style="enable-background:new 0 0 284.929 284.929;" xml:space="preserve">
                                    <g>
                                    	<g>
                                    		<path d="M17.128,167.872c1.903,1.902,4.093,2.854,6.567,2.854c2.474,0,4.664-0.952,6.567-2.854L142.466,55.666l112.208,112.206    c1.902,1.902,4.093,2.854,6.563,2.854c2.478,0,4.668-0.952,6.57-2.854l14.274-14.277c1.902-1.902,2.847-4.093,2.847-6.563    c0-2.475-0.951-4.665-2.847-6.567L149.028,7.419c-1.901-1.906-4.088-2.853-6.562-2.853s-4.665,0.95-6.567,2.853L2.856,140.464    C0.95,142.367,0,144.554,0,147.034c0,2.468,0.953,4.658,2.856,6.561L17.128,167.872z"/>
                                    		<path d="M149.028,117.055c-1.901-1.906-4.088-2.856-6.562-2.856s-4.665,0.953-6.567,2.856L2.856,250.1    C0.95,252.003,0,254.192,0,256.67c0,2.472,0.953,4.661,2.856,6.564l14.272,14.276c1.903,1.903,4.093,2.848,6.567,2.848    c2.474,0,4.664-0.951,6.567-2.848l112.204-112.209l112.208,112.209c1.902,1.903,4.093,2.852,6.563,2.852    c2.478,0,4.668-0.948,6.57-2.852l14.274-14.276c1.902-1.903,2.847-4.093,2.847-6.564c0-2.478-0.951-4.667-2.847-6.57    L149.028,117.055z"/>
                                    	</g>
                                    </g>
                                </svg>
                            </div>
                          </div>
                      </div>
                    @endif
                  @endforeach
                @endif
            </div>
    
            <div class="body"></div>
    
            <div class="footer-start hidden">
                <button class="btn btn-isReply" data-id="_ID_">Trả lời</button>
            </div>
            <div class="footer-send hidden">
                <p class="lead emoji-picker-container">
                  <input type="text" class="form-control message" placeholder="Lời nhắn" data-emojiable="true">
                </p>
                <div class="box-btn">
                    <button type="button" class="btn-upload-image cursor hover-btn" alt="Thêm ảnh" style="display: none">{!!$svg_image!!}</button>
                    <button type="button" class="btn-upload-file cursor hover-btn" alt="Thêm tệp">{!!$svg_attachmentfile!!}</button>
                    <button class="btn btn-send-message">Gửi</button>
                </div>
            </div>
        
            <div class="box-sample hidden">
                <div class="title-">Tin nhắn mẫu</div>
                <div class="row form-group">
                    <div class="col-lg-12">
                        <input type="text" class="form-control name_group" placeholder="Tên nhóm">
                    </div>
                    <div class="col-lg-12">
                      <ul class="result-sample"></ul>
                    </div>
                    <!-- <div class="col-lg-2">
                        <button type="button" class="form-control btn-search_sample">Tìm kiếm</button>
                    </div> -->
                </div>
                <ul class="nav nav-tabs">
                </ul>
                <div class="group-sample tab-content">
                </div>
            </div>
        
        </div>
        
        <div class="right-gallery">
            <div class="content-gallery customers-box">
                <p class="title"><b>Thông tin khách hàng</b></b></p>
                <div class="customer-infor">
                    <div class="mb-2 name-customer">
                        <input type="text" name="name_customer" placeholder="Tên khách hàng" class="form-control name_customer">
                    </div>
                    <div class="mb-2 box-phone-customer">
                        <input type="text" name="phone_customer" placeholder="Số điện thoại" class="form-control phone_customer">
                    </div>
                    <div class="mb-2 box-email-customer">
                        <input type="text" name="email_customer" placeholder="Email" class="form-control email_customer">
                    </div>
                    <div class="mb-2 box-address-customer">
                        <input type="text" name="address_customer" placeholder="Địa chỉ" class="form-control address_customer">
                    </div>
                    <div class="mb-2 note-customer">
                        <input type="text" name="note_customer" placeholder="Ghi chú" class="form-control note_customer">
                    </div>
                    <div class="mb-2 product-customer row">
                        <div class="col-lg-12">
                            <input type="text" name="product_customer" placeholder="Tìm mã sp, tên sp" class="form-control product_customer">
                        </div>
                        <div class="col-lg-12">
                            <ul class="result-product"></ul>
                        </div>
                    </div>
                    <div class="product_infor-customer">
                    </div>
                    <div class="order-customer" style="display: none;">
                        <button class="btn-schema btn_create_order" style="width: 100%">Tạo đơn</button>
                    </div>
                    <div class="btn-order-customer">
                        <button class="btn-schema btn_view_order" title="Xem đơn">
                          {!!$svg_view!!}
                        </button>
                        <button class="btn-schema btn_save_order" title="Tạo đơn">
                          {!!$svg_save!!}
                        </button>
                        <button class="btn-schema btn_print_order" title="In đơn">
                          {!!$svg_print!!}
                        </button>
                    </div>
                    <div class="box-list-order" style="display: none;">
                      <div class="title-list-order"><b>Đơn hàng đã tạo</b></div>
                      <div class="list-order">
                      </div>
                    </div>
                    <div class="error text-danger"></div>
                </div>
            </div>
            <div class="content-gallery">
                <p class="title"><b>Danh sách ảnh</b></b></p>
                <div class="images-list"></div>
            </div>
            <div class="content-gallery">
                <p class="title"><b>Danh sách tệp</b></b></p>
                <div class="files-list"></div>
            </div>
            <div class="content-gallery">
                <p class="title"><b>Lịch sử truy cập</b></b></p>
                <div class="history-list"></div>
            </div>
        </div>
        
    </div>

    <!-- html in đơn hàng -->
    <template id="js-list-order_table">
        <div class="title text-center" style="font-size: 15px;">
          <b>THÔNG TIN ĐƠN HÀNG</b>
        </div>

        <div class="mb-2">
          <b>Thông tin người nhận</b>
        </div>

        <table class="table_scroll customer_table">
          <tr>
            <td width="100">Họ và tên</td>
            <td>_Name_</td>
          </tr>
          <tr>
            <td width="100">Số điện thoại</td>
            <td>_Phone_</td>
          </tr>
          <tr>
            <td width="100">Email</td>
            <td>_Email_</td>
          </tr>
          <tr>
            <td width="100">Địa chỉ</td>
            <td>_Address_</td>
          </tr>
          <tr>
            <td width="100">Ghi chú</td>
            <td>_Note_</td>
          </tr>
        </table>
        <div class="title-table">
          <b>Chi tiết đơn hàng</b>
        </div>
        <table class="table_scroll order_table">
          <thead>
            <tr>
              <td><b>STT</b></td>
              <td><b>Sản phẩm</b></td>
              <td><b>Giá</b></td>
              <td><b>Số lượng</b></td>
              <td><b>Tổng</b></td>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
    </template>

    <!-- Temp btn order -->
    <template id="js-btn-order">
      <div class="btn-order-customer">
          <button class="btn-schema btn_save_order" title="Tạo đơn">
            {!!$svg_save!!}
          </button>
          <button class="btn-schema btn_print_order" title="In đơn">
            {!!$svg_print!!}
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
        </div>
    </template>

    <!-- Danh sách nhóm mẫu tin nhắn -->
    <template id="js-greeting">
        <textarea class="form-control" id="content_greeting" name="content_greeting" rows="3">{!!$content_greeting!!}</textarea>
        <script>
            CKEDITOR.replace('content_greeting', options);
        </script>
    </template>

    <!-- Template thêm/sữa NHÓM mẫu tin nhắn -->
    <template id="add-groupSample">
        <select class="form-control quyen">
            <option value="Chung">Chung</option>
            <option value="Cá nhân">Cá nhân</option>
        </select>

        <div class="content">
            <input class="title form-control" placeholder="Tiêu đề nhóm tin mẫu">
        </div>
    </template>

    <!-- Danh sách mẫu tin nhắn -->
    <template id="js-list-tinmau">
        <table class="table_scroll list_sample_table">
           <thead>
              <tr>
                 <th class="list_template_table__name">Tin nhắn mẫu</th>
                 <th class="list_template_table__name">Nội dung</th>
                 <th class="list_template_table__name">Nhóm</th>
                 <th class="list_template_table__scope">Quyền sử dụng</th>
                 <th class="list_template_table__action"></th>
              </tr>
           </thead>
           <tbody>
           </tbody>
        </table>
    </template>

    <!-- Template thêm/sữa Mẫu tin nhắn -->
    <template id="add-tinmau">
        @if(!empty($groupSample))
            <select class="form-control group">
                @foreach($groupSample as $key => $item)
                    <option value="{{$item->id}}">{{$item->title}}</option>
                @endforeach
            </select>
        @endif

        <select class="form-control quyen">
            <option value="Chung">Chung</option>
            <option value="Cá nhân">Cá nhân</option>
        </select>

        <div class="content">
            <input class="title-message form-control" placeholder="Tiêu đề tin nhắn mẫu">
            <textarea class="content-message form-control" placeholder="Nội dung tin nhắn"></textarea>
        </div>
    </template>

    <!-- Div Hover btn ảnh, btn tệp, btn chọn tin mẫu-->
    <div class="tooltip" role="tooltip" id="tooltip_fi37nhlib1" aria-hidden="false" x-placement="top" style="">
        <div class="tooltip-arrow"></div>
        <div class="tooltip-inner"></div>
    </div>

    <!-- Template Hiển thị danh sách tin nhắn để chọn add gửi tin -->
    <template id="show-sample">
        
    </template>

    <!-- Template Chuyển tiếp hội thoại -->
    <template id="share-chat">
        <div class="select-permission-seen">
            <p><b>Người được chuyển tiếp có quyền: </b></p>
            <label class="cursor flex align-items-center">
                <input type="radio" name="permission_seen" class="permission-seen" value="1" checked="">Xem được tất cả hội thoại
            </label>
            <label class="cursor flex align-items-center">
                <input type="radio" name="permission_seen" class="permission-seen" value="2">Chỉ được xem hội thoại của khách
            </label>
        </div>

        <div class="users-list">
            @if(!empty($userAdmin))
                <p><b>Danh sách tài khoản quản trị: </b></p>
                @foreach($userAdmin as $key => $user)
                    <p class="row-user">
                        <label class="cursor flex align-items-center">
                            <input type="radio" name="user_share" class="user-share" value="{{$user->id}}">
                            {{$user->name}} | Email: {{$user->email ?? "Trống"}}
                            @if($user->department_name != '')
                            ({{$user->department_name}})
                            @endif
                        </label>
                    </p>
                @endforeach
            @endif
        </div>
    </template>

    @include('cms.components.modal')

@endif

@endsection
