<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_category_meta;
use App\Models\Cms_module;
use App\Models\Cms_posts_category;
use App\Models\Cms_type_category;
use App\Models\Cms_schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use mysql_xdevapi\Result;

use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    const VIEW = 'cms.pages.category.';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = DB::table('cms_category')
            ->leftJoin('cms_type_category','cms_type_category.type_id','=','cms_category.category_type')
            ->join('cms_category_meta', 'cms_category.category_id', '=', 'cms_category_meta.category_id')
            ->leftJoin('users', 'cms_category.category_author', '=', 'users.id')
            ->select('cms_category.*', 'cms_category_meta.meta_value', 'users.id as author_id', 'users.name as author_name','cms_type_category.type_name')
            ->get();
        return view(self::VIEW . "list", compact('categories'));
    }
    public function typeCategory(){
        $types = Cms_type_category::all();
        return view(self::VIEW . "types",compact('types'));
    }
    public function createType(Request $request){
        if ($request->ajax()){
            $author = Auth::id();
            $array = [
                'type_name' => $request->type_name,
                'type_author' => $author,
                'type_status' => 'published'
            ];
            $check = Cms_type_category::create($array);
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Cms_category::getAllCategory();
        $types = Cms_type_category::where('type_status','published')->get();
        $modules = Cms_module::where('module_status','published')->get();
        return view(self::VIEW . 'create', compact(['categories','types','modules']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $author_id = Auth::id();
        $category = $request->category;
        $category['category_author'] = $author_id;
        $checkCategory = Cms_category::create($category);
        if ($checkCategory->exists) {
        
            //Schema Breadrum
            
            $dataSchema_Breadrum = $request->dataSchema_breadrum;
            $dataSchema_Breadrum['type'] = 'breadrum-category';
            $dataSchema_Breadrum['id_item'] = $checkCategory->category_id;
            
            if(!empty($dataSchema_Breadrum['data']))
            {
                Cms_schema::create($dataSchema_Breadrum);
            }
            
            /*End Schema*/
            
            $meta = [
                'category_id' => $checkCategory->category_id,
                'meta_value' => json_encode($request->meta)
            ];
            $checkMeta = Cms_category_meta::create($meta);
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
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getInfoByIdAjax(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id; 
            $category = Cms_category::where('category_id', $id)->select('category_id', 'category_title', 'category_slug', 'category_type')->first();
            if (!empty($category)) {
                if($category->category_type != 11)
                {
                    $category->category_url = category_link($id,$category->category_slug);
                }
                else{
                    $category->category_url = $category->category_slug;
                }
                return response()->json([
                    'success' => true,
                    'data' => $category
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
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $categories = Cms_category::getAllCategory();
        $category = Cms_category::getById($id);
        $types = Cms_type_category::where('type_status','published')->get();
        $modules = Cms_module::where('module_status','published')->get();
        return view(self::VIEW . 'edit', compact(['category','categories','types','modules']));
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
        $category = $request->category;
        $meta = json_encode($request->meta);
        $checkCategory = Cms_category::updateByCategoryId($id, $category);
        $checkMeta = Cms_category_meta::updateMetaValueByCategoryId($id, $meta);
        
        //Schema Breadrum
        
        $dataSchema_Breadrum = $request->dataSchema_breadrum;
        $dataSchema_Breadrum['type'] = 'breadrum-category';
        $dataSchema_Breadrum['id_item'] = $id;
        
        $schema_breadrum = Cms_schema::where(['type' => 'breadrum-category', 'id_item' => $id])->first();
        
        if(!empty($dataSchema_Breadrum['data']))
        {
            if(!empty($schema_breadrum))
            {
                Cms_schema::where('id', $schema_breadrum->id)->update($dataSchema_Breadrum);
            }
            else{
                Cms_schema::create($dataSchema_Breadrum);
            }
        }
        
        //dd($dataSchema_Breadrum);
        
        /*End Schema*/
        
        if ($checkCategory == 1 || $checkMeta == 1) {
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
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_category::where('category_id', $id)->delete();
            $checkMeta = Cms_category_meta::where('category_id', $id)->delete();
            $checkMock = Cms_posts_category::where('category_id', $id)->delete();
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
