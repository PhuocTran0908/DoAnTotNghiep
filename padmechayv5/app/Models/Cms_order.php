<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cms_order extends Model
{
    protected $table = 'cms_order';
    protected $guarded = [];
    protected $primaryKey = 'order_id';
}
