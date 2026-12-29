<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <span class="kt-portlet__head-icon kt-hide">
                <i class="la la-gear"></i>
            </span>
            <h3 class="kt-portlet__head-title font-weight-bold">
                {{$textType}}
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if(isset($metadata) && !empty($metadata))
            @php
                $arrData = json_decode($metadata,false);
            @endphp
            <form id="form-intro">
                <div class="form-group">
                    <div class="row">
                    @foreach($arrData as $key => $item)
                    @php
                        $arrData_Column = json_decode($item->data_column,false);
                        //dd($item);
                    @endphp
                        <div class="col-md-12">
                            <div class="border p-2 column-item column-item-{{$key+1}} mt-3" data-key="{{$key+1}}" style="background: #f9f9f9;">
                                <div class="close remove-column-item" data-id="{{$key + 1}}">
                                    <i class="fas fa-times"></i>
                                </div>
                                <div class="row p-2">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tên dịch vụ / sản phẩm</label>
                                            <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="Tên dịch vụ/sản phẩm" required="" value="{{(!empty($item->name)) ? $item->name : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Cỡ chữ</label>
                                            <input type="text" class="form-control form-control-sm" name="size_name" id="size_name" placeholder="Cỡ chữ" value="{{(!empty($item->size_name)) ? $item->size_name : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Màu Chữ</label>
                                            <input type="text" class="form-control form-control-sm" name="color_name" id="color_name" placeholder="Màu" value="{{(!empty($item->color_name)) ? $item->color_name : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Màu Nền</label>
                                            <input type="text" class="form-control form-control-sm" name="background" id="text" placeholder="Màu nền ô tiêu đề và ô giá" value="{{(!empty($item->background)) ? $item->background : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <a id="price_avatar-{{$key+1}}-image" data-input="price_avatar-{{$key+1}}-image" data-preview="price_avatar-{{$key+1}}-image-preview" class="btn lfm-upload-image btn-primary">
                                                                <i class="flaticon-upload"></i>
                                                            </a>
                                                        </span>
                                                        <input id="price_avatar-{{$key+1}}-image" class="form-control image" type="hidden" name="price_avatar" placeholder="Ảnh" value="{{(!empty($item->image)) ? $item->image : ''}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- <div class="form-group"> -->
                                                    <div id="price_avatar-{{$key+1}}-image-preview" class="text-center preview-image" style="padding: 0 !important;">
                                                        @if(!empty($item->price_avatar))
                                                            <div class="close remove-image-preview" data-id="{{$key + 1}}">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <img src="{{$item->price_avatar}}" style="height: 5rem !important;width: auto;">
                                                        @endif
                                                    </div>
                                                <!-- </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                    <!-- icon -->
                                @if(isset($arrData_Column) && !empty($arrData_Column))
                                <div class=" border p-3" style="margin: auto; background: #fff">
                                    @foreach($arrData_Column as $keyItem => $value)
                                    <div class=" item-add item-add-{{$keyItem + 1}}">
                                        <div class="row col-md-12">
                                            <b>Hàng {{$keyItem + 1}}: </b>
                                        </div>
                                        @if($keyItem > 0)
                                        <div class="close remove-item-add" data-id="{{$keyItem + 1}}">
                                            <i class="fas fa-times"></i>
                                        </div>
                                        @endif
                                        <!-- ảnh -->
                                        <div class="row p-2" datd-id="">
                                            <!-- <div class="col-md-6" datd-id=""> -->
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group mb-0">
                                                            <input type="text" id="image-alt-{{$keyItem+1}}" name="image_alt" class="form-control form-control-sm" placeholder="Alt ảnh" value="{{(!empty($value->image_alt)) ? $value->image_alt : ''}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                         <div class="form-group mb-0">
                                                            <input type="text" id="image-title-{{$keyItem+1}}" name="image_title" class="form-control form-control-sm" placeholder="Title ảnh" value="{{(!empty($value->image_title)) ? $value->image_title : ''}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="row item-image-block">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-0">
                                                                    <div class="input-group">
                                                                        <span class="input-group-btn">
                                                                            <a id="feature-{{$key+1}}-image-{{$keyItem+1}}" data-input="feature-{{$key+1}}-image-{{$keyItem+1}}" data-preview="feature-{{$key+1}}-image-{{$keyItem+1}}-preview" class="btn lfm-upload-image btn-primary">
                                                                                <i class="flaticon-upload"></i>
                                                                            </a>
                                                                        </span>
                                                                        <input id="feature-{{$key+1}}-image-{{$keyItem+1}}" class="form-control image-{{$keyItem+1}}" type="hidden" name="image" placeholder="Ảnh" value="{{(!empty($value->image)) ? $value->image : ''}}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <!-- <div class="form-group"> -->
                                                                    <div id="feature-{{$key+1}}-image-{{$keyItem+1}}-preview" class="text-center preview-image" style="padding: 0 !important;">
                                                                        @if(!empty($value->image))
                                                                            <div class="close remove-image-preview" data-id="{{$keyItem + 1}}">
                                                                                <i class="fas fa-times"></i>
                                                                            </div>
                                                                            <img src="{{$value->image}}" style="height: 5rem !important;width: auto;">
                                                                        @endif
                                                                    </div>
                                                                <!-- </div> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <!-- </div> -->
                                        </div>
                                        <div class="row p-2">
                                        <!-- <div class="col-md-12" style="margin: auto; background: #fff"> -->
                                            <!-- <div class="row p-2"> -->
                                                <div class="col-md-8">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="icon" id="icon-{{$keyItem+1}}" placeholder="Icon" value="{{(!empty($value->icon)) ? $value->icon : ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="color_icon" id="color_icon-{{$keyItem+1}}" placeholder="Màu Icon" value="{{(!empty($value->color_icon)) ? $value->color_icon : ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control form-control-sm" name="size_icon" id="size_icon-{{$keyItem+1}}" placeholder="Size Icon" value="{{(!empty($value->size_icon)) ? $value->size_icon : ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="value" id="value-{{$keyItem+1}}" placeholder="Giá trị" value="{{(!empty($value->value)) ? $value->value : ''}}">
                                                    </div>
                                                </div>
                                            <!-- </div> -->
                                            <!-- Màu -->
                                            <!-- <div class="row p-2"> -->
                                                <div class="col-md-4">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="text" id="text-{{$keyItem+1}}" placeholder="Text" value="{{(!empty($value->text)) ? $value->text : ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="color_text" id="color_text-{{$keyItem+1}}" placeholder="Màu Text" value="{{(!empty($value->color_text)) ? $value->color_text : ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="size_text" id="size_text-{{$keyItem+1}}" placeholder="Size text" value="{{(!empty($value->size_text)) ? $value->size_text : ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0">
                                                        <input type="text" class="form-control form-control-sm" name="background_row" id="background_row-{{$keyItem+1}}" placeholder="Màu nền của hàng" value="{{(!empty($value->background_row)) ? $value->background_row : ''}}">
                                                    </div>
                                                </div>
                                            <!-- </div> -->
                                        <!-- </div> -->
                                        </div>
                                    <hr>
                                    </div>
                                    @endforeach
                                    <div class="row p-2">
                                        <div class="col-md-2">
                                            <button type="button" class=" float-right btn btn-secondary add-item-template btn-square btn-font-sm w-100 d-block mt-3" style="background: #fff;">
                                                Thêm
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <hr>
                                <!-- giá -->
                                <div class="row p-2">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <!-- <label>Giá bán</label> -->
                                            <input type="number" class="form-control form-control-sm" name="price" id="price" placeholder="Giá bán" value="{{(!empty($item->price)) ? $item->price : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="size_price" id="size_price" placeholder="kích cỡ chữ giá bán" value="{{(!empty($item->size_price)) ? $item->size_price : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="color_price" id="color_price" placeholder="Màu giá bán" value="{{(!empty($item->color_price)) ? $item->color_price : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="icon_price" id="icon_price" placeholder="Icon đơn vị tiền tệ" value="{{(!empty($item->icon_price)) ? $item->icon_price : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="size_icon_price" id="size_icon_price" placeholder="Size icon tiền tệ" value="{{(!empty($item->size_icon_price)) ? $item->size_icon_price : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="color_icon_price" id="color_icon_price" placeholder="Màu icontiền tệ" value="{{(!empty($item->color_icon_price)) ? $item->color_icon_price : ''}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-2">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <!-- <label>Giá gốc</label> -->
                                            <input type="number" class="form-control form-control-sm" name="price_sale" id="price_sale" placeholder="Giá gốc" value="{{(!empty($item->price_sale)) ? $item->price_sale : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="size_price_sale" id="size_price_sale" placeholder="Size giá gốc" value="{{(!empty($item->size_price_sale)) ? $item->size_price_sale : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" name="color_price_sale" id="color_price_sale" placeholder="Màu giá gốc" value="{{(!empty($item->color_price_sale)) ? $item->color_price_sale : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" id="url-alt" name="url_alt" class="form-control form-control-sm" placeholder="Alt link" value="{{(!empty($item->url_alt)) ? $item->url_alt : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                         <div class="form-group">
                                            <input type="text" id="url-title" name="url_title" class="form-control form-control-sm" placeholder="Title link" value="{{(!empty($item->url_title)) ? $item->url_title : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                         <div class="form-group">
                                            <input type="text" id="url-link" name="url_link" class="form-control form-control-sm" placeholder="Nhập link" value="{{(!empty($item->url_link)) ? $item->url_link : ''}}">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row p-2" datd-id="">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <p class="col-md-3">
                                                <b>Nút đặt hàng</b>
                                                <input type="checkbox" name="show_btn" value="1" checked="">
                                            <p>

                                            <div class="col-md-9 box-type_price">
                                                <div class="row">
                                                <!-- <p class="col-md-3 flex-center"> -->
                                                    <label class="col-md-3 flex-center">
                                                        <b>Bảng giá sản phẩm</b>
                                                        <input type="checkbox" class="ml-2" name="type_price" value="product" @if(!empty($item->type_price) && $item->type_price == 'product' || empty($item->type_price)) checked @endif>
                                                    </label>
                                                <!-- <p>
                                                <p class="col-md-3 flex-center"> -->
                                                    <label class="col-md-3 flex-center">
                                                        <b>Bảng giá dịch vụ</b>
                                                        <input type="checkbox" class="ml-2" name="type_price" value="service" @if(!empty($item->type_price) && $item->type_price == 'service') checked @endif>
                                                    </label>
                                                <!-- <p> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" id="btn_buy_text" name="btn_buy_text" class="form-control" placeholder="Tên nút" value="{{(!empty($item->btn_buy_text)) ? $item->btn_buy_text : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" id="btn_buy_color" name="btn_buy_color" class="form-control" placeholder="Màu chữ" value="{{(!empty($item->btn_buy_color)) ? $item->btn_buy_color : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" id="btn_buy_border" name="btn_buy_border" class="form-control" placeholder="Tô viền nút" value="{{(!empty($item->btn_buy_border)) ? $item->btn_buy_border : '1px solid #ccc'}}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" id="btn_buy_background" name="btn_buy_background" class="form-control" placeholder="Màu nền nút" value="{{(!empty($item->btn_buy_background)) ? $item->btn_buy_background : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-12 box-url-cart" style="display: none">
                                        <div class="form-group">
                                            <input type="text" id="url_cart" name="url_cart" class="form-control" placeholder="Đường dẫn đến giỏ hàng" value="{{(!empty($item->url_cart)) ? $item->url_cart : ''}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <button type="button" class="btn btn-secondary add-feature-template btn-square btn-font-sm w-100 d-block mt-3" style="background: #fff;">
                        Thêm chức năng
                    </button>
                    </div>
                </div>
            </form>
        @else
        <!-- Create -->
        @php
        $key = $keyItem = 0;
        @endphp
            <form id="form-intro">
                <div class="col-md-12">
                    <div class="border p-2 column-item column-item-{{$key+1}} mt-3" data-key="{{$key+1}}" style="background: #f9f9f9;">
                        <div class="row p-2">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tên dịch vụ / sản phẩm</label>
                                    <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="Tên dịch vụ/sản phẩm" required="" value="{{(!empty($item->name)) ? $item->name : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Cỡ chữ</label>
                                    <input type="text" class="form-control form-control-sm" name="size_name" id="size_name" placeholder="Cỡ chữ" value="{{(!empty($item->size_name)) ? $item->size_name : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Màu Chữ</label>
                                    <input type="text" class="form-control form-control-sm" name="color_name" id="color_name" placeholder="Màu" value="{{(!empty($item->color_name)) ? $item->color_name : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Màu Nền</label>
                                    <input type="text" class="form-control form-control-sm" name="background" id="text" placeholder="Màu nền ô tiêu đề và ô giá" value="{{(!empty($item->background)) ? $item->background : ''}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a id="price_avatar-{{$key+1}}-image" data-input="price_avatar-{{$key+1}}-image" data-preview="price_avatar-{{$key+1}}-image-preview" class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                    </a>
                                                </span>
                                                <input id="price_avatar-{{$key+1}}-image" class="form-control image" type="hidden" name="price_avatar" placeholder="Ảnh" value="{{(!empty($item->image)) ? $item->image : ''}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!-- <div class="form-group"> -->
                                            <div id="price_avatar-{{$key+1}}-image-preview" class="text-center preview-image" style="padding: 0 !important;">
                                                @if(!empty($item->price_avatar))
                                                    <div class="close remove-image-preview" data-id="{{$key + 1}}">
                                                        <i class="fas fa-times"></i>
                                                    </div>
                                                    <img src="{{$item->price_avatar}}" style="height: 5rem !important;width: auto;">
                                                @endif
                                            </div>
                                        <!-- </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                            <!-- icon -->
                        <div class=" border p-3" style="margin: auto; background: #fff">
                            <div class=" item-add item-add-{{$keyItem + 1}}">
                                <div class="row col-md-12">
                                    <b>Hàng {{$keyItem + 1}}: </b>
                                </div>
                                <!-- ảnh -->
                                <div class="row p-2">
                                    <div class="col-md-6" datd-id="">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input type="text" id="image-alt-{{$keyItem+1}}" name="image_alt" class="form-control form-control-sm" placeholder="Alt ảnh" value="{{(!empty($value->image_alt)) ? $value->image_alt : ''}}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                 <div class="form-group">
                                                    <input type="text" id="image-title-{{$keyItem+1}}" name="image_title" class="form-control form-control-sm" placeholder="Title ảnh" value="{{(!empty($value->image_title)) ? $value->image_title : ''}}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="row item-image-block">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="input-group">
                                                                <span class="input-group-btn">
                                                                    <a id="feature-{{$key+1}}-image-{{$keyItem+1}}" data-input="feature-{{$key+1}}-image-{{$keyItem+1}}" data-preview="feature-{{$key+1}}-image-{{$keyItem+1}}-preview" class="btn lfm-upload-image btn-primary">
                                                                        <i class="flaticon-upload"></i>
                                                                    </a>
                                                                </span>
                                                                <input id="feature-{{$key+1}}-image-{{$keyItem+1}}" class="form-control image-{{$keyItem+1}}" type="hidden" name="image" placeholder="Ảnh" value="{{(!empty($value->image)) ? $value->image : ''}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <!-- <div class="form-group"> -->
                                                            <div id="feature-{{$key+1}}-image-{{$keyItem+1}}-preview" class="text-center preview-image" style="padding: 0 !important;">
                                                                @if(!empty($value->image))
                                                                    <img src="{{$value->image}}" style="height: 5rem !important;width: auto;">
                                                                @endif
                                                            </div>
                                                        <!-- </div> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-2">
                                <!-- <div class="col-md-12" style="margin: auto; background: #fff"> -->
                                    <!-- <div class="row p-2"> -->

                                        <div class="col-md-8">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="icon" id="icon-{{$keyItem+1}}" placeholder="Icon" value="{{(!empty($value->icon)) ? $value->icon : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="color_icon" id="color_icon-{{$keyItem+1}}" placeholder="Màu icon" value="{{(!empty($value->color_icon)) ? $value->color_icon : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-sm" name="size_icon" id="size_icon-{{$keyItem+1}}" placeholder="Size icon" value="{{(!empty($value->size_icon)) ? $value->size_icon : ''}}">
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="value" id="value-{{$keyItem+1}}" placeholder="Giá trị" value="{{(!empty($value->value)) ? $value->value : ''}}">
                                            </div>
                                        </div>
                                    <!-- </div> -->
                                    <!-- Màu -->
                                    <!-- <div class="row p-2"> -->
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="text" id="text-{{$keyItem+1}}" placeholder="Text" value="{{(!empty($value->text)) ? $value->text : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="color_text" id="color_text-{{$keyItem+1}}" placeholder="Màu Text" value="{{(!empty($value->color_text)) ? $value->color_text : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="size_text" id="size_text-{{$keyItem+1}}" placeholder="Size text" value="{{(!empty($value->size_text)) ? $value->size_text : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="background_row" id="background_row-{{$keyItem+1}}" placeholder="Màu nền" value="{{(!empty($value->background_row)) ? $value->background_row : ''}}">
                                            </div>
                                        </div>
                                    <!-- </div> -->
                                <!-- </div> -->
                                </div>
                            <hr>
                            </div>
                            <div class="row p-2">
                                <div class="col-md-2">
                                    <button type="button" class=" float-right btn btn-secondary add-item-template btn-square btn-font-sm w-100 d-block mt-3" style="background: #fff;">
                                        Thêm
                                    </button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <!-- giá -->
                        <div class="row p-2">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <!-- <label>Giá bán</label> -->
                                    <input type="text" class="form-control form-control-sm" name="price" id="price" placeholder="Giá bán" value="{{(!empty($item->price)) ? $item->price : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="size_price" id="size_price" placeholder="kích cỡ chữ giá bán" value="{{(!empty($item->size_price)) ? $item->size_price : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="color_price" id="color_price" placeholder="Màu giá bán" value="{{(!empty($item->color_price)) ? $item->color_price : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="icon_price" id="icon_price" placeholder="Icon đơn vị tiền tệ" value="{{(!empty($item->icon_price)) ? $item->icon_price : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="size_icon_price" id="size_icon_price" placeholder="Size icon tiền tệ" value="{{(!empty($item->size_icon_price)) ? $item->size_icon_price : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="color_icon_price" id="color_icon_price" placeholder="Màu icontiền tệ" value="{{(!empty($item->color_icon_price)) ? $item->color_icon_price : ''}}">
                                </div>
                            </div>
                        </div>
                        <div class="row p-2">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <!-- <label>Giá gốc</label> -->
                                    <input type="text" class="form-control form-control-sm" name="price_sale" id="price_sale" placeholder="Giá gốc" value="{{(!empty($item->price_sale)) ? $item->price_sale : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="size_price_sale" id="size_price_sale" placeholder="Size giá gốc" value="{{(!empty($item->size_price_sale)) ? $item->size_price_sale : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" name="color_price_sale" id="color_price_sale" placeholder="Màu giá gốc" value="{{(!empty($item->color_price_sale)) ? $item->color_price_sale : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" id="url-alt" name="url_alt" class="form-control form-control-sm" placeholder="Alt link" value="{{(!empty($item->url_alt)) ? $item->url_alt : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                 <div class="form-group">
                                    <input type="text" id="url-title" name="url_title" class="form-control form-control-sm" placeholder="Title link" value="{{(!empty($item->url_title)) ? $item->url_title : ''}}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                 <div class="form-group">
                                    <input type="text" id="url-link" name="url_link" class="form-control form-control-sm" placeholder="Nhập link" value="{{(!empty($item->url_link)) ? $item->url_link : ''}}">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row p-2" datd-id="">
                            <div class="col-md-12">
                                <div class="row">
                                    <p class="col-md-3"><b>Nút đặt hàng</b> <input type="checkbox" name="show_btn" value="1" checked=""></p>

                                    <div class="col-md-9 box-type_price">
                                        <div class="row">
                                        <!-- <p class="col-md-3 flex-center"> -->
                                            <label class="col-md-3 flex-center">
                                                <b>Bảng giá sản phẩm</b>
                                                <input type="checkbox" class="ml-2" name="type_price" value="product" @if(!empty($item->type_price) && $item->type_price == 'product' || empty($item->type_price)) checked @endif>
                                            </label>
                                        <!-- <p>
                                        <p class="col-md-3 flex-center"> -->
                                            <label class="col-md-3 flex-center">
                                                <b>Bảng giá dịch vụ</b>
                                                <input type="checkbox" class="ml-2" name="type_price" value="service" @if(!empty($item->type_price) && $item->type_price == 'service') checked @endif>
                                            </label>
                                        <!-- <p> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="text" id="btn_buy_text" name="btn_buy_text" class="form-control" placeholder="Tên nút" value="{{(!empty($item->btn_buy_text)) ? $item->btn_buy_text : ''}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="text" id="btn_buy_color" name="btn_buy_color" class="form-control" placeholder="Màu chữ" value="{{(!empty($item->btn_buy_color)) ? $item->btn_buy_color : ''}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="text" id="btn_buy_border" name="btn_buy_border" class="form-control" placeholder="Tô viền nút" value="{{(!empty($item->btn_buy_border)) ? $item->btn_buy_border : '1px solid #ccc'}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="text" id="btn_buy_background" name="btn_buy_background" class="form-control" placeholder="Màu nền nút" value="{{(!empty($item->btn_buy_background)) ? $item->btn_buy_background : ''}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="button" class="btn btn-secondary add-feature-template btn-square btn-font-sm w-100 d-block mt-3" style="background: #fff;">
                    Thêm chức năng
                </button>
            </form>
        @endif
    </div>
</div>

<script type="template/javascript" id="temp_price">
<!-- <div class="row p-2"> -->
    <div class="item-add item-add-_KEY_">
        <div class="row col-md-12">
            <b>Hàng _KEY_: </b>
        </div>
        <div class="close remove-item-add" data-id="_KEY_">
            <i class="fas fa-times"></i>
        </div>
        <div class="row p-2">
            <!-- ảnh -->
            <div class="row p-2">
                <div class="col-md-6" datd-id="">
                    <div class="row p-2">
                        <div class="col-md-4">
                            <div class="form-group">
                                <input type="text" id="image-alt-_KEY_" name="image_alt" class="form-control form-control-sm" placeholder="Alt ảnh" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                             <div class="form-group">
                                <input type="text" id="image-title-_KEY_" name="image_title" class="form-control form-control-sm" placeholder="Title ảnh" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row item-image-block">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a data-input="feature-_KEYCOLUMN_-image-_KEY_" data-preview="feature-_KEYCOLUMN_-image-_KEY_-preview" class="btn lfm-upload-image btn-primary">
                                                    <i class="flaticon-upload"></i>
                                                </a>
                                            </span>
                                            <input id="feature-_KEYCOLUMN_-image-_KEY_" class="form-control form-control-sm image-_KEY_" type="hidden" name="image" placeholder="Ảnh" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div id="feature-_KEYCOLUMN_-image-_KEY_-preview" class="text-center preview-image">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm" name="icon" id="icon-_KEY_" placeholder="Icon" value="">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm" name="color_icon" id="color_icon-_KEY_" placeholder="Màu Icon" value="">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm" name="size_icon" id="size_icon-_KEY_" placeholder="Size Icon" value="">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mb-0">
                    <input type="text" class="form-control form-control-sm" name="value" id="value-_KEY_" placeholder="Giá trị" value="">
                </div>
            </div>
        <!-- </div> -->
        <!-- Màu -->
        <!-- <div class="row p-2"> -->
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm" name="text" id="text-_KEY_" placeholder="Text" value="Nội dung">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm" name="color_text" id="color_text-_KEY_" placeholder="Màu chữ" value="">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm" name="size_text" id="size_text-_KEY_" placeholder="Cỡ chữ" value="">
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->
<hr>
</script>
