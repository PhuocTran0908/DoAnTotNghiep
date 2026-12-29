<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_page extends Model
{
    protected $table = 'cms_pages';
    protected $primaryKey = 'page_id';
    protected $guarded = [];
    public static function getPageByCond($cond = []){
        $result = DB::table('cms_pages');
        if (!empty($cond)){
            $result->where($cond);
        }
        return $result->get();
    }
    public static function getPageTypePost($text){
        $type = 1;
        if ($text == 'product'){
            $type = 2;
        }
        return DB::table('cms_pages')->where([
            'page_status' => 'published',
            'page_type' => $type
        ])->get();
    }
    public static function getNamePageById($id)
    {
        $result = DB::table('cms_pages')->where('page_id', $id)->select('page_name')->first();
        if (!empty($result)) {
            return $result->page_name;
        }
        return null;
    }
    public static function getPageById($id, $cond = null){
        $query = DB::table('cms_pages');
        if (is_array($id)){
            $query->whereIn('page_id',$id);
        }else{
            $query->where('page_id',$id);
        }
        if (!empty($cond)){
            $query->where($cond);
        }
        return $query->get();
    }

    public static function getHomePage(){
        return DB::table('cms_pages')->where('is_homepage',1)->first();
    }
}
