<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cms_post extends Model
{
    protected $primaryKey = 'post_id';
    protected $table = "cms_posts";
    protected $guarded = [];

    public static function getListPost(array $id = null, $cond = [], $paginate = [])
    {
        $result = DB::table('cms_posts')
            ->whereNotIn('post_status', ['deleted']);
        if (!empty($id)) {
            $result->whereIn('post_id', $id);
        }
        if (!empty($cond)) {
            $result->where($cond);
        }
        if (!empty($paginate)) {
            switch ($paginate['sorted_by']) {
                case "newest":
                    $result->orderByDesc('cms_posts.updated_at');
                    break;
                case "oldest":
                    $result->orderBy('cms_posts.updated_at', 'asc');
                    break;
            }
            if (!empty($paginate['pageName'])) {
                return $result->paginate($paginate['item_per_page'], '*', $paginate['pageName']);
            } else {
                return $result->paginate($paginate['item_per_page']);
            }
        }
        return $result->get();
    }

    public static function getRelatedPostByCategory(array $categories)
    {
        if (empty($categories)) {
            return null;
        }
        $ids = collect($categories)->pluck('category_id');
        $idPost = DB::table('cms_item_category')
            ->where(['type' => 'post'])
            ->whereIn('category_id', $ids)
            ->pluck('item_id')
            ->unique()->toArray();
        $result = Cms_post::getListPost($idPost, ['post_status' => 'published'], ['item_per_page' => 3, 'sorted_by' => 'newest']);
        return $result;
    }

    public static function getAll($cond = null)
    {
        $posts = DB::table('cms_posts')
            ->whereNotIn('cms_posts.post_status', ['deleted'])
            ->leftJoin('users', 'cms_posts.post_author', '=', 'users.id')
            ->select('users.name as post_author_name', 'cms_posts.post_id', 'cms_posts.post_title', 'cms_posts.post_slug', 'cms_posts.post_status', 'cms_posts.language', 'cms_posts.post_author', 'cms_posts.created_at', 'cms_posts.updated_at');
        if (!empty($cond)) {
            $posts->where($cond);
        }
        $posts = $posts->get();
        foreach ($posts as $post) {
            $post_id = $post->post_id;
            $list_cate = DB::table('cms_item_category')->where('type', 'post')->where('item_id', $post_id)->get();
            $list_tag = DB::table('cms_item_tag')->where('type', 'post')->where('item_id', $post_id)->get();
            $post->categories = [];
            $post->tags = [];
            foreach ($list_cate as $cate) {
                $category_id = $cate->category_id;
                if ($category_id != -1) {
                    $category = DB::table('cms_category')->where('category_id', $category_id)->select('category_title', 'category_slug')->first();
                    if (!empty($category)) {
                        $category_title = $category->category_title;
                        $category_slug = $category->category_slug;
                        $array = [
                            'category_id' => $category_id,
                            'category_title' => $category_title,
                            'category_slug' => $category_slug
                        ];
                        array_push($post->categories, $array);
                    }
                }
            }
            foreach ($list_tag as $tag) {
                $tag_id = $tag->tag_id;
                if ($tag_id != -1) {
                    $tag = DB::table('cms_tag')->where('tag_id', $tag_id)->select('tag_title', 'tag_slug')->first();
                    $tag_title = $tag->tag_title;
                    $tag_slug = $tag->tag_slug;
                    $array_tag = [
                        'tag_id' => $tag_id,
                        'tag_title' => $tag_title,
                        'tag_slug' => $tag_slug
                    ];
                    array_push($post->tags, $array_tag);
                }
            }
        }
        return $posts;
    }

    public static function getById(int $id)
    {
        $post = DB::table('cms_posts')
            ->where('cms_posts.post_id', '=', $id)
            ->join('cms_post_meta', 'cms_post_meta.post_id', '=', 'cms_posts.post_id')
            ->select('cms_post_meta.meta_value', 'cms_posts.*')->first();
        if (empty($post)) {
            return $post;
        }
        $categories = DB::table('cms_item_category')
            ->where('type', 'post')
            ->where('item_id', $id)
            ->select('category_id')
            ->get()->toArray();
        $tags = DB::table('cms_item_tag')
            ->where('type', 'post')
            ->where('item_id', $id)
            ->select('tag_id')
            ->get()->toArray();
        $post->categories = $categories;
        $post->tags = $tags;
        return $post;
    }

    public static function updateById(int $id, array $data)
    {
        return Cms_post::where('post_id', $id)->update($data);
    }

    public static function getPostByCond($cond, $limit = null)
    {
        $query = DB::table('cms_posts')
            ->where($cond)
            ->orderBy('updated_at', 'desc');
        if (!empty($limit)) {
            $query->take($limit);
        }
        return $query->get();
    }

    public static function getNamePostById($id)
    {
        $result = DB::table('cms_posts')->where('post_id', $id)->select('post_title')->first();
        if (empty($result)) return $result;
        return $result->post_title;
    }
}
