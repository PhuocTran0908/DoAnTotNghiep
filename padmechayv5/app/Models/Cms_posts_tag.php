<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_posts_tag extends Model
{
    protected $table = 'cms_item_tag';
    protected $guarded = [];
    public $timestamps = false;

    public static function updateTagPost(int $item_id, $tags_id,$type = "post"){
        // Delete all
        Cms_posts_tag::where(['item_id' => $item_id,'type' => $type])->delete();
        $check = 0;
        if(!empty($tags_id)){
            foreach ($tags_id as $tag_id){
                $array = [
                    'item_id' => $item_id,
                    'tag_id' => $tag_id,
                    'type' => $type
                ];
                $check = Cms_posts_tag::create($array)->exists;
            }
            return $check;
        }else{
            return true;
        }
    }
    public static function getTags(int $id,string $type){
        return DB::table('cms_item_tag')->where('type',$type)->where('item_id',$id)->select('tag_id')->get()->toArray();
    }

    public static function getFullTags(int $id, string $type){
        $ids = Cms_posts_tag::where([
            'type' => $type,
            'item_id' => $id
        ])->pluck('tag_id')->toArray();
        if (!empty($ids)){
            return DB::table('cms_tag')->whereIn('tag_id',$ids)->get();
        }
        return null;
    }
}
