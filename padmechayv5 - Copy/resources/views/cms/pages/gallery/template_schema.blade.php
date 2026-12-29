@push('myscript')
@endpush
@push('mystyle')
    <link href="{{asset('assets/cms/codemirror/codemirror.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{ asset('assets/cms/codemirror/codemirror.js') }}"></script>
    
    <style>
        .CodeMirror.cm-s-default {
            height: 700px;
        }
        .cm-s-default .cm-string {
            color: #a11;
        }
        
        #dayOfWeek {
            margin-right: 5px;
        }
        
        .item-open label {
            display: flex;
            align-items: center;
        }
    </style>
@endpush

@php
    
    $name = 'Name';
    $url = 'Url';
    $description = 'Description';
    
    $image_url = 'Image URL';
    $image_width = 'Image Width';
    $image_height = 'Image Height';
    
    $author = 'Author Type';
    $author_name = 'Author Name';
    $publisher = 'Publisher Name';
    $pushlish_logo_url = 'Publisher Logo URL';
    $pushlish_logo_width = 'Publisher Logo Width';
    $pushlish_logo_height = 'Publisher Logo Height';
    
    $date_pushlish = 'Date Published';
    
    //Video
    
    $video = 'Videos List';
    $thumbnail_video = 'Thumbnail Url';
    $minutes = 'Minutes';
    $second = 'Seconds';
    $content_url = 'Content URL';
    $embed_url = 'Embed URL';
        
    $val_ipname = null;
    $arr_thumbnail = '';
    $val_minutes = $val_second = $val_content_url = $val_embed_url = $val_description = null;
    $val_publisher_name = auth()->user()->name;
    $val_date_published = null;
    $val_publisher_logo_url = auth()->user()->avatar;
    $val_publisher_logo_width = $val_publisher_logo_height = null;
    
    $data_schema = $metadata = null;
    
@endphp

<!--Temp SCHEMA VIDEO-->

<template id="temp-schema-video">
    <div class="kt-portlet box-alia box-alia-_STT_" data-key="_STT_" data-ktportlet="true">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Tạo Schema Video #_STT_
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-group open">
                    <a href="javascript:void();" data-ktportlet-tool="toggle"
                       class="btn btn-sm btn-icon btn-clean btn-icon-md"
                       aria-describedby="tooltip_mfedwpahsw"><i class="la la-angle-down"></i></a>
                </div>
                <div class="close remove-box ml-3" data-id="" style="float: left; margin-right: 10px">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="kt-portlet__content">
                <div class="row box-schema" id="box_schema">
                        
                    <!--<div class="col-lg-12 box-alia box-alia-{{--$STT--}}" data-key="{{--$STT--}}">-->
                    <!--<div class="col-lg-12 box-alia box-alia-_STT_" data-key="_STT_">-->
                    <div class="col-lg-12">
                        <div class="row">
                            <input type="hidden" id="data" name="data" class="form-control" maxlength="255" placeholder="" value="">
                            <input type="hidden" id="metadata" name="metadata" class="form-control" maxlength="255" placeholder="" value="">
            
                            <div class="col-lg-12" style="display: none">
                                <h5>#_STT_</h5>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-group">
                                    <label for="category_title">{{$name}}</label>
                                    <input type="text" id="name" name="name" class="form-control" maxlength="255" placeholder="" value="{{$val_ipname}}">
                                </div>
                                <div class="form-group ">
                                    <label>{{$description}}</label>
                                    <div class="input-group">
                                        <input type="text" id="description" name="description" class="form-control" maxlength="255" placeholder="{{$description}}" value="{{$val_description}}">
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label>{{$date_pushlish}}</label>
                                    <div class="input-group">
                                        <input type="text" id="date_published" name="date_published" class="form-control datepicker" maxlength="255" placeholder="yyyy-mm-dd" value="{{$val_date_published}}">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>{{$minutes}}</label>
                                            <div class="form-group m-0 mt-2">
                                                <input class="form-control" type="text" name="minutes" id="minutes" class="" placeholder="" value="{{$val_minutes}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label>{{$second}}</label>
                                            <div class="form-group m-0 mt-2">
                                                <input class="form-control" type="text" name="second" id="second" class="" placeholder="" value="{{$val_second}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4>{{$thumbnail_video}}</h4>
                                        </div>
                                    </div>
                                    <div class="row box-add-thumbnail" style="">
                                        <div class="col-md-12">
                                            <input class="form-control" type="hidden" name="thumbnail" id="thumbnail" class="" placeholder="" value="">
                                            <div class="form-group">
                                                <div class="btn-schema mb-0 js-add-thumbnail" data-hintname="smg-copy">+ Add Thumbnail Url</div>
                                            </div>
                                        </div>
                                        @if(!empty($arr_thumbnail))
                                            @foreach($arr_thumbnail as $key => $item)
                                            <div class="col-md-12 js-root item-thumbnail mt-3">
                                                <div class="row">
                                                    <div class="col-md-11">
                                                        <div class="form-group m-0 mt-2">
                                                            <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="{{$item}}">
                                                        </div>
                                                    </div>
                                                    <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                                                        <i class="fas fa-times"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="form-group ">
                                    <hr/>
                                    <label>{{$content_url}}</label>
                                    <div class="input-group">
                                        <input type="text" id="content_url" name="content_url" class="form-control" maxlength="255" placeholder="" value="{{$val_content_url}}">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="category_title">{{$embed_url}}</label>
                                    <input type="text" id="embed_url" name="embed_url" class="form-control" maxlength="255" placeholder="" value="{{$val_embed_url}}">
                                </div>
                                <div class="form-group ">
                                    <label>{{$publisher}}</label>
                                    <div class="input-group">
                                        <input type="text" id="publisher_name" name="publisher_name" class="form-control" maxlength="255" placeholder="" value="{{$val_publisher_name}}">
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label>{{$pushlish_logo_url}}</label>
                                    <div class="input-group">
                                        <input type="text" id="publisher_logo_url" name="publisher_logo_url" class="form-control" maxlength="255" placeholder="{{$pushlish_logo_url}}" value="{{$val_publisher_logo_url}}">
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label>{{$pushlish_logo_width}}</label>
                                    <div class="input-group">
                                        <input type="text" id="publisher_logo_width" name="publisher_logo_width" class="form-control" maxlength="255" placeholder="<=600px" value="{{$val_publisher_logo_width}}">
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label>{{$pushlish_logo_height}}</label>
                                    <div class="input-group">
                                        <input type="text" id="publisher_logo_height" name="publisher_logo_height" class="form-control" maxlength="255" placeholder="<=60px" value="{{$val_publisher_logo_height}}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="row" style="display: none;">
                                    <div class="col-lg-12">
                                        <div class="copy_script btn-schema" data-hintname="smg-copy" >Copy</div>
                                    </div>
                                </div>
                                <textarea id="schema" class="schema" style="display: none;">{{$data_schema}}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="temp-add-thumbnail-js">
    <div class="col-md-12 js-root item-thumbnail mt-3">
        <div class="row">
            <div class="col-md-11">
                <div class="form-group m-0 mt-2">
                    <input class="form-control" type="text" name="url" id="url" class="" placeholder="" value="">
                </div>
            </div>
            <div class="close remove-item" data-id="" style="float: left; margin-right: 10px">
                <i class="fas fa-times"></i>
            </div>
        </div>
    </div>
</template>
