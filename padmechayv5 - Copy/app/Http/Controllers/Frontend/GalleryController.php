<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use App\Models\Cms_gallery;
use App\Models\Cms_post;
use App\Models\Cms_products;
use App\Models\Cms_posts_category;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function getGalleryDetail($slug,$id){
        $gallery = Cms_gallery::where([
            'gallery_status' => 'published',
            'gallery_id' => $id
        ])->first();
        
        if (empty($gallery)){
            abort(404);
        }
        
        $schema_video = Cms_schema::where(['type' => 'video', 'id_item' => $id, 'status' => 1])->get();
        $schema_breadrum_detail_gallery = Cms_schema::where(['id_item' => $id, 'type' => 'breadrum-gallery', 'status' => 1])->orderBy('id', 'DESC')->first();
        
        $seo_array = [
            'meta_title' => $gallery->meta_title,
            'meta_key' => $gallery->meta_key,
            'meta_description' => $gallery->meta_description,
            'meta_image' => $gallery->gallery_thumbnail
        ];
        $categories = Cms_posts_category::getFullCategories($id, 'gallery');
        $config_custom = (object) $seo_array;
        $related_post = $related_product = $related_image_gallery = $related_video_gallery = null;
        $related_post_ids = explode(',',$gallery->gallery_related_post);
        $related_product_ids = explode(',',$gallery->gallery_related_product);
        $related_image_gallery_ids = explode(',',$gallery->gallery_related_image);
        $related_video_gallery_ids = explode(',',$gallery->gallery_related_video);
        if (!empty($related_post_ids)){
            $related_post = Cms_post::getListPost($related_post_ids,['post_status' => 'published']);
        }
        if (!empty($related_product_ids)){
            $related_product = Cms_products::getListProduct($related_product_ids,['product_status' => 'published']);
        }
        if (!empty($related_image_gallery_ids)){
            $related_image_gallery = Cms_gallery::getListGallery($related_image_gallery_ids,['gallery_status' => 'published']);
        }
        if (!empty($related_video_gallery_ids)){
            $related_video_gallery = Cms_gallery::getListGallery($related_video_gallery_ids,['gallery_status' => 'published']);
        }
        return view('frontend.gallery',compact(['gallery', 'schema_video', 'schema_breadrum_detail_gallery', 'categories','config_custom','related_post','related_product','related_image_gallery','related_video_gallery']));
    }
}
