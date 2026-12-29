<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_seeding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeedingFacebookController extends Controller
{
    const VIEW = "cms.pages.seeding-facebook.";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $seedings = Cms_seeding::where('seeding_type','facebook')->get();
        return view(self::VIEW.'list',compact('seedings'));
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
            $data = $request->all();
            $data['seeding_author'] = Auth::id();
            $data['seeding_type'] = 'facebook';
            $check = Cms_seeding::create($data);
            if ($check->exists){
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
        $seeding = Cms_seeding::where('seeding_id',$id)->first();
        return view(self::VIEW.'edit',compact('seeding'));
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
        if ($request->ajax()){
            $data = $request->all();
            $check = Cms_seeding::where('seeding_id',$id)->update($data);
            if ($check){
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
    public function destroy(Request $request,$id)
    {
        if ($request->ajax()){
            Cms_seeding::where('seeding_id',$id)->delete();
            return response()->json([
                'success' => true
            ]);
        }
        abort(404);
    }
}
