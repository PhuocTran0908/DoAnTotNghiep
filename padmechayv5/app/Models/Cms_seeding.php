<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_seeding extends Model
{
    protected $table = "cms_seeding";
    protected $primaryKey = 'seeding_id';
    protected $guarded = [];

    public static function getNameGalleryById($id)
    {
        $result = DB::table('cms_seeding')->where('seeding_id', $id)->select('seeding_title')->first();
        if (empty($result)) return $result;
        return $result->seeding_title;
    }

    public static function getListSeeding(array $id = null, $cond = [])
    {
        $result = DB::table('cms_seeding');
        if (!empty($id)) {
            $result->whereIn('seeding_id', $id);
        }
        if (!empty($cond)) {
            $result->where($cond);
        }
        return $result->get();
    }

}
