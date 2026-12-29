<?php

namespace App\Http\Controllers\Auth;

use App;
use App\Helper;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use App\User;
use Mail;
use Illuminate\Support\Facades;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\Cms_config;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    // -------------------------------------------------------
    // Laravel overwrites for loading backpack views
    // -------------------------------------------------------

    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\Http\Response
     */
    public function forgot(Request $request)
    {
        if($request->ajax())
        {
            $findUser = User::where('email', $request['email'])->get();
            if(count($findUser) > 0)
            {
                $data = Cms_config::where('id',1)->first();
                $raw = json_decode($data['value']);
                
                $titleFrom = $raw->name_website;
                $mailTo = $findUser[0]->email;
                $titleTo = 'Cấp mật khẩu mới';
                $name = $findUser[0]->name;
                $passNew = str_random(8);

                $update = User::where('id', $findUser[0]->id)->update(['password' => Hash::make($passNew)]);

                if($update)
                {
                    $config['logo_header'] = $config['name_website'] = '';
                    $config_contact['address'] = $config_contact['email_address'] = $config_contact['phone_number'] = '';
                    if (!empty(Cms_config::overview())) {
                        $config = json_decode(Cms_config::overview()->value, true);
                    }
                    if (!empty(Cms_config::contact())) {
                        $config_contact = json_decode(Cms_config::contact()->value, true);
                    }
                    $array = [
                        'website_logo' => $config['logo_header'],
                        'website_name' => $config['name_website'],
                        'address' => $config_contact['address'],
                        'email_address' => $config_contact['email_address'],
                        'phone_number' => $config_contact['phone_number'],
                        'name' => $name,
                        'passNew' => $passNew,
                        'url' => App::make('url')->to('/'),
                        'type_temp' => 'forgotPass'
                    ];

                    $config['mail_username'] = $raw->email_manager;
                    $config['mail_password'] = $raw->email_smtp;
                    //dd($array);
                    sendmailCustom('frontend.temp-mail', $config, $titleFrom, $mailTo, $titleTo, $array);
                    return [
                        'error' => false,
                        'message' => 'Mật khẩu mới đã được gửi đến Mail của bạn!'
                    ];
                }
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Không tìm thấy email của bạn'
                ];
            }
        }
        return view('auth.passwords.forgot');
    }
}
