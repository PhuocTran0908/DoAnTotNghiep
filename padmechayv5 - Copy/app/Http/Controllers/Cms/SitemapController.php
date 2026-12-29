<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_page;
use App\Models\Cms_post;
use App\Models\Cms_products;
use App\Models\Cms_menu;
use Illuminate\Http\Request;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index(){
       if (!isLocalhost()){
           $sitemap = Sitemap::create()
               ->add(Url::create('/')
                   ->setPriority(1.0)
               );
           Cms_products::where('product_status','published')->get()->each(function (Cms_products $item) use ($sitemap){
               $sitemap->add(Url::create($item->product_slug.'-pr'.$item->product_id)
                   ->setPriority(0.8)
               );
           });
           Cms_post::where('post_status','published')->get()->each(function (Cms_post $item) use ($sitemap){
               $sitemap->add(Url::create($item->post_slug.'-p'.$item->post_id)
                   ->setPriority(0.9)
               );
           });
           
           $getMenu = Cms_menu::all();
           
           if(!empty($getMenu))
            {
                foreach ($getMenu as $key => $value) {
                    $get_menu_data = json_decode($value->menu_data, true);
                    
                    foreach ($get_menu_data as $keyItem => $item) {
                        
                        if ($item['type'] == 'category')
                        {
                            $category = Cms_category::where(['category_status'=>'published', 'category_id' => $item['id']])->first();
                            if(!empty($category))
                            {
                                $sitemap->add(Url::create($category->category_slug . '-ca' . $category->category_id . '.html')
                                   ->setPriority(0.7)
                                );
                            }
                        }
                        
                        if(!empty($item['children']))
                        {
                            $childs = $item['children'];//$get_menu_data = json_decode($item['children'], true);
                            foreach ($childs as $keyChild => $child) {
                                if ($child['type'] == 'category')
                                {
                                    $category_child = Cms_category::where(['category_status'=>'published', 'category_id' => $child['id']])->first();
                                    if(!empty($category_child))
                                    {
                                        $sitemap->add(Url::create($category_child->category_slug . '-ca' . $category_child->category_id . '.html')
                                           ->setPriority(0.7)
                                        );
                                    }
                                }
                                
                                if(!empty($child['children']))
                                {
                                    $childs_child = $child['children'];//$get_menu_data = json_decode($item['children'], true);
                                    foreach ($childs_child as $keyitemC => $child_item) {
                                        if ($child_item['type'] == 'category')
                                        {
                                            $category_child_item = Cms_category::where(['category_status'=>'published', 'category_id' => $child_item['id']])->first();
                                            if(!empty($category_child_item))
                                            {
                                                $sitemap->add(Url::create($category_child_item->category_slug . '-ca' . $category_child_item->category_id . '.html')
                                                   ->setPriority(0.7)
                                                );
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
            /*Cms_category::where(['category_status'=>'published'])->get()->each(function (Cms_category $item) use ($sitemap){
               $sitemap->add(Url::create($item->category_slug . '-ca' . $item->category_id . '.html')
                   ->setPriority(0.7)
               );
           });*/
           Cms_gallery::where('gallery_status','published')->get()->each(function (Cms_gallery $item) use ($sitemap){
               $sitemap->add(Url::create($item->gallery_slug.'-gl'.$item->gallery_id)
                   ->setPriority(0.9)
               );
           });
           Cms_page::where([
               'page_status' => 'published',
               'is_homepage' => 0
           ])->get()->each(function (Cms_page $item) use ($sitemap){
               $sitemap->add(Url::create(landing_link($item->page_id,$item->page_slug))
                   ->setPriority(0.9)
               );
           });
           $sitemap->writeToFile(base_path('resources/views/frontend/sitemap.blade.php'));
           return response()->view('frontend.sitemap')->header('Content-Type', 'text/xml');
       }else{
           dd('CMS Sitemap not working on Localhost');
       }

    }
}
?>