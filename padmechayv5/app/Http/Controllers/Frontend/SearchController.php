<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use Illuminate\Http\Request;
use App\Models\Cms_products;
use App\Models\Cms_post;
use Illuminate\Support\Facades\DB;
use App\Models\Cms_page;

class SearchController extends Controller
{
    public function search(Request $req)
    {
        $search = $req->q;
        $posts = null;
        $products = null;
        if (isset($search)) {
            
            $item_onePage = 20;
            
            $schema = Cms_schema::where(['type' => 'website_sitelinks', 'status' => 1])->first();
            
            $filter_array_product = [
                'item_per_page' => (is_numeric($req->item_per_page) && !empty( $req->item_per_page)) ? $req->item_per_page : $item_onePage,
                'sorted_by' => $req->sorted_by ?? 'newest'
            ];
            $products = Cms_products::getListProduct(null, ['cms_products.product_status' => 'published', ['cms_products.product_name', 'LIKE',  '%' . $search . '%']], $filter_array_product);
            if(!empty($products))
            {
                foreach($products as $keyItem => $item){
                    $childProducts = DB::table('cms_products_child')
                        ->where('product_id', '=', $item->product_id)
                        ->where('product_status', '=', 'published')
                        ->get();
                    foreach ($childProducts as $key => $value) {
                        $attributeInfo = DB::table('cms_product_attribute_value')
                            ->where('child_product_id', '=', $value->product_child_id)
                            ->join('cms_product_attributes', 'cms_product_attributes.attribute_id', '=', 'cms_product_attribute_value.attribute_id')
                            ->select('cms_product_attribute_value.attribute_value', 'cms_product_attribute_value.attribute_id', 'cms_product_attributes.attribute_name')
                            ->first();
                        $childProducts[$key]->attributeInfo = $attributeInfo;
                    }
                    
                    if (count($childProducts) > 0) {
                        $item->childProducts = $childProducts;
                    }
                }
            }
            
            $filter_array_post = [
                'item_per_page' => (is_numeric($req->item_per_page) && !empty( $req->item_per_page)) ? $req->item_per_page : $item_onePage,
                'sorted_by' => $req->sorted_by ?? 'newest',
                'pageName' => 'page_post'
            ];
            
            $posts = Cms_post::getListPost(null, ['post_status' => 'published', ['post_title', 'LIKE', '%' . $search . '%']],$filter_array_post);
        }
        return view('frontend.search', compact(['products','posts','search','schema']))->render();
    }

}
