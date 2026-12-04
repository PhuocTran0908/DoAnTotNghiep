<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserChat;
use App\Models\Chats;
use App\Models\Messages;
use App\Models\MessageSample;
use App\Models\ServiceChat;
use App\Models\Cms_one;
use App\Models\Cms_chats_condition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cookie;
use Session;

use UniSharp\LaravelFilemanager\Lfm;
use UniSharp\LaravelFilemanager\LfmPath;

class ChatController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @throws \Darryldecode\Cart\Exceptions\InvalidItemException
     */

    public function __construct(){
    }

    public function index(){

    }

    public function detailMessSample(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];

            $data = MessageSample::where('id', $id)->first();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        abort(404);
    }

    public function start(Request $request)
    {
        if($request->ajax()){

            $type_chat = $request['type_chat'];
            
            $fullname = $request['fullname'];
            $email = $request['email'];
            $phone = $request['phone'];
            //$content = $request['content'];
            // $service = $request['service'];

            //$check_exists = UserChat::where('email', $email)->first();

            /*if(!empty($content))
            {*/
                //$txt_test = 'livechat_'.time();
                
                $dataUser = array(
                    'name' => $fullname,
                    'email' => $email,
                    'phone' => $phone,
                    'status' => 2,
                    'status_online' => 1,
                    'password' => Hash::make($email),
                );
                
                $check = User::create($dataUser);
    
                if($check)
                {
                    $userchat_id = $check->id;
                
                    //$checkUser = User::where('email', $email)->first();
                    
                    // if(empty($checkUser))
                    // {
        
                        /**/
    
                        //Auth::loginUsingId($userchat_id);
        
                        //$check = User::create($dataUser);
                    /*}
                    else{
                        $userchat_id = $checkUser->id;
                        Auth::loginUsingId($checkUser->id);
                    }*/
        
                    // if ($userchat_id) {
        
                        $content = $fullname. '<br/>' . $email. '<br/>' . $phone;
        
                        /*if(!empty($service))
                        {
                            $message .= '<br/>' . ServiceChat::find($service)->name;
                        }*/
        
                        /*if(!empty($content))
                        {*/
                        $message = '<p><label class="item-message isUmess">' . $content . '</label></p>';
                    // }
                    
                    $checkChat = Chats::where(['userchat_id' => $userchat_id, 'status' => 'new'])->orderBy('id', 'DESC')->first();
                    
                    if(empty($checkChats))
                    {
                        $dataChat = array(
                            'userchat_id' => $userchat_id,
                            'status' => 'new',
                            // 'service_chat' => $service
                        );
                        
                        $checkChat = Chats::create($dataChat);
                    }
                    
                    if($checkChat)
                    {
                        // $message = '<p><label class="item-message isUmess">' . $message . '</label></p>';
                        
                        if($type_chat == 1 || $type_chat == 2)
                        {
                            Session::push('sendsupport', true);
                        }
                        else{
                            $minutes = 45000;
                            Cookie::queue('userchat', $userchat_id, $minutes);
                        }
    
                        $dataMessage = array(
                            'chat_id' => $checkChat->id,
                            'userchat_id' => $userchat_id,
                            'message' => $message
                        );
    
                        $checkMessage = Messages::create($dataMessage);
    
                        return response()->json([
                            'success' => true,
                            'auth' => Auth::check(),
                            'userchat' => $userchat_id,
                            'chat' => $checkChat->id,
                            'message' => $message
                        ]);
                    }
                    else{
                        return [
                            'error' => true,
                            'message' => ''
                        ];
                    }                
                }
                else{
                    return [
                        'error' => true,
                        'message' => ''
                    ];
                }
            // }
        }

        abort(404);
    }

    public function sendMessage(Request $request)
    {
        if($request->ajax()){

            $register = $request['register'];
            $chatid = $request['chatid'];
            $userchat = $request['userchat'];
            $message = $request['message'];
            
            $session_location = implode(',', Session::get('page_location'));
            
            $email = '';
            $phone = '';
            
            if(!empty($request->email))
            {
                $email = implode(',', $request->email);
            }
            
            if(!empty($request->phone))
            {
                $phone = implode(',', $request->phone);
            }
            
            //dd($phone);
            
            if(!empty($register))
            {
                $txt_test = 'livechat_'.time();
                $dataUser = array(
                    'fullname' => $txt_test,
                    'name' => $txt_test,
                    'email' => ($email != '') ? $email : 'default',
                    'phone' => ($phone != '') ? $phone : null,
                    'status' => 2,
                    'status_online' => 1,
                    'password' => Hash::make($txt_test),
                );
                
                $check = User::create($dataUser);
    
                if($check)
                {
                    $userchat_id = $check->id;

                    Auth::loginUsingId($userchat_id);
                    
                    $checkChat = Chats::where(['userchat_id' => $userchat_id, 'status' => 'new'])->orderBy('id', 'DESC')->first();
            
                    
                    if(empty($checkChats))
                    {
                        $dataChat = array(
                            'userchat_id' => $userchat_id,
                            'status' => 'new',
                            'location' => $session_location
                        );
                        
                        $useBot = Cms_one::where(['type' => 'use-botchat', 'status' => 1])->first();
                        
                        if(!empty($useBot))
                        {
                            $dataChat['type'] = 'bot';
                        }
                        
                        //dd($dataChat);
                        
                        $checkChat = Chats::create($dataChat);
                    }
                    
                    if($checkChat)
                    {
                        $minutes = 45000;
                        Cookie::queue('userchat', $userchat_id, $minutes);
    
                        $dataMessage = array(
                            'chat_id' => $checkChat->id,
                            'userchat_id' => $userchat_id,
                            'message' => $message
                        );
    
                        $checkMessage = Messages::create($dataMessage);
    
                        return response()->json([
                            'success' => true,
                            'auth' => Auth::check(),
                            'userchat' => $userchat_id,
                            'chat' => $checkChat->id,
                            'message' => $message
                        ]);
                    }
                    else{
                        return [
                            'error' => true,
                            'message' => ''
                        ];
                    }                
                }
                
                return [
                    'error' => true,
                    'message' => ''
                ];
            }
            else{
                
                $where = [
                    'id' => $chatid,
                    'userchat_id' => $userchat,
                    'status' => 'new'
                ];
                
                $dataUser = array(
                    'status_online' => 1
                );
                
                if(!empty($email))
                {
                    $dataUser['email'] = $email;
                }
                
                if(!empty($phone))
                {
                    $dataUser['phone'] = $phone;
                }
                
                User::where('id', $userchat)->update($dataUser);
    
                $getChat = Chats::where($where)->first();
                
                Chats::where($where)->update(['location' => $session_location]);
    
                $dataMessage = array(
                    'chat_id' => $getChat->id,
                    'userchat_id' => $getChat->userchat_id,
                    'message' => $message
                );
    
                $checkMessage = Messages::create($dataMessage);
    
                if($checkMessage)
                {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'userchat' => $userchat
                    ]);
                }
                else{
                    return [
                        'error' => true,
                        'message' => ''
                    ];
                }
            }
        }

        abort(404);
    }

    public function getMessage(Request $request)
    {

        if($request->ajax()){

            $userchat = $request->cookie('userchat');
            //dd($userchat);

            $user = User::find($userchat);
            $datachats = [];
            $countMessNew = 0;

            if(!empty($user))
            {
                $where = [
                    'userchat_id' => $user->id,
                    'status' => 'new'
                ];

                $audio = false;

                $chats = Chats::where($where)->get();
                if(count($chats) > 0)
                {
                    foreach ($chats as $keyC => $itemC) {
                        $getMess = Messages::where('chat_id', $itemC->id)->whereNotIn('status', ['close'])->get();

                        if(!empty($getMess))
                        {
                            foreach ($getMess as $keyM => $itemM) {
                                if($itemM->status == 'new' && $itemM->user_reply != '')
                                {
                                    $countMessNew++;
                                }
                            }
                        }
                        $itemC->messages = $getMess;
                    }

                    $datachats = $chats[0];
                }
                $user->chats = $datachats;
                $user->countMessNew = $countMessNew;

                if($countMessNew > 0)
                {
                    //$audio = true;
                }

                if(isset($audio) && $audio == true){

                    if((int)$request->countNew < $countMessNew)
                    {
                        $audio = true;
                    }
                    else{
                        $audio = false;
                    }
                    //echo $countMessNew;
                    //echo (int)$request->countNew;
                    //dd('d');
                }

                if(isset($request->statusAudio))
                {
                    $audio = false;
                }
                // if($audio == true)
                // {
                    $user->countNew = (int)$request->countNew;
                    $user->startAudio = $audio;
                // }

                // if(isset($request->statusAudio))
                // {
                //     $audio = false;
                // }
                // else{
                    if($countMessNew > 0 && $request->countNew < $countMessNew)
                    {
                        //$audio = true;
                    }
                // }
                
            }

            return response()->json([
                'success' => true,
                'user' => $user
            ]);

            exit();
        }

        abort(404);
    }

    public function getMessageBot(Request $request)
    {

        if($request->ajax()){
            
            $data = $request->all();
            //dd($request->all());
            
            $text = $data['message'];
            $session_location = Session::get('page_location');
            
            $message = '';
            
            $where = ['status' => 1, 'type' => 'bot', ['title', 'LIKE', $text]];
            
            //$list_messageBot = Cms_chats_condition::where($where)->orderBy('sort', 'DESC')->orderBy('id', 'DESC')->get();
            $list_messageBot = Cms_chats_condition::where($where)->orderBy('sort', 'DESC')->orderBy('id', 'DESC')->first();
            
            //dd($list_messageBot);
        
            if(!empty($list_messageBot))
            {
                foreach($list_messageBot as $key => $item)
                {
                    /*
                    $arr_current = explode(url('/') .'/', $current);
                    
                    if(count($arr_current) > 1)
                    {
                        $url = $arr_current[1];
                        $url_keyurl = trim($item->url, '-');
                        $start_key = strpos($url, $url_keyurl);
                        
                        if($start_key)
                        {
                            $sub_urlpage = substr( $url,  $start_key, strlen($url) );
                            $arr_urlpage = explode('-', $sub_urlpage);
                            $arr_keyurl = explode('-', $url_keyurl);
                            $check_like = false;
                            
                            foreach($arr_keyurl as $keyUrl => $valueUrl)
                            {
                                if($valueUrl == $arr_urlpage[$keyUrl])
                                {
                                    $check_like =  true;
                                }
                                else{
                                    $check_like = false;
                                }
                            }
                            
                            if($check_like == true)
                            {
                                $this->push_mess = $item->desc;
                                
                                $arr_push = [
                                    'url' => $current,
                                    'content' => $item->desc
                                ];
                            }
                        } 
                    }
                    */
                }
                
                $message = '<label class="item-message isAmess">' . $list_messageBot->desc . '</label>';
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

            exit();
        }

        abort(404);
    }

    public function statusAudio(Request $request)
    {
        if($request->ajax())
        {
            $userchat = $request->cookie('userchat');
            $user = User::find($userchat);
            $user->startAudio = false;
            return response()->json([
                'success' => true,
                'user' => $user
            ]);
        }

        abort(404);
    }
    
    public function statusMess(Request $request)
    {
        if($request->ajax()){
            $userchat = $request['userchat'];

            $where = ['userchat_id' => $userchat, 'status' => 'new'];

            if(isset($request['chat']) && $request['chat'] != null)
            {
                $chat = $request['chat'];
                $where['chat_id'] = $chat;
            }

            //$email = UserChat::where('id', $userchat)->first();

            //$user = User::where('email', $email->email)->first();
            $user = User::where('id', $userchat)->first();
            //dd($user);
            
            if($user->status_online == 0)
            {
                User::where('id', $userchat)->update(['status_online' => 1]);
            }

            $check = Messages::where($where)->where('user_reply', '!=', null)->update(['status' => 'seen']);
            
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
    }

    public function exit(Request $request)
    {
        if($request->ajax()){

            $chat = $request['chat'];
            $userchat = $request['userchat'];

            $closeMess = Messages::where('chat_id', $chat)->update(['status' => 'close']);

            if($closeMess)
            {

                $where = [
                    'id' => $chat,
                    'userchat_id' => $userchat
                ];

                $closeChat = Chats::where($where)->update(['status' => 'close']);

                if($closeChat){
            
                    $cookie = Cookie::forget('userchat');

                    Cookie::queue($cookie);
                    
                    User::where('id', $userchat)->update(['status_online' => 0]);
                    
                    Auth::logout();

                    return response()->json([
                        'success' => true
                    ]);
                }
            }
            else{
                return [
                    'error' => true,
                    'message' => ''
                ];
            }
        }

        abort(404);
    }
}
