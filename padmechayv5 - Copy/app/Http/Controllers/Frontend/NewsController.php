<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use App\Models\Cms_config;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_module;
use App\Models\Cms_page;
use App\Models\Cms_post;
use App\Models\Cms_log;
use App\Models\Cms_posts_category;
use App\Models\Cms_products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use TOC\TocGenerator;
use TOC\MarkupFixer;

class NewsController extends Controller
{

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

    public function showCategory($slug, $id, Request $request)
    {

        if (!empty(Cms_config::contact())) {
            $config_contact = json_decode(Cms_config::contact()->value, true);
            config(['WEB_HOTLINE' => $config_contact['phone_number']]);
        }

        $schema_breadrum_detail_category = Cms_schema::where(['id_item' => $id, 'type' => 'breadrum-category', 'status' => 1])->orderBy('id', 'DESC')->first();

        $category = Cms_category::getById($id);
        $filter_array = [
            'item_per_page' => (is_numeric($request->item_per_page) && !empty($request->item_per_page)) ? $request->item_per_page : 20,
            'sorted_by' => $request->sorted_by ?? 'newest',
        ];
        if (isset($request->price_from) || isset($request->price_to)) {
            if (isset($request->price_from)) {
                $filter_array['price_from'] = $request->price_from;
            }
            if (isset($request->price_to)) {
                $filter_array['price_to'] = $request->price_to;
            }
        }

        if (isset($request->sorted_price)) {
            $filter_array['sorted_by'] = $request->sorted_price;
        }

        if (empty($category) || $category->category_status != 'published') {
            abort(404);
        }
        $ids = explode(',', $category->category_modules);
        $modules = Cms_module::getAllModuleUsed($ids);
        $type = $category->category_type;
        $idCategory = $category->category_id;
        $data = null;
        $data_image = $data_video = null;
        $pages = null;
        $idPage = Cms_posts_category::getItemByCategoryId($idCategory, 'page');
        if (!empty($idPage)) {
            $pages = Cms_page::getPageById($idPage, ['page_status' => 'published']);
        }
        // SEO
        $config_custom = json_decode($category->meta_value, false);
        if (!empty($config_custom)) {
            $config_custom->meta_image = ($config_custom->banner_pc->image != '') ? $config_custom->banner_pc->image : $config_custom->banner_mobile->image;
        }

        // Danh sach bai viet
        if ($type == 2) {
            $idPost = Cms_posts_category::getItemByCategoryId($idCategory, 'post');
            if (!empty($idPost)) {
                $data = Cms_post::getListPost($idPost, ['post_status' => 'published'], $filter_array);
                if (empty($config_custom->meta_image)) {
                    $config_custom->meta_image = (!empty($data)) ? $data[0]->post_thumbnail : '';
                }
            }
        } // Danh sach san pham
        else if ($type == 1) {
            $idProduct = Cms_posts_category::getItemByCategoryId($idCategory, 'product');
            if (!empty($idProduct)) {
                $data = Cms_products::getListProduct($idProduct, ['cms_products.product_status' => 'published'], $filter_array);
                if (!empty($data)) {
                    foreach ($data as $keyItem => $item) {
                        $childProducts = DB::table('cms_products_child')
                            ->where('product_id', '=', $item->product_id)
                            ->where('product_status', '=', 'published')
                            ->get();
                        foreach ($childProducts as $key => $value) {
                            $attributeInfo = DB::table('cms_product_attribute_value')
                                ->where('child_product_id', '=', $value->product_child_id)
                                ->join('cms_product_attributes', 'cms_product_attributes.attribute_id', '=', 'cms_product_attribute_value.attribute_id')
                                ->select('cms_product_attribute_value.attribute_value', 'cms_product_attribute_value.attribute_id', 'cms_product_attributes.attribute_name')
                                ->first();
                            $childProducts[$key]->attributeInfo = $attributeInfo;
                        }

                        if (count($childProducts) > 0) {
                            $item->childProducts = $childProducts;
                        }
                    }
                }

                if (empty($config_custom->meta_image)) {
                    $thumnail = count($data) > 0 ?  json_decode($data[0]->product_thumbnail) : "";
                    $config_custom->meta_image = (count($data) > 0 && $thumnail[0]->thumbnail_pc != '') ? $thumnail[0]->thumbnail_pc : '';
                }
            }
        } // Bo suu tap
        else if ($type == 3 || $type == 5 || $type == 6) {
            $idGallery = Cms_posts_category::getItemByCategoryId($idCategory, 'gallery');
            $products = null;
            if (!empty($idGallery)) {
                $cond = ['gallery_status' => 'published'];
                if ($type == 3) {
                    $where_img = [
                        'gallery_status' => 'published',
                        'gallery_type' => 'image'
                    ];
                    $where_video = [
                        'gallery_status' => 'published',
                        'gallery_type' => 'video'
                    ];
                    $data_image = Cms_gallery::getListGallery($idGallery, $where_img, $filter_array);
                    $data_video = Cms_gallery::getListGallery($idGallery, $where_video, $filter_array);
                } else {
                    if ($type == 5) {
                        $cond['gallery_type'] = 'image';
                    } elseif ($type == 6) {
                        $cond['gallery_type'] = 'video';
                    }
                }
                $data = Cms_gallery::getListGallery($idGallery, $cond, $filter_array);
                if (empty($config_custom->meta_image)) {
                    $config_custom->meta_image = (!empty($data)) ? $data[0]->gallery_thumbnail : '';
                }
            }
        } // Chi tiet bai viet
        else if ($type == 4) {
            $idPost = Cms_posts_category::getItemByCategoryId($idCategory, 'post');
            if (empty($idPost)) abort(404);
            $post = Cms_post::getById($idPost[0]);
            if (empty($post) || $post->post_status != 'published') abort(404);
            $url = post_link($idPost[0], $post->post_slug);
            return redirect($url);
        } else if ($type == 9) {
            $idProduct = Cms_posts_category::getItemByCategoryId($idCategory, 'product');
            if (empty($idProduct)) abort(404);
            $product = Cms_products::getProductById($idProduct[0]);
            if (empty($product) || $product->product_status != 'published') {
                abort(404);
            }
            $url = product_link($idProduct[0], $product->product_slug);
            return redirect($url);
        } // Chi tiet bo suu tap anh
        else if ($type == 8 || $type == 7) {
            $idGallery = Cms_posts_category::getItemByCategoryId($idCategory, 'gallery');
            if (empty($idGallery)) abort(404);
            $gallery = Cms_gallery::getById($idGallery[0], ['gallery_status' => 'published']);
            if (empty($gallery)) abort(404);
            $url = gallery_link($idGallery[0], $gallery[0]->gallery_slug);
            return redirect($url);
        } else if ($type == 12) {
            $data = Cms_category::where('category_type', '1')->where('category_parent', $id)->paginate(100);
        } else {
            abort(404);
        }
        return view('frontend.archive', compact(['category', 'schema_breadrum_detail_category', 'data', 'data_image', 'data_video', 'config_custom', 'type', 'modules', 'pages']));
    }


