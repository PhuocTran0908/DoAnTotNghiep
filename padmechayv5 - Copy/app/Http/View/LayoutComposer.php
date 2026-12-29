<?php

namespace App\Http\View;

use Illuminate\Support\Facades\Auth;
use App\User;
use App\Models\Cms_schema;
use App\Models\Cms_config;
use App\Models\Cms_footers;
use App\Models\Cms_menu;
use App\Models\MessageSample;
use App\Models\ServiceChat;
use App\Models\Chats;
use App\Models\Messages;
use App\Models\Cms_one;
use App\Models\Cms_chats_condition;
use App\Models\Cms_language;
use Illuminate\View\View;
use Cookie;
use Session;

use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class LayoutComposer
{
    public $config = [];
    public $contact = [];
    public $menu = [];
    public $payment = [];
    public $footer = [];
    // public $serviceChat = [];
    public $content_greeting = [];
    public $chat = [];
    public $push_mess = [];
    public $form_chat = [];
    public $useBot = [];
    public $schema_website_sitelinks = [];
    public $schema_localbussiness = [];
    public $user_online = [];
    public $backto = false;

    public $page_location = [];

    /**
     * Create a movie composer.
     *
     * @return void
     */
    public function __construct()
    {
        // Fake data
        $this->config = [
            'seo_description' => 'Một trang web sửa dụng ClickCMS',
            'seo_key' => 'Một trang web sử dụng ClickCMS',
            'seo_title' => 'Một trang web sử dụng ClickCMS',
            'favicon' => '',
            'name_website' => 'Một trang web sử dụng ClickCMS',
            'logo_header' => '',
            'logo_footer' => '',
            'script_in_head' => '',
            'script_in_after_open_body_tag' => '',
            'script_in_before_close_body_tag' => ''
        ];
        if (!empty(Cms_config::overview())) {
            $this->config = json_decode(Cms_config::overview()->value, true);
        }
        if (!empty(Cms_config::contact())) {
            $this->contact = json_decode(Cms_config::contact()->value, true);
        }

        $this->footer = Cms_footers::getMainFooter();
        $menu_header = Cms_menu::getMainMenu();
        $menu_footer = Cms_menu::getFooterMenu();
        $menu = [
            'menu_header' => $menu_header,
            'menu_footer' => $menu_footer
        ];
        if (!empty($menu)) {
            $this->menu = $menu;
        }

        //Check & update status Offline
        //$today_today = strtotime(date('Y-m-d H:i:s'));
        $prev_today = date('Y-m-d H:i:s', strtotime('-1 days'));
        $before_day = strtotime($prev_today);

        $userNotOnline = [];

        $get_user = User::all();

        foreach ($get_user as $key => $value) {
            $login_last = strtotime($value->updated_at);
            if ($login_last <= $before_day) {
                User::where('id', $value->id)->update(['status_online' => 0, 'updated_at' => $value->updated_at]);
            }
        }
        //End check & update status Offline

        $user_chat = Cookie::get('userchat');
        $current = url()->full();

        //Session::forget('page_location');

        $session_location = Session::get('page_location');

        if (!empty($session_location)) {
            if (!in_array($current, $session_location)) {
                Session::push('page_location', $current);
            }
        } else {
            Session::push('page_location', $current);
        }

        //Check PUSH

        $where = ['status' => 1, 'type' => 'push'];
        $where['use_customer'] = 'new';
        $push_mess = true;

        if (!empty($user_chat)) {

            $auth = User::find($user_chat);

            /*$start_today = strtotime(date('Y-m-d 00:00:00'));
            $end_today = strtotime(date('Y-m-d 23:59:59'));
            $start_register = strtotime($auth->updated_at);
            
            if($start_register >= $start_today && $start_register <= $end_today)
            {
                $push_mess = false;
            }*/

            $prev_today = date('Y-m-d H:i:s', strtotime('-1 days'));
            $before_day = strtotime($prev_today);
            $login_last = strtotime($auth->updated_at);

            if ($login_last <= $before_day) {
                $this->backto = true;
                $where['use_customer'] = 'old';
            } else {
                $push_mess = false;
            }
        }

        $list = Cms_chats_condition::where($where)->orderBy('sort', 'DESC')->orderBy('id', 'DESC')->get();
        $this->push_mess = null;

        $session_push = Session::get('push_mess');

        if (!empty($list) && count($list) > 0 && $push_mess == true) {
            foreach ($list as $key => $item) {
                if (!empty($item->url)) {
                    $arr_current = explode(url('/') . '/', $current);

                    if (count($arr_current) > 1) {
                        $url = $arr_current[1];
                        $url_keyurl = trim($item->url, '-');
                        $start_key = strpos($url, $url_keyurl);

                        if ($start_key >= 0) {
                            $sub_urlpage = substr($url,  $start_key, strlen($url));
                            $arr_urlpage = explode('-', $sub_urlpage);
                            $arr_keyurl = explode('-', $url_keyurl);
                            $check_like = false;

                            foreach ($arr_keyurl as $keyUrl => $valueUrl) {
                                if ($keyUrl < count($arr_urlpage) && $valueUrl == $arr_urlpage[$keyUrl]) {
                                    $check_like =  true;
                                } else {
                                    $check_like = false;
                                }
                            }

                            //echo $start_key . '<br/>';

                            if ($check_like == true) {
                                $this->push_mess['message'] = $item->desc;
                                $this->push_mess['time_push'] = $item->time_push;

                                $arr_push = [
                                    'url' => $current,
                                    'content' => $item->desc
                                ];

                                if (!empty($session_push)) {
                                    if (!in_array($item->id, $session_push)) {
                                        Session::push('push_mess', $item->id);
                                    }
                                } else {
                                    Session::push('push_mess', $item->id);
                                }
                            }
                        }
                    }
                    if (empty($this->push_mess) && $item->type_condition == 'all-url') {
                        $this->push_mess['message'] = $item->desc;
                        $this->push_mess['time_push'] = $item->time_push;
                    }
                } else {
                    if ($item->type_condition == 'all-url') {
                        $this->push_mess['message'] = $item->desc;
                        $this->push_mess['time_push'] = $item->time_push;
                    }
                }
            }
        }

        if (isset($_GET['form_chat'])) {
            dd($this->push_mess);
        }

        //Check BOT

        $this->useBot = Cms_one::where(['type' => 'use-botchat', 'status' => 1])->first();

        $where = ['status' => 1, 'type' => 'bot'];
        $list_messageBot = Cms_chats_condition::where($where)->orderBy('sort', 'DESC')->orderBy('id', 'DESC')->get();
        //$this->push_mess = null;

        //$session_push = Session::get('push_mess');
        // $this->serviceChat = ServiceChat::where(['status' => 1])->get();

        $this->content_greeting = Cms_one::where('type', 'greeting-chat')->first()->metadata;

        $chat = [];

        if (!empty($user_chat)) {
            $countMessNew = 0;

            $chat = Chats::where(['userchat_id' => $user_chat, 'status' => 'new'])->first();

            if (!empty($chat)) {
                $chat->user_reply = User::where(['id' => $chat->user_reply, 'status' => 1, 'status_online' => 1])->first();
                $chat->admin_manage = User::where(['id' => $chat->admin_manage, 'status_online' => 1])->first();

                $getMess = Messages::where('chat_id', $chat->id)->get();

                if (!empty($getMess)) {
                    foreach ($getMess as $keyM => $itemM) {
                        if ($itemM->status == 'new') {
                            $countMessNew++;
                        }
                        $itemM->countMessNew = $countMessNew;
                    }
                    $chat->messages = $getMess;
                }

                if (!empty($chat->location)) {
                    $arrlocation = explode(',', $chat->location);
                    $current_page = url()->full();
                    if (!in_array($current_page, $arrlocation)) {
                        $arrlocation[] = $current_page;
                    }

                    $session_location = implode(',', $arrlocation);

                    if (!empty($session_location)) {
                        $dataChat = array(
                            'location' => $session_location
                        );

                        Chats::where('id', $chat->id)->update($dataChat);
                    }
                }
            }

            Auth::loginUsingId($user_chat);

            $this->chat = $chat;

            User::where(['id' => $user_chat, 'status' => 2])->update(['status_online' => 1]);
        }

        $user_online = [];

        $livechat_per = Permission::where(['name' => 'livechat'])->first();

        if (!empty($livechat_per)) {
            $role_has_permissions = DB::table('role_has_permissions')->where('permission_id', $livechat_per->id)->get();
            if (!empty($role_has_permissions)) {
                foreach ($role_has_permissions as $key => $role_per) {
                    $role_user = DB::table('role_user')->where('role_id', $role_per->role_id)->get();
                    //dd($role_user);
                    if (!empty($role_user)) {
                        foreach ($role_user as $key => $users) {
                            $user = User::where(['id' => $users->user_id, 'status' => 1, 'status_online' => 1])->first();

                            if (!empty($user)) {
                                array_push($user_online, ['avatar' => $user->avatar, 'name' => $user->name]);
                            }
                        }
                    }
                }
            }
        }

        $this->user_online = $user_online;

        //dd($user_online);

        $payment = Cms_one::where(['type' => 'payment'])->first();

        if (!empty($payment)) {
            $this->payment = [
                'payment' => json_decode($payment->metadata, false)
            ];
        }

        //Check popup chat

        $this->form_chat = Cms_one::where(['type' => 'form-chat'])->first();

        //Schema

        $schema = Cms_schema::where(['type' => 'website_sitelinks', 'status' => 1])->get();

        if (!empty($schema)) {
            $this->schema_website_sitelinks = $schema;
        }

        $schema_localbussiness = Cms_schema::where(['type' => 'localbusiness', 'status' => 1])->first();
        if (!empty($schema)) {
            $this->schema_localbussiness = $schema_localbussiness;
        }

        if (isset($_GET['db_condition'])) {
            dd($session_push);
        }
    }

    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        
        $languages = Cms_language::where('status', 1)->get();
        $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();
        if (empty(session('lang'))) {
            session(['lang' => $language_primary->id]);
        }
        
        $view->with('config', $this->config)
            ->with('contact', $this->contact)
            ->with('menu', $this->menu)
            ->with('payment', $this->payment)
            ->with('footer', $this->footer)
            // ->with('serviceChat', $this->serviceChat)
            ->with('content_greeting', $this->content_greeting)
            ->with('usersOnline', $this->user_online)
            ->with('chat', $this->chat)
            ->with('push_mess', $this->push_mess)
            ->with('form_chat', $this->form_chat)
            ->with('useBot', $this->useBot)
            ->with('schema_website_sitelinks', $this->schema_website_sitelinks)
            ->with('schema_localbussiness', $this->schema_localbussiness)
            ->with('languages', $languages)
            ->with('language_primary', $language_primary);
    }
}
