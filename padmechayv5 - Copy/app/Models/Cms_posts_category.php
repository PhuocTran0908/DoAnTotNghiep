<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_posts_category extends Model
{
    protected $table = 'cms_item_category';
    protected $guarded = [];
    public $timestamps = false;

    public static function updateCategoryPost(int $item_id, $categories_id = null, $type = "post")
    {
        // Delete all
        Cms_posts_category::where(['item_id' => $item_id, 'type' => $type])->delete();
        $check = 0;
        if (!empty($categories_id)) {
            foreach ($categories_id as $category_id) {
                $array = [
                    'item_id' => $item_id,
                    'category_id' => $category_id,
                    'type' => $type
                ];
                $check = Cms_posts_category::create($array)->exists;
            }
            return $check;
        } else {
            return true;
        }
    }

    public static function getCategories(int $id, string $type)
    {
        return DB::table('cms_item_category')->where('type', $type)->where('item_id', $id)->select('category_id')->get()->toArray();
    }

    public static function getFullCategories(int $id, string $type)
    {
        $ids = Cms_posts_category::getListId($id, $type);
        if (!empty($ids)) {
            return DB::table('cms_category')->whereIn('category_id', $ids)->get();
        }
        return null;
    }

    public static function getListId(int $id, string $type)
    {
        return Cms_posts_category::where([
            'type' => $type,
            'item_id' => $id
        ])->pluck('category_id')->toArray();
    }

    public static function getItemByCategoryId($category_id, $type)
    {
        $result = DB::table('cms_item_category')
            ->where([
                'type' =>$type,
                'category_id' => $category_id
            ])->pluck('item_id')->unique()->toArray();
        return $result;
    }

    public static function getAllItemByCategory($type)
    {
        $result = DB::table('cms_item_category')
            ->where([
                'type' =>$type,
            ])->pluck('item_id')->unique()->toArray();
        return $result;
    }

}