    /**
     * getNewsDetail
     *
     * @param mixed $id
     * @return data news detail
     */
    // public function getNewsDetail($slug,$id){
    //     if (empty($slug)){
    //     }
    // }

    public function getNewsDetail($slug, int $id)
    {
        $news = Cms_post::getById($id);
        if (empty($news)) {
            abort(404);
        }
        $categories = Cms_posts_category::getFullCategories($id, 'post');

        $news->post_content = $this->gen_content_toc($news->post_content);
        $news->post_toc = $this->gen_toc($news->post_content);
        $ids = explode(',', $news->post_modules);

        $schema = Cms_schema::where(['id_item' => $id, 'type' => 'article', 'status' => 1])->first();
        $schema_faq_article = Cms_schema::where(['id_item' => $id, 'type' => 'faq-article', 'status' => 1])->first();
        // $schema_faq_all = Cms_schema::where(['id_item' => 0, 'type' => 'faq', 'status' => 1])->orderBy('id', 'DESC')->get();
        $schema_breadrum_detail_post = Cms_schema::where(['id_item' => $id, 'type' => 'breadrum-article', 'status' => 1])->orderBy('id', 'DESC')->first();

        $modules = Cms_module::getAllModuleUsed($ids);
        $config_custom = json_decode($news->meta_value, false);
        if (empty($config_custom->meta_image)) {
            $config_custom->meta_image = $news->post_thumbnail;
        }
        $relatedPost = null;
        $relatedProduct = null;
        $related_image_gallery = null;
        $related_video_gallery = null;
        if (!empty($news->categories)) {
            $relatedPost = Cms_post::getRelatedPostByCategory($news->categories);
        }

        if (isset($config_custom->related_posts) == true && !empty($config_custom->related_posts) == true) {
            $relatedPost = Cms_post::getListPost($config_custom->related_posts, ['post_status' => 'published']);
        }
        if (isset($config_custom->related_products) == true && !empty($config_custom->related_products) == true) {
            $relatedProduct = Cms_products::getListProuductByIds($config_custom->related_products);
        }
        if (isset($config_custom->related_image_gallery) == true && !empty($config_custom->related_image_gallery) == true) {
            $related_image_gallery = Cms_gallery::getListGallery($config_custom->related_image_gallery, ['gallery_status' => 'published']);
        }
        if (isset($config_custom->related_video_gallery) == true && !empty($config_custom->related_video_gallery) == true) {
            $related_video_gallery = Cms_gallery::getListGallery($config_custom->related_video_gallery, ['gallery_status' => 'published']);
        }
        //        $newestPost = Cms_post::getPostByCond(['post_status' => 'published'], 5);
        //        $categories = Cms_category::getAll(['category_status' => 'published']);
        return view('frontend.news.news-detail', compact(['news', 'schema', 'schema_faq_article', 'schema_breadrum_detail_post', 'config_custom', 'relatedPost', 'relatedProduct', 'related_image_gallery', 'related_video_gallery', 'modules', 'categories']));
    }

    private function gen_content_toc($myHtmlContent)
    {
        if (empty($myHtmlContent)) return null;
        $markupFixer  = new MarkupFixer;
        return $markupFixer->fix($myHtmlContent);
    }

    private function gen_toc($html)
    {
        if (empty($html)) return null;
        $tocGenerator = new TocGenerator;
        return $tocGenerator->getHtmlMenu($html);
    }
}
