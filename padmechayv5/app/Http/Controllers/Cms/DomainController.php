<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_domain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DomainController extends Controller
{
    const VIEW = "cms.pages.domain.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
    }

    public function index()
    {
        $domains = Cms_domain::all();
        return view(self::VIEW.'list', compact('domains'));
    }

    public function create()
    {
        return view(self::VIEW.'create');
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {

            $data = $request->all();
            $data = $data['data'];
            //dd($data);

            $check = Cms_domain::where(['domain' => $data['domain']])->first();

            if(empty($check))
            {
                $check = Cms_domain::create($data);

                if($check)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Đuôi Domain đã tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function show($id)
    {
        $item = Cms_domain::find($id);
        return view(self::VIEW.'edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {

            $data = $request->all();
            $data = $data['data'];
            //dd($data);
            
            $check = Cms_domain::where(['domain' => $data['domain'], ['id', '!=', $id]])->first();

            if(!empty($check))
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Đuôi Domain đã tồn tại'
                ]);
            } else {
                
                $check = Cms_domain::where('id', $id)->update($data);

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
        abort(404);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;

            $del_role = Cms_domain::where('id', $id)->delete();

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
        abort(404);
    }

    public function status(Request $request)
    {
        if ($request->ajax()) {
            
            $data = $request->all();
            $id = $data['id'];
            unset($data['id']);
            
            //dd($data);

            $check = Cms_domain::where('id', $id)->update($data);

            if ($check) {
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }
}
