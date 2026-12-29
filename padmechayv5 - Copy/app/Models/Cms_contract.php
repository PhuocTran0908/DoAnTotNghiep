<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_contract extends Model
{
    protected $table = 'cms_contract';
    protected $guarded = [];
    protected $primaryKey = 'id';

    public static function addContract($data){
        $contracts = new Cms_contract();
        
        $contracts->maps = $data['maps'];
        $contracts->address = $data['address'];
        $contracts->phone = $data['phone'];
        $contracts->email = $data['email'];
        $contracts->timeopen = $data['timeopen'];
        $contracts->customername = $data['customername'];
        $contracts->customeremail = $data['customeremail'];
        $contracts->customerphone = $data['customerphone'];
        $contracts->customeraddress = $data['customeraddress'];
        $contracts->customermess = $data['customermess'];
        if($contracts->save()){
            return true;
        }
        return false;

    }
    public static function getById($id)
    {
        return DB::table('cms_contract')
            ->where('id', '=',$id)

            ->get()->first();
    }
    public static function delContract($id){
        return Cms_contract::where('id',$id)->delete();
    }
    public static function updateByContract($id, array $data){
        return Cms_contract::where('id',$id)->update($data);
    }

    public static function getAll($where = null){
        if(!empty($where)){
            $result = Cms_contract::where($where)->get();
        }else{
            $result = Cms_contract::all();
        }
        return $result;
    }
}
