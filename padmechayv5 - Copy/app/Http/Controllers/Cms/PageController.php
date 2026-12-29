<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_footers;
use App\Models\Cms_language;
use App\Models\Cms_menu;
use App\Models\Cms_module;
use App\Models\Cms_page;
use App\Models\Cms_posts_category;
use App\Models\Cms_seeding;
use App\Models\Cms_schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    const VIEW = "cms.pages.page.";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if (Auth::user()->status == 2) {
            return redirect('/');
        }

        $pages = Cms_page::where('page_status', 'published')->get();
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
        return view(self::VIEW . 'list', compact('pages', 'language_primary', 'languages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $modules = Cms_module::where('module_status', 'published')->get();
        $categories = Cms_category::getCategoryByType([1, 2]);
        $menu = Cms_menu::where('menu_status', 'published')->get();
        $footer = Cms_footers::where('footer_status', 'published')->get();
        $seedings = Cms_seeding::where([
            'seeding_status' => 'published',
            'seeding_type' => 'default'
        ])->get();
        $languages = Cms_language::where('status', 1)->get();
        return view(self::VIEW . 'create', compact(['modules', 'menu', 'footer', 'categories', 'seedings', 'languages']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $array = [
            'page_name' => $request->page_name,
            'page_slug' => $request->page_slug,
            'page_modules' => $request->page_modules,
            'page_module_blade' => $request->page_module_blade,
            'page_thumbnail' => $request->page_thumbnail,
            'page_thumbnail_alt' => $request->page_thumbnail_alt,
            'page_thumbnail_title' => $request->page_thumbnail_title,
            'page_menu' => $request->page_menu,
            'page_footer' => $request->page_footer,
            'page_seeding' => $request->page_seeding,
            'is_homepage' => $request->is_homepage ?? 0,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_key' => $request->meta_key,
            'meta_image' => $request->meta_image,
            'page_author' => Auth::id(),
            'page_type' => $request->page_type,
            'language' => $request->language
        ];

        if ($request->is_homepage) {
            DB::table('cms_pages')->where('language', $request->language)->update(['is_homepage' => 0]);
        }

        $check = Cms_page::create($array);
        if ($check->exists) {

            //Schema Breadrum
            $dataSchema_Breadrum = json_decode($request->dataSchema_breadrum, true);
            $dataSchema_Breadrum['type'] = 'breadrum-landingpage';

            if (!empty($dataSchema_Breadrum['data'])) {
                Cms_schema::create($dataSchema_Breadrum);
            }

            /*End Schema*/
            $pageId = $check->page_id;
            $mockCategory = $this->mockCategory($pageId, $request->page_category);
            return redirect(route('page.list'));
        }
        return redirect(route('page.create'));
    }
    private function mockCategory(int $product_id, $category = [])
    {
        $check = 0;
        if (!empty($category)) {
            foreach ($category as $item) {
                $array = [
                    'item_id' => $product_id,
                    'category_id' => $item,
                    'type' => 'page'
                ];
                $check = Cms_posts_category::create($array)->exists;
            }
        } else {
            $array = [
                'item_id' => $product_id,
                'category_id' => -1,
                'type' => 'page'
            ];
            $check = Cms_posts_category::create($array)->exists;
        }
        if ($check == 1) {
            return true;
        }
        return false;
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
        $page = Cms_page::where('page_id', $id)->first();
        $modules = Cms_module::where('module_status', 'published')->get();
        $menu = Cms_menu::where('menu_status', 'published')->get();
        $footer = Cms_footers::where('footer_status', 'published')->get();
        $categories = Cms_category::getCategoryByType([1, 2]);
        $selectedCategory = Cms_posts_category::getCategories($id, 'page');
        $seedings = Cms_seeding::where([
            'seeding_status' => 'published',
            'seeding_type' => 'default'
        ])->get();

        $languages = Cms_language::where('status', 1)->get();
        return view(self::VIEW . 'edit', compact(['page', 'modules', 'menu', 'footer', 'categories', 'selectedCategory', 'seedings', 'languages']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, int $id)
    {
        $array = [
            'page_name' => $request->page_name,
            'page_slug' => $request->page_slug,
            'page_modules' => $request->page_modules,
            'page_module_blade' => $request->page_module_blade,
            'page_thumbnail' => $request->page_thumbnail,
            'page_thumbnail_alt' => $request->page_thumbnail_alt,
            'page_thumbnail_title' => $request->page_thumbnail_title,
            'page_menu' => $request->page_menu,
            'page_footer' => $request->page_footer,
            'page_seeding' => $request->page_seeding,
            'is_homepage' => $request->is_homepage ?? 0,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_key' => $request->meta_key,
            'meta_image' => $request->meta_image,
            'page_type' => $request->page_type,
            'language' => $request->language
        ];
        
        $checkCategory = Cms_posts_category::updateCategoryPost($id, $request->page_category, 'page');

        if ($request->is_homepage) {
            DB::table('cms_pages')->where('language', $request->language)->update(['is_homepage' => 0]);
        }

        $check = Cms_page::where('page_id', $id)->update($array);
        if ($check) {

            //Schema Breadrum

            $dataSchema_Breadrum = json_decode($request->dataSchema_breadrum, true);
            $dataSchema_Breadrum['type'] = 'breadrum-landingpage';
            $dataSchema_Breadrum['id_item'] = $id;

            $schema_breadrum = Cms_schema::where(['type' => 'breadrum-landingpage', 'id_item' => $id])->first();

            if (!empty($dataSchema_Breadrum['data'])) {
                if (!empty($schema_breadrum)) {
                    Cms_schema::where(['type' => 'breadrum-landingpage', 'id_item' => $id])->update($dataSchema_Breadrum);
                } else {
                    Cms_schema::create($dataSchema_Breadrum);
                }
            }
            //dd($dataSchema_Breadrum);
            $message = [
                'sucess' => true,
                'message' => 'Cập nhật trang ' . $request->page_name . " thành công."
            ];
            $request->session()->flash('message', $message);
            return redirect(route('page.list'));
        }
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_page::where('page_id', $id)->update(['page_status' => 'deleted']);
            Cms_posts_category::updateCategoryPost($id, null, 'page');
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
}
