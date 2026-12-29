<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <span class="kt-portlet__head-icon kt-hide">
                <i class="la la-gear"></i>
            </span>
            <h3 class="kt-portlet__head-title font-weight-bold">
                Module Cam kết
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if(isset($metadata) && !empty($metadata))
            @php
                $date = (!empty($metadata->date)) ? $metadata->date : '';
                $content = (!empty($metadata->content)) ? $metadata->content : '';
                $name = (!empty($metadata->name)) ? $metadata->name : '';
                $image = (!empty($metadata->image)) ? $metadata->image : asset('assets/cms/media/no-image.png');
                $image_alt = (!empty($metadata->image_alt)) ? $metadata->image_alt : '';
                $image_title = (!empty($metadata->image_title)) ? $metadata->image_title : '';
            @endphp
        @else
            @php
                $date = $name = $content = $image_alt = $image_title = null;
                $image = '';
            @endphp
        @endif
        <form id="form-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <textarea class="form-control" id="content" name="content" rows="5">{{$content}}</textarea>

                        <script>
                            CKEDITOR.replace('content', options);
                        </script>
                    </div>
                    <div class="kt-option__label">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Họ tên</label>
                                    <input type="text" id="name" name="name" class="form-control form-control-sm" placeholder="Họ tên" value="{{$name}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                @if(!empty($metadata->image))
                                <!--<div class="form-group">-->
                                <!--    <div id="image-preview" class="text-center preview-image">-->
                                <!--        <img src="{{--$image--}}" alt="no-image">-->
                                <!--    </div>-->
                                <!--</div>-->
                                @endif
                                <div class="form-group">
                                    <label for="gallery_content">Chữ ký</label>
                                    <div class="input-group">
                                       <span class="input-group-btn">
                                          <a data-input="image" data-preview="image-preview" class="btn lfm-upload-image btn-primary">
                                            <i class="flaticon-upload"></i>
                                          </a>
                                       </span>
                                        <input id="image" class="form-control" type="text" name="image" placeholder="Ảnh" value="{{$image}}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Alt</label>
                                    <input type="text" id="image_alt" name="image_alt" class="form-control form-control-sm" placeholder="Alt ảnh" value="{{$image_alt}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" id="image_title" name="image_title" class="form-control form-control-sm" placeholder="Title ảnh" value="{{$image_title}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
