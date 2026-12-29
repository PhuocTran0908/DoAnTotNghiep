<div class="modal fade" id="modal_child_product" data-backdrop="static" data-keyboard="false" tabindex="-2" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 80%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Thêm mới sản phẩm con</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Thông tin sản phẩm
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <div class="form-group">
                                <label for="product_name">Mã sản phẩm</label>
                                <input type="text" id="product_child_sku" name="product_child_sku"
                                    class="form-control" placeholder="Mã sản phẩm">
                            </div>

                            <div class="form-group">
                                <label for="product_name">Tên sản phẩm <span class="text-danger">(*)</span></label>
                                <input type="text" id="product_child_name" name="product_child_name"
                                    class="form-control" placeholder="Tên sản phẩm">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_child_quantity">Số lượng</label>
                                        <input type="number" id="product_child_quantity" min="0"
                                            name="product_child_quantity" class="form-control"
                                            placeholder="Số lượng sản phẩm trong kho">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="#select_name_attribute" class="d-block">Thuộc tính sản phẩm <span
                                                class="text-danger">(*)</span></label>
                                        <select class="form-control" id="select_name_attribute"
                                            name="select_name_attribute">
                                            <option value="" selected disabled="disabled">Chọn thuộc tính</option>
                                            @if (count($attributes) > 0)
                                                @foreach ($attributes as $attribute)
                                                    <option value="{{ $attribute->attribute_id }}">
                                                        {{ $attribute->attribute_name }}</option>
                                                @endforeach
                                            @endif
                                            <option value="create">Tạo mới...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="value_attribute">Giá trị <span
                                                class="text-danger">(*)</span></label>
                                        <input type="text" id="value_attribute" name="value_attribute"
                                            class="form-control" placeholder="Giá trị">
                                    </div>
                                </div>
                            </div>
                            <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                            <h3 class="kt-section__title font-weight-bold">Giá bán</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Giá bán <span class="text-danger">(*)</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"
                                                    id="basic-addon2">VNĐ</span>
                                            </div>
                                            <input type="text" data-type='currency' class="form-control kt-font-lg"
                                                id="product_child_price" name="product_child_price"
                                                placeholder="Giá sản phẩm">
                                            <input type="hidden" id="product_child_price_raw">
                                        </div>
                                        {{-- Check is Sale --}}
                                        {{-- <div class="row mt-2">
                                            <label class="col-3 col-form-label">Khuyến mãi</label>
                                            <div class="col-3">
                                                <span
                                                    class="kt-switch kt-switch--outline kt-switch--icon kt-switch--info">
                                                    <label>
                                                        <input type="checkbox" name="checkSale" id="checkSale_child">
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                                <div class="col-md-6 sale-child-block" style="display: block !important;">
                                    <div class="form-group">
                                        <label class="text-danger font-weight-bold">Giá khuyến mãi</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"
                                                    id="">VNĐ</span>
                                            </div>
                                            <input type="text" data-type='currency' class="form-control kt-font-lg"
                                                id="product_child_price_sale" name="product_child_price_sale"
                                                placeholder="Giá khuyến mãi">
                                            <input type="hidden" id="product_child_price_sale_raw" value="">
                                        </div>
                                    </div>
                                    <div class="form-group row" style="display: none">
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group">
                                                <label>Ngày bắt đầu KM</label>
                                                <div class="input-group date">
                                                    <input type="text" class="form-control" readonly=""
                                                        value="" placeholder="Chọn ngày"
                                                        id="child_start_date_sale">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="la la-calendar"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group">
                                                <label>Ngày kết thúc KM</label>
                                                <div class="input-group date">
                                                    <input type="text" class="form-control" readonly=""
                                                        value="" placeholder="Chọn ngày" value=""
                                                        id="child_end_date_sale">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="la la-calendar"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title font-weight-bold">
                                Ảnh/Media
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="kt-section kt-section--first">
                            <h3 class="kt-section__title">Ảnh sản phẩm</h3>
                            <div class="row list-image">
                                <div class="col-md-4 item-image-block" datd-id="1">
                                    <div class="border p-2">
                                        <div class="form-group">
                                            <div id="image-child-preview" class="text-center preview-image"></div>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a data-input="image-child" data-preview="image-child-preview"
                                                        class="btn lfm-upload-image btn-primary">
                                                        <i class="flaticon-upload"></i>
                                                    </a>
                                                </span>
                                                <input id="image-child" class="form-control" type="text"
                                                    name="image_child_product" placeholder="Ảnh sản phẩm">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Alt</label>
                                            <input type="text" id="image-child-alt" name="image_child_alt"
                                                class="form-control" placeholder="Alt ảnh">
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" id="image-child-title" name="image_child_title"
                                                class="form-control" placeholder="Title ảnh">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary btn-create-child-product">Lưu</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal_child_product__edit" data-backdrop="static" data-keyboard="false" tabindex="-2"
    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 80%">
        <form id="form_modal_child_product__edit">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Chỉnh sửa sản phẩm con</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Thông tin sản phẩm
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <div class="form-group">
                                    <label for="product_name">Mã sản phẩm <span class="text-danger">(*)</span></label>
                                    <input type="text" id="product_child_sku" name="product_child_sku"
                                        class="form-control" placeholder="Mã sản phẩm">
                                </div>

                                <div class="form-group">
                                    <label for="product_name">Tên sản phẩm <span
                                            class="text-danger">(*)</span></label>
                                    <input type="text" id="product_child_name" name="product_child_name"
                                        class="form-control" placeholder="Tên sản phẩm">
                                </div>
                               
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="product_child_quantity">Số lượng</label>
                                            <input type="number" id="product_child_quantity" min="0"
                                                name="product_child_quantity" class="form-control"
                                                placeholder="Số lượng sản phẩm trong kho">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="#select_name_attribute" class="d-block">Thuộc tính sản phẩm
                                                <span class="text-danger">(*)</span></label>
                                            <select class="form-control" id="select_name_attribute__edit"
                                                name="select_name_attribute">
                                                <option value="" selected disabled="disabled">Chọn thuộc tính
                                                </option>
                                                @if (count($attributes) > 0)
                                                    @foreach ($attributes as $attribute)
                                                        <option value="{{ $attribute->attribute_id }}">
                                                            {{ $attribute->attribute_name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="value_attribute">Giá trị <span
                                                    class="text-danger">(*)</span></label>
                                            <input type="text" id="value_attribute" name="value_attribute"
                                                class="form-control" placeholder="Giá trị">
                                        </div>
                                    </div>
                                </div>
                                <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>
                                <h3 class="kt-section__title font-weight-bold">Giá bán</h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Giá bán <span class="text-danger">(*)</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"
                                                        id="basic-addon2">VNĐ</span>
                                                </div>
                                                <input type="text" data-type='currency'
                                                    class="form-control kt-font-lg" id="product_child_price__edit"
                                                    name="product_child_price" placeholder="Giá sản phẩm">
                                                <input type="hidden" id="product_child_price_raw__edit">
                                            </div>
                                        </div>
                                        {{-- Check is Sale --}}
                                        {{-- <div class="row mt-2">
                                            <label class="col-3 col-form-label">Khuyến mãi</label>
                                            <div class="col-3">
                                                <span
                                                    class="kt-switch kt-switch--outline kt-switch--icon kt-switch--info">
                                                    <label>
                                                        <input type="checkbox" name="checkSale" id="checkSale_child_edit">
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </div>
                                        </div> --}}
                                    </div>
                                    <div class="col-md-6 sale-child-block-edit" style="display:block !important;">
                                        <div class="form-group">
                                            <label class="text-danger font-weight-bold">Giá khuyến mãi</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"
                                                        id="">VNĐ</span>
                                                </div>
                                                <input type="text" data-type='currency'
                                                    class="form-control kt-font-lg"
                                                    id="product_child_price_sale__edit"
                                                    name="product_child_price_sale__edit" placeholder="Giá khuyến mãi"
                                                    value="">
                                                <input type="hidden" id="product_child_price_sale_raw__edit"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row" style="display: none">
                                            <!-- <span class="time-int" data-time="" data-notime=""></span> -->
                                            <div class="col-md-6 col-sm-12 col-12">
                                                <div class="form-group">
                                                    <label>Ngày bắt đầu KM</label>
                                                    <div class="input-group date">
                                                        <input type="text" class="form-control" value=""
                                                            placeholder="Chọn ngày" id="child_start_date_sale__edit"
                                                            readonly="">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">
                                                                <i class="la la-calendar"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12 col-12">
                                                <div class="form-group">
                                                    <label>Ngày kết thúc KM</label>
                                                    <div class="input-group date">
                                                        <input type="text" class="form-control"
                                                            placeholder="Chọn ngày" value=""
                                                            id="child_end_date_sale__edit" readonly="">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">
                                                                <i class="la la-calendar"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title font-weight-bold">
                                    Ảnh/Media
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-section kt-section--first">
                                <h3 class="kt-section__title">Ảnh sản phẩm <span class="text-danger">(*)</span></h3>
                                <div class="row list-image">
                                    <div class="col-md-4 item-image-block" datd-id="1">
                                        <div class="border p-2">
                                            <div class="form-group">
                                                <div id="image-child-preview__edit" class="text-center preview-image">
                                                </div>
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a data-input="image-child__edit"
                                                            data-preview="image-child-preview__edit"
                                                            class="btn lfm-upload-image btn-primary">
                                                            <i class="flaticon-upload"></i>
                                                        </a>
                                                    </span>
                                                    <input id="image-child__edit" class="form-control" type="text"
                                                        name="image_child_product" placeholder="Ảnh sản phẩm">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Alt</label>
                                                <input type="text" id="image-child-alt" name="image_child_alt"
                                                    class="form-control" placeholder="Alt ảnh">
                                            </div>
                                            <div class="form-group">
                                                <label>Title</label>
                                                <input type="text" id="image-child-title" name="image_child_title"
                                                    class="form-control" placeholder="Title ảnh">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary btn-edit-child-product">Cập nhật</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- Create attribute modal --}}
<div class="modal fade" id="modal_attribute" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2"
    data-backdrop="static" data-keyboard="false" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel2">Tạo thuộc tính</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="name_attribute-name" class="form-control-label">Tên thuộc tính:</label>
                    <input type="text" class="form-control" id="name_attribute">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <button type="button"
                    class="btn btn-brand button-create-attribute kt-spinner--v2 kt-spinner--sm kt-spinner--brand ">Tạo
                </button>
            </div>
        </div>
    </div>
</div>
