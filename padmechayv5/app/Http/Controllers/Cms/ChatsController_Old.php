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
use Illuminate\Support\Facades\Hash;
use Cache;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\PermissionRegistrar;

class ChatsController extends Controller
{
    const VIEW = "cms.pages.chats.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $role = Role::where('status', 1)->get();
        $role_user = DB::table('role_user')->where('user_id', Auth::id())->first();

        $whereUser = ['status' => 2];
        
        $chats = null;
        $userShare = [];
        $idChatShare = [];
        
        // else{

            if(isset($request->userchat_id))
            {
                $whereUser['id'] = $request->userchat_id;
            }else{
                if(!empty($role_user))
                {
                    $get_role = Role::where(['status'=> 1, 'id' => $role_user->role_id])->first();
                    if(!empty($get_role))
                    {
                        $chats = Chats::where(function ($query) {
                                    $query->where(['share_to_user' => null,'user_reply' => null]);
                                })
                                ->orWhere('user_reply', '=', Auth::id())
                                ->orWhere(function ($query) {
                                    $query->where(['share_to_user' => Auth::id(),'user_reply' => null]);
                                })
                                ->get();
    
                        if(!empty($chats))
                        {
                            foreach ($chats as $key => $value) {
                                $userShare[] = $value->userchat_id;
                                $idChatShare[] = $value->id;
                            }
                        }
                    }
                }
                else{
    
                    $whereChat['user_reply'] = Auth::id();
    
                    $chats = Chats::where(['share_to_user' => Auth::id(),'user_reply' => null])
                            ->orWhere(['user_reply' => Auth::id()])->get();
    
                    if(!empty($chats))
                    {
                        if(!empty($chats))
                        {
                            foreach ($chats as $key => $value) {
                                $userShare[] = $value->userchat_id;
                                $idChatShare[] = $value->id;
                            }
                        }            
                    }
                }
            }
            
        // }

        // dd($userShare);
        if(!empty($request->datasearch))
        {
            $dataSeach = $request->datasearch;
            
            if(!empty($dataSeach['username']))
            {
                $users = User::orWhere('name' , 'LIKE', '%' . $dataSeach['username'] . '%')->orWhere('email' , 'LIKE', '%' . $dataSeach['username'] . '%')->get();
            }
            // dd($request->datasearch);
        }else{

            if(!empty($userShare))
            {
                $users = User::where($whereUser)->whereIN('id', $userShare)->get();
            }
            else{
                $users = User::where($whereUser)->get();
            }
            
        }

        $userAdmin = User::whereNotIn('users.status', [2])/*->leftjoin('cms_department', 'users.department','cms_department.id')
                ->select(['users.id as id', 'users.name as name', 'email', 'users.created_at', 'users.updated_at', 'users.status', 'cms_department.name as department_name'])
                */->get();

        if(!empty($users))
        {
            foreach ($users as $key => $user) {
                if (Cache::has('online-' . $user->id))
                {
                    $user->statusOnline = 1;
                }
                else
                {
                    $user->statusOnline = 0;
                }
            }
        }
        //dd($users);
        $chats = [];
        $getMessArr = $datachats = [];
        $countMessNew = 0;

        $pagechat = true;

        if($request->ajax()){

            if(!empty($users))
            {
                foreach ($users as $keyI => $item) {
                    if($item->id != Auth::user()->id)
                    {
                        $where = [
                            'userchat_id' => $item->id,
                            // 'status' => 'active'
                        ];
    
                        if(!empty($idChatShare)){
                            $chats = Chats::where($where)->whereIN('id', $idChatShare)->get();
                        }
    
                        $countMessNew = 0;
    
                        if(count($chats) > 0)
                        {
                            foreach ($chats as $keyC => $itemC) {
                                $getMess = Messages::where('chat_id', $itemC->id)/*->whereNotIn('status', ['close'])*/->get();
    
                                $userFinish = User::where('id', $itemC->user_finish)->first();
    
                                if(!empty($getMess))
                                {
                                    foreach ($getMess as $keyM => $itemM) {
                                        if($itemM->status == 'new' && $itemM->user_reply == '')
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
                        }
                        $item->chats = $datachats;
                        $item->countMessNew = $countMessNew;
                    }
                    
                }
            }
            return response()->json([
                'success' => true,
                'users' => $users
            ]);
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
                                    if($itemM->status == 'new' && $itemM->user_reply == '')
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

            $groupSample = GroupSample::where('status', 1)->get();

            if(!empty($groupSample))
            {
                foreach($groupSample as $keyG => $itemG)
                {
                    $itemG->messageSample = MessageSample::where(['group' => $itemG->id, 'status' => 1])->get();
                }
            }

            return view(self::VIEW.'list', compact('userAdmin', 'users', 'pagechat', 'groupSample', 'countMessNew'));
        }
    }

    public function detail(Request $request)
    {

        if($request->ajax()){

            $user = User::find($request['userchat']);
            $datachats = [];
            $countMessNew = 0;
                
                

            if(!empty($user))
            {
            
                $role = Role::where('status', 1)->get();
                $role_user = DB::table('role_user')->where('user_id', Auth::id())->first();
                
                $where = [
                    'userchat_id' => $user->id,
                    // 'status' => 'active'
                ];
                
                $chat = null;
                
                if(!empty($role_user))
                {
                    $get_role = Role::where(['status'=> 1, 'id' => $role_user->role_id])->first();
                    if(!empty($get_role))
                    {
                        $chat = Chats::where(function ($query) {
                                    $query->where(['share_to_user' => null,'user_reply' => null]);
                                })
                                ->orWhere('user_reply', '=', Auth::id())
                                ->orWhere(function ($query) {
                                    $query->where(['share_to_user' => Auth::id(),'user_reply' => null]);
                                })
                                ->first();
                    }
                }
                else{
                    $chat = Chats::where(['share_to_user' => Auth::id(),'user_reply' => null])
                        ->orWhere(['user_reply' => Auth::id()])->first();
                }

                if(!empty($chat))
                {
                    // foreach ($chats as $keyC => $itemC) {

                        $userFinish = User::where('id', $chat->user_finish)->first();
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
                    // }

                    $datachats = $chat;
                }
                $user->chats = $datachats;
                $user->countMessNew = $countMessNew;
            }

            return response()->json([
                'success' => true,
                'user' => $user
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
}
