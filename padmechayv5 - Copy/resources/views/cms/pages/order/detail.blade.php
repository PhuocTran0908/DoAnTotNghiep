@extends('cms.layout')
@push('mystyle')
    <script>
        const urlEditOrder = "{{route('post.order.edit',$order->order_id)}}";
        const urlListOrder = "{{route('order.list')}}";
    </script>
@endpush
@push('myscript')
    <script src="{{ asset('assets/cms/js/order.js') }}"></script>
@endpush
@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-subheader kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">
                    Cập nhật đơn hàng: {{$order->order_code}} || ID đơn hàng : {{$order->order_id}}
                </h3>
                <span class="kt-subheader__separator kt-hidden"></span>
            </div>
            <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
                <a href="{{ url()->previous() }}" class="btn btn-clean kt-margin-r-10">
                    <i class="la la-arrow-left"></i>
                    <span class="kt-hidden-mobile">Quay lại</span>
                </a>
                <div class="btn-group">
                    <button type="button"
                            class="btn btn-success button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "
                            data-status="published" data-type="edit" data-event="save">
                        <i class="la la-check"></i>Cập nhật
                    </button>
                    <button type="button"
                            class="btn btn-danger button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand "
                            data-status="published" data-type="edit" data-event="save-out">
                        <i class="la la-check"></i>Cập nhật & Thoát
                    </button>
                </div>
            </div>
        </div>
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon-symbol"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Thông tin khách hàng
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Họ Tên</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$order->order_customer}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Email</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$order->order_email}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Số điện thoại</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$order->order_phone}}" readonly>
                        </div>
                    </div>
                    
                    @if($order->order_type == 3)
                        <div class="form-group row">
                            <label for="example-text-input" class="col-3 col-form-label">Loại hình</label>
                            <div class="col-9">
                                @if($order->for_customer_domain == 'canhan')
                                    Cá nhân
                                @else
                                    Công ty
                                @endif
                            </div>
                        </div>
                        @if($order->for_customer_domain == 'canhan')
                        <div class="form-group row">
                            <label for="example-text-input" class="col-3 col-form-label">Chứng minh nhân dân</label>
                            <div class="col-9">
                                <input class="form-control" type="text" value="{{$order->cmnd_customer_domain}}" readonly>
                            </div>
                        </div>
                        @else
                        <div class="form-group row">
                            <label for="example-text-input" class="col-3 col-form-label">Mã số thuế</label>
                            <div class="col-9">
                                <input class="form-control" type="text" value="{{$order->fax_customer_domain}}" readonly>
                            </div>
                        </div>
                        @endif
                    @endif
                    
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Địa chỉ</label>
                        <div class="col-9">
                            <input class="form-control" type="text" value="{{$order->order_address}}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Ghi chú khách hàng</label>
                        <div class="col-9">
                            <textarea class="form-control" readonly="" rows="5">{{$order->order_note}}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Trạng thái đơn hàng</label>
                        <div class="col-9">
                            <select class="form-control" name="" id="order_status">
                                @foreach(payment_status_array() as $key => $value)
                                    <option value="{{$key}}"
                                            @if($key == $order->order_status) selected @endif >{{$value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-3 col-form-label">Ghi chú đơn hàng cho Admin</label>
                        <div class="col-9">
                            <textarea id="order_note_admin" class="form-control"
                                      rows="5">{{$order->order_note_admin}}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon-symbol"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Thông tin sản phẩm
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    @php
                        $content = json_decode($order->order_content,false);
                        $totalBill = 0;
                        $text = 'sản phẩm';
                        if($order->order_type == 2)
                        {
                            $text = 'dịch vụ';
                        }
                        //dd($content);
                    @endphp
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ảnh {{ $text }}</th>
                            <th>Tên sản phẩm</th>
                            <td>Đơn giá</td>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($content as $key => $item)
                            @php
                                $name = $item->name;
                                $id = $item->id;
                                $qty = $item->quantity;
                                $price = $item->price;
                                
                                $urlProduct = '';
                                
                                if($order->order_type == 3)
                                {
                                    $name = $item->text_domain . '.' . $item->name;
                                }else
                                if($order->order_type == 2)
                                {
                                    $image = $item->image;
                                }
                                else{
                                    $detailProduct = $item->associatedModel;
                                    
                                    if (isset($detailProduct->product_child_id)){
                                        $urlProduct = product_link($detailProduct->product_id,Str::slug($detailProduct->product_name, '-'));
                                        $image = json_decode($detailProduct->product_image)->image;
                                        $attributeName = $detailProduct->attribute_name;
                                        $attributeValue = $detailProduct->attribute_value;
                                    }else{
                                        $urlProduct = product_link($id,$detailProduct->product_slug);
                                        $image = get_first_image($detailProduct->product_image) ?? get_url_no_image('150x200');
                                    }
                                    $isSale = !empty($detailProduct->product_price_sale);
                                }
                                $totalPrice = $qty*$price;
                                $totalBill += $totalPrice;
                                
                            @endphp
                            @if($order->order_type == 2)
                            <tr>
                                <td>{{$id}}</td>
                                <td class="text-center">
                                    @if(!empty($image))
                                        <img src="{{$image}}" class="product-thumbnail" width="150"
                                             alt="{{$name}}">
                                    @else
                                        Không có ảnh
                                    @endif
                                </td>
                                <td>
                                    <div class="post-title mb-2">
                                        {{$name}}
                                    </div>
                                    <div class="post-more">
                                        <a href="{{route('module.edit',$item->id).'?layout=price'}}" class="kt-link">Chỉnh
                                                sửa</a>
                                    </div>
                                </td>
                                <td>{{number_format($price)}} đ</td>
                                <td>{{$qty}}</td>
                                <td>{{number_format($totalPrice)}} đ</td>
                            </tr>
                            @else
                            <tr>
                                <td>{{$id}}</td>
                                <td class="text-center">
                                    @if(!empty($image))
                                        <img src="{{$image}}" class="product-thumbnail" width="150"
                                             alt="{{$name}}">
                                    @else
                                        Không có ảnh
                                    @endif
                                </td>
                                
                                <td>
                                    <div class="post-title mb-2">
                                        {{$name}}
                                        @if(isset($attributeValue) && isset($attributeName))
                                            <div class="text-muted kt-font-md">{{$attributeName}}: {{$attributeValue}}</div>
                                        @endif
                                    </div>
                                    @if($order->order_type != 3)
                                    <div class="post-more">
                                        <a target="_blank" href="{{$urlProduct}}"
                                           class="kt-link">Xem sản phẩm</a>
                                        <span>|</span>
                                        <a target="_blank" href="{{route('product.edit',$id)}}" class="kt-link">Chỉnh
                                            sửa sản phẩm</a>
                                    </div>
                                    @endif
                                </td>
                                <td>{{number_format($price)}} đ</td>
                                <td>{{$qty}}</td>
                                <td>{{number_format($totalPrice)}} đ</td>
                            </tr>
                            @endif
                        @endforeach
                        <tr>
                            <td colspan="5" class="text-right kt-font-lg">
                                Phí vận chuyển
                            </td>
                            <td class="text-center kt-font-lg ">
                                0 đ
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right font-weight-bold kt-font-lg">
                                Tổng hoá đơn
                            </td>
                            <td class="text-center text-danger kt-font-lg font-weight-bold">
                                {{number_format($totalBill)}} đ
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

