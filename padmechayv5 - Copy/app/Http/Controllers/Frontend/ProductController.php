<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use App\Models\Cms_config;
use App\Models\Cms_gallery;
use App\Models\Cms_post;
use App\Models\Cms_posts_category;
use App\Models\Cms_posts_tag;
use App\Models\Cms_product_attribute_value;
use App\Models\Cms_products;
use App\Models\Cms_products_child;
use App\Models\Cms_module;
use App\Models\Cms_seedings_fb_cmts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function viewDetail($slug, $id)
    {
        $info = null;
        if (!empty(Cms_config::contact())) {
            $config_contact = json_decode(Cms_config::contact()->value, true);
            config(['WEB_HOTLINE' => $config_contact['phone_number']]);
            $info = Cms_config::contact();
        }

        if (empty($id)) {
            abort(404);
        }
        $product = Cms_products::getOne($id);
        $schema = Cms_schema::where(['id_item' => $id, 'type' => 'product', 'status' => 1])->orderBy('id', 'DESC')->first();
        $schema_faq_product = Cms_schema::where(['id_item' => $id, 'type' => 'faq-product', 'status' => 1])->orderBy('id', 'DESC')->first();
        $schema_breadrum_detail_product = Cms_schema::where(['id_item' => $id, 'type' => 'breadrum-product', 'status' => 1])->orderBy('id', 'DESC')->first();
        
        if (empty($product) || $product->product_status != 'published') {
            abort(404);
        }
        $ids = explode(',', $product->product_modules);
        $modules = Cms_module::getAllModuleUsed($ids);
        // SEO
        $config_custom = json_decode($product->meta_value, false);
        if(empty($config_custom->meta_image))
        {
            $thumnail = json_decode($product->product_thumbnail);
            $config_custom->meta_image = ($thumnail[0]->thumbnail_pc != '' ) ? $thumnail[0]->thumbnail_pc : '';
        }
        $categories = Cms_posts_category::getFullCategories($id, 'product');
        $tags = Cms_posts_tag::getFullTags($id, 'product');
        $fbComments = Cms_seedings_fb_cmts::get();
        $attribute = $imageAttribute = [];
        if (!empty($product->childProducts)) {
            $attribute = Cms_product_attribute_value::getAttributeByProductId($id);
            foreach ($product->childProducts as $child) {
                $child_image = json_decode($child->product_image, false);
                $arrayChild = [
                    'id' => $child->product_child_id,
                    'data' => $child_image
                ];
                array_push($imageAttribute, $arrayChild);
            }
        }
        // Các mục liên quan
        $related_post = $related_image_gallery = $related_video_gallery = null;
        $related_post_ids = explode(',', $product->product_related_post);
        $related_product_ids = explode(',', $product->product_related);
        $related_image_gallery_ids = explode(',', $product->product_related_image);
        $related_video_gallery_ids = explode(',', $product->product_related_video);
        if (!empty($related_post_ids)) {
            $related_post = Cms_post::getListPost($related_post_ids, ['post_status' => 'published']);
        }
        if (!empty($related_product_ids)) {
            $relatedProducts = Cms_products::getListProduct($related_product_ids, ['product_status' => 'published']);
        } else {
            // Nếu không chọn sp liên quan thì lấy từ category
            $listIdCategory = Cms_posts_category::getListId($id, 'product');
            $relatedProducts = Cms_products::getRelatedProductByCategory($listIdCategory);
        }
        if (!empty($related_image_gallery_ids)) {
            $related_image_gallery = Cms_gallery::getListGallery($related_image_gallery_ids, ['gallery_status' => 'published']);
        }
        if (!empty($related_video_gallery_ids)) {
            $related_video_gallery = Cms_gallery::getListGallery($related_video_gallery_ids, ['gallery_status' => 'published']);
        }

        return view('frontend.product', compact(['info','product', 'schema', 'schema_faq_product', 'schema_breadrum_detail_product', 'tags', 'categories', 'relatedProducts', 'attribute', 'config_custom', 'fbComments', 'related_post', 'related_image_gallery', 'related_video_gallery', 'imageAttribute', 'modules']));
    }

    public function getChildProduct(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $cond = [
                'cms_products_child.product_child_id' => $id
            ];
            $childProduct = DB::table('cms_products_child')->where($cond)
                ->join('cms_product_attribute_value', 'cms_product_attribute_value.child_product_id', '=', 'cms_products_child.product_child_id')
                ->join('cms_product_attributes', 'cms_product_attributes.attribute_id', '=', 'cms_product_attribute_value.attribute_id')
                ->first();
            if (!empty($childProduct)) {
                return response()->json([
                    'success' => true,
                    'data' => $childProduct
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    public function rotate360(Request $request){
        if ($request->ajax()) {
            $product = Cms_products::getOne($request->id);
            $list_image360 = array_reverse(json_decode($product->product_image360));

            return response()->json([
                'success' => true,
                'data' => $list_image360
            ]);
        }
        abort(404);
    }
}
