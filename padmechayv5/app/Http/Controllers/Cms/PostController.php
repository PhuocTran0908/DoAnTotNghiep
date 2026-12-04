<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_language;
use App\Models\Cms_log;
use App\Models\Cms_page;
use App\Models\Cms_post;
use App\Models\Cms_post_meta;
use App\Models\Cms_posts_category;
use App\Models\Cms_posts_tag;
use App\Models\Cms_products;
use App\Models\Cms_tag;
use App\Models\Cms_module;
use App\Models\Cms_schema;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class PostController extends Controller
{
    const VIEW = "cms.pages.post.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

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

    public function index(Request $request)
    {
        if (Auth::user()->status == 2) {
            return redirect('/');
        }

        $id = $request->input('id');
        $cond = null;
        if (!empty($id)) {
            $cond = [
                'post_id' => $id
            ];
        }
        $posts = Cms_post::getAll($cond);
        $languages = Cms_language::where('status', 1)->get();
        $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();

        if (!empty($pages)) {
            foreach ($pages as $key => $item) {
                if (!empty($item->language)) {
                    $language_primary = Cms_language::where(['status' => 1, 'id' => $item->language])->first();
                } else {
                    $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();
                }
                $item->language = $language_primary;
            }
        }
        return view(self::VIEW . 'list', compact('posts', 'languages', 'language_primary'));
    }

    public function renderSchema(Request $request)
    {
        if ($request->ajax()) {
            $schema = $request->schema;
            $metaData = $request->metadata;
            if (empty($schema) || empty($metaData)) return response()->json([
                'success' => false
            ]);
            return $this->handleSchemaJSON($schema, $metaData);
        }
        abort(404);
    }

    /**
     * Render JSON Schema
     * @param $type
     * @param $metadata
     * @return \Illuminate\Http\JsonResponse
     */
    private function handleSchemaJSON($type, $metadata)
    {
        $json = "";
        switch ($type) {
            case 'product':
                $json = '{
                      "@context": "https://schema.org/",
                      "@type": "Product",
                      "name": "' . $metadata['name'] . '",
                      "image": "' . $metadata['image'] . '"
                }';
                break;
        }
        return response()->json([
            'success' => true,
            'data' => trim($json)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Cms_category::getCategoryByType([2, 4]);
        $tags = Cms_tag::select('tag_id', 'tag_title')->get();
        $posts = Cms_post::getListPost();
        $products = Cms_products::getAll();
        $image_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'image'
        ]);
        $video_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $modules = Cms_module::where('module_status', 'published')->get();
        $languages = Cms_language::where('status', 1)->get();
        return view(self::VIEW . 'create', compact(['categories', 'tags', 'posts', 'products', 'image_gallery', 'video_gallery', 'modules', 'languages']));
    }

    private function mockCategory(int $post_id, $category = [])
    {
        $check = 0;
        if (!empty($category)) {
            foreach ($category as $item) {
                $array = [
                    'item_id' => $post_id,
                    'category_id' => $item,
                    'type' => 'post'
                ];
                $check = Cms_posts_category::create($array)->exists;
            }
        } else {
            $array = [
                'item_id' => $post_id,
                'category_id' => -1,
                'type' => 'post'
            ];
            $check = Cms_posts_category::create($array)->exists;
        }
        if ($check == 1) {
            return true;
        }
        return false;
    }

    private function mockTag(int $post_id, $tag = [])
    {
        $check = 0;
        if (!empty($tag)) {
            foreach ($tag as $item) {
                $array = [
                    'item_id' => $post_id,
                    'tag_id' => $item,
                    'type' => 'post'
                ];
                $check = Cms_posts_tag::create($array)->exists;
            }
        } else {
            $array = [
                'item_id' => $post_id,
                'tag_id' => -1,
                'type' => 'post'
            ];
            $check = Cms_posts_tag::create($array)->exists;
        }
        if ($check == 1) {
            return true;
        }
        return false;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getInfoByIdAjax(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $post = Cms_post::where('post_id', $id)->select('post_id', 'post_title', 'post_slug')->first();
            if (!empty($post)) {
                $post->post_url = post_link($id, $post->post_slug);
                return response()->json([
                    'success' => true,
                    'data' => $post
                ]);
            }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    private function validator(array $data)
    {
        return Validator::make($data, [
            'post' => ['required', 'string', 'min:8'],
            'categories' => ['required', 'string', 'max:255'],
            'tags' => ['required', 'min:8', 'max:255'],
            'post_id' => ['required']
        ]);
    }

    public function message()
    {
        $this->validate(
            $request,
            [
                //empty
                'post' => 'required',
                'categories' => 'required',
                'tags' => 'required',
            ],
            [
                //message
                'post.required' => 'điền đầy đủ thông tin',
                'categories.required' => 'điền đầy đủ thông tin',
                'tags.required' => 'điền đầy đủ thông tin',
            ]
        );
    }


    public function store(Request $request)
    {
        $rules = [
            'post' => 'required|min:8|max:255',
            'categories' => 'max:255',
            'tags' => 'min:8'
        ];

        $messsages = [
            'post.required' => 'Vui lòng điền đầy đủ thông tin',
            'categories.required' => 'Vui lòng chọn danh mục',
            'tags.required' => 'Vui lòng điền đẩy đủ thông tin'
        ];
        $validator = Validator::make($request->all(), $rules, $messsages);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->messages()
            ]);
        }

        $post = $request->post;
        $categoriesArray = $request->categories;
        $tagsArray = $request->tags;
        $post['post_author'] = Auth::id();
        // Insert
        $checkPost = Cms_post::create($post);
        if ($checkPost->exists) {

            $idPost = $checkPost->post_id;

            /*Schema*/

            $dataSchema_article = $request->dataSchema_article;
            $dataSchema_article['type'] = 'article';
            $dataSchema_article['id_item'] = $idPost;

            Cms_schema::create($dataSchema_article);

            //Schema FAQ

            $dataSchema_FAQ = $request->dataSchema_faq;
            $dataSchema_FAQ['type'] = 'faq-article';
            $dataSchema_FAQ['id_item'] = $idPost;

            if (!empty($dataSchema_FAQ['data'])) {
                Cms_schema::create($dataSchema_FAQ);
            }

            //Schema Breadrum

            $dataSchema_Breadrum = $request->dataSchema_breadrum;
            $dataSchema_Breadrum['type'] = 'breadrum-article';
            $dataSchema_Breadrum['id_item'] = $idPost;

            if (!empty($dataSchema_Breadrum['data'])) {
                Cms_schema::create($dataSchema_Breadrum);
            }

            /*End Schema*/

            $meta = [
                'post_id' => $idPost,
                'meta_value' => json_encode($request->meta)
            ];
            $checkMeta = Cms_post_meta::create($meta);

            if ($checkMeta->exists) {
                if ($this->mockCategory($idPost, $categoriesArray) == true && $this->mockTag($idPost, $tagsArray) == true) {
                    Cms_log::writeLog('create', 'info', 'post', $idPost);
                    return response()->json([
                        'success' => true
                    ]);
                }
            }
        }
        Cms_log::writeLog('create', 'error', 'post', $idPost);
        return response()->json([
            'success' => false
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        $post = Cms_post::getById($id);
        return view('views.news.news-detail', compact('post'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(int $id)
    {
        $post = Cms_post::getById($id);
        $tags = Cms_tag::select('tag_id', 'tag_title')->get();
        $categories = Cms_category::getCategoryByType([2, 4]);
        $posts = Cms_post::getListPost();
        $products = Cms_products::getAll();
        $image_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'image'
        ]);
        $video_gallery = Cms_gallery::getListGallery(null, [
            'gallery_status' => 'published',
            'gallery_type' => 'video'
        ]);
        $modules = Cms_module::where('module_status', 'published')->get();

        $schema_article = Cms_schema::where(['type' => 'article', 'id_item' => $id])->first();
        $schema_faq = Cms_schema::where(['type' => 'faq-article', 'id_item' => $id])->first();
        //dd($schema_article);
        $languages = Cms_language::where('status', 1)->get();

        return view(self::VIEW . 'edit', compact(['post', 'schema_article', 'schema_faq', 'categories', 'tags', 'posts', 'products', 'image_gallery', 'video_gallery', 'modules', 'languages']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, int $id)
    {
        $rules = [
            'post_title' => 'required',
        ];
        $messsages = [
            'post_title.required' => 'Vui lòng điền đầy đủ thông tin'
        ];
        $validator = Validator::make($request->post, $rules, $messsages);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->messages()
            ]);
        }
        $post = $request->post;
        $meta = json_encode($request->meta);
        $categories = $request->categories;
        $tags = $request->tags;
        $checkPost = Cms_post::updateById($id, $post);
        $checkMeta = Cms_post_meta::updateByPostId($id, $meta);
        $checkCategory = Cms_posts_category::updateCategoryPost($id, $categories);
        $checkTag = Cms_posts_tag::updateTagPost($id, $tags);

        /*Schema*/

        //Schema Product

        $dataSchema_article = $request->dataSchema_article;
        $dataSchema_article['type'] = 'article';
        $dataSchema_article['id_item'] = $id;

        $schema_article = Cms_schema::where(['type' => 'article', 'id_item' => $id])->first();

        if (!empty($schema_article)) {
            Cms_schema::where('id', $schema_article->id)->update($dataSchema_article);
        } else {
            Cms_schema::create($dataSchema_article);
        }

        //Schema FAQ

        $dataSchema_FAQ = $request->dataSchema_faq;
        $dataSchema_FAQ['type'] = 'faq-article';
        $dataSchema_FAQ['id_item'] = $id;

        $schema_faq = Cms_schema::where(['type' => 'faq-article', 'id_item' => $id])->first();

        if (!empty($dataSchema_FAQ['data'])) {
            if (!empty($schema_faq)) {
                Cms_schema::where('id', $schema_faq->id)->update($dataSchema_FAQ);
            } else {
                Cms_schema::create($dataSchema_FAQ);
            }
        }

        //Schema Breadrum

        $dataSchema_Breadrum = $request->dataSchema_breadrum;
        $dataSchema_Breadrum['type'] = 'breadrum-article';
        $dataSchema_Breadrum['id_item'] = $id;

        $schema_breadrum = Cms_schema::where(['type' => 'breadrum-article', 'id_item' => $id])->first();

        if (!empty($dataSchema_Breadrum['data'])) {
            if (!empty($schema_breadrum)) {
                Cms_schema::where('id', $schema_breadrum->id)->update($dataSchema_Breadrum);
            } else {
                Cms_schema::create($dataSchema_Breadrum);
            }
        }

        //dd($request->all());

        /*End Schema*/

        if ($checkPost == 1 || $checkMeta == 1) {
            Cms_log::writeLog('update', 'info', 'post', $id);
            return response()->json([
                'success' => true
            ]);
        }
        Cms_log::writeLog('update', 'error', 'post', $id);
        return response()->json([
            'success' => false
        ]);
    }


    /**
     * Change status from published to deleted
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $check = Cms_post::where('post_id', $id)->update(['post_status' => 'deleted']);
            // Remove all category
            Cms_posts_category::updateCategoryPost($id);
            if ($check) {
                Cms_log::writeLog('delete', 'info', 'post', $id);
                return response()->json([
                    'success' => true
                ]);
            }
            Cms_log::writeLog('update', 'error', 'post', $id);
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }
}
