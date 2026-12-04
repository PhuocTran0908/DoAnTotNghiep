<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_one extends Model
{
    protected $table = "cms_one";
    protected $guarded = [];
    protected $primaryKey = "id";

    public static function getUseBot()
    {
        $where = [
            'type' => 'use-botchat'
        ];

        $useBot = Cms_one::where($where)->first();
        
        return $useBot;
    }
}
