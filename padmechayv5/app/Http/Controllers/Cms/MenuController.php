<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_language;
use App\Models\Cms_menu;
use App\Models\Cms_post;
use App\Models\Cms_tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    const VIEW = 'cms.pages.menu.';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $menu = Cms_menu::getAll();
        $languages = Cms_language::where('status', 1)->get();
        $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();

        if (!empty($pages)) {
            foreach ($pages as $key => $item) {
                if (!empty($item->language)) {
                    $language_primary = Cms_language::where(['status' => 1, 'id' => $item->language])->first();
                } else {
                    $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();
                }
                $item->language = $language_primary;
            }
        }
        return view(self::VIEW . 'list', compact('menu', 'languages', 'language_primary'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Cms_category::where('category_status', 'published')->get();
        //        $posts = Cms_post::where('post_status','published')->get();
        //        $tags = Cms_tag::all();
        $languages = Cms_language::where('status', 1)->get();

        return view(self::VIEW . 'create', compact(['categories', 'languages']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if ($request->ajax()) {

            if ($request->is_main_menu == 1) {
                DB::table('cms_menu')->where('language', $request->language)->update(['is_main_menu' => 0]);
            }
            
            $menu = $request->all();
            $menu_author = Auth::id();
            $menu['menu_author'] = $menu_author;
            $check = Cms_menu::create($menu);
            if ($check->exists) {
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
        $categories = Cms_category::where('category_status', 'published')->get();
        //        $posts = Cms_post::where('post_status','published')->get();
        $menu = Cms_menu::where('menu_id', $id)->first();
        //        $tags = Cms_tag::all();
        $languages = Cms_language::where('status', 1)->get();

        return view(self::VIEW . 'edit', compact(['menu', 'categories', 'languages']));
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
        if ($request->ajax()) {
            if ($request->is_main_menu == 1) {
                DB::table('cms_menu')->where('language', $request->language)->update(['is_main_menu' => 0]);
            }

            $check = Cms_menu::where('menu_id', $id)->update($request->all());

            if ($check) {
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
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_menu::where('menu_id', $id)->delete();
            if ($check == 1) {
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
