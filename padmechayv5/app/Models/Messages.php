<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\User;

class Messages extends Model
{
 	protected $table = 'messages';
    protected $guarded = [];
    protected $primaryKey = 'id';
}
