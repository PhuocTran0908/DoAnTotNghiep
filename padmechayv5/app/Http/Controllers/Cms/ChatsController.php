<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\User;
use App\Models\UserChat;
use App\Models\Chats;
use App\Models\Messages;
use App\Models\ServiceChat;
use App\Models\GroupSample;
use App\Models\MessageSample;
use App\Models\Cms_one;
use App\Models\Cms_chats_condition;
use Illuminate\Support\Facades\Hash;
use Cache;
use App\Models\Cms_order;
use App\Models\Cms_products;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\PermissionRegistrar;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ChatsController extends Controller
{
    const VIEW = "cms.pages.chats.";
    public $useBot = null;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('auth');
    }
    
    public function setting(){
        return view(self::VIEW.'layout');
    }
    
    public function form(){
        $form_chat = Cms_one::where('type', 'form-chat')->first();
        return view(self::VIEW.'formchat', compact('form_chat'));
    }
    
    public function postForm(Request $request){
        if($request->ajax()){
            
            $data = $request->all();
            
            //dd($data);

            $where = [
                'type' => 'form-chat'
            ];

            $exist = Cms_one::where($where)->first();
            
            if($data['type_box_chat'] == 1)
            {
                
                $metadata = $data['data'];
            
                $dataForm = [
                    'metadata' => $metadata,
                    'status' => 0
                ];
                
                $check = Cms_one::where($where)->update($dataForm);
                /*if(!empty($exist))
                {
                    $check = Cms_one::where($where)->update(['status' => 0]);
                }*/
            }
            else{
                
                $metadata = $data['data'];
            
                $dataForm = [
                    'metadata' => $metadata,
                    'type' => 'form-chat',
                    'status' => 1
                ];
                
                if(!empty($exist))
                {
                    $check = Cms_one::where($where)->update($dataForm);
                }
                else{
                    $check = Cms_one::create($dataForm);
                }
            }
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }
    }
    
    public function customers(){

        $customers = User::where(['users.status' => 2])->where(function($querys){
            $querys->orWhere(function($query){
                $query->whereNotIn('email', ['default']);
            });
            $querys->orWhere(function($query){
                $query->whereNotIn('phone', ['']);
            });
        })->orderBy('id', 'DESC')->get();

        if(!empty($customers))
        {
            foreach ($customers as $key => $value) {
                $value->orders = Cms_order::where(['customer_id' => $value->id])->get();
            }
        }
        return view(self::VIEW.'customers', compact('customers'));
    }
    
    public function bot(){
        return view(self::VIEW.'layout');
    }

    public function index(Request $request)
    {
        //users online

        if(Auth::user()->status == 2)
        {
            return redirect('/');
        }
        
        $user_onlines = null;
        
        $livechat_per = Permission::where(['name' => 'livechat'])->first();
        
        if(!empty($livechat_per))
        {
            $role_has_permissions = DB::table('role_has_permissions')->where('permission_id', $livechat_per->id)->get();
            if(!empty($role_has_permissions))
            {
                foreach($role_has_permissions as $key => $role_per)
                {
                    $role_user = DB::table('role_user')->where('role_id', $role_per->role_id)->get();
                    //dd($role_user);
                    if(!empty($role_user))
                    {
                        foreach($role_user as $key => $users)
                        {
                            $user_online = User::where(['id' => $users->user_id, 'status' => 1, 'status_online' => 1])->first();
                            if(!empty($user_online))
                            {
                                $user_onlines[] = $user_online;
                            }
                        }
                    }
                }
            }
        }
        //End users online
        
        $role = Role::where('status', 1)->get();
        $role_user = DB::table('role_user')->where('user_id', Auth::id())->first();

        $whereUser = ['status' => 2];
        
        $chats = null;
        $userShare = [];
        $idChatShare = [];
        
        $arr_chatIsShare = [];
        
        if(isset($request->userchat_id) && !empty($request->userchat_id))
        {
            $whereUser['id'] = $request->userchat_id;
        }else{
            if(!empty($user_onlines))
            {
                
                if($request->status_chat == null || $request->status_chat == 'open')
                {
                    $chats_new = Chats::where(['status' => 'new', 'user_reply' => NULL, 'share_to_user' => NULL])->get();
                    $chats_new_share = Chats::where(['status' => 'new', 'user_reply' => NULL])->whereNotIn('share_to_user', [''])->get();
                    
                    if(!empty($chats_new))
                    {
                        $count_chat_share = 0;
                        $count_chat = count($chats_new) + count($chats_new_share);
                        $chat_an_user = ($count_chat / count($user_onlines));
                        $arr_is_share = [];
                        
                        foreach ($user_onlines as $keyU => $valueU) {
                            
                            if(!empty($chats_new_share))
                            {
                                foreach($chats_new_share as $keyS => $valueS) {
                                    if($valueS->share_to_user == $valueU->id)
                                    {
                                        $arr_chatIsShare[$valueU->id]['chat_id'][] = $valueS->id;
                                        $arr_chatIsShare[$valueU->id]['user_chat'][] = $valueS->userchat_id;
                                        Chats::where(['id' => $valueS->id])->update(['admin_manage' => $valueU->id]);
                                    }
                                }
                            }
                            
                            foreach($chats_new as $keyC => $valueC) {
                                if(!empty($arr_chatIsShare[$valueU->id]) && !in_array($valueC->id, $arr_is_share))
                                {
                                    if(count($arr_chatIsShare[$valueU->id]['chat_id']) < $chat_an_user)
                                    {
                                        $arr_chatIsShare[$valueU->id]['chat_id'][] = $valueC->id;
                                        $arr_chatIsShare[$valueU->id]['user_chat'][] = $valueC->userchat_id;
                                        $valueC->admin_manage = $valueU->id;
                                        $arr_is_share[] = $valueC->id;
                                        Chats::where(['id' => $valueC->id])->update(['admin_manage' => $valueU->id]);
                                    }
                                }
                                else{
                                    if(!in_array($valueC->id, $arr_is_share))
                                    {
                                        $arr_chatIsShare[$valueU->id]['chat_id'][] = $valueC->id;
                                        $arr_chatIsShare[$valueU->id]['user_chat'][] = $valueC->userchat_id;
                                        $arr_is_share[] = $valueC->id;
                                        
                                        //Update người quản lý user chat
                                        Chats::where(['id' => $valueC->id])->update(['admin_manage' => $valueU->id]);
                                    }
                                }
                            }
                        }
                    }
                }
                else{
                    $chats_all = Chats::where(['user_reply' => Auth::id()])->orWhere(['share_to_user' => Auth::id()])->get();
                    foreach($chats_all as $keyC => $valueC) {
                        $arr_chatIsShare[Auth::id()]['chat_id'][] = $valueC->id;
                        $arr_chatIsShare[Auth::id()]['user_chat'][] = $valueC->userchat_id;
                    }
                }
            }
        }
        
        $users = null;
        $id_chat_new_of_Auth = null;
        $id_userchat_new_of_Auth = null;
        
        if(!empty($arr_chatIsShare[Auth::id()]))
        {
            
            $chats_new_reply = Chats::where(['status' => 'new', 'user_reply' => Auth::id()])->get();
            
            if(!empty($chats_new_reply))
            {
                foreach($chats_new_reply as $keyC => $valueC) {
                    $arr_chatIsShare[Auth::id()]['chat_id'][] = $valueC->id;
                    $arr_chatIsShare[Auth::id()]['user_chat'][] = $valueC->userchat_id;
                }
            }
            
            $id_chat_new_of_Auth = $arr_chatIsShare[Auth::id()]['chat_id'];
            $id_userchat_new_of_Auth = $arr_chatIsShare[Auth::id()]['user_chat'];
            
            User::where(['id' => Auth::id()])->update(['manage_userchat' => $id_userchat_new_of_Auth]);
        
            $status_chat = ['new'];
            
            if(!empty($request->status_chat)){
                
                if($request->status_chat == 'all')
                {
                    $status_chat = ['new', 'share', 'close'];
                }
            }
            
            if(!empty($request->datasearch))
            {
                $dataSeach = $request->datasearch;
                
                if(!empty($dataSeach['username']))
                {
                    $users = User::orWhere('name' , 'LIKE', '%' . $dataSeach['username'] . '%')->orWhere('email' , 'LIKE', '%' . $dataSeach['username'] . '%')->get();
                }
                // dd($request->datasearch);
            }else{
                if(!empty($id_userchat_new_of_Auth))
                {
                    $users = User::whereIn('id', $id_userchat_new_of_Auth)->where(['status_online' => 1])->orderBy('id', 'DESC')->get();
                }
            }
        }

        $userAdmin = User::whereNotIn('users.status', [2])->get();
        
        $chats = [];
        $getMessArr = $datachats = [];
        $countMessNew = $countMessageAll = 0;
        
        $startTime = mktime(0, 0, 0, date('m'), date('d'), date('y'));
        $endTime = mktime(23, 59, 59, date('m'), date('d'), date('y'));

        $pagechat = true;

        if($request->ajax()){
            
            //dd($users);
            
            $userfirst = '';

            if(!empty($users))
            {
                
                $countChat_Has_MessNew = 0;
                
                foreach ($users as $keyI => $item) {
                    
                    $createTime = strtotime($item->updated_at);
                    
                    if($item->id != Auth::user()->id && !empty($id_chat_new_of_Auth))
                    {
                        
                        $where = [
                            'userchat_id' => $item->id,
                            // 'status' => 'active'
                        ];
                        
                        $chats = Chats::where($where)->whereIN('id', $id_chat_new_of_Auth)->get();
                        
                        $countMessNew = 0;
    
                        if(count($chats) > 0)
                        {
                            foreach ($chats as $keyC => $itemC) {
                                
                                $getMess = Messages::where('chat_id', $itemC->id)/*->whereNotIn('status', ['close'])*/->get();
                                
                                $userFinish = null;
                                
                                if($itemC->user_finish != null)
                                {
                                    $userFinish = User::where('id', $itemC->user_finish)->first();
                                }
    
                                if(!empty($getMess))
                                {
                                    foreach ($getMess as $keyM => $itemM) {
                                        if($itemM->status == 'new' && $itemM->user_reply == '' && $itemC->status == 'new')
                                        {
                                            $countMessNew++;
                                        }
                                    }
                                }
    
                                if(!empty($userFinish))
                                {
                                    $itemC->userFinish = $userFinish;
                                }
    
                                $shareTo = User::where('id', $itemC->share_to_user)->first();
    
                                if(!empty($shareTo))
                                {
                                    $itemC->shareTo = $shareTo;
                                }
    
                                $itemC->messages = $getMess;
                            }
    
                            $datachats = $chats;
                            
                            if($countMessNew > 0)
                            {
                                $countChat_Has_MessNew++;
                            }
                        }

                        $item->orders = Cms_order::where(['customer_id' => $item->id])->get();
                        
                        $item->chats = $datachats;
                        $item->countMessNew = $countMessNew;
                        //$item->statusOnline = $item->status_online;
                        
                        if(empty($request->del_countAll))
                        {
                            //$countMessageAll += $countMessNew;
                            $countMessageAll = $countChat_Has_MessNew;
                        }
                    }
                }
            }
            
            $return_arr = [
                'success' => true,
                'countMessageAll' => $countMessageAll,
                'users' => $users
            ];
            
            return response()->json($return_arr);
        }
        else{
            if(!empty($users))
            {
                
                foreach ($users as $keyI => $item) {
                    
                    $countMessNew = 0;

                    $where = [
                        'userchat_id' => $item->id,
                        'id_root' => null
                        // 'status' => 'active'
                    ];

                    $chats = Chats::where($where)->get();
                    
                    if(count($chats) > 0)
                    {
                        foreach ($chats as $keyC => $itemC) {
                            $getMess = Messages::where(['chat_id' => $itemC->id])->get();
                            if(!empty($getMess))
                            {
                                foreach ($getMess as $keyM => $itemM) {
                                    if($itemM->status == 'new' && $itemM->user_reply == '' && $itemC->status == 'new')
                                    {
                                        $countMessNew++;
                                    }
                                }
                            }
                            $itemC->messages = $getMess;
                        }
                        $datachats = $chats[0];
                    }
                    $item->chats = $datachats;
                    $item->countMessNew = $countMessNew;
                }
            }
            /*
            $groupSample = GroupSample::where('status', 1)->get();

            if(!empty($groupSample))
            {
                foreach($groupSample as $keyG => $itemG)
                {
                    $itemG->messageSample = MessageSample::where(['group' => $itemG->id, 'status' => 1])->get();
                }
            }
            */
            
            $content_greeting = Cms_one::where('type', 'greeting-chat')->first()->metadata;
            
            $where = ['status' => 1, 'use_customer' => 'new', 'type' => 'push'];
            $list_condition = Cms_chats_condition::where($where)->orderBy('id', 'DESC')->get();

            return view(self::VIEW.'chat', compact('userAdmin', 'users', 'pagechat', 'list_condition', 'countMessNew', 'content_greeting'));
        }
    }

    public function detail(Request $request)
    {

        if($request->ajax()){
            $userId = $request['userchat'];
            $user = User::find($request['userchat']);
            $datachats = [];
            $countMessNew = 0;
            $list_condition_history = null;

            if(!empty($user))
            {
            
                $role = Role::where('status', 1)->get();
                $role_user = DB::table('role_user')->where('user_id', Auth::id())->first();
                
                $where = [
                    'userchat_id' => $user->id
                ];
                
                $chat = null;
                
                if(!empty($role_user))
                {
                    $get_role = Role::where(['status'=> 1, 'id' => $role_user->role_id])->first();
                    if(!empty($get_role))
                    {
                        $chat = Chats::where($where)->where(function ($queryT){
                            $queryT->where(function ($query) {
                                    $query->where(['share_to_user' => null,'user_reply' => null]);
                            });
                            $queryT->orWhere(['user_reply' => Auth::id()/*, 'userchat_id' => $user->id*/]);
                            $queryT->orWhere(function ($query) {
                                $query->where(['share_to_user' => Auth::id(),'user_reply' => null/*, 'userchat_id' => $user->id*/]);
                            });
                        })->first();
                    }
                }
                else{
                    $chat = Chats::where(['share_to_user' => Auth::id(),'user_reply' => null])
                        ->orWhere(['user_reply' => Auth::id()])->first();
                }
                
                if (Cache::has('online-' . $user->id))
                {
                    $statusOnline = 1;
                }
                else
                {
                    $statusOnline = 0;
                }
                
                $startTime = mktime(0, 0, 0, date('m'), date('d'), date('y'));
                $endTime = mktime(23, 59, 59, date('m'), date('d'), date('y'));
                
                $createTime = strtotime($user->updated_at);

                if(!empty($chat))
                {
                    //foreach ($chats as $keyC => $chat) {
                
                        if($statusOnline == 0 && $chat->status == 'new' && ($createTime > $startTime&& $createTime < $endTime))
                        {
                            $statusOnline = 1;
                        }
                                
                        $userFinish = null;
                        
                        //dd($chat);
                        
                        if(!empty($chat->user_finish))
                        {
                            $userFinish = User::where('id', $chat->user_finish)->first();
                        }
                        
                        $getMess = Messages::where('chat_id', $chat->id)->get();

                        if(!empty($getMess))
                        {
                            foreach ($getMess as $keyM => $itemM) {
                                if($itemM->status == 'new')
                                {
                                    $countMessNew++;
                                }
                            }
                        }
                        $chat->messages = $getMess;

                        $shareTo = User::where('id', $chat->share_to_user)->first();

                        if(!empty($shareTo))
                        {
                            $chat->shareTo = $shareTo;
                        }

                        if(!empty($userFinish))
                        {
                            $chat->userFinish = $userFinish;
                        }
                    //}

                    $datachats = $chat;
            
                    //Check Find url condition
                    
                    //$session_push = Session::get('push_mess');
                    
                    $location = $chat->location ?? null;
                    
                    if(!empty($location))
                    {
                        $arr_location = explode(',', $location);
                        $arr_find_url = [];
                    
                        $where = ['status' => 1, 'use_customer' => 'new', 'type' => 'push'];
                        $list_condition = Cms_chats_condition::where($where)->orderBy('id', 'DESC')->get();
                    
                        if(!empty($list_condition) && count($list_condition) > 0)
                        {
                            foreach($list_condition as $keyCondition => $item_condition)
                            {
                                
                                $url_find = $item_condition->url;
                                
                                if(!empty($url_find))
                                {
                                    $arr_url_find = explode(url('/') . '/', $url_find);
                                    
                                    //TH từ khóa url không nhập domain
                                    
                                    if(count($arr_url_find) > 1)
                                    {
                                        $url_find = $arr_url_find[1];
                                    }
                                    
                                    foreach($arr_location as $key => $item_url)
                                    {
                                        $arr_current = explode(url('/') . '/', $item_url);
                                        
                                        if(count($arr_current) > 1)
                                        {
                                            $url = $arr_current[1];
                                            $url_keyurl = trim($url_find, '-');
                                            $start_key = strpos($url, $url_keyurl);
                                            
                                            if($start_key >= 0)
                                            {
                                                $sub_urlpage = substr( $url,  $start_key, strlen($url) );
                                                $arr_urlpage = explode('-', $sub_urlpage);
                                                $arr_keyurl = explode('-', $url_keyurl);
                                                $check_like = false;
                                                
                                                //dd($arr_urlpage);
                                                //dd($arr_keyurl);
                                                
                                                foreach($arr_keyurl as $keyUrl => $valueUrl)
                                                {
                                                    if($keyUrl < count($arr_urlpage) && $valueUrl == $arr_urlpage[$keyUrl])
                                                    {
                                                        $check_like =  true;
                                                    }
                                                    else{
                                                        $check_like = false;
                                                    }
                                                }
                                                
                                                if($check_like == true)
                                                {
                                                    $arr_find_url[] = $item_condition->id;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            
                            if(!empty($arr_find_url))
                            {
                                $where = ['status' => 1];
                                $list_condition_history = Cms_chats_condition::where($where)->whereIn('id', $arr_find_url)->orderBy('id', 'DESC')->get();
                                
                                if(!empty($list_condition_history))
                                {
                                    foreach($list_condition_history as $keyCondition => $condition)
                                    {
                                        
                                        $json_metadata_new = $condition->metadata;
                                        $metadata_new = json_decode($json_metadata_new, true);
                                        $group_name = $condition->name_group;
                                        
                                        if(!empty($metadata_new))
                                        {
                                            $metadata_new['message_sample'] = json_decode($metadata_new['message_sample'], true);
                                        }
                                        
                                        $id_new_old = explode(',', $condition->old_of_new);
                                        $metadata_old = null;
                                        
                                        if(count($id_new_old) > 1)
                                        {
                                            $where['id'] = $id_new_old[1];
                                            $condition_old = Cms_chats_condition::where($where)->orderBy('id', 'DESC')->first();
                                            
                                            if(!empty($condition_old))
                                            {
                                                $json_metadata_old = $condition_old->metadata;
                                                $metadata_old = json_decode($json_metadata_old, true);
                                                if(!empty($metadata_old))
                                                {
                                                    $metadata_old['message_sample'] = json_decode($metadata_old['message_sample'], true);
                                                }
                                            }
                                        }
                                        
                                        $condition['name_group'] = $group_name;
                                        $condition['metadata_new'] = $metadata_new;
                                        $condition['metadata_old'] = $metadata_old;
                                    }
                                }
                            }
                        }
                    }
                    
                }
                $user->orders = Cms_order::where(['customer_id' => $user->id])->get();
                $user->chats = $datachats;
                $user->countMessNew = $countMessNew;
                $user->statusOnline = $statusOnline;
            }

            return response()->json([
                'success' => true,
                'user' => $user,
                'sample' => $list_condition_history
            ]);
        }
        abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    
    public function isReply(Request $request)
    {
        if($request->ajax()){
            $data = [
                'user_reply' => Auth::user()->id,
                // 'status' => 'new'
            ];

            $where = [
                'userchat_id' => $request->id,
                'id' => $request->chatid
            ];

            $check = Chats::where($where)->update($data);
            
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
    
    public function isFinish(Request $request)
    {
        if($request->ajax()){
            $data = [
                'user_finish' => Auth::user()->id,
                'status' => 'close'
            ];

            $where = [
                'id' => $request->chatid
            ];

            $check = Chats::where($where)->update($data);
            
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

        abort(404);
    }
    
    public function isBlock(Request $request)
    {
        if($request->ajax()){

            $where = [
                'userchat_id' => (int)$request->id,
                'user_reply' => Auth::user()->id
            ];
            
            //dd($where);

            $check = Chats::where($where)->delete();
            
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

        abort(404);
    }
    
    public function share(Request $request)
    {
        if($request->ajax()){

            $userchat_id = $request->chatid;
            $seen = $request->seen;
            $user_share = $request->user_share;

            $chats = Chats::find($request->chatid);

            if(!empty($chats))
            {

                $data = [
                    'id_root' => $chats->id,
                    'userchat_id' => $chats->userchat_id,
                    'service_chat' => $chats->service_chat,
                    'share_to_user' => $user_share,
                    'status' => 'new'
                ];

                Chats::where('id', $chats->id)->update(['status' => 'share', 'share_to_user' => $user_share]);

                $check = Chats::create($data);
            
                if($check)
                {
                    $where = ['chat_id' => $chats->id];

                    if($seen == 2) //chỉ xem tin của khách
                    {
                        $where['user_reply'] = null;
                    }

                    $message = Messages::where($where)->get()->each(function($item) use($check){
                        $copyMess = $item->replicate();
                        $copyMess->chat_id = $check->id;
                        $copyMess->status = 'new';
                        $copyMess->save();
                    });

                    return response()->json([
                        'success' => true
                    ]);
                }
            }
            
            return response()->json([
                'success' => false
            ]);
        }

        abort(404);
    }
    
    public function statusOnline(Request $request)
    {
        if($request->ajax()){
            $status_online = $request->status;

            $check = User::where('id', Auth::id())->update(['status_online' => $status_online]);
            
            if($check)
            {
                $status = true;
            }
            else{
               $status = false; 
            }
            return response()->json([
                'success' => $status
            ]);
        }
    }
    
    public function statusChat(Request $request)
    {
        if($request->ajax()){
            
            $status_chat = $request->status;

            $check = User::where('id', Auth::id())->update(['status_chat' => $status_chat]);
            
            if($check)
            {
                $status = true;
            }
            else{
                $status = false; 
            }
            return response()->json([
                'success' => $status
            ]);
        }
    }
    
    public function statusMess(Request $request)
    {
        if($request->ajax()){
            $userchat = $request['userchat'];

            $where = ['userchat_id' => $userchat, 'user_reply' => null, 'status' => 'new'];

            if(isset($request['chat']) && $request['chat'] != null)
            {
                $chat = $request['chat'];
                $where['chat_id'] = $chat;
            }

            //dd($where);

            $check = Messages::where($where)->update(['status' => 'seen']);
            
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

    public function sendMessage(Request $request)
    {
        if($request->ajax()){

            $chat = $request['chat'];
            $userchat = $request['userchat'];
            $message = $request['message'];

            $getChat = Chats::where(['id' => $chat, 'status' => 'new'])->get();
            //dd($chat);

            if(count($getChat) > 0)
            {
                $dataMessage = array(
                    'chat_id' => $getChat[0]->id,
                    'userchat_id' => $getChat[0]->userchat_id,
                    'user_reply' => Auth::user()->id,
                    'message' => $message
                );

                $checkMessage = Messages::create($dataMessage);

                if($checkMessage)
                {
                    return response()->json([
                        'success' => true,
                        'message' => $message
                    ]);
                }
                else{
                    return [
                        'error' => true,
                        'message' => 'Thêm dữ liệu thất bại'
                    ];
                }
            }else{
                return [
                    'error' => true,
                    'message' => 'Hội thoại không còn hoạt động'
                ];
            }
        }
    }

    // Lời chào

    public function addGreeting(Request $request)
    {
        if($request->ajax()){
            
            $content = $request['content'];

            $data = array(
                'metadata' => $content,
                'type' => 'greeting-chat'
            );

            $checkExist = Cms_one::where('type', 'greeting-chat')->first();
            
            if(!empty($checkExist))
            {
                $check = Cms_one::where('type', 'greeting-chat')->update($data);
            }
            else{
                $check = Cms_one::create($data);
            }
            
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }else{
                return response()->json([
                    'success' => false
                ]);
            }
        }

        abort(404);
    }

    // Degin tin mẫu

    public function groupSample(Request $request)
    {
        if($request->ajax()){

            $permission = $request['quyen'];
            $content = $request['content'];

            $data = array(
                'content' => $content,
                'permission' => $permission
            );

            $groupSample = GroupSample::where('status', 1)->get();

            if(!empty($groupSample))
            {
                foreach ($groupSample as $key => $value) {
                    $value->user = User::find($value->auth);
                }
            }

            return response()->json([
                'success' => true,
                'groupSample' => $groupSample
            ]);
        }

        abort(404);
    }

    public function detailGroupSample(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];

            $data = GroupSample::where('id', $id)->first();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        abort(404);
    }

    public function saveGroupSample(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];
            $permission = $request['quyen'];
            $title = $request['title'];

            $data = array(
                'title' => $title,
                'permission' => $permission,
                'auth' => Auth::user()->id
            );

            if(is_numeric($id))
            {
                $check = GroupSample::where('id', $id)->update($data);
                if($check)
                {
                    $checkGroupSample = GroupSample::where('id', $id)->first();
                }
            }
            else{
                $checkGroupSample = GroupSample::create($data);
            }

            if($checkGroupSample)
            {
                return response()->json([
                    'success' => true,
                    'id' => $checkGroupSample->id
                ]);
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Lưu dữ liệu thất bại'
                ];
            }
        }

        abort(404);
    }

    public function delGroupSample(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];

            $checkGroupSample = GroupSample::where('id', $id)->delete();

            if($checkGroupSample)
            {
                return response()->json([
                    'success' => true,
                ]);
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Xóa dữ liệu thất bại'
                ];
            }
        }

        abort(404);
    }

    public function listMessSample(Request $request)
    {
        if($request->ajax()){

            $permission = $request['quyen'];
            $content = $request['content'];

            $data = array(
                'content' => $content,
                'permission' => $permission
            );

            $messageSample = MessageSample::where('status', 1)->get();

            if(!empty($messageSample))
            {
                foreach ($messageSample as $key => $value) {
                    $value->user = User::find($value->auth);
                    $value->group = GroupSample::where(['status' => 1, 'id' => $value->group])->first();
                }
            }

            return response()->json([
                'success' => true,
                'messageSample' => $messageSample
            ]);
        }

        abort(404);
    }

    public function checkboxGroup(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];

            $get = GroupSample::find($id);
            
            if($get->show == 1)
            {
                $dataUpdate = ['show' => 0];
            }
            else{
                $dataUpdate = ['show' => 1];
            }
            
            $check = GroupSample::where('id', $id)->update($dataUpdate);
            
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }

        abort(404);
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

    public function saveMessSample(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];
            $group = $request['group'];
            $permission = $request['quyen'];
            $title = $request['title'];
            $content = $request['content'];

            $data = array(
                'group' => $group,
                'title' => $title,
                'content' => $content,
                'permission' => $permission,
                'auth' => Auth::user()->id
            );

            if(is_numeric($id))
            {
                $check = MessageSample::where('id', $id)->update($data);
                if($check)
                {
                    $checkMessage = MessageSample::where('id', $id)->first();
                }
            }
            else{
                $checkMessage = MessageSample::create($data);
            }

            if($checkMessage)
            {
                return response()->json([
                    'success' => true,
                    'id' => $checkMessage->id
                ]);
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Lưu dữ liệu thất bại'
                ];
            }
        }

        abort(404);
    }

    public function delMessSample(Request $request)
    {
        if($request->ajax()){

            $id = $request['id'];

            $checkMessage = MessageSample::where('id', $id)->delete();

            if($checkMessage)
            {
                return response()->json([
                    'success' => true,
                ]);
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Xóa dữ liệu thất bại'
                ];
            }
        }

        abort(404);
    }
    
    // Condition PUSH

    public function index_condition()
    {
        $where = ['status' => 1, 'use_customer' => 'new', 'type' => 'push'];
        $list = Cms_chats_condition::where($where)->orderBy('sort', 'DESC')->orderBy('id', 'DESC')->get();
        return view(self::VIEW.'condition.list', compact('list'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create_condition()
    {
        return view(self::VIEW . 'condition.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store_condition(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $data_new = $data['data_new'];
            $data_old = $data['data_old'];
            //dd($data_new);
            $check_new = Cms_chats_condition::create($data_new);
            $check_old = Cms_chats_condition::create($data_old);
            
            if($check_new->exists && $check_old->exists) {
                
                $id_new = $check_new->id;
                $id_old = $check_old->id;
                
                $old_of_new = $id_new . ',' . $id_old;
                $data_new['old_of_new'] = $old_of_new;
                $data_old['old_of_new'] = $old_of_new;
                
                $check_update_new = Cms_chats_condition::where('id', $id_new)->update($data_new);
                $check_update_old = Cms_chats_condition::where('id', $id_old)->update($data_old);
                
                if($check_update_new && $check_update_old)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }
            }
        }
        abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    
    public function show_condition($id)
    {
        $item = Cms_chats_condition::find($id);
        $old_of_new = explode(',', $item->old_of_new);
                
        $item_old = null;
        
        if(count($old_of_new) > 1)
        {
            $id_old = $old_of_new[1];
        
            $item_old = Cms_chats_condition::where(['id' => $id_old])->first();
        }
        return view(self::VIEW . 'condition.edit', compact('item', 'item_old'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update_condition(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $data_new = $data['data_new'];
            $data_old = $data['data_old'];
            
            //dd($data_old);
            
            $check = Cms_chats_condition::where('id', $id)->first();
            $arr_old_of_new = explode(',', $check->old_of_new);
            
            if($data_new['type'] == 'bot')
            {
                $where = [
                    'title' => $data_new['title']
                ];
                
                $message = 'Title đã tồn tại, vui lòng nhập title khác';
            }
            else{
                $where = [
                    'url' => $data_new['url'],
                    'type' => 'push'
                ];
                
                $message = 'Từ khóa Url đã tồn tại, vui lòng nhập Từ khóa Url khác';
            }
            
            $check = Cms_chats_condition::where($where)->whereNotIn('id', $arr_old_of_new)->get();

            if (count($check) > 0) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ]);
            } else {
                
                $exits_old = null;
                
                if(count($arr_old_of_new) > 1)
                {
                    $id_old = $arr_old_of_new[1];
                
                    $exits_old = Cms_chats_condition::where(['id' => $id_old])->first();
                }
                
                $check_update_new = Cms_chats_condition::where('id', $id)->update($data_new);
                
                if(!empty($exits_old))
                {
                    //$data_old['old_of_new'] = $id . ',' . $exits_old->id;
                    $check = Cms_chats_condition::where('id', $exits_old->id)->update($data_old);
                }
                else{
                    //$data_old['old_of_new'] = $old_of_new;
                    //$check = Cms_chats_condition::create($data_old);
                }
                
                if ($check_update_new == 1 || $check == 1) {
                    return response()->json([
                        'success' => true
                    ]);
                }
            }
        }
        abort(404);
    }
    
    public function updateSort(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $id = $data['id'];
            $update = ['sort' => $data['data']];
            Cms_chats_condition::where('id', $id)->update($update);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
    
    public function updateTypeCondition(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $id = $data['id'];
            $data = $data['data'];
            $where = ['type_condition' => 'all-url'];
            $update = ['type_condition' => $data];
            //dd($update);
            Cms_chats_condition::where($where)->update(['type_condition' => 'url']);
            Cms_chats_condition::where('id', $id)->update($update);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
    
    public function searchGroup(Request $request)
    {
        if ($request->ajax()) {
            
            $data = $request->all();
            $name_group = $data['name_group'];

            $result_old = null;

            // $result_new = Cms_chats_condition::where(function($querys) use ($name_group){
            //     $querys->orWhere(['name_group' => $name_group, 'url' => $name_group]);
            // })->where(['use_customer' => 'new'])->first();

            $result_new = Cms_chats_condition::where(function($querys) use ($name_group){
                $querys->orWhere('name_group' , 'like', '%' . $name_group . '%');
                $querys->orWhere('url' , 'like', '%' . $name_group . '%');
            })->where(['use_customer' => 'new'])->get();

            if(!empty($result_new))
            {
                foreach ($result_new as $key => $value) {
                    $value->message_sample = json_decode($value->message_sample, false);
                    if($value->title == '')
                    {
                        $value->name_group = $value->url;
                    }
                }
                //$result_new->message_sample = json_decode($result_new->message_sample, false);
            }
            // $result_old = Cms_chats_condition::where(['name_group' => $data['name_group'], 'use_customer' => 'old'])->first();
            // $result_old->message_sample = json_decode($result_old->message_sample, false);
            
            return response()->json([
                'success' => true,
                'sample_new' => $result_new,
                'sample_old' => $result_old
            ]);
        }
        abort(404);
    }

    public function destroy_condition(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            //Cms_chats_condition_item::where('id_sidedishes', $id)->delete();
            $get = Cms_chats_condition::where('id', $id)->first();
            if(!empty($get))
            {
                $old_new = explode(',', $get->old_of_new);
                Cms_chats_condition::whereIn('id', $old_new)->delete();
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }

    private function renderCodeOrder()
    {
        // CMS+day+year+hour+second+milisecond
        $day = date('d',time());
        $year = date('y',time());
        $hour = date('h',time());
        $second = date('i',time());
        $milisecond = date('s',time());
        $string = 'CMS';
        return $string.$day.$year.$hour.$second.$milisecond;
    }
    
    public function createOrder_Excel(Request $request)
    {
        if ($request->ajax()) {
            
            $data = $request->all();
            $data['order_code'] = $this->renderCodeOrder();
            $order_customer = $data['order_customer'];
            $order_phone = $data['order_phone'];
            $order_email = $data['order_email'];
            $order_address = $data['order_address'];
            $order_note = $data['order_note'];
            $content = $data['order_content'];
            //dd($data);
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $style_title = array('font' => ['bold' => true]);
            $style_price = array('font' => ['align' => 'right']);
            $style_table = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => Border::BORDER_THICK,
                        'color' => array('argb' => '000000'),
                    ),
                ),
            );

            $sheet->setCellValue('A1', 'Thông tin người nhận')->getStyle('A1')->applyFromArray($style_title);
            $sheet->setCellValue('A3', 'Họ và tên');
            $sheet->setCellValue('C3', $order_customer);

            $sheet->setCellValue('A4', 'Số điện thoại');
            $sheet->setCellValue('C4', $order_phone);

            $sheet->setCellValue('A5', 'Email');
            $sheet->setCellValue('C5', $order_email);

            $sheet->setCellValue('A6', 'Địa chỉ');
            $sheet->setCellValue('C6', $order_address);

            $sheet->setCellValue('A7', 'Ghi chú');
            $sheet->setCellValue('C7', $order_note);

            $sheet->setCellValue('A9', 'Chi tiết đơn hàng')->getStyle('A9')->applyFromArray($style_title);
            $sheet->setCellValue('A11', 'STT')->getStyle('A11')->applyFromArray($style_title);
            $sheet->mergeCells('B11:D11')->setCellValue('B11', 'Sản phẩm')->getStyle('B11')->applyFromArray($style_title);
            $sheet->mergeCells('E11:F11')->setCellValue('E11', 'Giá')->getStyle('E11')->applyFromArray($style_title);
            $sheet->setCellValue('G11', 'Số lượng')->getStyle('G11')->applyFromArray($style_title);
            $sheet->mergeCells('H11:I11')->setCellValue('H11', 'Tổng')->getStyle('H11')->applyFromArray($style_title);
            
            $start = 12;

            if(!empty($content)){

                $total = 0;

                foreach ($content as $key => $value) {

                    $price_an_pro = $value['quantity'] * $value['price'];

                    $sheet->setCellValue('A'.$start, $key + 1);

                    $sheet->mergeCells('B' . $start . ':D' . $start)
                    ->setCellValue('B'.$start, $value['name']);

                    $sheet->mergeCells('E' . $start . ':F' . $start)
                    ->setCellValue('E'.$start, number_format($value['price']).'đ')
                    ->getStyle('E' . $start)->getAlignment()->setHorizontal('right');

                    $sheet->setCellValue('G'.$start, $value['quantity']);

                    $sheet->mergeCells('H' . $start . ':I' . $start)
                    ->setCellValue('H'.$start, number_format($price_an_pro).'đ')
                    ->getStyle('H' . $start)->getAlignment()->setHorizontal('right');

                    $start++;
                    $total += $price_an_pro;
                }

                $sheet->mergeCells('A' . $start . ':G' . $start)
                ->setCellValue('A' . $start, 'Tổng đơn')
                ->getStyle('A' . $start)->applyFromArray($style_title);

                $sheet->mergeCells('H' . $start . ':I' . $start)
                ->setCellValue('H' . $start, number_format($total).'đ')
                ->getStyle('H' . $start)->getAlignment()->setHorizontal('right')
                ->applyFromArray($style_title);

                $sheet->getStyle('A11:I' . $start)->applyFromArray($style_table);
            }

            $writer = new Xlsx($spreadsheet);
            $writer->save('resources/views/cms/pages/chats/bill'.time().'.xlsx');
            
            //$check = Cms_order::create($data);
            
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
    
    public function createOrder(Request $request)
    {
        if ($request->ajax()) {
            
            $data = $request->all();
            $customer_id = $data['customer_id'];
            $data['order_code'] = $this->renderCodeOrder();
            $data['order_payment'] = 'cod';

            $order_content = $data['order_content'];

            if(!empty($order_content))
            {
                foreach($order_content as $key => $value) {
                    $order_content[$key]['associatedModel'] = Cms_products::getOne($value['id']);
                }
            }

            $data['order_content'] = json_encode($order_content);

            $check_user = User::where('id', $customer_id)->first();
            $data_user = [];

            if(empty($check_user->phone))
            {
                $data_user['phone'] = $data['order_phone'];
            }

            if($check_user->email == 'default')
            {
                $data_user['email'] = $data['order_email'];
            }

            if(!empty($data_user))
            {
                User::where('id', $customer_id)->update($data_user);
            }

            $check = Cms_order::create($data);
            
            return response()->json([
                'success' => true,
                'order_code' => $data['order_code'],
                'order_id' => $check->order_id 
            ]);
        }
        abort(404);
    }
    
    // Condition BOT

    public function index_bot()
    {
        $where = ['status' => 1, 'type' => 'bot'];
        $list = Cms_chats_condition::where($where)->orderBy('sort', 'DESC')->orderBy('id', 'DESC')->get();
        return view(self::VIEW.'conditionBot.list', compact('list'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create_bot()
    {
        return view(self::VIEW . 'conditionBot.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store_bot(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            // dd($data);
            $check = Cms_chats_condition::create($data['data']);
            if($check->exists) {
                /*if(!empty($data['dataItem']))
                {
                    foreach ($data['dataItem'] as $key => $value) {
                        $value['id_sidedishes'] = $check->id;
                        //Cms_chats_condition_item::create($value);
                    }
                }*/
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    
    public function show_bot($id)
    {
        $item = Cms_chats_condition::find($id);
        //$items = Cms_chats_condition_item::where('id_sidedishes', $id)->get();
        return view(self::VIEW . 'conditionBot.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update_bot(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $data_p = $data['data'];
            // $data_item = $data['dataItem'];

            //dd($data);
            
            $where = [
                'title' => $data_p['title'],
                'type' => 'bot',
                ['id', '!=', $id]
            ];
            
            $message = 'Title đã tồn tại, vui lòng nhập title khác';
            
            $check = Cms_chats_condition::where($where)->get();

            if (count($check) > 0) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ]);
            }else {
                if (Cms_chats_condition::where('id', $id)->update($data_p))
                {
                    return response()->json([
                        'success' => true
                    ]);
                }
            }
        }
        abort(404);
    }
    
    public function updateSortBot(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $id = $data['id'];
            $update = ['sort' => $data['data']];
            Cms_chats_condition::where('id', $id)->update($update);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
    
    public function updateTypeBot(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $id = $data['id'];
            $data = $data['data'];
            $where = ['type_condition' => 'all-url'];
            $update = ['type_condition' => $data];
            //dd($update);
            Cms_chats_condition::where($where)->update(['type_condition' => 'url']);
            Cms_chats_condition::where('id', $id)->update($update);
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
    
    public function useBot(Request $request)
    {
        if($request->ajax()){
            $status_online = $request->status;

            $where = [
                'type' => 'use-botchat'
            ];

            $exist = Cms_one::where($where)->first();
            
            $dataForm = [
                'type' => 'use-botchat',
                'status' => $status_online
            ];
            
            if(!empty($exist))
            {
                $check = Cms_one::where($where)->update($dataForm);
            }
            else{
                $check = Cms_one::create($dataForm);
            }
            
            if($check)
            {
                $status = true;
            }
            else{
               $status = false; 
            }
            
            return response()->json([
                'success' => $status
            ]);
        }
    }

    public function destroy_bot(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            //Cms_chats_condition_item::where('id_sidedishes', $id)->delete();
            Cms_chats_condition::where('id', $id)->delete();
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
}