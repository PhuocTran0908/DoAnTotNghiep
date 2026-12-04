<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use Illuminate\Http\Request;
use App\Models\Cms_products;
use App\Models\Cms_post;
use App\Models\Cms_gallery;
use App\Models\Cms_category;
use App\Models\Cms_page;
use Illuminate\Support\Facades\DB;

class SchemaController extends Controller
{
    const VIEW = "cms.pages.config.schema.";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function schema(Request $request)
    {
        $where = $request->all();
        $schemas = Cms_schema::orderBy('cms_schema.id', 'DESC');
        if(!empty($where) && $where['type'] != 'cancel_filter')
        {
            $schemas->where($where);
        }
        //dd($where);
        
        $schemas = $schemas->get();
        
        if(!empty($schemas)){
            foreach($schemas as $key => $item)
            {
                if($item->type != null)
                {
                    $item_name = $item_url = '';
                    $item_type_breadrum = '';
                    
                    if($item->type == 'product' || ($item->type == 'breadrum' && $item->show_at_page == 'product-page'))
                    {
                        $product = Cms_products::getOne($item->id_item);
                        if(!empty($product))
                        {
                            $item_name = $product->product_name;
                            $item_url = product_link($product->product_id, $product->product_slug);
                        }
                        
                        if($item->type == 'breadrum' && $item->show_at_page == 'product-page'){
                            $item_type_breadrum = 'product';
                        }
                    }
                    else{
                        if($item->type == 'article' || $item->type == 'faq' || ($item->type == 'breadrum' && $item->show_at_page == 'post-page'))
                        {
                            $post = Cms_post::getById($item->id_item);
                            if(!empty($post))
                            {
                                $item_name = $post->post_title;
                                $item_url = post_link($post->post_id, $post->post_slug);
                            }
                            
                            if($item->type == 'breadrum' && $item->show_at_page == 'post-page'){
                                $item_type_breadrum = 'article';
                            }
                        }else{
                            if($item->type == 'video' || ($item->type == 'breadrum' && $item->show_at_page == 'gallery-page'))
                            {
                                $gallery_videos = Cms_gallery::getById($item->id_item);
                                if(!empty($gallery_videos))
                                {
                                    foreach($gallery_videos as $keyG => $itemG)
                                    {
                                        if($item->id_item == $itemG->gallery_id)
                                        {
                                            $item_name = $itemG->gallery_title;
                                            $item_url = gallery_link($itemG->gallery_id, $itemG->gallery_slug);
                                        }
                                    }
                                }
                                if($item->type == 'breadrum' && $item->show_at_page == 'gallery-page'){
                                    $item_type_breadrum = 'gallery';
                                }
                            }
                            else{
                                if($item->type == 'breadrum' && $item->show_at_page == 'category-page')
                                {
                                    $category = Cms_category::getById($item->id_item);
                                    if(!empty($category))
                                    {
                                        $item_name = $category->category_title;
                                        $item_type_breadrum = 'category';
                                        $item_url = category_link($category->category_id, $category->category_slug);
                                    }
                                }
                                else
                                {
                                    if($item->type == 'breadrum' && $item->show_at_page == 'landing-page')
                                    {
                                        $page = Cms_page::getPageById($item->id_item);
                                        if(!empty($page) && count($page) > 0)
                                        {
                                            $item_name = $page[0]->page_name;
                                            $item_type_breadrum = 'landing';
                                            $item_url = category_link($page[0]->page_id, $page[0]->page_slug);
                                        }
                                    }
                                }
                            }
                        }
                    }
                    $item->item_name = $item_name;
                    $item->item_url = $item_url;
                    $item->item_type_breadrum = $item_type_breadrum;
                }
            }
        }
        
        return view(self::VIEW.'list', compact('schemas'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createSchema()
    {
        $products = DB::table('cms_products')->join('cms_product_meta', 'cms_products.product_id', '=', 'cms_product_meta.product_id')
            ->leftJoin('users', 'cms_products.product_author', '=', 'users.id')
            ->where('product_status', 'published')
            ->select(['cms_products.product_id', 'product_name', 'product_sku', 'product_slug', 'product_thumbnail as thumbnail', 'meta_value'])
            ->get();
        $posts = Cms_post::where('post_status', 'published')->leftjoin('cms_post_meta', 'cms_posts.post_id', 'cms_post_meta.post_id')
        ->select(['cms_posts.post_id', 'post_title', 'post_thumbnail as thumbnail', 'meta_value'])->get();
        $gallery_videos = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $categories = DB::table('cms_category')
            ->leftJoin('cms_type_category','cms_type_category.type_id','=','cms_category.category_type')
            ->join('cms_category_meta', 'cms_category.category_id', '=', 'cms_category_meta.category_id')
            ->leftJoin('users', 'cms_category.category_author', '=', 'users.id')
            ->select('cms_category.*', 'cms_category_meta.meta_value', 'users.id as author_id', 'users.name as author_name','cms_type_category.type_name')
            ->get();
        $pages = Cms_page::where('page_status','published')->get();
        
        return view(self::VIEW . 'create', compact('products','posts','gallery_videos','categories','pages'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function storeSchema(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            //dd($data);
            $schema = Cms_schema::create($data);
            if($schema)
            {
                return response()->json([
                    'success' => true
                ]);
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
    public function showSchema($id)
    {
        $products = DB::table('cms_products')->join('cms_product_meta', 'cms_products.product_id', '=', 'cms_product_meta.product_id')
            ->leftJoin('users', 'cms_products.product_author', '=', 'users.id')
            ->where('product_status', 'published')
            ->select(['cms_products.product_id', 'product_name', 'product_sku', 'product_slug', 'product_thumbnail as thumbnail', 'meta_value'])
            ->get();
        $posts = Cms_post::where('post_status', 'published')->leftjoin('cms_post_meta', 'cms_posts.post_id', 'cms_post_meta.post_id')
        ->select(['cms_posts.post_id', 'post_title', 'post_thumbnail as thumbnail', 'meta_value'])->get();
        $gallery_videos = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $categories = DB::table('cms_category')
            ->leftJoin('cms_type_category','cms_type_category.type_id','=','cms_category.category_type')
            ->join('cms_category_meta', 'cms_category.category_id', '=', 'cms_category_meta.category_id')
            ->leftJoin('users', 'cms_category.category_author', '=', 'users.id')
            ->select('cms_category.*', 'cms_category_meta.meta_value', 'users.id as author_id', 'users.name as author_name','cms_type_category.type_name')
            ->get();
        $pages = Cms_page::where('page_status','published')->get();
            
        $item = Cms_schema::find($id);
        return view(self::VIEW . 'edit', compact('item','products','posts','gallery_videos','categories','pages'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function updateSchema(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = $request->all();
            //dd($data);
            if (Cms_schema::where('id', $id)->update($data)) {
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }

    public function statusSchema(Request $request, $id)
    {
        if ($request->ajax()) {

            $schema = Cms_schema::find($id);

            if ($schema['id'] != '') {
                if ($schema->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }

                $check = Cms_schema::where('id', $id)->update(['status' => $status]);

                if ($check) {
                    return response()->json([
                        'success' => true,
                        'status' => $status
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Schema không tồn tại'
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
    public function destroySchema(Request $request, $id)
    {

        if ($request->ajax()) {
            $check = Cms_schema::where('id', $id)->get();
            if(count($check) > 0)
            {
                $del = Cms_schema::where('id', $id)->delete();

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
            }else {
                return response()->json([
                    'success' => false,
                    'message' => 'Schema không tồn tại'
                ]);
            }
        }
        abort(404);
    }
}
