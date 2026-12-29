@php

$show_media = false;

@endphp
<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <span class="kt-portlet__head-icon kt-hide">
                <i class="la la-gear"></i>
            </span>
            <h3 class="kt-portlet__head-title font-weight-bold">
                Layout 2 cột Media & Nội dung
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if(isset($metadata) && !empty($metadata))
            @php
                
                $position = $metadata->content_position;
                $content_type = $metadata->content_type;
                $content_data = $media_data = null;

                $data_percent = $data_text = null;

                $content_data = $metadata->content_data;

                if(!empty($content_data))
                {
                    $data_percent = $content_data->data_percent;
                    $data_text = $content_data->data_text;
                }

                $media_type = $metadata->media_type ?? '';
                if ($media_type == 'image'){
                    $media_data = json_decode($metadata->media_data->image,false);
                }elseif($media_type == 'video'){
                    $media_data = $metadata->media_data;
                }
            @endphp
            <form id="form-intro">
                <div class="form-group" style="display: none">
                    <label for="content_position">Vị trí cột nội dung</label>
                    <select class="form-control" name="content_position" id="content_position">
                        <option value="1" @if($position == 1) selected @endif>Bên trái</option>
                        <option value="2" @if($position == 2) selected @endif>Bên phải</option>
                        <option value="3" @if($position == 3) selected @endif>Bên trên</option>
                        <option value="4" @if($position == 4) selected @endif>Bên dưới</option>
                    </select>
                </div>
                <div class="row mb-5">
                    <div class="col-md-12 @if($content_type == 'editor') d-none @endif">
                        <div id="list-template">
                            @if($content_type == 'template' && !empty($content_data))

                                <div class="js-parents box-percent border p-4">
                                    <label>Dữ liệu phần trăm</label>
                                    @if(!empty($data_percent))
                                        @foreach($data_percent as $key => $item)

                                        @php
                                        $percent = $item->percent;
                                        $text = $item->text;
                                        @endphp

                                        <div class="js-root-item item item-content-template" id="item-{{$key+1}}">
                                            <div class="close remove-item cursorPointer">
                                                <i class="fas fa-times"></i>
                                            </div>
                                            <div class="form-group mb-1">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" name="percent" class="form-control form-control-sm" id="item-template-title-{{$key+1}}" placeholder="phần trăm" value="{{$percent}}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" name="text" class="form-control form-control-sm" id="item-template-title-{{$key+1}}" placeholder="text" value="{{$text}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                    <button type="button"
                                            class="btn btn-secondary add-template-percent btn-square btn-font-sm w-100 d-block mt-3" data-type="percent">
                                        Thêm
                                    </button>
                                </div>

                                <div class="js-parents box-text border p-4 mt-3">
                                    <label>Dữ liệu nội dung</label>
                                    @if(!empty($data_text))
                                        @foreach($data_text as $key => $item)
                                        <div class="js-root-item item item-content-template" id="item-{{$key+1}}">
                                            <div class="close remove-item cursorPointer">
                                                <i class="fas fa-times"></i>
                                            </div>
                                            <div class="form-group mb-1">
                                                <input type="text" class="form-control form-control-sm" id="item-template-title-{{$key+1}}" placeholder="" value="{{$item}}">
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                    <button type="button"
                                            class="btn btn-secondary add-template-text btn-square btn-font-sm w-100 d-block mt-3" data-type="text">
                                        Thêm
                                    </button>
                                </div>
                            @else
                                <div class="js-parents box-percent border p-4">
                                    <button type="button"
                                            class="btn btn-secondary add-template-percent btn-square btn-font-sm w-100 d-block mt-3" data-type="percent">
                                        Thêm
                                    </button>
                                </div>

                                <div class="js-parents box-text border p-4 mt-3">
                                    <button type="button"
                                            class="btn btn-secondary add-template-text btn-square btn-font-sm w-100 d-block mt-3" data-type="text">
                                        Thêm
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if($show_media == true)

                <h3>Media</h3>
                <div class="row">
                    <div class="col-md-12">
                        <label class="kt-option">
                            <span class="kt-option__control">
                                <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                    <input type="radio" name="media_type" @if($media_type == 'image') checked
                                           @endif value="image">
                                    <span></span>
                                </span>
                            </span>
                            <div class="kt-option__label">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gallery_content">Ảnh</label>
                                            <div class="input-group mt-3">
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
                                        <div class="lfm-upload-image text-right mb-3" data-input="gallery_content"><button class="btn btn-primary">Thêm ảnh</button></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gallery_content">Thêm link nhúng Video</label>
                                            <div class="input-group mt-3">
                                                <input id="video_img" class="form-control" type="text" name="video_img" placeholder="Link nhúng video" value="{{ $video_url ?? ''}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="lfm-upload-image text-right mb-3" data-input="gallery_content"><button class="btn btn-primary">Thêm ảnh</button></div>
                                @if(is_array($media_data) && count($media_data) > 0)
                                    @push('mystyle')
                                        <script>
                                            var startImage = {{count($media_data)}};
                                        </script>
                                    @endpush
                                    <div class="row list-image">
                                        @foreach($media_data as $key => $item)
                                            @php
                                                if (!isset($item->image) && empty($item->image)) continue;
                                                $image = (!empty($item->image)) ? $item->image : '';
                                                $alt = (!empty($item->alt)) ? $item->alt : '';
                                                $title = (!empty($item->title)) ? $item->title : '';
                                                $url = (!empty($item->url)) ? $item->url : '';
                                            @endphp
                                            <div class="col-md-4 mt-1 item-image-block" datd-id="{{$key+1}}">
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
                                                        <label>Alt</label>
                                                        <input type="text" id="image-alt-{{$key+1}}"
                                                               name="image_alt"
                                                               class="form-control"
                                                               placeholder="Alt ảnh" value="{{$alt}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Title</label>
                                                        <input type="text" id="image-title-{{$key+1}}"
                                                               name="image_title" class="form-control"
                                                               placeholder="Title ảnh" value="{{$title}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Url</label>
                                                        <input type="text" id="image-url-{{$key+1}}"
                                                               name="image_url" class="form-control"
                                                               placeholder="Đường dẫn" value="{{$url}}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="row list-image d-none">
                                    </div>
                                @endif
                            </div>
                        </label>
                    </div>
                    <div class="col-md-12">
                        <label class="kt-option">
                            <span class="kt-option__control">
                                <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                    <input type="radio" name="media_type" @if($media_type == 'video') checked
                                           @endif value="video">
                                    <span></span>
                                </span>
                            </span>
                            <div class="kt-option__label">
                                <div class="form-group">
                                    <label for="video_embeded">Mã nhúng Youtube</label>
                                    <div class="form-group">
                                        <div id="video_avatar-preview" class="text-center preview-image">
                                            @if(!empty($media_data->video_avatar))
                                                <img src="{{$media_data->video_avatar}}" alt="">
                                            @endif
                                        </div>
                                        <div class="input-group">
                                           <span class="input-group-btn">
                                              <a data-input="video_avatar"
                                                 data-preview="video_avatar-preview"
                                                 class="btn lfm-upload-image btn-primary">
                                                    <i class="flaticon-upload"></i>
                                              </a>
                                           </span>
                                            <input id="video_avatar" class="form-control" type="text" name="video_avatar" placeholder="Ảnh đại diện" value="{{(!empty($media_data->video_avatar)) ? $media_data->video_avatar : ''}}">
                                        </div>
                                    </div>
                                    @if($media_type == 'video')
                                        <textarea class="form-control" name="video_embeded" id="video_embeded" rows="5"
                                                  placeholder="Chèn mã nhúng video">{{$media_data->video}}</textarea>
                                    @else
                                        <textarea class="form-control" name="video_embeded" id="video_embeded" rows="5"
                                                  placeholder="Chèn mã nhúng video"></textarea>
                                    @endif

                                </div>
                            </div>
                        </label>

                    </div>
                </div>
                @endif
            </form>
        @else
            @php
                $method = Request::get('method');
            @endphp
            <form id="form-intro">
                <div class="form-group" style="display: none">
                    <label for="content_position">Vị trí cột nội dung</label>
                    <select class="form-control" name="content_position" id="content_position">
                        <option value="1" selected>Bên trái</option>
                        <option value="2">Bên phải</option>
                        <option value="3">Bên trên</option>
                        <option value="4">Bên dưới</option>
                    </select>
                </div>
                <div class="row mb-5">
                    <div class="col-md-12">
                        <div id="list-template">
                            <div class="js-parents box-percent border p-4">
                                <label>Dữ liệu phần trăm</label>
                                <button type="button"
                                        class="btn btn-secondary add-template-percent btn-square btn-font-sm w-100 d-block mt-3" data-type="percent">
                                    Thêm
                                </button>
                            </div>

                            <div class="js-parents box-text border p-4 mt-3">
                                <label>Dữ liệu nội dung</label>
                                <button type="button"
                                        class="btn btn-secondary add-template-text btn-square btn-font-sm w-100 d-block mt-3" data-type="text">
                                    Thêm
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($show_media == true)
                <h3>Media</h3>
                <div class="row">
                    <div class="col-md-12">
                        <label class="kt-option">
                            <span class="kt-option__control">
                                <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                    <input type="radio" name="media_type" checked value="image">
                                    <span></span>
                                </span>
                            </span>
                            <div class="kt-option__label">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gallery_content">Ảnh</label>
                                            <div class="input-group mt-3">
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
                                        <div class="lfm-upload-image text-right mb-3" data-input="gallery_content"><button class="btn btn-primary">Thêm ảnh</button></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gallery_content">Thêm link nhúng Video</label>
                                            <div class="input-group mt-3">
                                                <input id="video_img" class="form-control" type="text" name="video_img" placeholder="Link nhúng video" value="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row list-image d-none">
                                </div>
                            </div>
                        </label>
                    </div>
                    <div class="col-md-12">
                        <label class="kt-option">
                            <span class="kt-option__control">
                                <span class="kt-radio kt-radio--bold kt-radio--brand kt-radio--check-bold">
                                    <input type="radio" name="media_type" value="video">
                                    <span></span>
                                </span>
                            </span>
                            <div class="kt-option__label">
                                <div class="form-group">
                                    <label for="video_embeded">Mã nhúng Youtube</label>
                                    <textarea class="form-control" name="video_embeded" id="video_embeded" rows="5"
                                              placeholder="Chèn mã nhúng video"></textarea>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                @endif
            </form>
        @endif
    </div>
</div>

<template id="temp_percent">
    <div class="js-root-item item item-content-template">
        <div class="close remove-item cursorPointer">
            <i class="fas fa-times"></i>
        </div>
        <div class="form-group mb-1">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="percent" class="form-control form-control-sm" placeholder="phần trăm" value="">
                </div>
                <div class="col-md-6">
                    <input type="text" name="text" class="form-control form-control-sm" placeholder="text" value="">
                </div>
            </div>
        </div>
    </div>
</template>

<template id="temp_text">
    <div class="js-root-item item item-content-template">
        <div class="close remove-item cursorPointer">
            <i class="fas fa-times"></i>
        </div>
        <div class="form-group mb-1">
            <label class="">#_KEY_</label>
            <input type="text" class="form-control form-control-sm"
                   id="item-template-title-_KEY_" placeholder="">
        </div>
    </div>
</template>