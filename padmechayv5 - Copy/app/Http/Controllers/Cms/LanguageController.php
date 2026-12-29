<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    const VIEW = "cms.pages.language.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
    }

    public function index()
    {
        $languages = Cms_language::all();
        return view(self::VIEW.'list', compact('languages'));
    }

    public function create()
    {
        return view(self::VIEW.'create');
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {

            $data = $request->all();

            $check = Cms_language::where(['name' => $data['name']])->first();

            if(empty($check))
            {
                $check = Cms_language::create($data);

                if($check)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Ngôn ngữ đã tồn tại'
                ]);
            }
        }
        abort(404);
    }

    public function show($id)
    {
        $item = Cms_language::find($id);
        return view(self::VIEW.'edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {

            $data = $request->all();
            
            $check = Cms_language::where(['name' => $data['name'], ['id', '!=', $id]])->first();

            if(!empty($check))
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Ngôn ngữ đã tồn tại'
                ]);
            } else {
                
                $check = Cms_language::where('id', $id)->update($data);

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

            $del_role = Cms_language::where('id', $id)->delete();

            if($del_role)
            {
                return response()->json([
                    'success' => true
                ]);
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Xóa thất bại'
                ]);
            }
        }
        abort(404);
    }

    public function status(Request $request)
    {
        if ($request->ajax()) {
            
            $id = (int)$request->id;
            $primary = $request->primary ?? 0;
            
            if($primary == 1)
            {
                Cms_language::where('id', '!=',  null)->update(['is_primary' => 0]);
                $data['is_primary'] = 1;
            }
            else{
                $item = Cms_language::where('id', $id)->first();
                
                if ($item->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }
                $data = ['status' => $status];
            }

            $check = Cms_language::where('id', $id)->update($data);

            if ($check) {
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }
}
