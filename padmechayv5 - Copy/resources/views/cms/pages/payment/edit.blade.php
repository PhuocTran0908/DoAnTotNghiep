@extends('cms.layout')
@section('content');

@push('myscript')
    <script src="{{ asset('assets/cms/js/one.js') }}"></script>
@endpush
@push('mystyle')
    <style>
        .remove-item-slide{
            position: absolute;
            right: 40px;
        }
    </style>
@endpush

@php
    $media_data = json_decode($payment[0]->metadata,false);
    //dd($media_data);
@endphp

@push('mystyle')
    <script>
        var urlEdit = "{{route('post.payment.edit', $payment[0]->id)}}";
        // var startItem = {{(!empty($media_data)) ? count($media_data) : 0}};
    </script>
@endpush
<div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
    <form class="kt-form" id="form" method="POST" action="{{route('post.payment.edit', $payment[0]->id)}}">
        @csrf
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Thanh toán
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <!--<a href="{{--route('module.list').$uri--}}" class="btn btn-clean kt-margin-r-10">-->
                <!--    <i class="la la-arrow-left"></i>-->
                <!--    <span class="kt-hidden-mobile">Quay lại</span>-->
                <!--</a>-->
                <div class="btn-group">
                    <button type="submit"
                            class="btn btn-test btn-primary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                            data-status="published">
                        <i class="la la-check"></i>Lưu
                    </button>
                    <!--<button type="submit"-->
                    <!--        class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand"-->
                    <!--        data-status="published" data-event="save-out">-->
                    <!--    <i class="la la-check"></i>Lưu & thoát-->
                    <!--</button>-->
                </div>
            </div>
        </div>
        <div class="kt-portlet">
  <div class="kt-portlet__head">
      <div class="kt-portlet__head-label">
          <h3 class="kt-portlet__head-title">
              Ảnh
          </h3>
      </div>
  </div>
  <div class="kt-portlet__body">
    <div class="row">
        <div class="col-lg-10 form-group">
           <div class="input-group">
              <span class="input-group-btn">
              <a data-input="gallery_content"
                 class="btn lfm-upload-image btn-primary">
              <i class="flaticon-upload"></i>
              </a>
              </span>
              <input id="gallery_content" class="form-control" type="text"
                 name="gallery_content"
                 placeholder="Chọn 1 hoặc nhiều ảnh" disabled value="">
           </div>
        </div>
        <div class="col-lg-2">
           <div class="lfm-upload-image text-right" data-input="gallery_content">
              <button class="btn btn-primary">Thêm ảnh</button>
           </div>
        </div>
    </div>
    @if(is_array($media_data))
        <div class="row list-image">
            @foreach($media_data as $key => $item)
                @php
                    if (!isset($item->image) && empty($item->image)) continue;
                    $image = (!empty($item->image)) ? $item->image : '';
                    $alt = (!empty($item->alt)) ? $item->alt : '';
                    $title = (!empty($item->title)) ? $item->title : '';
                @endphp
                <div class="col-md-3 mt-1 item-image-block" datd-id="{{$key+1}}">
                    <div class="border p-2">
                        <div class="close remove-item-list-image" data-id="{{$key+1}}">
                            <i class="fas fa-times"></i>
                        </div>
                        <div class="form-group">
                            <div id="image-{{$key+1}}-preview"
                                 class="text-center preview-image">
                                @if(!empty($image))
                                    <img src="{{$image}}" alt="{{$alt}}">
                                @endif
                            </div>
                            <div class="input-group">
                   <span class="input-group-btn">
                      <a data-input="image-{{$key+1}}"
                         data-preview="image-{{$key+1}}-preview"
                         class="btn lfm-upload-image btn-primary">
                            <i class="flaticon-upload"></i>
                      </a>
                   </span>
                                <input id="image-{{$key+1}}" class="form-control"
                                       type="text"
                                       name="image"
                                       placeholder="Ảnh sản phẩm" value="{{$image}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" id="image-alt-{{$key+1}}"
                                   name="image_alt"
                                   class="form-control"
                                   placeholder="Alt ảnh" value="{{$alt}}">
                        </div>
                        <div class="form-group">
                            <input type="text" id="image-title-{{$key+1}}"
                                   name="image_title" class="form-control"
                                   placeholder="Title ảnh" value="{{$title}}">
                        </div>
                    </div>
                </div>
            @endforeach
        <input type="hidden" id="dataRaw" value="{{$payment[0]->metadata}}" name="dataRaw">
        </div>
    @else
        <div class="row list-image d-none">
        </div>
        <input type="hidden" id="dataRaw" value="" name="dataRaw">
    @endif
    </div>
  </div>
    </form>
</div>

<template id="temp-image-js">
   <div class="col-md-3 mt-1 item-image-block" datd-id="_KEY_">
      <div class="border p-2">
         <div class="close remove-item-list-image" data-id="_KEY_">
            <i class="fas fa-times"></i>
         </div>
         <div class="form-group">
            <div id="image-_KEY_-preview" class="text-center preview-image">
                <img src="_IMG_" alt="">
            </div>
            <div class="input-group">
               <!--<span class="input-group-btn">-->
               <!--<a data-input="image-_KEY_"-->
               <!--   data-preview="image-_KEY_-preview"-->
               <!--   class="btn lfm-upload-image btn-primary">-->
               <!--<i class="flaticon-upload"></i>-->
               <!--</a>-->
               <!--</span>-->
               <input id="image-_KEY_" class="form-control" type="hidden" name="image" placeholder="Ảnh sản phẩm" value="_IMG_">
            </div>
         </div>
         <div class="form-group">
            <input type="text" id="image-alt-_KEY_"
               name="image_alt"
               class="form-control"
               placeholder="Alt ảnh" value="">
         </div>
         <div class="form-group">
            <input type="text" id="image-title-_KEY_"
               name="image_title" class="form-control"
               placeholder="Title ảnh" value="">
         </div>
      </div>
   </div>
</template>
@endsection