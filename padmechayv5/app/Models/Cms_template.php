<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_template extends Model
{
    protected $table = "cms_template";
    protected $primaryKey = 'id';
    protected $guarded = [];
}
