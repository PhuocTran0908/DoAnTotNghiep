<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
class Cms_tag extends Model
{
    protected $table = 'cms_tag';
    protected $guarded = [];
    protected $primaryKey = 'tag_id';

    public static function getById($id){
        $result = DB::table('cms_tag')
            ->where('cms_tag.tag_id','=',$id)
            ->join('cms_tag_meta','cms_tag_meta.tag_id','=','cms_tag.tag_id')
            ->select('cms_tag.*','cms_tag_meta.tag_value')
            ->get()->first();
        return $result;
    }

    public static function updateByTagId($id, array $data){
        return Cms_tag::where('tag_id',$id)->update($data);
    }
}
