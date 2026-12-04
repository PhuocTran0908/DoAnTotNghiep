<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_category_meta extends Model
{
    protected $table = 'cms_category_meta';
    protected $primaryKey = 'category_meta_id';
    protected $guarded = [];
    public $timestamps = false;

    public static function updateMetaValueByCategoryId(int $id, string $data){
        return Cms_category_meta::where('category_id',$id)->update(['meta_value' => $data]);
    }
}
