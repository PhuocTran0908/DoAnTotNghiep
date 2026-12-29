@php
    $module = \App\Models\Cms_module::getModule(__ID);
@endphp
@if(!empty($module))
    @php
        $metadata = json_decode($module->module_metadata,false);
        $media = json_decode($metadata->cta_media);
        $name = $metadata->cta_name_product;
        $rate = $metadata->cta_rate;
        $quantity = $metadata->cta_product_rest;
        $sold = $metadata->cta_price_sold;
        $price = number_format($metadata->cta_price);
        $price_sale = (!empty($metadata->cta_price_sale)) ? number_format($metadata->cta_price_sale) : '';
        $id = $metadata->import_from_product;
        $title_button = $module->module_title_button;
        $icon_button = $module->module_icon_button;
        $url_button = $module->module_url_button;
        $info = \App\Models\Cms_config::contact();
    @endphp
    @push('myscript')
        <script>
            // Set the date we're counting down to
            let day = {{($metadata->cta_day != '') ? $metadata->cta_day : 0}};
            let hour = {{($metadata->cta_hour != '') ? $metadata->cta_hour : 0}};
            let minute = {{($metadata->cta_minute != '') ? $metadata->cta_minute : 0}};
            let second = {{($metadata->cta_second != '') ? $metadata->cta_second : 0}};
            let countDownDate = new Date().getTime();
            let bonusTime = day * (1000 * 60 * 60 * 24) + hour * (1000 * 60 * 60) + minute * (1000 * 60) + second * 1000;
            // Update the count down every 1 second
            let x = setInterval(function () {
                // Get today's date and time
                let now = new Date().getTime();

                // Find the distance between now and the count down date
                let distance = countDownDate + bonusTime - now;

                // Time calculations for days, hours, minutes and seconds
                let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);
          
                if(days != 0)
                {
                    $('._date').text(days + ' d');
                }
                else{
                    $('._date').remove();
                }
                
                $('._hour').text(hours + " h")
                $('._minute').text(minutes + " m")
                $('._second').text(seconds + " s")
                
                if (distance < 0) {
                    $('.flash-sale-countdown').html('Hết thời hạn khuyến mãi');
                }
            }, 1000);
        </script>
    @endpush
    <section class="mirora-single-product" id="product-detail-block-{{$module->module_id}}" data-module="{{$module->module_id}}"
             @if(!empty($module->module_background_color)) style="background-color: {{$module->module_background_color}} !important;" @endif>
        <div class="container">
            <div class="_head">
                @if(!empty($module->module_title))
                    <h2 class="h2 text-uppercase font-weight-bold">{{$module->module_title}}</h2>
                @endif
                <div class="desc">
                    {!! $module->module_description !!}
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <!-- Tab Content Start -->
                    <div class="tab-content product-details-thumb-large" id="myTabContent-3">
                        @if(!empty($media))
                            @foreach($media as $key => $image)
                                @if(!empty($image) && !empty($image->image))
                                    <div class="tab-pane fade text-center @if($key==0) show active @endif"
                                         id="product-large-{{$key}}">
                                        <div class="product-details-img easyzoom">
                                            <a class="popup-btn"
                                               href="{{$image->image ?? get_url_no_image('900x900')}}">
                                                <img src="{{$image->image ?? get_url_no_image('900x900')}}"
                                                     alt="{{$image->alt ?? ''}}" title="{{$image->title ?? ''}}">
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <!-- Tab Content End -->
                    <!-- Product Thumbnail Carousel Start -->
                    <div class="product-details-thumbnail">
                        <div class="thumb-menu product-details-thumb-menu nav-vertical-center"
                             id="thumbmenu-horizontal">
                            @if(!empty($media))
                                @foreach($media as $key => $image)
                                    @if(!empty($image) && !empty($image->image))
                                        <div class="thumb-menu-item">
                                            <a href="#product-large-{{$key}}" data-toggle="tab"
                                               class="nav-link @if($key==0) active @endif">
                                                <img src="{{$image->image ?? get_url_no_image('450x450')}}"
                                                     alt="{{$image->alt ?? ''}}"
                                                     title="{{$image->title ?? ''}}">
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <!-- Product Thumbnail Carousel End -->
                </div>
                <div class="col-lg-6">
                    <!-- Single Product Content Start -->
                    <div class="product-details-content">
                        <div class="product-details-top">
                            <h2 class="product-details-name">{{$name}}</h2>
                            <div class="ratings-wrap">
                                <div class="ratings">
                                    @for($i =0;$i<5;$i++)
                                        <i class="fa fa-star @if($i<$rate) rated @endif"></i>
                                    @endfor
                                </div>
                            </div>
                            <div class="product-brief">
                                {!! $metadata->cta_description !!}
                            </div>
                            <div class="product-details-price-wrapper">
                                @if($price > 0)
                                    <div class="cta-zone mb--10 mt--20">
                                        @if(!empty($price_sale))
                                            <div class="flash-sale-price"><span>{{$price_sale}} ₫</span>
                                                <div class="sale"><span class="list-price">{{$price}} ₫</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flash-sale-price"><span>{{$price}} ₫</span>
                                            </div>
                                        @endif

                                        <div class="flash-sale-countdown"><span>Kết thúc sau</span>
                                            <div class="time">
                                                <span class="colon _date">05</span>
                                                <span class="colon _hour">05</span>
                                                <span class="colon _minute">32</span>
                                                <span class="_second">32</span>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                            </div>
                            @if($quantity > 0)
                                <div class="product-details-bottom">
                                    <div class="block-cta-meta d-flex justify-content-between mt-3 mb-3">
                                        <div class="product-details-availability"><i
                                                class="fa fa-check-circle"></i>Còn <span
                                                id="text-quantity">{{$quantity}}</span> sản phẩm trong kho
                                            hàng.
                                        </div>
                                        <div class="status">Đã bán {{$sold}}</div>
                                    </div>
                                </div>
                                <div class="product-details-action-wrapper mb--20">
                                    <div class="product-details-action-top align-items-center mb--20">
                                        @if(!empty($title_button))
                                            <a href="{{$url_button}}" class='btn btn-medium btn-style-2'>
                                                {!! $icon_button !!} {{$title_button}}
                                            </a>
                                        @else
                                            @if($price > 0)
                                                <div class="quantity quantity-custom">
                                                    <span>Số lượng: </span>
                                                    <input type="number" class="quantity-input" name="qty" id="pro_qty"
                                                           value="1" min="1">
                                                </div>
                                                <button type="button" data-id="{{$id}}" data-qty="1"
                                                        class="btn btn-medium btn-style-2 add-to-cart">
                                                    Thêm vào giỏ hàng
                                                </button>
                                                <button type="button" data-id="{{$id}}" data-type="buynow"
                                                        data-qty="1"
                                                        class="ml-2 btn btn-medium add-to-cart">
                                                    Mua ngay
                                                </button>
                                            @else
                                                @php
                                                    if (!empty($info)){
                                                        $info = json_decode($info->value);
                                                    }
                                                @endphp
                                                @if(!empty($info->phone_number))
                                                    <a class=" btn btn-medium btn-style-2"
                                                       href="tel:{{$info->phone_number}}">
                                                        Liên hệ: {{$info->phone_number}}
                                                    </a>
                                                @endif
                                            @endif

                                        @endif
                                    </div>
                                </div>
                        </div>
                        @endif
                        <div class="social__sharing mb--30">
                            <ul class="social social-round">
                                <li class="social__item">
                                    <iframe
                                        src="https://www.facebook.com/plugins/share_button.php?href={{urlencode(url()->current())}}&layout=button_count&size=small&appId=242142420396341&width=119&height=20"
                                        width="119" height="20" style="border:none;overflow:hidden"
                                        scrolling="no" frameborder="0" allowTransparency="true"
                                        allow="encrypted-media"></iframe>
                                </li>
                                <li class="social__item">
                                    <div class="zalo-share-button" data-href="{{url()->current()}}"
                                         data-oaid="579745863508352884" data-layout="1"
                                         data-color="blue"
                                         data-customize=false></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

