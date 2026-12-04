<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_product_attribute_value extends Model
{
    protected $table = 'cms_product_attribute_value';
    protected $guarded = [];
    public $timestamps = false;

    public static function getAttributeByProductId($id){
        $query = DB::table('cms_product_attribute_value')
            ->where('cms_product_attribute_value.product_id',$id)
            ->join('cms_product_attributes','cms_product_attributes.attribute_id','=','cms_product_attribute_value.attribute_id')
            ->select('cms_product_attribute_value.attribute_id','cms_product_attribute_value.attribute_value','cms_product_attribute_value.child_product_id','cms_product_attributes.attribute_name')->get();
        $result = $query->mapToGroups(function ($item,$key){
            return [$item->attribute_name => [
                'attribute_id' => $item->attribute_id,
                'attribute_value' => $item->attribute_value,
                'attribute_product' => $item->child_product_id
            ]];
        });
        return $result->all();
    }
}
