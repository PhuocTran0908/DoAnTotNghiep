<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_products extends Model
{
    protected $table = "cms_products";
    protected $guarded = [];
    protected $primaryKey = 'product_id';

    public static function getAll($limit = null, $cond = [])
    {

        $products = DB::table('cms_products')->join('cms_product_meta', 'cms_products.product_id', '=', 'cms_product_meta.product_id')
            ->leftJoin('users', 'cms_products.product_author', '=', 'users.id');

        if (isset($cond['filter_status']) || isset($cond['filter_category'])) {
            if ($cond['filter_status'] != '') {
                $where['cms_products.product_status'] = $cond['filter_status'];
                $products->where($where);
            }

            if ($cond['filter_category'] != '') {
                $list_cate = DB::table('cms_item_category')->where(['type' => 'product', 'category_id' => $cond['filter_category']])->get();
                $proId = [];
                foreach ($list_cate as $cate) {
                    $proId[] = $cate->item_id;
                }
                if (!empty($proId)) {
                    $products->whereIn('cms_products.product_id', $proId);
                }
            }
        } else {
            $products->whereNotIn('cms_products.product_status', ['deleted']);
        }

        $products->orderBy('cms_products.product_id', 'desc');

        $products->select('cms_products.*', 'users.name as product_author_name', 'cms_product_meta.*');
        $products = $products->get();

        foreach ($products as $product) {
            $product_id = $product->product_id;
            $list_cate = DB::table('cms_item_category')->where('type', 'product')->where('item_id', $product_id)->get();
            $list_tag = DB::table('cms_item_tag')->where('type', 'product')->where('item_id', $product_id)->get();
            $product->categories = [];
            $product->tags = [];
            foreach ($list_cate as $cate) {
                $category_id = $cate->category_id;
                if ($category_id != -1) {
                    $category = DB::table('cms_category')->where('category_id', $category_id)->select('category_title', 'category_slug')->first();
                    if (!empty($category)) {
                        $category_title = $category->category_title;
                        $category_slug = $category->category_slug;
                        $array = [
                            'category_id' => $category_id,
                            'category_title' => $category_title,
                            'category_slug' => $category_slug
                        ];
                        array_push($product->categories, $array);
                    }
                }
            }
            foreach ($list_tag as $tag) {
                $tag_id = $tag->tag_id;
                if ($tag_id != -1) {
                    $tag = DB::table('cms_tag')->where('tag_id', $tag_id)->select('tag_title', 'tag_slug')->first();
                    if (!empty($tag)) {
                        $tag_title = $tag->tag_title;
                        $tag_slug = $tag->tag_slug;
                        $array_tag = [
                            'tag_id' => $tag_id,
                            'tag_title' => $tag_title,
                            'tag_slug' => $tag_slug
                        ];
                        array_push($product->tags, $array_tag);
                    }
                }
            }
        }
        return $products;
    }

    public static function getNewestProduct(int $limit = null)
    {
        $query = DB::table('cms_products')
            ->join('cms_product_meta', 'cms_products.product_id', '=', 'cms_product_meta.product_id')
            ->orderBy('cms_products.updated_at', 'asc')
            ->where('cms_products.product_status', 'published');
        if (!empty($limit)) {
            $query->limit($limit);
        }
        return $query->get();
    }

    public static function getProductById($id)
    {
        return Cms_products::where([
            'product_status' => 'published',
            'product_id' => $id
        ])->first();
    }

    public static function getOne($id)
    {
        $result = DB::table('cms_products')
            ->where('cms_products.product_id', '=', $id)
            ->join('cms_product_meta', 'cms_products.product_id', '=', 'cms_product_meta.product_id')
            ->leftJoin('users', 'cms_products.product_author', '=', 'users.id')
            ->select('cms_products.*', 'users.name as product_author_name', 'cms_product_meta.*')
            ->first();
        $childProducts = DB::table('cms_products_child')
            ->where('product_id', '=', $id)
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
            $result->childProducts = $childProducts;
        }
        return $result;
    }

    /**
     * @param int|null $category_id
     * @param int|null $tag_id
     * @param int|null $limit
     */
    public static function getRelatedProductByCategory($category_id, int $limit = null)
    {
        $query = DB::table('cms_item_category')->where([
            'type' => 'product'
        ])->whereIn('category_id', $category_id);
        if (!empty($limit)) {
            $query->take($limit);
        }
        $ids = $query->pluck('item_id')->toArray();
        $result = Cms_products::getListProuductByIds($ids);
        return $result;
    }

    public static function getListProuductByIds(array $ids, int $limit = null)
    {
        $result = DB::table('cms_products')
            ->where([
                'cms_products.product_status' => 'published'
            ])
            ->whereIn('cms_products.product_id', $ids)
            ->join('cms_product_meta', 'cms_product_meta.product_id', '=', 'cms_products.product_id')
            ->orderBy('cms_products.updated_at', 'asc');
        if (!empty($limit)) {
            $result->take($limit);
        }
        return $result->get();
    }

    public static function getListProduct(array $id = null, $cond = [], $paginate = [])
    {
        $products = DB::table('cms_products')
            ->whereNotIn('cms_products.product_status', ['deleted'])
            ->join('cms_product_meta', 'cms_product_meta.product_id', '=', 'cms_products.product_id');
        if (!empty($id)) {
            $products->whereIn('cms_products.product_id', $id);
        }

        if (!empty($cond)) {
            $products->where($cond);
        }

        if (!empty($paginate)) {
            if (isset($paginate['price_from']) || isset($paginate['price_to'])) {
                if (isset($paginate['price_from']) && isset($paginate['price_to'])) {
                    $products->whereBetween('cms_products.product_price', [$paginate['price_from'], $paginate['price_to']]);
                } else {
                    if (isset($paginate['price_from'])) {
                        $products->where('cms_products.product_price', '>=', $paginate['price_from']);
                    } elseif (isset($paginate['price_to'])) {
                        $products->where('cms_products.product_price', '<=', $paginate['price_to']);
                    }
                }
            }

            switch ($paginate['sorted_by']) {
                case "newest":
                    $products->orderByDesc('cms_products.updated_at');
                    break;
                case "oldest":
                    $products->orderBy('cms_products.updated_at', 'asc');
                    break;
                case "low2high":
                    $products->orderByRaw('IFNULL(cms_products.product_price_sale, cms_products.product_price) ASC');
                    break;
                case "high2low":
                    $products->orderByRaw('IFNULL(cms_products.product_price_sale, cms_products.product_price) DESC');
                    break;
            }

            if (!empty($paginate['item_per_page'])) {
                return $products->paginate($paginate['item_per_page']);
            }
        }

        return $products->get();
    }

    public static function getNameProductById($id)
    {
        $result = DB::table('cms_products')->where('product_id', $id)->select('product_name')->first();
        if (empty($result)) return null;
        return $result->product_name;
    }

    public static function getListProductInModuleBlade($id = [])
    {
        if (empty($id)) return null;
        return DB::table('cms_products')
            ->where('cms_products.product_status', 'published')
            ->whereIn('cms_products.product_id', $id)
            ->join('cms_product_meta', 'cms_product_meta.product_id', '=', 'cms_products.product_id')
            ->select('cms_product_meta.product_price_sale', 'cms_products.*')->get();
    }

    public static function getProductByName($name)
    {
        $result = DB::table('cms_products')->orWhere('product_name', 'like', '%' . $name . '%')->orWhere('product_sku', 'like', '%' . $name . '%')->get();
        if (empty($result)) return null;
        return $result;
    }
}
