<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_post_meta extends Model
{
    protected $primaryKey = 'post_meta_id';
    protected $table = "cms_post_meta";
    protected $guarded = [];
    public $timestamps = false;

    /**
     * @param int $post_id
     * @param string $meta
     * @return mixed
     */
    public static function updateByPostId(int $post_id, string $meta){
        return Cms_post_meta::where('post_id',$post_id)->update(['meta_value' => $meta]);
    }
}
