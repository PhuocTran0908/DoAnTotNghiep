<?php

namespace App\Http\Controllers\Frontend;

use App;
use App\Http\Controllers\Controller;
use App\Models\Cms_order;
use App\Models\Cms_domain;
use App\Models\Cms_module;
use App\Models\Cms_products;
use App\Models\Cms_cart;
use Darryldecode\Cart\Cart;
use Illuminate\Support\Facades\DB;
use App\Models\Cms_config;
use Session;
use Mail;
use App\Models\frontend\CheckOutV3;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\frontend\alepay\Alepay;
use App\Models\frontend\alepay\Utils\AlepayUtils;
use BaconQrCode;
use Illuminate\Support\Facades\Storage;
use App\Helper;

class CartController extends Controller
{
    private $methods = [
        'cod'                   => 'Thanh toán khi giao hàng',
        'Visa/Master/JCB'       => 'Visa/Master/JCB',
        'ATM_ONLINE'            => 'Thanh toán bằng thẻ ATM',
        'IB_ONLINE'             => 'Thanh toán bằng Internet Banking',
        'QRCODE'                => 'Thanh toán bằng QRCode',
        'VAY_MUON'              => 'Thanh toán qua Lendmo.vn',
        'TRA_GOP'               => 'Thanh toán trả góp'
    ];

    public function __construct() {}

    public function genderHtml(Request $request)
    {
        if ($request->ajax()) {
            return view('frontend.cart.cartHeaderComponent');
        }
        abort(404);
    }

    public function addToCart(Request $request)
    {
        if ($request->ajax()) {
            $idProduct = $request->id;
            $qty = $request->qty;
            $isChild = $request->isChild;
            $product = Cms_products::getOne($idProduct);
            if ($isChild === 'true') {
                $cond = [
                    'cms_products_child.product_child_id' => $idProduct
                ];
                $product = DB::table('cms_products_child')->where($cond)
                    ->join('cms_product_attribute_value', 'cms_product_attribute_value.child_product_id', '=', 'cms_products_child.product_child_id')
                    ->join('cms_product_attributes', 'cms_product_attributes.attribute_id', '=', 'cms_product_attribute_value.attribute_id')
                    ->first();
            }
            $array = [
                'id' => $idProduct,
                'name' => $product->product_name,
                'price' => (!empty($product->product_price_sale)) ? $product->product_price_sale : $product->product_price,
                'quantity' => $qty,
                'associatedModel' => $product
            ];
            if (session()->exists('myCart')) {
                $cartContent = session()->get('myCart');
                $key = array_search($idProduct, array_column($cartContent, 'id'));
                if (is_numeric($key)) {
                    $cartContent[$key]['quantity']++;
                    session()->put('myCart', $cartContent);
                } else {
                    session()->push('myCart', $array);
                }
            } else {
                session()->push('myCart', $array);
            }
            return response()->json([
                'numberTotal' => count(session()->get('myCart')),
                'success' => true
            ]);
        }
        abort(404);
    }

    public function remove(Request $request)
    {
        if ($request->ajax()) {
            session()->forget('myCart');
            session()->flush();
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }

    public function removeItem(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $cartContent = session()->get('myCart');
            $key = array_search($id, array_column($cartContent, 'id'));
            if (is_numeric($key)) {
                $cartContent = array_values($cartContent);
                unset($cartContent[$key]);
            }
            session()->put('myCart', $cartContent);
            return response()->json([
                'success' => true,
                'numberTotal' => count(session()->get('myCart')),
            ]);
        }
        abort(404);
    }

