<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_page;
use App\Models\Cms_post;
use App\Models\Cms_products;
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
           Cms_category::where('category_status','published')->get()->each(function (Cms_category $item) use ($sitemap){
               $sitemap->add(Url::create('danh-muc/'.$item->category_slug)
                   ->setPriority(0.7)
               );
           });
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
