<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_category extends Model
{
    protected $table = 'cms_category';
    protected $guarded = [];
    protected $primaryKey = 'category_id';

    public static function getNameCategoryById($id){
        $result = DB::table('cms_category')->where('category_id', $id)->select('category_title')->first();
        if (empty($result)) return false;
        return $result->category_title;
    }
    public static function getById($id)
    {
        return DB::table('cms_category')
            ->select('cms_category.*', 'cms_category_meta.meta_value')
            ->where('cms_category.category_id', '=', $id)
            ->join('cms_category_meta', 'cms_category_meta.category_id', '=', 'cms_category.category_id')
            ->get()->first();
    }

    public static function updateByCategoryId($id, array $data)
    {
        return Cms_category::where('category_id', $id)->update($data);
    }

    public static function getAll($where = null)
    {
        if (!empty($where)) {
            $result = Cms_category::where($where)->get();
        } else {
            $result = Cms_category::all();
        }
        return $result;
    }

    public static function getCategoryBySlug($slug)
    {
        return DB::table('cms_category')
            ->where([
                'cms_category.category_status' => 'published',
                'cms_category.category_slug' => $slug
            ])->join('cms_category_meta', 'cms_category_meta.category_id', '=', 'cms_category.category_id')
            ->select('cms_category.*', 'cms_category_meta.meta_value')
            ->first();
    }

    public static function getCategoryByType($id = [])
    {
        $result = DB::table('cms_category')
            ->where([
                'cms_category.category_status' => 'published',
            ]);
        if (!empty($id)) {
            $result->whereIn('cms_category.category_type', $id);
        }
        $result->leftJoin('cms_type_category', 'cms_type_category.type_id', '=', 'cms_category.category_type')
            ->select('cms_category.*', 'cms_type_category.type_name');
        return $result->get();
    }

    public static function getAllCategory()
    {
        $result = DB::table('cms_category')
            ->where('cms_category.category_status', 'published')
            ->leftJoin('cms_type_category', 'cms_type_category.type_id', '=', 'cms_category.category_type')
            ->select('cms_category.*', 'cms_type_category.type_name')
            ->get();
        return $result;
    }

    public static function getCategoryById($id,$cond = null){
        $query = DB::table('cms_category');
        if (is_array($id)){
            $query->whereIn('category_id',$id);
        }else{
            $query->where('category_id',$id);
        }
        if (!empty($cond)){
            $query->where($cond);
        }
        return $query->get();
    }
}
