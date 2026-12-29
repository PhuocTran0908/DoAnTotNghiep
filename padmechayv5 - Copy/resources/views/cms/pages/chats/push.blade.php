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

    $arrDayWeek = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    
    $check_type = null;
    $timeworks = null;
    $dayweeks_timework = null;
    
    $text = '';
    $name = 'Họ và tên';
    $email = 'Email';
    $phone = 'Điện thoại';
    
    $require_name = $require_email = $require_phone = true;
    $type_box_chat = 2;
    
    if(!empty($form_chat))
    {
        if($form_chat->status == 1)
        {
            $type_box_chat = 2;
        }
    }
    
    if(isset($_GET['db_formchat']))
    {
        //dd($data_form);
    }
@endphp

    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Cài đặt push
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
        <form id="form_chat">
            
            @csrf
            
            <div class="row select-type-boxchat">
                <div class="col-lg-6 input">
                    <label class="cursorPointer"><input type="radio" name="type_box_chat" id="type_box_chat" value="1" @if($type_box_chat == 1) checked @endif>Tất cả Url</label>
                </div>
                <div class="col-lg-6 input">
                    <label class="cursorPointer"><input type="radio" name="type_box_chat" id="type_box_chat" value="2" @if($type_box_chat == 2) checked @endif>Từ khóa</label>
                </div>
            </div>
            
            <div class="row box-infor-chat" style="border: none; padding: 0; @if($type_box_chat == 1) display: none @endif">
            
                <div class="col-lg-12 input mt-3 mb-3">
                    <h4 class="mb-0">Cài đặt Push</h4>
                </div>
                
                <div class="col-lg-12">
                    <input class="form-control" type="hidden" name="reviews" id="reviews" class="" placeholder="" value="">
                    <div class="form-group">
                        <div class="btn-schema mb-0 js-add-keyword" data-hintname="smg-copy">+ Thêm từ khóa</div>
                    </div>
                </div>
                
                <div class="col-lg-12 box-add-keyword mt-3">
                    @if(!empty($timeworks))
                    <div class="row js-root-item item-keyword mt-3">
                        <div class="col-lg-12 input">
                            <span>Từ khóa <span class="text-danger">(*)</span></span>
                            @foreach($timeworks as $keyT => $valueT)
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" value="{{$name}}">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="row border p-3 js-root-item item-keyword mt-3">
                        <div class="col-md-11 mb-2">
                            <h4 class="mb-0">#1</h4>
                        </div>
                        <div class="col-md-1 mb-2">
                            <div class="close remove-item cursorPointer" data-id="" style="float: right; margin-right: 10px">
                                <i class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group m-0">
                                <input class="form-control" type="text" name="url" id="url" class="" placeholder="Url" value="">
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group m-0">
                                <input class="form-control" type="text" name="keyword" id="keyword" class="" placeholder="Từ khóa" value="">
                            </div>
                        </div>
                        <div class="col-lg-12 input">
                            <div class="form-group mb-0">
                                <textarea class="form-control text" placeholder="Nội dung">{{$text}}</textarea>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <template id="temp-add-keyword-js">
        <div class="row border p-3 js-root-item item-keyword item-_KEY_ mt-3" data-key="_KEY_">
            <div class="col-md-11 mb-2">
                <h4 class="mb-0">#_KEY_</h4>
            </div>
            <div class="col-md-1 mb-2">
                <div class="close remove-item cursorPointer" data-id="" style="float: right; margin-right: 10px">
                    <i class="fas fa-times"></i>
                </div>
            </div>
            <div class="col-md-12 mb-2">
                <div class="form-group m-0">
                    <input class="form-control" type="text" name="url" id="url" class="" placeholder="Url" value="">
                </div>
            </div>
            <div class="col-md-12 mb-2">
                <div class="form-group m-0">
                    <input class="form-control" type="text" name="keyword" id="keyword" class="" placeholder="Từ khóa" value="">
                </div>
            </div>
            <div class="col-lg-12 input">
                <div class="form-group mb-0">
                    <textarea class="form-control text" placeholder="Nội dung"></textarea>
                </div>
            </div>
        </div>
    </template>

@endsection