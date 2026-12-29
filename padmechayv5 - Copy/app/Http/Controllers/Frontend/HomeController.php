<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms_config;
use App\Models\Cms_language;
use App\Models\Cms_module;
use App\Models\Cms_page;
use App\Models\Cms_seeding;
use App\Models\Cms_post;
use App\Models\Cms_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    const VIEW = "frontend.";

    public function __construct()
    {
        $check_post =  Cms_post::where('post_status', 'draft')->where('post_date_publish', '!=', '')->get();
        if (!empty($check_post)) {
            foreach ($check_post as $item) {
                $time_now = time();
                $time_set = strtotime($item->post_date_publish);
                if ($time_set <= $time_now) {
                    $data = [
                        'post_author' => $item->post_author,
                        'post_status' => 'published'
                    ];
                    $checkPost = Cms_post::where('post_id', $item->post_id)->update($data);
                    if ($checkPost == 1) {
                        Cms_log::writeLog('update', 'info', 'post', $item->post_id, 'Auto update status to Publish', $item->post_author);
                        return response()->json([
                            'success' => true
                        ]);
                    }
                }
            }
        }
    }

    public function index()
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

        $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();

        $homepage = Cms_page::where([
            'is_homepage' => 1,
            'page_status' => 'published',
            'language' => session('lang') ? session('lang') :  $language_primary->id
        ])->first();

        $modules = [];
        $seeding = null;
        if (!empty($homepage)) {
            $ids = explode(',', $homepage->page_modules);
            $modules = explode(',', $homepage->page_module_blade);
            $seo_array = [
                'meta_title' => $homepage->meta_title ?? $meta_title,
                'meta_description' => $homepage->meta_description ?? $meta_description,
                'meta_key' => $homepage->meta_key ?? $meta_key,
                'meta_image' => $homepage->meta_image ?? $meta_image
            ];
            $config_custom = (object) $seo_array;
            if ($homepage->page_seeding != 0) {
                $seeding = Cms_seeding::where('seeding_id', $homepage->page_seeding)->first();
            }
        }

        if (isset($_GET['db_seoLd'])) {
            dd($config_overview);
            dd($config_custom);
        }

        $languages = Cms_language::where('status', 1)->get();
        $langPrimary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();

        return view(self::VIEW . 'homepage', compact(['modules', 'config_custom', 'seeding', 'languages', 'langPrimary']));
    }

    public function updateLanguage()
    {
        $lang = request('lang');
        session(['lang' => $lang]);
        // return session()->get('lang');
        return response()->json([
            'success' => true
        ]);
    }
}
