<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_tag_meta extends Model
{
    protected $table = 'cms_tag_meta';
    protected $guarded = [];
    protected $primaryKey = 'tag_meta_id';
    public $timestamps = false;

    public static function updateMetaValueByTagId(int $id, string $data){
        return Cms_tag_meta::where('tag_id',$id)->update(['tag_value' => $data]);
    }

}
