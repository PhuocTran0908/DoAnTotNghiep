@php
    $svg_start_is =
        '<svg xmlns="http://www.w3.org/2000/svg" class="start-product-svg" width="20" height="20" viewBox="0 0 32 32"><path fill="#FDD835" fill-rule="evenodd" stroke="#FFB500" stroke-width="1.5" d="M16 1.695l-4.204 8.518-9.401 1.366 6.802 6.631-1.605 9.363L16 23.153l8.408 4.42-1.605-9.363 6.802-6.63-9.4-1.367L16 1.695z"></path></svg>';
    $svg_start =
        '<svg xmlns="http://www.w3.org/2000/svg" class="start-product-svg" width="20" height="20" viewBox="0 0 32 32"><path fill="none" fill-rule="evenodd" stroke="#FFB500" stroke-width="1.5" d="M16 1.695l-4.204 8.518-9.401 1.366 6.802 6.631-1.605 9.363L16 23.153l8.408 4.42-1.605-9.363 6.802-6.63-9.4-1.367L16 1.695z"></path></svg>';
    $svg_eye =
        '<span class="flex eye"><svg class="eye-svg" xmlns="http://www.w3.org/2000/svg" height="512pt" viewBox="0 -131 512.00026 512" width="512pt"><path d="m509.769531 115.890625c-92.234375-98.390625-196.074219-134.390625-308.625-107.007813-88.34375 21.496094-157.425781 76.5625-190.742187 107.472657-12.476563 11.578125-13.90625 30.238281-3.332032 43.410156 9.992188 12.4375 27.992188 16.449219 42.753907 9.546875l10.78125-5.035156c65.5 57.421875 133.546875 86.453125 202.558593 86.453125 4.566407 0 9.152344-.125 13.726563-.382813 112.5625-6.269531 185.78125-86.90625 188.84375-90.335937 3.035156-3.398438 2.734375-8.609375-.660156-11.644531-3.382813-3.019532-8.617188-2.742188-11.644531.660156-.703126.789062-71.660157 78.957031-177.453126 84.851562-70.546874 3.914063-140.75-24.835937-208.449218-85.5-2.449219-2.210937-6.007813-2.726562-8.988282-1.332031l-15.6875 7.320313c-7.980468 3.710937-17.628906 1.660156-22.925781-4.925782-5.171875-6.449218-4.460937-15.277344 1.707031-20.996094 59.882813-55.566406 271.203126-219.859374 476.109376-1.273437 3.109374 3.328125 8.339843 3.496094 11.652343.375 3.320313-3.113281 3.492188-8.332031.375-11.65625zm0 0"></path><path d="m446.324219 133.898438c2.078125 0 4.164062-.78125 5.765625-2.351563 3.253906-3.183594 3.3125-8.402344.128906-11.660156-45.042969-46.050781-90.726562-70.246094-134.222656-80.414063-40.734375-11.238281-83.175782-9.359375-126.734375 5.574219-76.691407 23.277344-129.566407 73.703125-130.582031 74.699219-3.265626 3.183594-3.328126 8.394531-.144532 11.65625 3.195313 3.277344 8.414063 3.320312 11.660156.15625.398438-.394532 34.328126-32.953125 86.160157-56.855469-3.738281 11.082031-5.871094 22.699219-5.871094 34.457031 0 59.542969 48.449219 107.988282 107.996094 107.988282s107.992187-48.445313 107.992187-107.988282c0-12.433594-2.21875-24.753906-6.429687-36.425781 27.179687 13.621094 53.355469 33.09375 78.386719 58.683594 1.617187 1.652343 3.753906 2.480469 5.894531 2.480469zm-185.84375 65.1875c-49.582031 0-89.921875-40.34375-89.921875-89.925782 0-14.101562 3.34375-28.074218 9.695312-40.609375 18.730469-7.914062 37.222656-13.183593 55.445313-15.9375-9.777344 4.316407-18.265625 11-24.617188 19.441407 11.347657.046874 20.535157 9.25 20.535157 20.609374 0 11.386719-9.230469 20.617188-20.617188 20.617188-4.660156 0-8.910156-1.605469-12.363281-4.210938 0 .027344-.003907.058594-.003907.085938 0 34.160156 27.6875 61.847656 61.847657 61.847656 34.15625 0 61.847656-27.6875 61.847656-61.847656 0-26.667969-16.910156-49.324219-40.566406-58.007812 19.632812 1.835937 38.855469 6.839843 57.609375 15.023437 7.222656 13.21875 11.03125 28.019531 11.03125 42.984375 0 49.585938-40.335938 89.929688-89.921875 89.929688zm0 0"></path></svg></span>';

    $list_thumbnail = json_decode($product->product_thumbnail);
    $thumbnail = null;
    if (!empty($list_thumbnail) && count($list_thumbnail) > 0) {
        $thumbnail = $list_thumbnail[0];
    }
    $list_image = json_decode($product->product_image);
    $image = $list_image[0];
    $url = product_link($product->product_id, $product->product_slug);
    $name = $product->product_name;
    $price = number_format($product->product_price, 0, ',', '.');
    $price_sale = !empty($product->product_price_sale)
        ? number_format($product->product_price_sale, 0, ',', '.')
        : null;
    $percent_sale = 0;
    if (!empty($product->product_price_sale)) {
        $percent_sale = round((1 - $product->product_price_sale / $product->product_price) * 100, 2);
    }
    $rate = $product->product_rate ?? 5;
    $sapo = strip_tags($product->product_sapo);
    $id = $product->product_id;
    $brief = strip_tags($product->product_brief);
    $quantity = $product->product_quantity;
    $view = $product->product_view ?? rand(100, 500);
    $sold = $product->product_sold ?? rand(100, 200);
    $badge = $htmlBadge = null;

    $childProducts = $product->childProducts ?? null;
    $arrpriceChild = $product->arrpriceChild ?? null;

    //$attribute = null;
    if (!empty($childProducts)) {
        //$attribute = \App\Models\Cms_product_attribute_value::getAttributeByProductId($id);
    }

    $check_price = $product->product_price;
    $check_pricesale = $product->product_price_sale;
    $checkDate_end = '';
    $isNow = strtotime(now());

    if (!empty($childProducts) && count($childProducts) > 0) {
        $hover_mirona = '';
        $hover_image = 'show-desc';
        if (count($childProducts) == 1) {
            $check_price = $childProducts[0]->product_price;
            $checkDate_end = strtotime($childProducts[0]->end_date_sale);
            $check_pricesale = $childProducts[0]->product_price_sale;
            $price = number_format($childProducts[0]->product_price, 0, ',', '.');
            $price_sale = number_format($childProducts[0]->product_price_sale, 0, ',', '.');
            if (!empty($childProducts[0]->product_price_sale)) {
                $percent_sale = round(
                    (1 - $childProducts[0]->product_price_sale / $childProducts[0]->product_price) * 100,
                    2,
                );
            }
        }
    } else {
        $price = number_format($product->product_price, 0, ',', '.');
    }

    if (isset($_GET['db_pro'])) {
        dd($checkDate_end);
        dd($product);
    }
