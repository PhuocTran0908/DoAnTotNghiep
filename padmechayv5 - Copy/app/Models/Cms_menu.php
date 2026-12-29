<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_menu extends Model
{
    protected $table = "cms_menu";
    protected $guarded = [];
    protected $primaryKey = "menu_id";

    public static function getAll()
    {
        return DB::table('cms_menu')
            ->leftJoin('users', 'cms_menu.menu_author', '=', 'users.id')
            ->select('cms_menu.*', 'users.name as author_name')
            ->get();
    }
    public static function getMainMenu()
    {
        $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();
        return DB::table('cms_menu')->where([
            'menu_status' => 'published',
            'is_main_menu' => 1,
            'language' => session('lang') ? session('lang') : $language_primary->id
        ])->first();
    }

    public static function getFooterMenu()
    {
        $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();

        return DB::table('cms_menu')->where([
            'menu_status' => 'published',
            'menu_position' => 2,
            'language' => session('lang') ? session('lang') : $language_primary->id
        ])->first();
    }

    public static function getNameMenuById($id)
    {
        $result = DB::table('cms_menu')->where('menu_id', $id)->select('menu_title')->first();
        if (!empty($result)) {
            return $result->menu_title;
        }
        return null;
    }
}
