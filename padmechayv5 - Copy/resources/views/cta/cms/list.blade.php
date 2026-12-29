@extends('cms.layout')

@section('content')

@push('mystyle')
<link href="{{asset('assets/cta/style.css')}}" rel="stylesheet" type="text/css"/>
@endpush

@push('myscript')
<script src="{{asset('assets/cta/style.js')}}" type="text/javascript"></script>
<script type="text/javascript">
    const urlSort = '{{route("post.cta.sort")}}';
    const statusCtaSocialLap = '{{route("post.cta.showLap")}}';
    const statusCtaSocialMb = '{{route("post.cta.showMb")}}';
    const urlUpdateLang = "{{route('post.cta.updateLang')}}";
</script>
@endpush

@php

    $svg_pencil = '<svg xmlns="http://www.w3.org/2000/svg" height="15" viewBox="0 0 492.49284 492" width="15" color="#fff" fill="currentcolor"><path d="m304.140625 82.472656-270.976563 270.996094c-1.363281 1.367188-2.347656 3.09375-2.816406 4.949219l-30.035156 120.554687c-.898438 3.628906.167969 7.488282 2.816406 10.136719 2.003906 2.003906 4.734375 3.113281 7.527344 3.113281.855469 0 1.730469-.105468 2.582031-.320312l120.554688-30.039063c1.878906-.46875 3.585937-1.449219 4.949219-2.8125l271-270.976562zm0 0"/><path d="m476.875 45.523438-30.164062-30.164063c-20.160157-20.160156-55.296876-20.140625-75.433594 0l-36.949219 36.949219 105.597656 105.597656 36.949219-36.949219c10.070312-10.066406 15.617188-23.464843 15.617188-37.714843s-5.546876-27.648438-15.617188-37.71875zm0 0"/></svg>';
    $svg_delete = '<svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 510 510" height="15" viewBox="0 0 510 510" width="15" fill="currentColor" color="#fff"><g id="XMLID_1473_"><path id="XMLID_1476_" d="m118.832 467.243c1.193 24.006 20.863 42.757 44.944 42.757h182.447c24.081 0 43.753-18.75 44.944-42.757l26.28-302.243h-324.895zm181.168-227.243h30v165h-30zm-60 0h30v165h-30zm-60 0h30v165h-30z"/><path id="XMLID_1481_" d="m330 75v-30c0-24.812-20.186-45-45-45h-60c-24.812 0-45 20.188-45 45v30h-120v60h390v-60zm-120 0v-30c0-8.271 6.73-15 15-15h60c8.272 0 15 6.729 15 15v30z"/></g></svg>';
    $svg_eye = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" viewBox="0 0 461.312 461.312" style="enable-background:new 0 0 461.312 461.312;" xml:space="preserve" fill="currentcolor" color="#fff" height="15" width="15"> <g> <g> <path d="M230.656,156.416c-40.96,0-74.24,33.28-74.24,74.24s33.28,74.24,74.24,74.24s74.24-33.28,74.24-74.24 S271.616,156.416,230.656,156.416z M225.024,208.64c-9.216,0-16.896,7.68-16.896,16.896h-24.576 c0.512-23.04,18.944-41.472,41.472-41.472V208.64z"/> </g> </g> <g> <g> <path d="M455.936,215.296c-25.088-31.232-114.688-133.12-225.28-133.12S30.464,184.064,5.376,215.296 c-7.168,8.704-7.168,21.504,0,30.72c25.088,31.232,114.688,133.12,225.28,133.12s200.192-101.888,225.28-133.12 C463.104,237.312,463.104,224.512,455.936,215.296z M230.656,338.176c-59.392,0-107.52-48.128-107.52-107.52 s48.128-107.52,107.52-107.52s107.52,48.128,107.52,107.52S290.048,338.176,230.656,338.176z"/> </g> </g> </svg>';

    $show_tempbtn = true;
    $show_language = false;

