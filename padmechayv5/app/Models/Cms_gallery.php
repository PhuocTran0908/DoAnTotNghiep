<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_gallery extends Model
{
    protected $primaryKey = 'gallery_id';
    protected $table = 'cms_galleries';
    protected $guarded = [];

    public static function getAll(){
        $result = DB::table('cms_galleries')->get();
        return $result;
    }
    public static function getById($id,$cond = []){
        $result = DB::table('cms_galleries')->where('gallery_id',$id);
        if (!empty($cond)){
            $result->where($cond);
        }
        return $result->get();
    }
    public static function getListGallery(array $id = null, $cond = [],$paginate = [])
    {
        $result = DB::table('cms_galleries');
        if (!empty($id)) {
            $result->whereIn('gallery_id', $id);
        }
        if (!empty($cond)) {
            $result->where($cond);
        }
        if (!empty($paginate)) {
            switch ($paginate['sorted_by']) {
                case "newest":
                    $result->orderByDesc('cms_galleries.updated_at');
                    break;
                case "oldest":
                    $result->orderBy('cms_galleries.updated_at', 'asc');
                    break;
            }
            if (!empty($paginate['item_per_page'])) {
                return $result->paginate($paginate['item_per_page']);
            }
        }
        return $result->get();
    }

    public static function getNameGalleryById($id)
    {
        $result = DB::table('cms_galleries')->where('gallery_id', $id)->select('gallery_title')->first();
        if (empty($result)) return null;
        return $result->gallery_title;
    }
}
