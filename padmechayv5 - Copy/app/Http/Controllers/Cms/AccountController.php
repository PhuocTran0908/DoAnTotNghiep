<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_config;
use App\Models\Cms_department;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\PermissionRegistrar;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    const VIEW = "cms.pages.account.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('admin');
    }

    public function resetPassword(Request $request)
    {
        if($request->ajax()){
            $dataUser = array(
                'password' => Hash::make($request['password']),
            );

            if (Auth::user()->update($dataUser)) {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return [
                    'error' => true,
                    'message' => 'Tài khoản không tồn tại'
                ];
            }
        }
        return view(self::VIEW.'reset-password');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    
    public function infor()
    {
        $departments = Cms_department::where('status', 1)->get();
        $user = Auth()->user();
        return view(self::VIEW . 'edit', compact('user', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            
            $user = Auth::user();

            if ($user['id'] > 0) {
                $checkEmail = User::where(['email' => $data['email'], ['id', '!=', Auth::user()->id]])->get();

                if (count($checkEmail) > 0) {
                    $message = 'Email đã tồn tại, vui lòng nhập email khác';

                    return response()->json([
                        'success' => false,
                        'message' => 'Email đã tồn tại, vui lòng nhập email khác'
                    ]);
                } else {
                    $dataUser = array(
                        'name' => $data['name'],
                        'email' => $data['email']
                    );
                    
                    if(!empty($data['password']))
                    {
                        $dataUser['password'] = Hash::make($data['password']);
                    }

                    if (Auth::user()->update($dataUser)) {
                        return response()->json([
                            'success' => true
                        ]);
                    }

                    //dd($dataUser);

                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'User không tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function updateStatus(Request $request, $id)
    {
        if ($request->ajax()) {

            $user = Auth::user();

            if ($user['id'] != '') {
                if ($user->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }

                $checkUser = Auth::user()->update(['status' => $status]);

                if ($checkUser) {
                    return response()->json([
                        'success' => true,
                        'status' => $status
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'User không tồn tại'
                ]);
            }
        }
        abort(404);
    }
}
