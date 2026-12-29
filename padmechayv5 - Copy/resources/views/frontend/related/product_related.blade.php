@if (isset($relatedProducts) && count($relatedProducts) > 0)
    <section class="related related-product" style="">
        <div class="container">
            <!-- Sec Title -->
            <div class="row">
                <div class="col-12 title-related" style="font-weight:700;">
                    <h2 style="font-size:37px;">Món ăn liên quan</h2>
                </div>
            </div>

            <div class="row" style="display:flex; padding:0 5%; flex-wrap:wrap; gap:1.85rem;">
                @foreach ($relatedProducts as $related_product)
                    @php
                        $url = product_link($related_product->product_id, $related_product->product_slug);
                        $list_image = json_decode($related_product->product_image);
                        $image = $list_image[0];
                        $name = $related_product->product_name;
                        $price = number_format($related_product->product_price, 0, ',', '.');
                        $price_sale = !empty($related_product->product_price_sale)
                            ? number_format($related_product->product_price_sale, 0, ',', '.')
                            : null;
                    @endphp
                    <a href="{{ $url }}" class="card item-product-related"
                        style="display: block; position: relative; width:30.5%;">
                        <div class="card-image">
                            <img width="100%" loading="lazy" src="{{ $image->image }}"
                                alt="{{ $image->alt }}" title="{{ $image->title }}" style="border-radius:12px;">
                        </div>
                        <div
                            style="position: absolute;bottom:0;left:0;color:#fff;font-size:21px;width:100%;
                       background: linear-gradient(rgba(255, 255, 255, 0) 0%, rgb(95, 92, 92) 100%);
                       padding:12px 0px;border-bottom-left-radius:20px;border-bottom-right-radius:20px;">
                            <div style="display: flex; justify-content:space-between; align-items:center;">
                                <div
                                    style="margin-left: 12px; @if (empty($price_sale)) margin-bottom:8px; @endif">
                                    {{ $name }}
                                </div>
                                @if (!empty($price_sale))
                                    <div style="margin-right: 12px;">
                                        <div style="text-decoration: line-through;color:#fff;margin-bottom:3px;">
                                            {{ $price }} đ</div>
                                        <div style="color:#ff5151;">{{ $price_sale }} đ</div>
                                    </div>
                                @else
                                    <div style="color:#ff5151;margin-right: 12px;">{{ $price }} đ</div>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach

            </div>
        </div>
    </section>
@endif