    public function updateCart(Request $request)
    {
        if ($request->ajax()) {

            $type = $request->type;
            $id = $request->id;
            $cartContent = session()->get('myCart');
            $totalBill = 0;

            $key = array_search($id, array_column($cartContent, 'id'));
            if (is_numeric($key)) {
                if ($type === "minus") {
                    if ($cartContent[$key]['quantity'] > 1) {
                        $cartContent[$key]['quantity']--;
                    }
                } elseif ($type === "plus") {
                    $cartContent[$key]['quantity']++;
                } else {
                    return response()->json([
                        'success' => false
                    ]);
                }
                session()->put('myCart', $cartContent);

                foreach ($cartContent as $cartItem) {
                    $totalBill += $cartItem['price'] * $cartItem['quantity'];
                }

                return response()->json([
                    'success' => true,
                    'totalBill' => $totalBill

                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
    }

    public function showCart()
    {
        $cart = session('myCart');
        $cartPrice = session('myCartPrice');
        $cartDomain = session('myCartDomain');

        return view('frontend.cart', compact('cart', 'cartPrice', 'cartDomain'));
    }

    public function showCheckOut()
    {
        $cart = session('myCart');
        if (empty($cart) && empty(session('message'))) {
            return redirect()->route('homepage');
        }
        // return view('frontend.checkout', compact('cart'));

        return view('frontend.checkout');
    }

    private function renderCodeOrder()
    {
        // CMS+day+year+hour+second+milisecond
        $day = date('d', time());
        $year = date('y', time());
        $hour = date('h', time());
        $second = date('i', time());
        $milisecond = date('s', time());
        $string = 'CMS';
        return 'SEVQR' . $string . $day . $year . $hour . $second . $milisecond;
    }

    public function postCheckOutOld(Request $request)
    {
        $cart = session('myCart');
        if (empty($cart)) {
            abort(404);
        }
        $array = $request->except('_token');
        $array['order_code'] = $this->renderCodeOrder();
        $array['order_content'] = json_encode($cart);
        $check = Cms_order::create($array);
        if ($check->exists) {
            session()->forget('myCart');
            $message = [
                'success' => true,
                'data' => $array
            ];
            $request->session()->flash('message', $message);
            return redirect()->route('checkout');
        }
        return redirect()->route('homepage');
    }

    public function postCheckOut(Request $request)
    {

        $data = $request->all();
        $order_type = $data['order_type'];

        if ($order_type == 1) {
            $carts = session('myCart');
        }

        if ($order_type == 2) {
            $carts = session('myCartPrice');
        }

        if ($order_type == 3) {
            $carts = session('myCartDomain');
        }

        //dd($order_type);
        if (empty($carts)) {
            abort(404);
        }

        $array = $request->except('_token');
        $array['order_code'] = $this->renderCodeOrder();
        $array['order_content'] = json_encode($carts);

        $host = $request->getSchemeAndHttpHost();
        $count_item_cart = 0;
        foreach ($carts as $key => $carts) {
            $count_item_cart += (int) $carts['quantity'];
        }

        //payon

        $data_order = [
            'agency_id' => null,
            'code_cart' => time(),
            'name' => $request->order_customer,
            'email' => $request->order_email,
            'phone' => $request->order_phone,
            'address' => $request->order_address,
            'province' => $request->order_province,
            'country' => $request->order_country,
            'currency' => 'vnd', //$request->currency,
            'note' => $request->order_note,
            'pay_method' => $request->order_payment,
            'bankcode' => $request->bankcode,
            'image_qr_code' => '',
            'total_price_cart' => $request->total_price_form,
            'data_cart' => serialize($carts),
            'order_status' => 0,
            'status' => 1
        ];

        session()->put('data_order', $data_order);
        session()->put('host', $host);
        session()->put('request_name', $request->name);
        session()->put('request_email', $request->email);
        session()->put('infor_customer', $request->all());

        //trường hợp chọn thanh toán online 
        if ($data_order['pay_method'] != "cod") {
            //return $request->all();
            $message = $this->success($request);
            $orderCode = $message['data']['order_code'];
            $orderTotalPrice = $request->total_price_form;
            $orderStatus = $message['data']['order_status'] == 2 ? 'Pending' : 'Cod';
            $qrUrl = 'https://qr.sepay.vn/img?' . http_build_query([
                'bank' => env('SEPAY_BANK_CODE'),
                'acc' => env('SEPAY_ACCOUNT_NUMBER'),
                'template' => 'compact',
                'amount' => $request->total_price_form,
                'des' => $orderCode,
            ]);

            return view('frontend.payment', compact('orderCode', 'orderTotalPrice', 'orderStatus', 'qrUrl'));
        } else {
            $request->payment = 'COD';

            //dd(session()->get('infor_customer'));
            $message = $this->success($request);

            if ($message['redirect'] == 'checkout') {
                return redirect()->route($message['redirect']);
                //$request->session()->flash('message', $message);
            } else {
                return redirect()->route($message['redirect']);
            }
        }
    }

    public function successOld()
    {
        $data = new Collection();
        $carts = session('myCart');

        $array = []; //$request->except('_token');
        $array['order_code'] = $this->renderCodeOrder();
        $array['order_content'] = json_encode($carts);

        $check = Cms_order::create($array);

        //cập nhật lại số lượng sản phẩm còn lại trong admin
        foreach ($carts as $key => $element) {
            $product_update = Cms_products::find($element['id']);
            $data_quantity = [
                'product_quantity' => (int)$product_update->product_quantity - (int)$element['quantity']
            ];
            $product_update->update($data_quantity);
        }

        if ($check->exists) {
            session()->forget('myCart');
            $message = [
                'success' => true,
                'data' => $array
            ];
            $request->session()->flash('message', $message);
            return redirect()->route('checkout');
        }
        return redirect()->route('homepage');
    }

    public function success($request)
    {
        $data = new Collection();
        $orderType = $request->order_type;
        $carts = session('myCart');

        if ($orderType == 2) {
            $carts = session('myCartPrice');
        }

        if ($orderType == 3) {
            $carts = session('myCartDomain');
        }

        $data_order = session('data_order');
        $array = $request->except('_token');
        $array['order_code'] = $this->renderCodeOrder();
        $array['order_content'] = json_encode($carts);
        $array['total_amount'] = $request->total_price_form;
        unset($array['total_price_form']);

        if ($request->order_email != '') {
            $config['email_manager'] = $config['email_smtp'] = '';
            $config['logo_header'] = $config['name_website'] = '';
            $config_contact['address'] = $config_contact['email_address'] = $config_contact['phone_number'] = '';

            if (!empty(Cms_config::overview())) {
                $config = json_decode(Cms_config::overview()->value, true);
            }
            if (!empty(Cms_config::contact())) {
                $config_contact = json_decode(Cms_config::contact()->value, true);
            }

            $dataMail = [
                'website_logo' => $config['logo_header'],
                'website_name' => $config['name_website'],
                'address' => $config_contact['address'],
                'email_address' => $config_contact['email_address'],
                'phone_number' => $config_contact['phone_number'],
                'order_customer' => $request->order_customer,
                'order_address' => $request->order_address,
                'order_phone' => $request->order_phone,
                'order_email' => $request->order_email,
                'order_note' => $request->order_note,
                'order_payment' => $request->payment,
                'order_content' => json_encode($carts),
                'url' => App::make('url')->to('/'),
                'type_temp' => 'order'
            ];

            $config['logo_header'];
            $titleFrom = $config['name_website'];

            $mailTo = $request->order_email;
            $titleTo = 'Đặt hàng thành công';

            $config_mail['mail_username'] = $config['email_manager'];
            $config_mail['mail_password'] = $config['email_smtp'];
            //dd($array);
        }

        if ($request->order_payment == "IB_ONLINE") {
            $array['order_status'] = 2;
        } else {
            $array['order_status'] = 1;
            if (!empty($config['email_manager']) && !empty($config['email_smtp'])) {
                // Gửi mail 
                sendmailCustom('frontend.temp-mail', $config_mail, $titleFrom, $mailTo, $titleTo, $dataMail);
                sendmailCustom('frontend.temp-mail', $config_mail, $titleFrom, $config_mail['mail_username'], 'Bạn có đơn hàng mới', $dataMail);
            }
        }
        $check = Cms_order::create($array);


        //cập nhật lại số lượng sản phẩm còn lại trong admin

        if ($orderType == 1 || $orderType == 2) //sp, dịch vụ
        {
            foreach ($carts as $key => $element) {
                $product_update = Cms_products::find($element['id']);
                if (!empty($product_update->product_quantity)) {
                    $data_quantity = [
                        'product_quantity' => (int)$product_update->product_quantity - (int)$element['quantity']
                    ];
                    $product_update->update($data_quantity);
                }
            }
        }

        if ($check->exists) {

            if (!empty(session('myCart')) || !empty(session('myCartPrice')) || !empty(session('myCartDomain'))) {
                $redirect = 'checkout';
            } else {
                $redirect = 'checkout';
            }

            // if ($orderType == 1) {
            //     session()->forget('myCart');
            // }

            if ($orderType == 2) {
                session()->forget('myCartPrice');
            }

            if ($orderType == 3) {
                session()->forget('myCartDomain');
            }

            $message = [
                'success' => true,
                'data' => $array,
                'redirect' => $redirect
            ];

            return $message;
        }
    }

    public function addPriceToCart(Request $request)
    {
        if ($request->ajax()) {
            $idModule = $request->id;
            $key = $request->key;

            $module = Cms_module::where('module_id', $idModule)->first();
            $metadata = json_decode($module->module_metadata, false);

            if (!empty($metadata)) {
                $arrData = json_decode($metadata, false);

                if (!empty($arrData)) {
                    if (!empty($arrData[$key]->price)) {
                        $array = [
                            'id' => $idModule,
                            'key' => $key,
                            'title' => $module->module_name,
                            'name' => $arrData[$key]->name,
                            'price' => $arrData[$key]->price,
                            'quantity' => 1,
                            'image' => (!empty($arrData[$key]->image)) ? $arrData[$key]->image : ''
                        ];
                        if (session()->exists('myCartPrice')) {
                            $cartContent = session()->get('myCartPrice');
                            $key_sr = array_search($key, array_column($cartContent, 'key'));
                            if (is_numeric($key_sr)) {
                                //$cartContent[$key_sr]['quantity']++;
                                session()->put('myCartPrice', $cartContent);
                            } else {
                                session()->push('myCartPrice', $array);
                            }
                        } else {
                            session()->push('myCartPrice', $array);
                        }
                        // dd(session()->get('myCartPrice'));
                        return response()->json([
                            'success' => true
                        ]);
                    }
                }
            }
        }
        abort(404);
    }

    public function removePriceItem(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $cartContent = session()->get('myCartPrice');
            $key = array_search($id, array_column($cartContent, 'id'));
            if (is_numeric($key)) {
                $cartContent = array_values($cartContent);
                unset($cartContent[$key]);
            }
            session()->put('myCartPrice', $cartContent);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }

    public function addToCartDomain(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $qty = $request->qty;
            $text_domain = $request->text_domain;
            $item = Cms_domain::find($id);

            $array = [
                'id' => $id,
                'name' => $item->domain,
                'price' => (!empty($item->sale_off)) ? $item->sale_off : $item->price,
                'quantity' => $qty,
                'text_domain' => $text_domain
            ];

            if (session()->exists('myCartDomain')) {
                $cartContent = session()->get('myCartDomain');
                $key = array_search($id, array_column($cartContent, 'id'));
                if (is_numeric($key)) {
                    $cartContent[$key]['quantity']++;
                    session()->put('myCartDomain', $cartContent);
                } else {
                    session()->push('myCartDomain', $array);
                }
            } else {
                session()->push('myCartDomain', $array);
            }

            //dd(session()->get('myCartDomain'));

            return response()->json([
                'success' => true,
                'domain' => $array
            ]);
        }
        abort(404);
    }

    public function updateCartDomain(Request $request)
    {
        if ($request->ajax()) {
            $type = $request->type;
            $id = $request->id;
            $cartContent = session()->get('myCartDomain');
            $key = array_search($id, array_column($cartContent, 'id'));
            if (is_numeric($key)) {
                if ($type === "minus") {
                    if ($cartContent[$key]['quantity'] > 1) {
                        $cartContent[$key]['quantity']--;
                    }
                } elseif ($type === "plus") {
                    $cartContent[$key]['quantity']++;
                } else {
                    return response()->json([
                        'success' => false
                    ]);
                }
                session()->put('myCartDomain', $cartContent);
                return response()->json([
                    'success' => true
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
    }

    public function removeDomainItem(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $cartContent = session()->get('myCartDomain');
            $key = array_search($id, array_column($cartContent, 'id'));
            if (is_numeric($key)) {
                $cartContent = array_values($cartContent);
                unset($cartContent[$key]);
            }
            session()->put('myCartDomain', $cartContent);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
}
