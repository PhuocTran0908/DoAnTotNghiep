<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\User;
use Mail;
use Illuminate\Support\Facades;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Cms_config;
use App\Helper;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');

        //Check & update status Offline
        $prev_today = date('Y-m-d H:i:s', strtotime('-1 days'));
        $before_day = strtotime($prev_today);

        $get_user = User::all();

        foreach($get_user as $key => $value)
        {
            $login_last = strtotime($value->updated_at);
            if($login_last <= $before_day)
            {
                User::where('id', $value->id)->update(['status_online' => 0, 'updated_at' => $value->updated_at]);
            }
        }

        //End check & update status Offline
    }

    public function checkLogin(Request $request){

        if($request->ajax()){
            $countFailPass = $request['countFailPass'];
            $findUser = User::where('email', $request['email'])->first();

            if(!empty($findUser))
            {
                $checkPass = User::find($findUser->id);

                if(Hash::check($request['password'], $checkPass->password))
                {
                    auth()->login($findUser);

                    User::where('id', $findUser->id)->update(['status_online' => 1]);

                    return [
                        'error' => false,
                        'message' => ''
                    ];
                }
                else{
                    $countFailPass++;
                    if($countFailPass >= 5)
                    {
                        $passNew = str_random(8);

                        $update = User::where('id', $findUser->id)->update(['password' => Hash::make($passNew)]);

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
                                //'name' => $name,
                                'passNew' => $passNew,
                                'url' => App::make('url')->to('/'),
                                'type_temp' => 'forgotPass'
                            ];

                            $config['mail_username'] = $config['email_manager'];
                            $config['mail_password'] = $config['email_smtp'];

                            sendmailCustom('frontend.temp-mail', $config, $titleFrom, $mailTo, $titleTo, $array);

                            return [
                                'error' => false,
                                'message' => 'Một mật khẩu tạm thời đã được gửi đến Mail của bạn!'
                            ];
                        }
                    }
                    else{
                        return [
                            'error' => true,
                            'countFailPass' => $countFailPass,
                            'message' => 'Mật khẩu không chính xác'
                        ];
                    }
                }
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Tài khoản không tồn tại'
                ];
            }
        }
        abort(404);
    }
}
