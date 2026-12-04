<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_cart extends Model
{
    protected $table = 'cms_cart';
    protected $guarded = [];
    protected $primaryKey = 'id';

    public static function addCart($data){
        $carts = new Cms_cart();
        
        $carts->product = $data['product'];
        $carts->price = $data['price'];
        $carts->quanlity = $data['quanlity'];
        $carts->total = $data['total'];
        $carts->countpon_code = $data['countpon_code'];
        $carts->status = $data['status'];
        if($carts->save()){
            return true;
        }
        return false;

    }
    public static function getById($id)
    {
        return DB::table('cms_cart')
            ->where('id', '=',$id)
            ->join('cms_products','cms_products.product_id', '=','cms_cart.product')

            ->get()->first();
    }
    public static function updateByCart($id, array $data){
        return Cms_cart::where('id',$id)->update($data);
    }

    public static function getAll($where = null){
        if(!empty($where)){
            $result = Cms_cart::where($where)->get();
        }else{
            $result = Cms_cart::all();
        }
        return $result;
    }
}
