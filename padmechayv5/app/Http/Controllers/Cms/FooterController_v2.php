<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_footers;
use App\Models\Cms_menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FooterController_v2 extends Controller
{
    const VIEW  = 'cms.pages.footer.';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $footers = Cms_footers::getAll();
        return view(self::VIEW.'list',compact(['footers']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(self::VIEW.'create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->ajax()){
            $footer = $request->all();
            $footer['footer_author'] = Auth::id();
            if ($footer['is_main_footer']){
                DB::table('cms_footer')->update(['is_main_footer' => 0]);
            }
            $check = Cms_footers::create($footer);
            if ($check->exists){
                return response()->json([
                    'success' => true
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $footer = Cms_footers::where('footer_id',$id)->first();
        return view(self::VIEW.'edit',compact(['footer']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if($request->ajax()){
            DB::table('cms_footer')->update(['is_main_footer' => 0]);
            $check = Cms_footers::where('footer_id',$id)->update($request->all());
            if($check){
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if($request->ajax()){
            $check = Cms_footers::where('footer_id',$id)->delete();
            if($check == 1){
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
}
