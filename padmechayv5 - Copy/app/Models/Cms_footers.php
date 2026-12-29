<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Cms_footers extends Model{
    protected $table = 'cms_footer';
    protected $primaryKey = 'footer_id';
    protected $guarded = [];


    public static function getAll(){
        return DB::table('cms_footer')
            ->leftJoin('users','cms_footer.footer_author', '=','users.id')
            ->select('cms_footer.*','users.name as author_name')
            ->get();
    }

    public static function getMainFooter(){
        return DB::table('cms_footer')->where([
            'is_main_footer' => 1,
            'footer_status' => 'published'
        ])->select('footer_data', 'footer_background')->first();
    }

    public static function getTitleFooterById($id)
    {
        $result = DB::table('cms_footer')->where('footer_id', $id)->select('footer_title')->first();
        if (!empty($result)) {
            return $result->footer_title;
        }
        return null;
    }
}
