<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_config;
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
use App\Models\Cms_department;

class AdminController extends Controller
{
    const VIEW = "cms.pages.admin.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('admin');
    }

    public function index()
    {
        $role = Role::where('status', 1)->get();
        $role_user = DB::table('role_user')->where('user_id', Auth::id())->get();
        $users = DB::table('users')->leftjoin('role_user', 'users.id','user_id')->leftjoin('roles', 'role_id','roles.id')->leftjoin('cms_department', 'users.department','cms_department.id')->whereNotIn('users.status', [2]);
        if(!empty($role_user))
        {
            $get_role = Role::where(['status'=> 1, 'id' => $role_user[0]->role_id])->get();
            if(!empty($get_role))
            {
                if($get_role[0]->name != 'super-admin')
                {
                    $users->where('roles.name', $get_role[0]->name);
                }
            }
        }
        $users->where(['users.status' => 1, 'published' => 1]);
        $users->select(['users.id as id', 'users.name as name', 'email', 'users.created_at', 'users.updated_at', 'users.status', 'roles.name as role_name', 'roles.id as role_id', 'cms_department.name as department_name']);
        $users = $users->get();
        
        return view(self::VIEW.'list', compact('users', 'role'));
    }
    public function renderAdminbar(){
        $routeName = Route::currentRouteName();
        $infoWebsite = Cms_config::overview();
        $id = Route::current()->originalParameter('id');
        $nameWebsite = 'ClickCMS';
        $user = Auth::user();
        if (!empty($infoWebsite)){
            $nameWebsite = json_decode($infoWebsite->value)->name_website;
        }
        return view('cms.components.adminbar',compact('nameWebsite','routeName','id','user'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = Cms_department::where('status', 1)->get();
        return view(self::VIEW . 'create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $user = User::where('email', $data['email'])->get();
            if (count($user) > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email đã tồn tại, vui lòng nhập email khác'
                ]);
            } else {
                $dataUser = array(
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                );

                $check = User::create($dataUser);

                if ($check) {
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
    public function show($id)
    {
        $user = User::find($id);
        $departments = Cms_department::where('status', 1)->get();
        return view(self::VIEW . 'edit', compact('user', 'departments'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = $request->all();

            $user = User::find($id);

            if ($user['id'] > 0) {
                $checkEmail = User::where(['email' => $data['email'], ['id', '!=', $id]])->get();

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

                    if (User::where('id', $id)->update($dataUser)) {
                        return response()->json([
                            'success' => true
                        ]);
                    }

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

            $user = User::find($id);

            if ($user['id'] != '') {
                if ($user->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }

                $checkUser = User::where('id', $id)->update(['status' => $status]);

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

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        if ($request->ajax()) {
            $checkUser = User::where('id', $id)->get();
            if(count($checkUser) > 0)
            {
                $role = Role::where('name', $request->role_current)->get();
                if(count($role) > 0)
                {
                    $roleOfUser = User::find($id)->removeRole($request->role_current);
                    $del_role_user = DB::table('role_user')->where(['role_id' => $role[0]->id, 'user_id' => $id])->delete();

                    if($del_role_user)
                    {
                        $checkUser = User::where('id', $id)->delete();

                        if ($checkUser) {
                            return response()->json([
                                'success' => true
                            ]);
                        } else {
                            return response()->json([
                                'success' => false,
                                'message' => 'Xóa thất bại'
                            ]);
                        }
                    }
                }
                else {

                    $del_User = User::where('id', $id)->delete();

                    if($del_User)
                    {
                        return response()->json([
                            'success' => true
                        ]);
                    }else{
                        return response()->json([
                            'success' => false,
                            'message' => 'Xóa user thất bại'
                        ]);
                    }
                }
            }else {
                return response()->json([
                    'success' => false,
                    'message' => 'User không tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function listRole()
    {
        $roles = Role::all();
        return view(self::VIEW.'role/listRole', compact('roles'));
    }

    public function createRole()
    {
        return view(self::VIEW.'role/create');
    }

    public function storeRole(Request $request)
    {
        if ($request->ajax()) {

            $data = $request->all();

            $checkRole = Role::where(['name' => $request->name])->get();

            if(count($checkRole) == 0)
            {
                $dataRole = array(
                    'name' => $data['name'],
                );

                // $check = DB::table("roles")->insert($dataRole);
                $check = Role::create($dataRole);

                if($check)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Chức vụ đã tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function showRole($id)
    {
        $role = Role::find($id);
        return view(self::VIEW.'role/edit', compact('role'));
    }

    public function updateRole(Request $request, $id)
    {
        if ($request->ajax()) {

            $data = $request->all();

            $role = Role::find($request->id);

            $data = $request->all();

            $checkRole = Role::where(['name' => $request->name, ['id', '!=', $id]])->get();

            if(count($checkRole) == 0)
            {
                $dataRole = array(
                    'name' => $data['name'],
                );

                // $check = DB::table("roles")->insert($dataRole);
                $check = Role::where('id', $id)->update($dataRole);

                if($check)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Chức vụ đã tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function destroyRole(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;

            $role = Role::find($id);
            $roleHasPer = DB::table('role_has_permissions')->where('role_id', $id)->get();
            $role_user = DB::table('role_user')->where('role_id', $id)->get();

            if(count($role_user) > 0)
            {
                $error = true;

                foreach ($role_user as $key => $value) {
                    if(User::find($value->user_id)->removeRole($role->name))
                    {
                        $error = false;
                    }
                }

                if($error == false)
                {
                    
                    $del_role_user = DB::table('role_user')->where('role_id', $id)->delete();

                    if($del_role_user)
                    {
                        $error = true;

                        foreach ($roleHasPer as $key => $value) {
                            $per_name = Permission::find($value->permission_id)->name;
                            if($role->revokePermissionTo($per_name))
                            {
                                $error = false;
                            }
                        }
                        
                        if($error == false)
                        {
                            $del_role = Role::where('id', $id)->delete();
                            if($del_role)
                            {
                                return response()->json([
                                    'success' => true
                                ]);
                            }
                        }
                    }
                }

            } else {

                $del_role = Role::where('id', $id)->delete();

                if($del_role)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }else{
                    return response()->json([
                        'success' => false,
                        'message' => 'Xóa chức vụ thất bại'
                    ]);
                }
            }
        }
        abort(404);
    }

    public function statusRole(Request $request, $id)
    {
        if ($request->ajax()) {

            $role = Role::find($id);

            if ($role['id'] != '') {
                if ($role->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }

                $checkUser = Role::where('id', $id)->update(['status' => $status]);

                if ($checkUser) {
                    return response()->json([
                        'success' => true,
                        'status' => $status
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Chức vụ không tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function setRole(Request $request, $id)
    {
        if ($request->ajax()) {
            $user = User::find($id);
            if($request->id == 0)
            {

                $role = Role::where('name', $request->role_current)->get()[0];
                $roleHasPer = DB::table('role_has_permissions')->where('role_id', $role->id)->get();

                $error = true;

                if(count($roleHasPer) > 0)
                {
                    foreach ($roleHasPer as $key => $value) {
                        if($user->revokePermissionTo($value->permission_id))
                        {
                            $error = false;
                        }
                    }
                }

                if($error == false)
                {
                    $removeRole = $user->removeRole($request->role_current);
                    if($removeRole)
                    {
                        $del_role_user = DB::table('role_user')->where('user_id', $id)->delete();
                        if($del_role_user)
                        {
                            return response()->json([
                                'success' => true,
                                'message' => 'Gỡ chức vụ của user thành công'
                            ]);
                        }
                    }
                }
            }
            else{
                
                $role = Role::find($request->id);
                $roleHasPer = DB::table('role_has_permissions')->where('role_id', $request->id)->get();
                if(count($roleHasPer) > 0)
                {
                    $checkUserRole = DB::table("role_user")->where(['user_id' => $id])->get();

                    if(count($checkUserRole) == 0)
                    {
                        $check = DB::table("role_user")->insert([
                            'role_id' => $request->id,
                            'user_id' => $id
                        ]);
                    } else {
                        $id_roleUser = $checkUserRole[0]->id;
                        $data = [
                            'role_id' => $request->id,
                            'user_id' => $id
                        ];
                        $check = DB::table("role_user")->where('id', $id_roleUser)->update($data);
                    }

                    if ($check) {
                        if ($user->syncRoles($role->name)) {
                            return response()->json([
                                'success' => true
                            ]);
                        } else {
                            return response()->json([
                                'success' => false,
                                'message' => 'Set quyền thất bại'
                            ]);
                        }
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Thêm dữ liệu thất bại'
                        ]);
                    }
                } else {
                    return response()->json([
                        'success' => false,
                        'status_per' => false,
                        'message' => 'Chức vụ này chưa có quyền thao tác nào, bạn vui lòng cấp quyền cho chức vụ này'
                    ]);
                }
            }
            
        }
        abort(404);
    }

    public function permission(Request $request)
    {
        $role = Role::all();
        $roleAndPer = DB::table('roles')
            ->join('role_has_permissions', 'roles.id', '=', 'role_has_permissions.role_id')
            ->join('permissions', 'permissions.id', '=', 'permission_id')
            ->select('roles.name as role_name', 'roles.id as role_id', 'permissions.id as per_id', 'permissions.name as per_name', 'permissions.title as permissions_title')
            ->get();

        $roleHasPer = array();
        if (!empty($roleAndPer)) {
            foreach ($roleAndPer as $key => $value) {
                $roleHasPer[$value->role_name][$value->per_id] = $value->permissions_title;
            }
        }
        if(isset($_GET['name']))
        {
            Permission::create(['name'=> $_GET['name']]);
        }
        return view(self::VIEW . 'permission', compact('role', 'roleHasPer'));
    }

    public function post_permission(Request $request){
        if($request->ajax()){
            $arrRoleHasPerr = $request->arrPer;
            if(!empty($arrRoleHasPerr))
            {
                $error = false;
                foreach ($arrRoleHasPerr as $key => $value) {
                    $role = Role::where('name', $key)->get()[0];
                    $checkRole = $role->givePermissionTo($value);
                    if(!$checkRole)
                    {
                        $error = true;
                    }
                }

                if($error == false)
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
            }else{
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }

    public function destroy_permission(Request $request)
    {
        if ($request->ajax()) {
            $per = $request->id;
            $roleName = $request->role;
            $role = Role::where('name', $roleName)->get()[0];

            if (!empty($role)) {
                $perOfUser = Permission::where('id', $per)->get()[0]->name;
                $check = DB::table("role_has_permissions")->where(["role_id" => $role->id, 'permission_id' => $per])->delete();

                if ($check) {
                    $perOfUser = Permission::where('id', $per)->get()[0]->name;
                    $role->revokePermissionTo($perOfUser);
                    return response()->json([
                        'success' => true
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => ''
                    ]);
                }
            }
        }
        abort(404);
    }

    public function listDepartment()
    {
        $departments = Cms_department::where('status', 1)->get();
        return view(self::VIEW.'department.list', compact('departments'));
    }

    public function createDepartment()
    {
        return view(self::VIEW.'department.create');
    }

    public function storeDepartment(Request $request)
    {
        if ($request->ajax()) {

            $data = $request->all();

            $checkExist = Cms_department::where(['name' => $request->name])->get();

            if(count($checkExist) == 0)
            {
                $data = array(
                    'name' => $data['name'],
                );

                $check = Cms_department::create($data);

                if($check)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Bộ phận đã tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function showDepartment($id)
    {
        $item = Cms_department::find($id);
        return view(self::VIEW.'role.edit', compact('item'));
    }

    public function updateDepartment(Request $request, $id)
    {
        if ($request->ajax()) {

            $data = $request->all();

            $checkExist = Cms_department::where(['name' => $request->name, ['id', '!=', $id]])->get();

            if(count($checkExist) == 0)
            {
                $data = array(
                    'name' => $data['name'],
                );

                $check = Cms_department::where('id', $id)->update($data);

                if($check)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Bộ phận đã tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function destroyDepartment(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;

            $checkExist = Cms_department::find($id);

            if(count($checkExist) > 0)
            {
                $del = Cms_department::where('id', $id)->delete();

                if($del)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }else{
                    return response()->json([
                        'success' => false,
                        'message' => 'Xóa dữ liệu thất bại'
                    ]);
                }
            }
        }
        abort(404);
    }

    public function statusDepartment(Request $request, $id)
    {
        if ($request->ajax()) {

            $department = Cms_department::find($id);

            if ($department['id'] != '') {

                if ($department->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }

                $check = Cms_department::where('id', $id)->update(['status' => $status]);

                if ($check) {
                    return response()->json([
                        'success' => true,
                        'status' => $status
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu không tồn tại'
                ]);
            }
        }
        abort(404);
    }
}
