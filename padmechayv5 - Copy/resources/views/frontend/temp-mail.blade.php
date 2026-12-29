<html>
    <head></head>
    <body>
        @php
            $data = $data['data'];
            $color_ = 'background-color: #1795cb; color: #fff;';
            $color_a = 'color: #1795cb;';
            $background_ = 'background-color: #732027;';
            $style_div = 'display:block; margin:0 auto; max-width:580px; padding: 10px 20px; background-color: #fff;';
            $style_footer = 'display:block; margin:0 auto; max-width:580px; padding: 10px 20px; background-color: #ecf0f1;';
        @endphp
        <table class="" style="{{$background_}}" width="100%" height="100%" valign="top" align="left">
           <tbody>
              <tr style="" valign="top" align="left">
                 <td class="" align="center" valign="top" style="">
                    <center style="width:100%">
                       <table class="" style="" width="100%" valign="top" align="inherit">
                          <tbody>
                             <tr>
                                <td style="padding: 20px;">
                                    <a href="{{$data['url']}}" title="{{$data['website_name']}}" alt="{{$data['website_name']}}" style="{{$color_a}} text-decoration: none;">
                                        <img class="" src="{{$data['website_logo']}}" alt="{{$data['website_name']}}" title="{{$data['website_name']}}" style="max-width:122px;width:122px;display:block;margin:0 auto;float:none;" width="">
                                    </a>
                                </td>
                             </tr>

                            @if($data['type_temp'] == 'order')
                                @php
                                    $cartContent = json_decode($data['order_content'],false);
                                    $payment = '';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="" style="{{$style_div}}">
                                            <p><b>Thông tin người nhận</b></p>
                                            <p style="margin: auto;">Họ tên: {{$data['order_customer']}}</p>
                                            <p style="margin: auto;">Địa chỉ: {{$data['order_address']}}</p>
                                            @if(!empty($data['order_phone']))
                                            <p style="margin: auto;">Số điện thoại: {{$data['order_phone']}}</p>
                                            @endif
                                            @if(!empty($data['order_email']))
                                            <p style="margin: auto;">Địa chỉ Email: {{$data['order_email']}}</p>
                                            @endif
                                            @if(!empty($data['order_note']))
                                            <p style="margin: auto;">Ghi chú: {{$data['order_note']}}</p>
                                            @endif
                                            <p style="margin: auto;">Phương thức thanh toán: @if($data['order_payment'] == 'COD') Thanh toán khi nhận hàng @else Đã thanh toán @endif </p>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="" style="{{$style_div}}">
                                            <p><b>Chi tiết đơn hàng</b></p>
                                            <table class="order_detail" cellspacing="0" cellpadding="0" border="0" style="width: 100%;">
                                                <thead>
                                                <tr style="{{$color_}} text-transform: uppercase; border: none;">
                                                    <th style="text-align: center; padding: 10px;">STT</th>
                                                    <th style="text-align: center; padding: 10px;">Hình ảnh</th>
                                                    <th style="text-align: center; padding: 10px;">Sản phẩm</th>
                                                    <th style="text-align: right; padding: 10px;">Giá</th>
                                                    <th style="text-align: right; padding: 10px;">Số lượng</th>
                                                    <th style="text-align: right; padding: 10px;">Tổng</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $totalItem = 0;
                                                        $totalBill = 0;
                                                        $stt = 0;
                                                    @endphp
                                                    @foreach($cartContent as $key => $item)
                                                        @php
                                                            $detail = $item->associatedModel;
                                                        //dd($item->id);
                                                            $stt++;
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
                                                            $price = $item->price;
                                                            $qty = $item->quantity;
                                                            $total_price = $qty*$price;
                                                            $totalItem += $qty;
                                                            $totalBill += $total_price;
                                                            $id = $item->id;
                                                        @endphp
                                                        <tr>
                                                            <td style="padding: 0 10px;">{{$stt}}</td>
                                                            <td style="text-align: center; padding: 10px;" width="100">
                                                                <a href="{{$data['url']}}" title="{{$data['website_name']}}" alt="{{$data['website_name']}}">
                                                                    <img src="{{$image}}" title="{{$name}}" alt="{{$name}}" style="max-width: 100%">
                                                                </a>
                                                            </td>
                                                            <td class="wide-column" style=" padding: 0 10px;">
                                                                <a href="{{$data['url'] . '/' . $url}}" title="{{$name}}" alt="{{$name}}" style="{{$color_a}} text-decoration: none;">{{ $name }}</a>
                                                                <div class="attribute-text-cart">
                                                                    @if(isset($attributeValue) && isset($attributeName))
                                                                        {{$attributeName}}: {{$attributeValue}}
                                                                    @endif
                                                                </div>

                                                                @if(isset($item->sidedishes))
                                                                    @foreach($item->sidedishes as $keyV => $value)
                                                                        @if(!empty($value))
                                                                        <p>
                                                                            <b>{{$keyV}}:</b>
                                                                            @foreach($value as $keyItemSide => $itemside)
                                                                                    {{$itemside->name}}
                                                                                    @if($itemside->price > 0)
                                                                                    : {{number_format($itemside->price)}}đ;
                                                                                    @endif
                                                                            @endforeach
                                                                        </p>
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            </td>
                                                            <td class="cart-product-price" style="text-align: right; padding: 0 10px;">
                                                                {{ number_format($price) }}đ
                                                            </td>
                                                            <td class="cart-product-price" style="text-align: right; padding: 0 10px;">
                                                                {{ $qty }}
                                                            </td>
                                                            <td class="cart-product-price" style="text-align: right; padding: 0 10px;">
                                                                {{ number_format($total_price) }}đ
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    <tr class="order-total">
                                                        <th colspan="5" style="text-align: right;">
                                                            <span class="text-right" style="text-align: right;">Tổng hoá đơn:</span>
                                                        </th>
                                                        <td style="text-align: right; padding: 0 10px;">
                                                            <span class="order-total-ammount">
                                                                <strong>{{number_format($totalBill)}}đ</strong>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endif

                            @if($data['type_temp'] == 'contact')
                             <tr style="" valign="top" align="left">
                                <td style="padding:16px 0;" valign="top" align="left">
                                   <div class="" style="{{$style_div}}">
                                      {!!$data['mess']!!}
                                   </div>
                                </td>
                             </tr>
                             @endif

                            @if($data['type_temp'] == 'forgotPass')
                             <tr style="" valign="top" align="left">
                                <td style="padding:16px 0;" valign="top" align="left">
                                   <div class="" style="{{$style_div}}">
                                      <h6 style="color:#172b4d;font-weight:normal;padding:0;margin:0;text-align:left;line-height:1.3;word-break:normal;font-size:20px;">Chào bạn: {{$data['name']}}!</h6>
                                      <p>Hệ thống cấp cho bạn mật khẩu tạm thời, hãy dùng nó để <a href="{{$data['url']}}/cms" style="color: #0079bf; text-decoration: none;" title="{{$data['website_name']}}" alt="{{$data['website_name']}}">Đăng nhập</a> ngay bây giờ</p>
                                      <p style="margin-bottom: 0;"><b>{{$data['passNew']}}</b></p>
                                   </div>
                                </td>
                             </tr>
                             @endif
                             <tr>
                                <td>
                                   <div class="" style="{{$style_footer}}">
                                      <table width="100%" class="" style="">
                                         <tbody>
                                            <tr style="">
                                               <td class="" style="font-size: 12px;line-height:15px;" valign="top" align="center">
                                                    <p style="margin: 5px 0;"><b>{{$data['website_name']}}</b></p>
                                                    <p style="margin: 5px 0;">{{$data['address']}}</p>
                                                    <p style="margin: 5px 0;">Email: {{$data['email_address']}}</p>
                                                    <p style="margin: 5px 0;">Website: <a href="{{$data['url']}}" style="{{$color_a}} text-decoration: none;" title="{{$data['website_name']}}" alt="{{$data['website_name']}}">{{$data['url']}}</a></p>
                                               </td>
                                            </tr>
                                         </tbody>
                                      </table>
                                   </div>
                                </td>
                             </tr>
                          </tbody>
                       </table>
                    </center>
                 </td>
              </tr>
           </tbody>
        </table>
    </body>
</html>
