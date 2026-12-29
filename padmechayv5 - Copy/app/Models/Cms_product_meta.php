<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_product_meta extends Model
{
    protected $table = 'cms_product_meta';
    protected $guarded = [];
    protected $primaryKey = 'product_meta_id';
    public $timestamps = false;
}
