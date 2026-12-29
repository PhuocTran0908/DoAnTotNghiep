@extends('cms.pages.chats.layout')
@section('content');
@push('myscript')
        
@endpush
@push('mystyle')
    <script>
    const urlCreate = '{{route("post.chats.condition.create")}}';
    const urlList = '{{route("chats.condition")}}';
    </script>
@endpush

@php
    $title_page = 'Tạo mới điều kiện và mẫu câu';
    $class_btn = 'btn-condition-push';
    $url_list = route('chats.condition');
@endphp

@php
    
    $url_new = null;
    $desc_new = null;
    $name_group_new = null;
    $message_sample_new = null;
    $sample_new_json = null;
    
    $url_old = null;
    $desc_old = null;
    $name_group_old = null;
    $message_sample_old = null;
    $sample_old_json = null;
    
    $group_dif = false;
    
@endphp

@include('cms.pages.chats.temp_btn')

<!-- begin:: Content -->
<div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
    <div class="row">
        <div class="col-lg-12">
            <form class="kt-form" id="form-category">
                @csrf
                <input type="hidden" id="type" name="type" class="form-control" value="push">
            <!--begin::Portlet-->
            
            <div class="kt-portlet box-customer-new">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Khách mới
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first mb-0">
                        <div class="row">
                            <div class="col-md-12 url-input">
                                <div class="form-group">
                                    <label for="category_title">Từ khóa Url</label>
                                    <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="Nhập Từ khóa Url" value="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="category_title">Mẫu câu</label>
                                    <textarea type="text" id="desc" name="desc" class="form-control" maxlength="255" placeholder="Mẫu câu" value=""></textarea>
                                </div>
                            </div>
                            @if($group_dif == true)
                            <div class="col-md-9">
                                <div class="form-group mb-0">
                                    <label for="category_title">Tên nhóm</label>
                                    <input type="text" id="name_group" name="name_group" class="form-control" maxlength="255" placeholder="Tên nhóm" value="">
                                </div>
                            </div>
                            
                            <div class="col-lg-12 box-add-message_sample mt-3">
                                @if(!empty($message_sample_new))
                                    @foreach($message_sample_new as $keyT => $valueT)
                                    <div class="row p-3 js-root-item item-message_sample mt-3">
                                        <div class="col-md-2 mb-2">
                                            <h6 class="mb-0">Câu trả lời {{$keyT+1}}</h6>
                                        </div>
                                        <div class="col-lg-10 input">
                                            <div class="form-group mb-0">
                                                <textarea class="form-control text" placeholder="Nội dung">{{$valueT}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                <div class="row p-3 js-root-item item-message_sample mt-3">
                                    <div class="col-md-2 mb-2">
                                        <h6 class="mb-0">Câu trả lời 1</h6>
                                    </div>
                                    <div class="col-lg-10 input">
                                        <div class="form-group mb-0">
                                            <textarea class="form-control text" placeholder="Nội dung"></textarea>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                    
                            <div class="col-md-12 parent-box-btn" style="overflow: hidden;">
                                <input class="form-control" type="hidden" name="message_sample" id="message_sample" class="" placeholder="" value="">
                                <div class="form-group">
                                    <div class="btn-schema mb-0 js-add-message_sample" data-hintname="smg-copy">+ Thêm mẫu câu trả lời</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
            </div>
            
            <div class="kt-portlet box-customer-old">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Khách đã truy cập
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first mb-0">
                        <div class="row">
                            <div class="col-md-12 url-input">
                                <div class="form-group">
                                    <label for="category_title">Từ khóa Url</label>
                                    <input type="text" id="url" name="url" class="form-control" maxlength="255" placeholder="Nhập Từ khóa Url" value="{{$url_old}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="category_title">Mẫu câu</label>
                                    <textarea type="text" id="desc" name="desc" class="form-control" maxlength="255" placeholder="Mẫu câu" value="">{{$desc_old}}</textarea>
                                </div>
                            </div>
                            
                            @if($group_dif == true)
                            
                            <div class="col-md-9">
                                <div class="form-group mb-0">
                                    <label for="category_title">Tên nhóm</label>
                                    <input type="text" id="name_group" name="name_group" class="form-control" maxlength="255" placeholder="Tên nhóm" value="{{$name_group_old}}">
                                </div>
                            </div>
                            
                            <div class="col-lg-12 box-add-message_sample mt-3">
                                @if(!empty($message_sample_old))
                                    @foreach($message_sample_old as $keyT => $valueT)
                                    <div class="row p-3 js-root-item item-message_sample mt-3">
                                        <div class="col-md-2 mb-2">
                                            <h6 class="mb-0">Câu trả lời {{$keyT+1}}</h6>
                                        </div>
                                        <div class="col-lg-10 input">
                                            <div class="form-group mb-0">
                                                <textarea class="form-control text" placeholder="Nội dung">{{$valueT}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                <div class="row p-3 js-root-item item-message_sample mt-3">
                                    <div class="col-md-2 mb-2">
                                        <h6 class="mb-0">Câu trả lời 1</h6>
                                    </div>
                                    <div class="col-lg-10 input">
                                        <div class="form-group mb-0">
                                            <textarea class="form-control text" placeholder="Nội dung"></textarea>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                    
                            <div class="col-md-12 parent-box-btn" style="overflow: hidden;">
                                <input class="form-control" type="hidden" name="message_sample" id="message_sample" class="" placeholder="" value="{{$sample_old_json}}">
                                <div class="form-group">
                                    <div class="btn-schema mb-0 js-add-message_sample" data-hintname="smg-copy">+ Thêm mẫu câu trả lời</div>
                                </div>
                            </div>
                            
                            @endif
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
                </form>
            </div>
            
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title font-weight-bold">
                            Câu trả lời
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-section kt-section--first mb-0">
                        
                        <div class="form-group">
                            <label for="category_title">Tên nhóm</label>
                            <input type="text" id="name_group" name="name_group" class="form-control" maxlength="255" placeholder="Tên nhóm" value="{{$name_group_new}}">
                        </div>
                        
                        <div class="row box-customer-new">
                            
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="category_title"><strong>Câu trả lời dành cho khách mới</strong></label>
                                </div>
                            </div>
                            
                            <div class="col-lg-12 box-add-message_sample mt-3">
                                <div class="row p-3 js-root-item item-message_sample mt-3">
                                    <div class="col-md-2 mb-2">
                                        <h6 class="mb-0">Câu trả lời 1</h6>
                                    </div>
                                    <div class="col-lg-10 input">
                                        <div class="form-group mb-0">
                                            <textarea class="form-control text" placeholder="Nội dung"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-md-12 parent-box-btn" style="overflow: hidden;">
                                <input class="form-control" type="hidden" name="message_sample" id="message_sample" class="" placeholder="" value="{{$sample_new_json}}">
                                <div class="form-group">
                                    <div class="btn-schema mb-0 js-add-message_sample" data-hintname="smg-copy">+ Thêm mẫu câu trả lời</div>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row box-customer-old">
                            
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="category_title"><strong>Câu trả lời dành cho khách đã truy cập</strong></label>
                                </div>
                            </div>
                            
                            <div class="col-lg-12 box-add-message_sample mt-3">
                                <div class="row p-3 js-root-item item-message_sample mt-3">
                                    <div class="col-md-2 mb-2">
                                        <h6 class="mb-0">Câu trả lời 1</h6>
                                    </div>
                                    <div class="col-lg-10 input">
                                        <div class="form-group mb-0">
                                            <textarea class="form-control text" placeholder="Nội dung"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-md-12 parent-box-btn" style="overflow: hidden;">
                                <div class="form-group">
                                    <div class="btn-schema mb-0 js-add-message_sample" data-hintname="smg-copy">+ Thêm mẫu câu trả lời</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
                </form>
            </div>
        </div>
    </div>
</div>
<!-- end:: Content -->


<!-- Template thêm/sữa Mẫu tin nhắn -->

<template id="temp-add-message_sample-js">
    <div class="row p-3 js-root-item item-message_sample mt-3">
        <div class="col-md-2 mb-2">
            <h6 class="mb-0">Câu trả lời _KEY_</h6>
        </div>
        <div class="col-lg-9 input">
            <div class="form-group mb-0">
                <textarea class="form-control text" placeholder="Nội dung"></textarea>
            </div>
        </div>
        <div class="close remove-item cursorPointer" data-id="" style="float: right; margin-right: 10px">
            <i class="fas fa-times"></i>
        </div>
    </div>
</template>
@endsection
