<?php

namespace App\Http\Controllers\Frontend;

use App;
use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use App\Models\Cms_config;
use App\Models\Cms_contract;
use App\Models\Cms_data_contact;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @throws \Darryldecode\Cart\Exceptions\InvalidItemException
     */
    public function addContracts(Request $request)
    {
        if ($request->ajax()) {
            $maps = $request->maps;
            $address = $request->address;
            $phone = $request->phone;
            $email = $request->email;
            $timeopen = $request->timeopen;


            $array = [
                'maps' => $maps,
                'address' => $address,
                'phone' => $phone,
                'email' => $email,
                'timeopen' => $timeopen
            ];
            $contracts = Cms_contract::addContract($array);
            if ($contracts) {
                return response()->json([
                    'success' => true
                ]);
            } else {
                return response()->json([
                    'success' => false
                ]);
            }
        }
        abort(404);
    }
    public function removeItem(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            Cms_contract::delContract($id);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
    public function updateContract(Request $request)
    {
        $id = $request->id;
        if ($request->ajax()) {
            $maps = $request->maps;
            $address = $request->address;
            $phone = $request->phone;
            $email = $request->email;
            $timeopen = $request->timeopen;
            $array = [
                'maps' => $maps,
                'address' => $address,
                'phone' => $phone,
                'email' => $email,
                'timeopen' => $timeopen
            ];
            $contracts = Cms_contract::updateByContract($id, $array);
            if ($contracts) {
                return response()->json([
                    'success' => true
                ]);
            } else {
                return response()->json([
                    'success' => false
                ]);
            }
        }
        abort(404);
    }
    public function showContact()
    {
        $schema_localbusiness = Cms_schema::where(['type' => 'localbusiness', 'status' => 1])->first();
        $info = Cms_config::contact();

        return view('frontend.contract', compact('info', 'schema_localbusiness'));
    }
    public function mailContact($request)
    {
        $config['email_manager'] = $config['email_smtp'] = '';
        $config['logo_header'] = $config['name_website'] = '';
        $config_contact['address'] = $config_contact['email_address'] = $config_contact['phone_number'] = '';

        if (!empty(Cms_config::overview())) {
            $config = json_decode(Cms_config::overview()->value, true);
        }
        if (!empty(Cms_config::contact())) {
            $config_contact = json_decode(Cms_config::contact()->value, true);
        }

        $mess_User = 'Cám ơn bạn đã liên hệ, chúng tôi sẽ liên hệ lại với bạn sớm nhất!';
        $dataMail = [
            'website_logo' => $config['logo_header'],
            'website_name' => $config['name_website'],
            'address' => $config_contact['address'],
            'email_address' => $config_contact['email_address'],
            'phone_number' => $config_contact['phone_number'],
            'mess' => $mess_User,
            'url' => App::make('url')->to('/'),
            'type_temp' => 'contact'
        ];

        $mess_Admin = '<b>Người liên hệ:</b> ' . $request['customer_name'] . '<br>';
        $mess_Admin .= '<b>Email:</b> ' . $request['customer_email'] . '<br>';
        $mess_Admin .= '<b>Điện thoại:</b> ' . $request['customer_phone'] . '<br>';
        $mess_Admin .= '<b>Nội dung liên hệ:</b> ' . $request['customer_message'] . '<br>';

        $dataMail_Admin = [
            'website_logo' => $config['logo_header'],
            'website_name' => $config['name_website'],
            'address' => $config_contact['address'],
            'email_address' => $config_contact['email_address'],
            //'phone_number' => $config_contact['phone_number'],
            'mess' => $mess_Admin,
            'url' => App::make('url')->to('/'),
            'type_temp' => 'contact'
        ];

        $config['logo_header'];
        $titleFrom = $config['name_website'];
        $titleTo = 'Gửi yêu cầu thành công';
        $titleAdmin = 'Bạn có yêu cầu mới';
        $mailTo = $request['customer_email'];

        $config_mail['mail_username'] = $config['email_manager'];
        $config_mail['mail_password'] = $config['email_smtp'];
        //dd($array);
        if (!empty($config['email_manager']) && !empty($config['email_smtp'])) {
            sendmailCustom('frontend.temp-mail', $config_mail, $titleFrom, $mailTo, $titleTo, $dataMail);
            sendmailCustom('frontend.temp-mail', $config_mail, $titleFrom, $config_mail['mail_username'], $titleAdmin, $dataMail_Admin);
        }
    }

    public function mailContactAdmin($request)
    {
        // dd(session('myCart'));
        $config['email_manager'] = $config['email_smtp'] = '';
        $config['logo_header'] = $config['name_website'] = '';
        $config_contact['address'] = $config_contact['email_address'] = $config_contact['phone_number'] = '';

        if (!empty(Cms_config::overview())) {
            $config = json_decode(Cms_config::overview()->value, true);
        }
        if (!empty(Cms_config::contact())) {
            $config_contact = json_decode(Cms_config::contact()->value, true);
        }


        $mess_Admin = '<b>Người liên hệ:</b> ' . $request['customer_name'] . '<br>';
        // $mess_Admin .= '<b>Email:</b> ' . $request['customer_email'] . '<br>';customer_guest
        $mess_Admin .= '<b>Điện thoại:</b> ' . $request['customer_phone'] . '<br>';
        // $mess_Admin .= '<b>Khách mời:</b> ' . $request['customer_guest'] . '<br>';
        $mess_Admin .= '<b>Ngày:</b> ' . $request['date'] . '<br>';
        $mess_Admin .= '<b>Thời gian:</b> ' . $request['time'] . '<br>';
        $mess_Admin .= '<b>Số lượng người:</b> ' . $request['customer_guest'] . '<br>';

        $mess_Admin .= '<b>Nội dung liên hệ:</b> ' . "Khách hàng {$request['customer_name']} đặt bàn vào ngày {$request['date']} lúc {$request['time']}" . '<br>';

        if (!empty($request['url_type']) && $request['url_type'] === 'gio-hang') {
            $cart = session('myCart') ? session('myCart') : [];
            foreach ($cart as $cartItem) {
                $mess_Admin .= '<b>Món:</b> ' . $cartItem['name'] . ' - Số lượng: ' . $cartItem['quantity'] . ' - Tổng: ' . number_format($cartItem['price'] * $cartItem['quantity'], 0, '', ',') . '<br>';
            }
        }


        $dataMail_Admin = [
            'website_logo' => $config['logo_header'],
            'website_name' => $config['name_website'],
            'address' => $config_contact['address'],
            'email_address' => $config_contact['email_address'],
            //'phone_number' => $config_contact['phone_number'],
            'mess' => $mess_Admin,
            'url' => App::make('url')->to('/'),
            'type_temp' => 'contact'
        ];

        $config['logo_header'];
        $titleFrom = $config['name_website'];
        $titleAdmin = 'Bạn có yêu cầu mới đặt bàn mới';

        $config_mail['mail_username'] = $config['email_manager'];
        $config_mail['mail_password'] = $config['email_smtp'];
        //dd($array);
        if (!empty($config['email_manager']) && !empty($config['email_smtp'])) {
            sendmailCustom('frontend.temp-mail', $config_mail, $titleFrom, $config_mail['mail_username'], $titleAdmin, $dataMail_Admin);
        }
    }

    public function storeContact(Request $request)
    {
        // if (empty($request['g-recaptcha-response'])) return redirect(route('contact'));
        $data = $request->all();

        //$data['cart'] = session('myCart') ? session('myCart') : '';

        if (array_key_exists('g-recaptcha-response', $data) == true) {
            unset($data['g-recaptcha-response']);
        }
        $type_cta = isset($data['type_cta']) ? $data['type_cta'] : false;
        if ($type_cta == true) {
            unset($data['type_cta']);
        }
        $check = Cms_data_contact::create($data);
        if ($check->exists) {

            if (!empty($data['customer_email'])) {
                $this->mailContact($data);
            } else {
                $this->mailContactAdmin($data);
            }
            $request->session()->flash('success', true);
            if ($type_cta == true) {
                return redirect()->route('homepage');
            }
            return redirect(route('contact'));
        }
        return redirect()->route('homepage');
    }

    public function ajaxstoreContact(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();

            if (array_key_exists('g-recaptcha-response', $data) == true) {
                unset($data['g-recaptcha-response']);
            }

            $check = Cms_data_contact::create($data);
            if ($check->exists) {

                if (!empty($data['customer_email'])) {
                    $this->mailContact($data);
                }
                return response()->json([
                    'success' => true
                ]);
            } else {
                return response()->json([
                    'success' => false
                ]);
            }
        }
        abort(404);
    }
}
