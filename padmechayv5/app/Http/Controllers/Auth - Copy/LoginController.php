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
use App\Models\Cms_config;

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
    }

    public function checkLogin(Request $request){

        if($request->ajax()){
            $countFailPass = $request['countFailPass'];
            $findUser = User::where('email', $request['email'])->get();

            if(count($findUser) > 0)
            {
                $checkPass = User::find($findUser[0]->id);

                $check = Hash::check($request['password'],  $checkPass->password);

                if(Hash::check($request['password'], $checkPass->password))
                {
                    auth()->login($findUser[0]);
                    return [
                        'error' => false,
                        'message' => ''
                    ];
                }
                else{
                    $countFailPass++;
                    if($countFailPass >= 5)
                    {
                        $data = Cms_config::where('id',1)->first();
                        $raw = json_decode($data['value']);

                        $mailFrom = $raw->email_manager;
                        $titleFrom = $mailFrom;
                        $mailTo = $findUser[0]->email;
                        $titleTo = 'Cấp mật khẩu tạm thời';
                        $name = $findUser[0]->name;
                        $passNew = str_random(8);

                        $update = User::where('id', $findUser[0]->id)->update(['password' => Hash::make($passNew)]);

                        if($update)
                        {
                            $this->sendmail($mailFrom, $titleFrom, $mailTo, $titleTo, $name, $passNew);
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

    public function sendmail($mailFrom, $titleFrom, $mailTo, $titleTo, $name, $passNew){
        $data = array('mailFrom' => $mailFrom, 'mailTo' => $mailTo, 'titleFrom' => $titleFrom, 'subject' => $titleTo, 'name' => $name, 'passNew' => $passNew);
        Mail::send('auth.autoSendPassword', ['data' => $data], function ($message) use ($data) {
            $message->from($data['mailFrom'], $data['titleFrom']);
            $message->to($data['mailTo'])->subject($data['subject']);
        });
    }
}