@endphp

<a href="{{ $url }}" title="{{ $name }}" class="card" style="display: block;position: relative;">
    <div style="position: absolute; right:35px; top:-20px;">
        @if ($product->isNew)
            <div class="label"
                style="position:relative;z-index:999; width: 60px; height:25px; top:30px;left:32px; background-image: url(../assets/frontend/image/label-2.png);background-repeat: no-repeat;">
                <span
                    style="position: absolute;top: 1px; left: 15px; color: #ffff;font-size: 12px; font-weight: 600;">New</span>
            </div>
        @endif

        @if ($product->isOrder)
            <div class="label"
                style="position:relative;z-index:999; width: 60px; height:25px; top:30px;left:32px; background-image: url(../assets/frontend/image/label-2.png);background-repeat: no-repeat;">
                <span
                    style="position: absolute;top: 1px; left: 10px; color: #ffff;font-size: 12px; font-weight: 600;">Orders</span>
            </div>
        @endif

        @if ($product->isTry)
            <div class="label"
                style="position:relative;z-index:999; width: 60px; height:25px; top:30px;left:32px; background-image: url(../assets/frontend/image/label-2.png);background-repeat: no-repeat;">
                <span
                    style="position: absolute;top: 1px; left: 15px; color: #ffff;font-size: 12px; font-weight: 600;">Try</span>
            </div>
        @endif

        @if ($product->isSignature)
            <div class="label"
                style="position:relative;z-index:999; width: 60px; height:25px; top:30px;left:32px; background-image: url(../assets/frontend/image/label-2.png);background-repeat: no-repeat;">
                <span
                    style="position: absolute;top: 1px; left: 10px; color: #ffff;font-size: 12px; font-weight: 600;">Special</span>
            </div>
        @endif
    </div>

    <div class="card-image">
        <img width="272px" height="200px" loading="lazy" src="{{ $image->image }}" alt="{{ $image->alt }}"
            title="{{ $image->title }}">
        <input type="hidden" class="quantity-input" name="qty" style="padding:5px;border-radius:10px;"
            id="pro_qty" value="1" min="1" max="">
        <div style="position: relative; bottom: 65px; left: 20px;" class="add-to-cart"
            data-id="{{ $product->product_id }}" data-qty="1" onclick="event.preventDefault()">
            <svg width="35px" height="35px" viewBox="-10.8 -10.8 45.60 45.60" fill="none" id="add-cart-svg-slider"
                xmlns="http://www.w3.org/2000/svg" stroke="#ffff" transform="rotate(0)">
                <g id="SVGRepo_bgCarrier" stroke-width="0" transform="translate(0,0), scale(1)">
                    <rect x="-10.8" y="-10.8" width="45.60" height="45.60" rx="22.8" fill="#e20013"
                        strokewidth="0"></rect>
                </g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC"
                    stroke-width="0.8160000000000001"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M21 5L19 12H7.37671M20 16H8L6 3H3M16 5.5H13.5M13.5 5.5H11M13.5 5.5V8M13.5 5.5V3M9 20C9 20.5523 8.55228 21 8 21C7.44772 21 7 20.5523 7 20C7 19.4477 7.44772 19 8 19C8.55228 19 9 19.4477 9 20ZM20 20C20 20.5523 19.5523 21 19 21C18.4477 21 18 20.5523 18 20C18 19.4477 18.4477 19 19 19C19.5523 19 20 19.4477 20 20Z"
                        stroke="#ffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </g>
            </svg>
        </div>
    </div>
    <div
        style="position: relative;bottom:0;left:0;color:#fff;font-size:21px;width:100%;
       padding:12px 0px;border-bottom-left-radius:20px;border-bottom-right-radius:20px;">
        <div style="display: flex; justify-content:space-between; align-items:center;">
            <div id="text-dish-title"
                style="margin-left: 12px;font-weight:600;color:#000;width:67%;line-height:1.2; @if (empty($price_sale)) margin-bottom:8px; @endif">
                {{ $name }}
            </div>
            @if (!empty($price_sale))
                <div style="margin-right: 12px;">
                    <div
                        style="text-decoration: line-through;color:#fff;margin-bottom:5px;font-family:IBM Plex Sans !important;color:#000;opacity:0.68;">
                        {{ $price }} đ</div>
                    <div style="color:#f32121;font-family:IBM Plex Sans !important;font-weight:600;">{{ $price_sale }}
                        đ</div>
                </div>
            @else
                <div style="color:#f32121;font-family:IBM Plex Sans !important;margin-right: 12px;font-weight:600;">
                    {{ $price }} </div>
            @endif
        </div>
    </div>
</a>
