<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_post;
use App\Models\Cms_posts_category;
use App\Models\Cms_products;
use App\Models\Cms_module;
use App\Models\Cms_schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    const VIEW = 'cms.pages.gallery.';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(Auth::user()->status == 2)
        {
            return redirect('/');
        }

        $type = $request->type;
        if (!empty($type)){
            $galleries = Cms_gallery::getListGallery(null , ['gallery_type' => $type]);
        }else{
            $galleries = Cms_gallery::getAll();
        }
        return view(self::VIEW . 'list', compact(['galleries','type']));
    }

    public function select()
    {
        return view(self::VIEW . 'select');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $type = $request->type ?? 'image';
        $typeText = 'Ảnh';
        if ($type == 'video') {
            $typeText = 'Video';
        }
        $cond = [3];
        if ($type == 'image'){
            array_push($cond,5,8);
        }elseif ($type == 'video'){
            array_push($cond,6,7);
        }
        $categories = Cms_category::getCategoryByType($cond);
        $posts = Cms_post::getListPost();
        $products = Cms_products::getAll();
        $image_gallery = Cms_gallery::getListGallery(null,[
            'gallery_status' => 'published',
            'gallery_type' => 'image'
        ]);
        $video_gallery = Cms_gallery::getListGallery(null,[
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $modules = Cms_module::where('module_status','published')->get();
        return view(self::VIEW . 'create', compact(['type', 'categories', 'typeText','image_gallery','video_gallery','products','posts','modules']));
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
            $gallery = $request->gallery;
            $categories = $request->categories;
            $check = Cms_gallery::create($gallery);
            if ($check->exists) {
        
                //Schema Video
                
                $arr_schema_video = $request->array_schema_video;
                
                if(!empty($arr_schema_video))
                {
                    foreach($arr_schema_video as $key => $item)
                    {
                        if(!empty($item['data']))
                        {
                            $item['type'] = 'video';
                            $item['id_item'] = $check->gallery_id;
                            
                            Cms_schema::create($item);
                        }
                    }
                }
                
                //Schema Breadrum
                
                $dataSchema_Breadrum = $request->dataSchema_breadrum;
                $dataSchema_Breadrum['type'] = 'breadrum-gallery';
                $dataSchema_Breadrum['id_item'] = $check->gallery_id;
                
                if(!empty($dataSchema_Breadrum['data']))
                {
                    Cms_schema::create($dataSchema_Breadrum);
                }
                
                /*End Schema*/
                
                $checkCate = $this->mockCategory($check->gallery_id, $categories);
                if ($checkCate) {
                    return response()->json([
                        'success' => true
                    ]);
                }
            }
            return response()->json([
                'success' => false
            ]);
        }
    }

    private function mockCategory(int $post_id, $category = [])
    {
        $check = 0;
        if (!empty($category)) {
            foreach ($category as $item) {
                $array = [
                    'item_id' => $post_id,
                    'category_id' => $item,
                    'type' => 'gallery'
                ];
                $check = Cms_posts_category::create($array)->exists;
            }
        } else {
            $array = [
                'item_id' => $post_id,
                'category_id' => -1,
                'type' => 'gallery'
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
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $gallery = Cms_gallery::where('gallery_id', $id)->first();
        $type = $gallery->gallery_type;
        $cond = [3];
        if ($type == 'image'){
            array_push($cond,5,8);
        }elseif ($type == 'video'){
            array_push($cond,6,7);
        }
        $categories = Cms_category::getCategoryByType($cond);
        $selectedCategory = Cms_posts_category::getCategories($id, 'gallery');
        $typeText = 'Ảnh';
        if ($type == 'video') {
            $typeText = 'Video';
        }
        $posts = Cms_post::getListPost();
        $products = Cms_products::getAll();
        $image_gallery = Cms_gallery::getListGallery(null,[
            'gallery_status' => 'published',
            'gallery_type' => 'image'
        ]);
        $video_gallery = Cms_gallery::getListGallery(null,[
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $modules = Cms_module::where('module_status','published')->get();
        
        $schema_video = Cms_schema::where(['type' => 'video', 'id_item' => $id])->get();
        
        return view(self::VIEW . 'edit', compact(['gallery', 'schema_video', 'categories', 'typeText', 'selectedCategory','posts','products','image_gallery','video_gallery','modules']));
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
            $gallery = $request->gallery;
            $categories = $request->categories;
            $check = Cms_gallery::where('gallery_id', $id)->update($gallery);
            $checkCategory = Cms_posts_category::updateCategoryPost($id, $categories, 'gallery');
            if ($check) {
        
                //Schema video
                
                $arr_schema_video = $request->array_schema_video;
                
                $schema_video = Cms_schema::where(['type' => 'video', 'id_item' => $id])->get();
                
                if(!empty($schema_video) && count($schema_video) > 0)
                {
                    Cms_schema::where(['type' => 'video', 'id_item' => $id])->delete();
                }
                
                if(!empty($arr_schema_video))
                {
                    foreach($arr_schema_video as $key => $item)
                    {
                        if(!empty($item['data']))
                        {
                            $item['type'] = 'video';
                            $item['id_item'] = $id;
                            
                            Cms_schema::create($item);
                        }
                    }
                }
                
                //Schema Breadrum
                
                $dataSchema_Breadrum = $request->dataSchema_breadrum;
                $dataSchema_Breadrum['type'] = 'breadrum-gallery';
                $dataSchema_Breadrum['id_item'] = $id;
                
                $schema_breadrum = Cms_schema::where(['type' => 'breadrum-gallery', 'id_item' => $id])->first();
                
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
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_gallery::where('gallery_id', $id)->delete();
            $checkMeta = Cms_posts_category::where([
                'item_id' => $id,
                'type' => 'gallery'
            ])->delete();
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
