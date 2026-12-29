@push('myscript')
    <script src="{{ asset('assets/cms/js/cta.js') }}"></script>
@endpush
@push('mystyle')
    <script>
        const urlGetProduct = "{{route('ajax.post.product.getOne')}}";
    </script>
@endpush
<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <span class="kt-portlet__head-icon kt-hide">
                <i class="la la-gear"></i>
            </span>
            <h3 class="kt-portlet__head-title font-weight-bold">
                Layout Chi tiết sản phẩm
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if(isset($metadata) && !empty($metadata))
            @php
                $title = $metadata->cta_title;
                $desc = $metadata->cta_description;
                $price = $metadata->cta_price;
                $price_sale = $metadata->cta_price_sale;
                $rest = $metadata->cta_product_rest;
                $sold = $metadata->cta_price_sold;
                $day = $metadata->cta_day;
                $hour = $metadata->cta_hour;
                $minute = $metadata->cta_minute;
                $second = $metadata->cta_second;
                $note = $metadata->cta_note;
                $media = $metadata->cta_media;
                $media_type = $metadata->cta_media_type;
            @endphp
            <form id="form-cta">
                <div class="form-group">
                    <label>Tiêu đề chương trình Khuyến mãi</label>
                    <input type="text" class="form-control" name="cta_title" id="cta_title"
                           placeholder="Tiêu đề chương trình Khuyến mãi" value="{{$title}}">
                </div>
                <div class="form-group">
                    <label for="category_id">Lấy thông tin từ sản phẩm</label>
                    <select class="form-control kt-select2" id="import_from_product"
                            name="import_from_product">
                        <option value="-1" selected>Không chọn</option>
                        @foreach($products as $product)
                            @php
                                $check = "";
                               $selected = $metadata->import_from_product ?? "";
                               if ($selected == $product->product_id) $check = "selected";
                            @endphp
                            <option
                                value="{{$product->product_id}}" {{$check}}>{{$product->product_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="module_description">Mô tả chương trình khuyến mãi</label>
                    <textarea class="form-control" id="cta_description" name="cta_description"
                              rows="3">{{$desc}}</textarea>
                    <script>
                        CKEDITOR.replace('cta_description', options);
                    </script>
                </div>
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" class="form-control" name="cta_name_product" id="cta_name_product"
                           placeholder="Tên sản phẩm" value="{{$metadata->cta_name_product ?? ''}}">
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Giá bán</label>
                            <input type="text" class="form-control" id="cta_price" name="cta_price"
                                   placeholder="Giá bán" value="{{$price}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Giá khuyến mãi</label>
                            <input type="text" class="form-control" id="cta_price_sale" name="cta_price_sale"
                                   placeholder="Giá khuyến mãi" value="{{$price_sale}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Số lượng ưu đãi còn lại</label>
                            <input type="text" class="form-control" id="cta_product_rest" name="cta_product_rest"
                                   placeholder="Số lượng ưu đãi còn lại" value="{{$rest}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Số lượng đã được đặt mua</label>
                            <input type="text" class="form-control" id="cta_price_sold" name="cta_price_sold"
                                   placeholder="Số lượng đã được đặt mua" value="{{$sold}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Đánh giá sao</label>
                            <input type="text" class="form-control" id="cta_rate" name="cta_rate"
                                   placeholder="Đánh giá sao" value="{{$metadata->cta_rate ?? ''}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Ngày</label>
                            <input type="number" class="form-control" id="cta_day" name="cta_day" min="0"
                                   value="{{$day}}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Giờ</label>
                            <input type="number" class="form-control" id="cta_hour" name="cta_hour" min="0" max="24"
                                   value="{{$hour}}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Phút</label>
                            <input type="number" class="form-control" id="cta_minute" name="cta_minute" max="59" min="0"
                                   value="{{$minute}}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Giây</label>
                            <input type="number" class="form-control" id="cta_second" name="cta_second" max="59" min="0"
                                   value="{{$second}}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="module_description">Lưu ý</label>
                    <textarea class="form-control" id="cta_note" name="cta_note"
                              rows="3">{{$note}}</textarea>
                    <script>
                        CKEDITOR.replace('cta_note', options);
                    </script>
                </div>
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
                                @if($media_type == 'image' && is_array(json_decode($media,false)) && count(json_decode($media,false)) > 0)
                                    <div class="row list-image">
                                        @foreach(json_decode($media,false) as $key => $item)
                                            @php
                                                if (!isset($item->image) || empty($item->image)) continue;
                                                $image = $item->image;
                                                $alt = $item->alt;
                                                $title = $item->title;
                                                $url = $item->url ?? '';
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
                </div>
            </form>
        @else
            <form id="form-cta">
                <div class="form-group">
                    <label>Tiêu đề chương trình Khuyến mãi</label>
                    <input type="text" class="form-control" name="cta_title" id="cta_title"
                           placeholder="Tiêu đề chương trình Khuyến mãi" value="">
                </div>
                <div class="form-group">
                    <label for="category_id">Lấy thông tin từ sản phẩm</label>
                    <select class="form-control kt-select2" id="import_from_product"
                            name="import_from_product">
                        <option value="-1" selected>Không chọn</option>
                        @foreach($products as $product)
                            <option
                                value="{{$product->product_id}}">{{$product->product_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="module_description">Mô tả chương trình khuyến mãi</label>
                    <textarea class="form-control" id="cta_description" name="cta_description"
                              rows="3"></textarea>
                    <script>
                        CKEDITOR.replace('cta_description', options);
                    </script>
                </div>
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" class="form-control" name="cta_name_product" id="cta_name_product"
                           placeholder="Tên sản phẩm" value="">
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Giá bán</label>
                            <input type="text" class="form-control" id="cta_price" name="cta_price"
                                   placeholder="Giá bán" value="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Giá khuyến mãi</label>
                            <input type="text" class="form-control" id="cta_price_sale" name="cta_price_sale"
                                   placeholder="Giá khuyến mãi" value="">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Số lượng ưu đãi còn lại</label>
                            <input type="text" class="form-control" id="cta_product_rest" name="cta_product_rest"
                                   placeholder="Số lượng ưu đãi còn lại" value="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Số lượng đã được đặt mua</label>
                            <input type="text" class="form-control" id="cta_price_sold" name="cta_price_sold"
                                   placeholder="Số lượng đã được đặt mua" value="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Đánh giá sao</label>
                            <input type="text" class="form-control" id="cta_rate" name="cta_rate"
                                   placeholder="Đánh giá sao" value="">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Ngày</label>
                            <input type="number" class="form-control" id="cta_day" name="cta_day" min="0" value="">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Giờ</label>
                            <input type="number" class="form-control" id="cta_hour" name="cta_hour" min="0" max="24"
                                   value="">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Phút</label>
                            <input type="number" class="form-control" id="cta_minute" name="cta_minute" max="59" min="0"
                                   value="">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Giây</label>
                            <input type="number" class="form-control" id="cta_second" name="cta_second" max="59" min="0"
                                   value="">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="module_description">Lưu ý</label>
                    <textarea class="form-control" id="cta_note" name="cta_note"
                              rows="3"></textarea>
                    <script>
                        CKEDITOR.replace('cta_note', options);
                    </script>
                </div>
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
                                <div class="row list-image d-none">
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
