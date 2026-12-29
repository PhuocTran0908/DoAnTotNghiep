<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_module extends Model
{
    protected $table = 'cms_module';
    protected $guarded = [];
    protected $primaryKey = "module_id";

    public static function getNameModuleById($id)
    {
        $result = DB::table('cms_module')->where('module_id', $id)->select('module_name')->first();
        if (!empty($result)) {
            return $result->module_name;
        }
        return null;
    }

    public static function getBladeModuleById($id)
    {
        $result = DB::table('cms_module')->where('module_id', $id)->select('module_blade')->first();
        if (!empty($result)) {
            return $result->module_blade;
        }
        return null;
    }

    public static function getByCond($cond)
    {
        return DB::table('cms_module')
            ->where($cond)
            ->leftJoin('users','cms_module.module_author','=','users.id')
            ->select('cms_module.*','users.id as author_id', 'users.name as author_name')
            ->get();
    }

    public static function getAll()
    {
        return DB::table('cms_module')
            ->leftJoin('users','cms_module.module_author','=','users.id')
            ->select('cms_module.*','users.id as author_id', 'users.name as author_name')
            ->get();
    }

    public static function getAllModuleUsed($id = [])
    {
        if (empty($id)) return null;
        return DB::table('cms_module')->select('module_id', 'module_blade')
            ->whereIn('module_id', $id)
            ->where('module_status', 'published')
            ->get();
    }

    public static function getModule($id)
    {
        $module = DB::table('cms_module')
            ->where([
                'module_id' => $id,
                'module_status' => 'published'
            ])
            ->select('module_id','module_name','module_title','module_title_button','module_button_color','module_icon_button','module_icon_button_size','module_icon_button_color','module_url_button','module_title_url_button','module_avatar','module_avatar_small','module_background','module_background_color','module_description','module_metadata','module_subtype','module_name_second')
            ->first();
        if(!empty($module) && $module->module_subtype == 'domain')
        {
            $metadata = json_decode($module->module_metadata, false);
            $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
            if(!empty($content_data))
            {
                foreach ($content_data as $key => $value) {
                    $item_domain = DB::table('cms_domain')
                    ->where([
                        'id' => $value->item_domain,
                        'status' => 1
                    ])
                    ->select('*')
                    ->first();
                    $value->item_domain = $item_domain;
                }
            }
            $metadata->content_data = $content_data;
            $module->module_metadata = json_encode($metadata);
        }
        return $module;
    }
}
