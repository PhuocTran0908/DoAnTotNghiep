<?php
namespace App\Http\Controllers\Home;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class HomeController extends Controller{
    public function blog(){
        return view('home.blogs.index');
    }
    public function getDetailBlog(){
        return view('home.blogs.detail-blog');
    }
    public function products(){
        return view('home.products.list-product');
    }
    public function getDetailProducts(){
        return view('home.products.detail-product');
    }
    public function landing(){
        return view();
    }
    
}