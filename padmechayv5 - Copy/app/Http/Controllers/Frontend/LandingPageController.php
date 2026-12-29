<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use App\Models\Cms_page;
use App\Models\Cms_config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    const VIEW = "frontend.";
    public function index($slug, int $id)
    {
        $config_overview = null;
        $meta_title = '';
        $meta_description = '';
        $meta_key = '';
        $meta_image = '';
        
        if (!empty(Cms_config::contact())) {
            $config_contact = json_decode(Cms_config::contact()->value, true);
            config(['WEB_HOTLINE' => $config_contact['phone_number']]);
        }
        
        if (!empty(Cms_config::overview())) {
            $config_overview = json_decode(Cms_config::overview()->value, true);
            $meta_title = $config_overview['seo_title'];
            $meta_description = $config_overview['seo_description'];
            $meta_key = $config_overview['seo_key'];
            $meta_image = $config_overview['logo_header'];
        }
        
        $cond = [
            'page_id' => $id,
            'page_status' => 'published'
        ];
        $ladipage = Cms_page::getPageByCond($cond)->first();
        if (empty($ladipage) || empty($ladipage->page_module_blade)) return redirect()->route('homepage');
        $ids = explode(',',$ladipage->page_modules);
        $modules = explode(',',$ladipage->page_module_blade);
        $seo_array =[
            'meta_title' => $ladipage->meta_title ?? $meta_title,
            'meta_description' => $ladipage->meta_description ?? $meta_description,
            'meta_key' => $ladipage->meta_key ?? $meta_key,
            'meta_image' => $ladipage->meta_image ?? $meta_image
        ];
        $config_custom = (object) $seo_array;
        
        $schema_breadrum_detail_landingpage = Cms_schema::where(['id_item' => $id, 'type' => 'breadrum-landingpage', 'status' => 1])->orderBy('id', 'DESC')->first();
        
        return view(self::VIEW . 'homepage', compact(['modules','config_custom','schema_breadrum_detail_landingpage']));
    }
}
