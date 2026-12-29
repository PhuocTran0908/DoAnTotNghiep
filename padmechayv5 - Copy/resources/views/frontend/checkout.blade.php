{{-- @extends('frontend.layout.layout')
@section('content')
    <div class="wrapper bg--shaft">
        <!-- Breadcumb area Start -->
        @if (!empty(session('message')))
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="page-title">Đặt hàng thành công</h1>
                        </div>
                    </div>
                </div>
                <canvas id="d" height="421" width="747"></canvas>
            </div>
        @else
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="page-title">Thanh toán</h1>
                            <ul class="breadcrumb justify-content-center">
                                <li><a href="{{route('homepage')}}">Trang chủ</a></li>
                                <li class="current"><a href="{{route('checkout')}}">Thanh toán</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <canvas id="d" height="421" width="747"></canvas>
            </div>
    @endif
    <!-- Breadcumb area End -->

        <!-- Main content wrapper start -->
        <div class="main-content-wrapper">
            <div class="checkout-area pt-5 pb-md--60">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            @if (!empty(session('message')))
                                @php
                                    $data = session('message')['data'];
                                    $cartContent = json_decode($data['order_content'],false);
                                @endphp
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="checkout-title">
                                            <h2>Thông tin người nhận</h2>
                                        </div>
                                        <div class="checkout-form">
                                            <div class="form-row mb--30">
                                                <div class="form__group col-md-12">
                                                    Họ tên: {{$data['order_customer']}}
                                                </div>
                                            </div>
                                            <div class="form-row mb--30">
                                                <div class="form__group col-12">
                                                    Địa chỉ: {{$data['order_address']}}
                                                </div>
                                            </div>
                                            @if (!empty($data['order_phone']))
                                            <div class="form-row mb--30">
                                                <div class="form__group col-md-6 mb-sm--30">
                                                   Số điện thoại: {{$data['order_phone']}}
                                                </div>
                                            </div>
                                            @endif
                                            @if (!empty($data['order_email']))
                                                <div class="form-row mb--30">
                                                    <div class="form__group col-md-6 mb-sm--30">
                                                        Địa chỉ Email: {{$data['order_email']}}
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!empty($data['order_note']))
                                                <div class="form-row mb--30">
                                                    <div class="form__group col-md-6 mb-sm--30">
                                                        Ghi chú: {{$data['order_note']}}
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="form-row mb--30">
                                                <div class="form__group col-md-6 mb-sm--30">
                                                    Phương thức thanh toán: Thanh toán khi nhận hàng
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="order-details">
                                            <h3 class="heading-tertiary">Chi tiết đơn hàng</h3>
                                            <div class="order-table table-content table-responsive mb--30">
                                                <table class="table">
                                                    <thead>
                                                    <tr>
                                                        <th>Sản phẩm</th>
                                                        <th>Tổng</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @php
                                                        $totalItem = 0;
                                                        $totalBill = 0;
                                                    @endphp
                                                    @foreach ($cartContent as $key => $item)
                                                        @php
                                                        
                                                            if($item->order_type == 1)
                                                            {
                                                                $detail = $item->associatedModel;
                                                                if(isset($detail->product_child_id)){
                                                                    $url = product_link($detail->product_id,Str::slug($detail->product_name, '-'));
                                                                    $image = json_decode($detail->product_image)->image;
                                                                    $attributeName = $detail->attribute_name;
                                                                    $attributeValue = $detail->attribute_value;
                                                                }else{
                                                                    $url = product_link($detail->product_id,$detail->product_slug);
                                                                    $image = get_first_image($detail->product_image);
                                                                }
                                                            }
                                                            
                                                            $name = $detail->product_name;
                                                            $price = $item->price;
                                                            $qty = $item->quantity;
                                                            $total_price = $qty*$price;
                                                            $totalItem += $qty;
                                                            $totalBill += $total_price;
                                                            $id = $item->id;
                                                            
                                                        @endphp
                                                        <tr>
                                                            <td>{{$name}} <strong>x{{$qty}}</strong></td>
                                                            <td>{{number_format($price)}}đ</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                    <tfoot>
                                                    <tr class="shipping">
                                                        <th>Phí vận chuyển</th>
                                                        <td>
                                                            0đ
                                                        </td>
                                                    </tr>
                                                    <tr class="order-total">
                                                        <th>Tổng hoá đơn:</th>
                                                        <td><span class="order-total-ammount">{{number_format($totalBill)}}đ</span>
                                                        </td>
                                                    </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                            <!-- Checkout Area Start -->
                                <div class="checkout-wrapper bg--2">
                                    @php
                                    $url = route('post.checkout')
                                    @endphp
                                    <form action="{{$url}}" method="post" id="checkout-form" class="form">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="checkout-title">
                                                    <h2>Thông tin người nhận</h2>
                                                </div>
                                                <div class="checkout-form">
                                                    <div class="form-row mb--30">
                                                        <div class="form__group col-md-12">
                                                            <label for="order_customer" class="form__label">Họ tên
                                                                <span>*</span></label>
                                                            <input type="text" name="order_customer" id="order_customer"
                                                                   class="form__input form__input--2" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mb--30">
                                                        <div class="form__group col-12">
                                                            <label for="order_address" class="form__label">Địa chỉ nhận
                                                                hàng<span>*</span></label>
                                                            <input type="text" name="order_address" id="order_address"
                                                                   class="form__input form__input--2" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form__group col-md-6 order-province mb--30">
                                                            <label for="order_province" class="form__label">Tỉnh/thành phố<span>*</span></label>
                                                            <input type="text" name="order_province" id="order_province"
                                                                   class="form__input form__input--2" required>
                                                        </div>
                                                        <div class="form__group col-md-6 order-country mb--30">
                                                            <label for="order_country" class="form__label">Quốc gia<span>*</span></label>
                                                            <input type="text" name="order_country" id="order_country"
                                                                   class="form__input form__input--2" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mb--30">
                                                        <div class="form__group col-md-6 mb-sm--30">
                                                            <label for="order_phone" class="form__label">Số điện
                                                                thoại<span>*</span></label>
                                                            <input type="text" name="order_phone" id="order_phone"
                                                                   class="form__input form__input--2" required>
                                                        </div>
                                                        <div class="form__group col-md-6">
                                                            <label for="order_email" class="form__label">Địa chỉ
                                                                Email</label>
                                                            <input type="email" name="order_email" id="order_email"
                                                                   class="form__input form__input--2">
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form__group col-12">
                                                            <label for="orderNotes" class="form__label">Ghi chú</label>
                                                            <textarea
                                                                class="form__input form__input--2 form__input--textarea"
                                                                id="order_note" name="order_note"></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-lg-6 mt-md--30">
                                                <div class="order-details">
                                                    <h3 class="heading-tertiary">Chi tiết đơn hàng</h3>
                                                    <div class="order-table table-content table-responsive mb--30">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th>Sản phẩm</th>
                                                                <th>Tổng</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @php
                                                                $totalItem = 0;
                                                                $totalBill = 0;
                                                            @endphp
                                                            @foreach ($cart as $key => $item)
                                                                @php
                                                                    $detail = $item['associatedModel'];
                                                                    if (isset($detail->product_child_id)){
                                                                        $url = product_link($detail->product_id,Str::slug($detail->product_name, '-'));
                                                                        $image = json_decode($detail->product_image)->image;
                                                                        $attributeName = $detail->attribute_name;
                                                                        $attributeValue = $detail->attribute_value;
                                                                    }else{
                                                                        $url = product_link($detail->product_id,$detail->product_slug);
                                                                        $image = get_first_image($detail->product_image);
                                                                    }
                                                                    $name = $detail->product_name;
                                                                    $price = $item['price'];
                                                                    $qty = $item['quantity'];
                                                                    $total_price = $qty*$price;
                                                                    $totalItem += $qty;
                                                                    $totalBill += $total_price;
                                                                    $id = $item['id'];
                                                                @endphp
                                                                <tr>
                                                                    <td>{{$name}} <strong>x{{$qty}}</strong></td>
                                                                    <td>{{number_format($price)}}đ</td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                            <tfoot>
                                                            <tr class="shipping">
                                                                <th>Phí vận chuyển</th>
                                                                <td>
                                                                    0đ
                                                                </td>
                                                            </tr>
                                                            <tr class="order-total">
                                                                <th>Tổng hoá đơn:</th>
                                                                <td><span class="order-total-ammount">{{number_format($totalBill)}}đ</span>
                                                                </td>
                                                            </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                    <input type="hidden" name="total_price_form" id="total_price_form" value="{{ $totalBill }}">
                                                    <div class="checkout-payment" id="list-pay-method">
                                                        <!--<div class="payment-group">-->
                                                        <!--    <div class="custom-radio payment-radio">-->
                                                        <!--        <input type="radio" name="order_payment" checked-->
                                                        <!--               id="cash"-->
                                                        <!--               value="cod">-->
                                                        <!--        <label class="payment-label" for="cash">COD</label>-->
                                                        <!--    </div>-->
                                                        <!--    <div class="payment-info">-->
                                                        <!--        <p>Thanh toán khi nhận hàng.</p>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->
                                                        <!--<div class="payment-btn-group">-->
                                                        <!--    <button type="submit" class="btn btn-style-3">Đặt hàng-->
                                                        <!--    </button>-->
                                                        <!--</div>-->
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="cod" name="order_payment" checked>
                                                            </label>
                                                            <span class="payment-info">Thanh toán khi nhận hàng (COD)</span>
                                                        </div>
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="Visa/Master/JCB" name="order_payment">
                                                            </label>
                                                            <span class="payment-info">Visa/Master/JCB</span>
                                                        </div>
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="ATM_ONLINE" name="order_payment">
                                                            </label>
                                                            <span class="payment-info">Thanh toán bằng thẻ ATM</span>
                                                        </div>
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="IB_ONLINE" name="order_payment">
                                                            </label>
                                                            <span class="payment-info">Thanh toán bằng Internet Banking</span>
                                                        </div>
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="QRCODE" name="order_payment">
                                                            </label>
                                                            <span class="payment-info">Thanh toán bằng QRCode</span>
                                                        </div>
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="VAY_MUON" name="order_payment">
                                                            </label>
                                                            <span class="payment-info">Thanh toán qua Lendmo.vn</span>
                                                        </div>
                                                        
                                                        <div class="payment-group single-ship">
                                                            <label><input type="radio" value="TRA_GOP" name="order_payment">
                                                            </label>
                                                            <span class="payment-info">Thanh toán trả góp</span>
                                                        </div>
                                                        
                                                        <div class="payment-btn-group">
                                                            <button type="submit" class="btn btn-style-3 btn-submit">Đặt hàng
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- Checkout Area End -->
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main content wrapper end -->
    </div>
@endsection --}}
@extends('frontend.layout.layout')
@push('mystyle')
    <style>
        .checkmark {
            color: #9ABC66;
            font-size: 100px;
            line-height: 200px;
            margin-left: 60px;
        }
    </style>
