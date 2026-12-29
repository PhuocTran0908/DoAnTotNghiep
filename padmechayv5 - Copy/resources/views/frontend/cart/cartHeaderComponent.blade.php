@php
    $totalBill = 0;
    $cartProduct = session('myCart');
@endphp
@if (!empty($cartProduct) && count($cartProduct) > 0)
    <div style="padding:12px; background:#fff;border-radius:12px;">
        <div style="max-height: 520px; overflow-y:auto;">
            @foreach (session('myCart') as $cartItem)
                @php
                    $totalBill += $cartItem['price'] * $cartItem['quantity'];
                    $url = product_link($cartItem['id'], $cartItem['associatedModel']->product_slug);
                @endphp
                <a class="card" style="display: block;position: relative; margin-bottom:15px;width:220px !important;">
                    <div class="card-image">
                        <img width="220px" loading="lazy" style="border-radius:12px;" style="width:220px !important;"
                            onclick="window.location.href = '{{ $url }}'"
                            src="{{ json_decode($cartItem['associatedModel']->product_image)[0]->image }}">
                        <span data-id="{{ $cartItem['id'] }}" onclick="removeHeaderItem({{ $cartItem['id'] }})"
                            style="font-size: 17px; cursor: pointer; color:#f20404;position: absolute;top: -15px; right: 8px;">
                            <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                                style="width:22px !important;" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <circle opacity="0.5" cx="12" cy="12" r="10" stroke="#ff5151"
                                        stroke-width="1.5"></circle>
                                    <path d="M14.5 9.50002L9.5 14.5M9.49998 9.5L14.5 14.5" stroke="#ff5151"
                                        stroke-width="1.5" stroke-linecap="round"></path>
                                </g>
                            </svg>
                        </span>
                    </div>
                    <div
                        style="position: absolute;bottom:0;left:0;color:#fff;font-size:21px;width:100%;
                        background: linear-gradient(rgba(255, 255, 255, 0) 0%, rgb(71, 71, 71) 100%);
                        padding:12px 0px;border-bottom-left-radius:20px;border-bottom-right-radius:20px;">
                        <div style="display: flex; justify-content:space-between; align-items:center;">
                            <div style="margin-left: 12px; margin-bottom:8px;font-size:16px;">
                                {{ $cartItem['name'] }}
                                <div>
                                    x {{ $cartItem['quantity'] }}
                                </div>
                            </div>
                            <div style="color:#f63333; margin-right: 12px;font-size:16px;font-weight:600;">
                                {{ number_format($cartItem['price'], 0, '', ',') }} đ</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        <div style="text-align:end;">
            <span>Tổng tiền: <span style="color:#ee4d44"> {{ number_format($totalBill, 0, '', ',') }}đ</span></span>
        </div>
    </div>
@endif
