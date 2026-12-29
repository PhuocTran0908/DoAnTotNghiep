<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_tag;
use App\Models\Cms_tag_meta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TagController extends Controller
{
    const VIEW = 'cms.pages.tag.';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tags = DB::table('cms_tag')
            ->join('cms_tag_meta', 'cms_tag.tag_id', '=', 'cms_tag_meta.tag_id')
            ->select('cms_tag.*', 'cms_tag_meta.tag_value')
            ->get();
        return view(self::VIEW . "list",compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(self::VIEW . 'create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $tag = $request->tag;
        $checktag = Cms_tag::create($tag);
        if ($checktag->exists) {
            $meta = [
                'tag_id' => $checktag->tag_id,
                'tag_value' => json_encode($request->meta)
            ];
            $checkMeta = Cms_tag_meta::create($meta);
            if ($checkMeta->exists) {
                return response()->json([
                    'success' => true
                ]);
            }
        }
        return response()->json([
            'success' => false
        ]);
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
    public function getInfoByIdAjax(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $tag = Cms_tag::where('tag_id', $id)->select('tag_id', 'tag_title', 'tag_slug')->first();
            if (!empty($tag)) {
                $tag->tag_url = tag_link($tag->tag_slug);
                return response()->json([
                    'success' => true,
                    'data' => $tag
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $tag = Cms_tag::getById($id);
        return view(self::VIEW.'edit',compact('tag'));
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
        $tag = $request->tag;
        $meta = json_encode($request->meta);
        $checkTag = Cms_tag::updateByTagId($id,$tag);
        $checkMeta = Cms_tag_meta::updateMetaValueByTagId($id,$meta);
        if($checkTag == 1 || $checkMeta == 1){
            return response()->json([
                'success' => true
            ]);
        }
        return response()->json([
            'success' => false
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        if ($request->ajax()) {
            $check = Cms_tag::where('tag_id', $id)->delete();
            $checkMeta = Cms_tag_meta::where('tag_id', $id)->delete();
            if ($check == 1 && $checkMeta == 1) {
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
