<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_language;
use App\Models\Cms_log;
use App\Models\Cms_post;
use App\Models\Cms_posts_tag;
use App\Models\Cms_product_attribute;
use App\Models\Cms_product_attribute_value;
use App\Models\Cms_product_meta;
use App\Models\Cms_products;
use App\Models\Cms_products_child;
use App\Models\Cms_tag;
use App\Models\Cms_posts_category;
use App\Models\Cms_module;
use App\Models\Cms_schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    const VIEW = 'cms.pages.product.';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if (Auth::user()->status == 2) {
            return redirect('/');
        }

        $cond = $request->all();
        $products = Cms_products::getAll(null, $cond);
        $categories = Cms_category::getCategoryByType([1, 9]);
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
        return view(self::VIEW . 'list', compact(['products', 'categories', 'languages', 'language_primary']));
    }

    public function listAttribute()
    {
        $attributes = Cms_product_attribute::all();
        return view(self::VIEW . 'attribute', compact('attributes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $attributes = Cms_product_attribute::all();
        $categories = Cms_category::getCategoryByType([1]);
        $tags = Cms_tag::select('tag_id', 'tag_title')->get();
        $posts = Cms_post::getListPost();
        $products = Cms_products::getAll();
        $image_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'image'
        ]);
        $video_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $modules = Cms_module::where('module_status', 'published')->get();
        $languages = Cms_language::where('status', 1)->get();

        return view(self::VIEW . "create", compact(['attributes', 'categories', 'tags', 'posts', 'products', 'image_gallery', 'video_gallery', 'modules', 'languages']));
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
            $dataProduct = $request->dataProduct;
            $author_id = Auth::id();
            $dataProduct['product_author'] = $author_id;
            $checkProduct = Cms_products::create($dataProduct);
            if ($checkProduct->exists) {
                $productId = $checkProduct->product_id;
                $mockCategory = $this->mockCategory($productId, $request->categories);
                $mockTag = $this->mockTag($productId, $request->tags);
                $dataMeta = $request->dataMeta;
                $dataMeta['product_id'] = $productId;
                $checkMeta = Cms_product_meta::create($dataMeta);

                /*Schema*/

                $dataSchema_product = $request->dataSchema_product;
                $dataSchema_product['type'] = 'product';
                $dataSchema_product['id_item'] = $productId;

                if (!empty($dataSchema_product['data'])) {
                    Cms_schema::create($dataSchema_product);
                }

                //Schema FAQ

                $dataSchema_FAQ = $request->dataSchema_faq;
                $dataSchema_FAQ['type'] = 'faq-product';
                $dataSchema_FAQ['id_item'] = $productId;

                if (!empty($dataSchema_FAQ['data'])) {
                    Cms_schema::create($dataSchema_FAQ);
                }

                //Schema Breadrum

                $dataSchema_Breadrum = $request->dataSchema_breadrum;
                $dataSchema_Breadrum['type'] = 'breadrum-product';
                $dataSchema_Breadrum['id_item'] = $productId;

                if (!empty($dataSchema_Breadrum['data'])) {
                    Cms_schema::create($dataSchema_Breadrum);
                }

                /*End Schema*/

                if ($checkMeta->exists) {
                    $dataChildProduct = $request->dataChildProduct;
                    if (isset($dataChildProduct) && count($dataChildProduct) > 0) {
                        // Insert Child Product
                        $checkChildProduct = $this->handleChildProduct($dataChildProduct, $checkProduct->product_id);
                        if ($checkChildProduct) {
                            Cms_log::writeLog('create', 'info', 'product', $productId);
                            return response()->json([
                                'success' => true,
                                'callback_url' => route('product.edit', $productId)
                            ]);
                        }
                    } else {
                        Cms_log::writeLog('create', 'info', 'product', $productId);
                        return response()->json([
                            'success' => true,
                            'callback_url' => route('product.edit', $productId)
                        ]);
                    }
                }
            }
            Cms_log::writeLog('create', 'error', 'product', null);
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    private function mockCategory(int $product_id, $category = [])
    {
        $check = 0;
        if (!empty($category)) {
            foreach ($category as $item) {
                $array = [
                    'item_id' => $product_id,
                    'category_id' => $item,
                    'type' => 'product'
                ];
                $check = Cms_posts_category::create($array)->exists;
            }
        } else {
            $array = [
                'item_id' => $product_id,
                'category_id' => -1,
                'type' => 'product'
            ];
            $check = Cms_posts_category::create($array)->exists;
        }
        if ($check == 1) {
            return true;
        }
        return false;
    }

    private function mockTag(int $product_id, $tag = [])
    {
        $check = 0;
        if (!empty($tag)) {
            foreach ($tag as $item) {
                $array = [
                    'item_id' => $product_id,
                    'tag_id' => $item,
                    'type' => 'product'
                ];
                $check = Cms_posts_tag::create($array)->exists;
            }
        } else {
            $array = [
                'item_id' => $product_id,
                'tag_id' => -1,
                'type' => 'product'
            ];
            $check = Cms_posts_tag::create($array)->exists;
        }
        if ($check == 1) {
            return true;
        }
        return false;
    }

    private function handleChildProduct($data, $idParent)
    {
        $result = false;
        // Remove all
        Cms_products_child::where('product_id', $idParent)->delete();
        Cms_product_attribute_value::where('product_id', $idParent)->delete();
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                $value['product_image'] = json_encode($value['product_image']);
                $value['product_id'] = $idParent;
                $attributeInfo = $value['product_attribute'];
                // remove key 'product_attribute'
                unset($value['product_attribute']);
                $check = Cms_products_child::create($value);
                $result = $check->exists;
                if ($result) {
                    $attributeValue = [
                        'product_id' => $idParent,
                        'child_product_id' => $check->product_child_id,
                        'attribute_id' => $attributeInfo['attribute_id'],
                        'attribute_value' => $attributeInfo['attribute_value']
                    ];
                    $checkAttr = Cms_product_attribute_value::create($attributeValue);
                    $result = $checkAttr->exists;
                }
            }
        }
        return $result;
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
    public function edit(int $id)
    {
        $product = Cms_products::getOne($id);
        $attributes = Cms_product_attribute::all();
        if (empty($product)) return redirect()->route('product.list');
        $selectedCategory = Cms_posts_category::getCategories($product->product_id, 'product');
        $selectedTag = Cms_posts_tag::getTags($product->product_id, 'product');
        $categories = Cms_category::getCategoryByType([1]);
        $tags = Cms_tag::select('tag_id', 'tag_title')->get();
        // Related
        $posts = Cms_post::getListPost();
        $products = Cms_products::getAll();
        $image_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'image'
        ]);
        $video_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $modules = Cms_module::where('module_status', 'published')->get();

        $schema_product = Cms_schema::where(['type' => 'product', 'id_item' => $id])->first();
        $schema_faq = Cms_schema::where(['type' => 'faq-product', 'id_item' => $id])->first();
        //dd($schema_product);
        $languages = Cms_language::where('status', 1)->get();

        return view(self::VIEW . 'edit', compact(['product', 'schema_product', 'schema_faq', 'tags', 'categories', 'selectedCategory', 'selectedTag', 'attributes', 'posts', 'products', 'image_gallery', 'video_gallery', 'modules', 'languages']));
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
        if ($request->ajax()) {
            $dataProduct = $request->dataProduct;
            $dataMeta = $request->dataMeta;
            $categories = $request->categories;
            $tags = $request->tags;

            /*Schema*/

            //Schema Product

            $dataSchema_product = $request->dataSchema_product;
            $dataSchema_product['type'] = 'product';
            $dataSchema_product['id_item'] = $id;

            $schema_product = Cms_schema::where(['type' => 'product', 'id_item' => $id])->first();

            if (!empty($dataSchema_product['data'])) {
                if (!empty($schema_product)) {
                    Cms_schema::where('id', $schema_product->id)->update($dataSchema_product);
                } else {
                    Cms_schema::create($dataSchema_product);
                }
            }

            //Schema FAQ

            $dataSchema_FAQ = $request->dataSchema_faq;
            $dataSchema_FAQ['type'] = 'faq-product';
            $dataSchema_FAQ['id_item'] = $id;

            $schema_faq = Cms_schema::where(['type' => 'faq-product', 'id_item' => $id])->first();

            if (!empty($dataSchema_FAQ['data'])) {
                if (!empty($schema_faq)) {
                    Cms_schema::where('id', $schema_faq->id)->update($dataSchema_FAQ);
                } else {
                    Cms_schema::create($dataSchema_FAQ);
                }
            }

            //Schema Breadrum

            $dataSchema_Breadrum = $request->dataSchema_breadrum;
            $dataSchema_Breadrum['type'] = 'breadrum-product';
            $dataSchema_Breadrum['id_item'] = $id;

            $schema_breadrum = Cms_schema::where(['type' => 'breadrum-product', 'id_item' => $id])->first();

            if (!empty($dataSchema_Breadrum['data'])) {
                if (!empty($schema_breadrum)) {
                    Cms_schema::where('id', $schema_breadrum->id)->update($dataSchema_Breadrum);
                } else {
                    Cms_schema::create($dataSchema_Breadrum);
                }
            }

            //dd($dataSchema_Breadrum);

            /*End Schema*/

            $checkProduct = Cms_products::where('product_id', $id)->update($dataProduct);
            $checkMeta = Cms_product_meta::where('product_id', $id)->update($dataMeta);
            $checkCategory = Cms_posts_category::updateCategoryPost($id, $categories, 'product');
            $checkTag = Cms_posts_tag::updateTagPost($id, $tags, 'product');
            $dataChildProduct = $request->dataChildProduct;
            $checkChildProduct = $this->handleChildProduct($dataChildProduct, $id);

            //update module cta product
            $modules = Cms_module::where(['cta_product' => $id, 'module_type' => 'cta', 'module_status' => 'published'])->first();

            if (!empty($modules)) {
                /*foreach($modules as $value){
                    
                }*/
                $get_metaPro = Cms_product_meta::where('product_id', $id)->get();
                $meta_module = json_decode($modules->module_metadata, true);
                $meta_module['cta_media'] = $dataProduct['product_image'];
                $meta_module['cta_product_rest'] = $dataProduct['product_quantity'];
                $meta_module['cta_rate'] = $get_metaPro->product_rate;
                $meta_module['cta_price_sold'] = $get_metaPro->product_sold;
                $meta_module['cta_price'] = $dataProduct['product_price'];
                $meta_module['cta_price_sale'] = $get_metaPro->product_price_sale;

                $now = time();
                $end_day = strtotime($get_metaPro->end_date_sale);
                $day = $hours = $minute = $second = 0;
                if ($end_day > $now) {
                    $time_ = $end_day - $now;
                    $day = (int)($time_ / (60 * 60 * 24));

                    $time_hour = $time_ - $day * (60 * 60 * 24);
                    $hours = (int)($time_hour / (60 * 60));

                    $time_minute = $time_hour - $hours * (60 * 60);
                    $minute = (int)($time_minute / 60);

                    $second = $time_minute - $minute * 60;

                    $meta_module['cta_day'] = $day;
                    $meta_module['cta_hour'] = $hours;
                    $meta_module['cta_minute'] = $minute;
                    $meta_module['cta_second'] = $second;
                }

                $meta_module['cta_day'] = $day;
                $meta_module['cta_hour'] = $hours;
                $meta_module['cta_minute'] = $minute;
                $meta_module['cta_second'] = $second;

                Cms_module::where(['cta_product' => $id, 'module_type' => 'cta', 'module_status' => 'published'])->update(['module_metadata' => $meta_module]);
            }

            if ($checkMeta == 1 || $checkProduct == 1) {
                Cms_log::writeLog('update', 'info', 'product', $id);
                return response()->json([
                    'success' => true
                ]);
            }
            Cms_log::writeLog('update', 'error', 'product', $id);
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    public function updateSort(Request $request)
    {
        if ($request->ajax()) {
            $dataProduct = $request->all();
            $id = $dataProduct['id'];
            $update = ['product_sort' => $dataProduct['data']];
            $checkProduct = Cms_products::where('product_id', $id)->update($update);
            Cms_log::writeLog('update', 'error', 'product', $id);
            return response()->json([
                'success' => true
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
    public function destroy(Request $request, int $id)
    {
        if ($request->ajax()) {
            $check = Cms_products::where('product_id', $id)->update(['product_status' => 'deleted']);
            if ($check) {
                Cms_log::writeLog('delete', 'info', 'product', $id);
                return response()->json([
                    'success' => true
                ]);
            }
            Cms_log::writeLog('delete', 'error', 'product', $id);
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    public function destroyChildProduct(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $check = Cms_products_child::where('product_child_id', '=', $id)->update(['product_status' => 'deleted']);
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
     * Create Attribute Product
     * @param Request $request
     * @return Datajson after insert
     */
    public function createAttribute(Request $request)
    {
        if ($request->ajax()) {
            $name = $request->all();
            if (!empty($name)) {
                $check = Cms_product_attribute::create($name);
                if ($check->exists) {
                    $result = [
                        'id' => $check->id,
                        'attribute_name' => $check->attribute_name
                    ];
                    return response()->json([
                        'success' => true,
                        'data' => $result
                    ]);
                }
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    public function getChildProduct(Request $request)
    {
        if ($request->ajax()) {
            $parent = $request->parent;
            $childProduct = Cms_products_child::getProductByParentId($parent);
            return response()->json($childProduct);
        }
        abort(404);
    }

    public function updateAttribute(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_product_attribute::where('attribute_id', $id)->update($request->all());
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

    public function deleteAttribute(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_product_attribute::where('attribute_id', $id)->delete();
            Cms_product_attribute_value::where('attribute_id', $id)->delete();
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

    public function getProductAjax(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $product = Cms_products::getOne($id);
            if (!empty($product)) {
                return response()->json([
                    'success' => true,
                    'data' => $product
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    public function getProductAjaxByName(Request $request)
    {
        if ($request->ajax()) {
            $name = $request->data;
            $product = Cms_products::getProductByName($name);
            //dd($product);
            if (!empty($product)) {
                return response()->json([
                    'success' => true,
                    'data' => $product
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }
}