@endphp

    @if($show_tempbtn == true)
    <div class="web-use-cta"></div>
    @endif

    <div class="box-socials-cl page-list">
        <div class="title-page">
            <h2>Danh sách</h2>
            <a href="{{route('cta.add')}}" class="btn">Thêm mới</a>
        </div>

        <div class="content-page">
            <table>
                <thead>
                    <tr>
                        <th class="active">Title (Laptop)</th>
                        <th class="active">Title (Mobile)</th>
                        <th class="active" style="width:60px">Hình</th>
                        <th class="active" width="200">Đường dẫn trỏ đến</th>
                        <th class="active">Ẩn/Hiện Laptop</th>
                        <th class="active">Ẩn/Hiện Mobile</th>
                        <th class="active">Số lần click</th>
                        <th class="active">Lịch sử click</th>
                        <th class="active">Thứ tự</th>
                        @if(!empty($show_language))
                            <th>Ngôn ngữ</th>
                        @endif
                        <th class="active text-center" style="width:50px">Sửa</th>
                        <th class="active text-center" style="width:50px">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                   @if(!empty($cta_list))
                    <?php
                    foreach ($cta_list as $key => $value) {

                        $id = $value->id;
        
                        $check_http = explode('https://', $value->image);
                        
                        if(count($check_http) > 1)
                        {
                            $image = $value->image;
                        }else{
                            $image = url('/') . $value->image;
                        }
                    ?>
                        <tr class="tr-item tr-{{$id}} js-parent" data-id="{{$id}}">
                            <td class="text-center">
                                <?php
                                if(!empty($value->title_lap)){
                                    echo $value->title_lap;
                                }else{
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <?php
                                if(!empty($value->title_mb)){
                                    echo $value->title_mb;
                                }else{
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <?php
                                if($value->type_icon == 'image')
                                {
                                ?>
                                    <img src="<?php echo $image ?>" alt="<?php echo $value->image_alt ?>" title="<?php echo $value->image_title ?>" width="30">
                                <?php
                                }
                                else{
                                    $meta = $value->metadata;
                                    //dd($meta);

                                    $metadata = $type_icon_laptop = $icon_chat_laptop = $svg_color_laptop = $svg_height_laptop = $svg_width_laptop = $background_svg = '';

                                    if(!empty($meta))
                                    {
                                        $metadata = json_decode($meta, true);
                                        $icon_chat_laptop = $metadata['svg'];
                                        $svg_color_laptop = 'color: ' . $metadata['svg_color'] . ';';
                                        $svg_height_laptop = 'height: ' . $metadata['svg_height'] . 'px;';
                                        $svg_width_laptop = 'width: ' . $metadata['svg_width'] . 'px;';
                                        $background_svg = $metadata['svg_background'];
                                    }

                                    $style = $svg_color_laptop . $svg_height_laptop . $svg_width_laptop;
                                ?>
                                    <label class="load-svg" style="<?php echo $background_svg; ?>">
                                        <?php echo $icon_chat_laptop;?>
                                    </label>
                                <?php
                                }
                                ?>
                            </td>
                            <td>
                                <p class="two-text-line mb-0"><?php echo $value->url ?></p>
                            </td>
                            <td class="text-center" style="cursor: pointer">
                                <label class="switch js-show_lap text-success" data-url="<?php ?>" data-key="<?php echo $value->show_lap ?>" data-id="<?php echo $value->id ?>">
                                      <input type="checkbox" <?php if($value->show_lap == 1) echo 'checked' ?> id="switch_hide_social-8" name="switch_hide_social">
                                      <span class="slider round"></span>
                                </label>
                            </td>
                            <td class="text-center" style="cursor: pointer">
                                <label class="switch js-show_mb text-success" data-url="<?php ?>" data-key="<?php echo $value->show_mb ?>" data-id="<?php echo $value->id ?>">
                                      <input type="checkbox" <?php if($value->show_mb == 1) echo 'checked' ?> id="switch_hide_social-8" name="switch_hide_social">
                                      <span class="slider round"></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <?php echo $value->number_click; ?>
                            </td>
                            <td class="text-center">
                                <a class="seen-click" title="Sửa mục" href="{{route('cta.clickSocial') . '?type=' . $value->url_type}}" style="color: #000;">
                                    {!!$svg_eye!!}
                                </a>
                            </td>
                            <td class="kt-font-sm" data-id="<?php echo $value->id ?>">
                                <input type="number" class="form-control num-sort" data-href="" style="width: 50px" value="<?php echo $value->sort ?>" placeholder="Stt" id="sort-<?php echo $value->id ?>">
                            </td>

                            @if(!empty($show_language))
                            <td class="">
                                <div class="flex-lang td-language">
                                    @if(!empty($value->language))
                                    @php
                                        $language_primary = $value->language;
                                    @endphp
                                    <img src="{{$language_primary->image}}" height="30" width="30" alt="{{$language_primary->name}}" title="{{$language_primary->name}}">
                                    <select name="language" class="language form-control" style="width:15px;height: 15px;padding-left: 5px;float: left;margin-left: 5px;">
                                        <option value="">Cài đặt ngôn ngữ hiện tại</option>
                                        @foreach($languages as $keylang => $itemlang)
                                        <option value="{{$itemlang->id}}" data-img="{{$itemlang->image}}">{{$itemlang->name}}</option>
                                        @endforeach
                                    </select>
                                    @endif
                                </div>
                            </td>
                            @endif

                            <td class="text-center">
                                <a class="btn-active btn-schema" title="Sửa mục" href="{{route('cta.detail', $value->id)}}" role="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="Sửa">
                                    {!!$svg_pencil!!}
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="btn-active btn-schema color-red" title="Xóa mục" data-href="<?php ?>" data-id="<?php echo $value->id ?>" role="button" data-toggle="tooltip" data-placement="top" title="Xóa" onclick="deletechecked(jQuery(this));">
                                    {!!$svg_delete!!}
                                </span>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                    @else
                      <td colspan="4">Chưa có dữ liệu</td>
                    @endif
                    
                </tbody>
            </table>
        </div>
    </div>
@endsection
