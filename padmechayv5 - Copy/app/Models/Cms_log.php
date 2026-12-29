<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Cms_log extends Model
{
    protected $primaryKey = 'log_id';
    protected $guarded = [];
    protected $table = 'cms_logs';
    public static function getAll(){
        return DB::table('cms_logs')
            ->join('users','users.id','=','cms_logs.log_user')
            ->select('users.name as user_name','cms_logs.*')
            ->get();
    }
    public static function writeLog($method, $type, $item, $id_item, $note = null, $set_user = null)
    {
        // Example
        // $method = 'update';
        // $type = 'info';
        // $item = 'post';
        if($set_user != null)
            $user = $set_user;
        else
            $user = Auth::id();
        $store = [
            'log_user' => $user,
            'log_method' => $method,
            'log_type' => $type,
            'log_item' => $item,
            'log_id_item' => $id_item,
            'log_note' => $note
        ];
        $check = Cms_log::create($store);
        if ($check->exists) {
            return true;
        }
        return false;
    }
}