@endpush

@section('content')
    @php
        $title = session('lang') && session('lang') !== '1' ? 'Order Success' : 'Đặt Hàng Thành Công';
        $text =
            session('lang') && session('lang') !== '1'
                ? 'We have received your request. Please check your email !'
                : 'Chúng tôi đã nhận yêu cầu của bạn.  Vui lòng kiểm tra email !';
        $action = session('lang') && session('lang') !== '1' ? 'Continue shopping' : 'Tiếp tục mua hàng';
    @endphp
    <div class="main-content-wrapper">
        <div class="container">
            <div class="card" style="position: relative;">
                <div style="border-radius:200px; height:200px; width:200px; background: #F8FAF5; margin:15px auto;">
                    <i class="checkmark">✓</i>
                </div>
                <h2 class="text-center mt-2" style="text-align:center;">{{ $title }}</h2>
                <p class="text-center mt-2 mb-3" style="text-align:center;">{{ $text }}</p>
                <div style="display:flex; justify-content:center;margin-top:15px;">
                    <button style="padding:15px; width:250px;background-color:#003789;margin:auto;text-align:center;">
                        <a href="{{ route('homepage') }}" class="text-white" style="color:#fff;">{{ $action }}</a>
                    </button>
                </div>

            </div>
        </div>
    </div>
    @php
        session()->forget('myCart');
    @endphp
@endsection
