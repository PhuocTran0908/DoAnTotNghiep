<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_config extends Model
{
    protected $table = 'cms_config';
    protected $guarded = [];

    public static function overview(){
        return Cms_config::where('id',1)->select('value')->first();
    }
    public static function contact(){
        return Cms_config::where('id',2)->select('value')->first();
    }

    public static function checkMaintainMode(){
        $check = Cms_config::where('id',3)->select('value')->first();
        if (!empty($check)){
            if ($check->value) return true;
        }
        return false;
    }
}
