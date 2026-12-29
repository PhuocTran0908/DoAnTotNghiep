<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\User;

class Chats extends Model
{
 	protected $table = 'chats';
    protected $guarded = [];
    protected $primaryKey = 'id';
}
