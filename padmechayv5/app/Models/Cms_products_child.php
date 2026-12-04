<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_products_child extends Model
{
    protected $table = "cms_products_child";
    protected $primaryKey = 'product_child_id';
    protected $guarded = [];

    public static function getProductByParentId($id){
        return DB::table('cms_products_child')->where('cms_products_child.product_id',$id)
            ->join('cms_product_attribute_value','cms_product_attribute_value.child_product_id','=','cms_products_child.product_child_id')
            ->join('cms_product_attributes','cms_product_attribute_value.attribute_id','=','cms_product_attributes.attribute_id')
            ->select('cms_products_child.*','cms_product_attributes.attribute_name','cms_product_attributes.attribute_id','cms_product_attribute_value.attribute_value')
            ->get();
    }
}
