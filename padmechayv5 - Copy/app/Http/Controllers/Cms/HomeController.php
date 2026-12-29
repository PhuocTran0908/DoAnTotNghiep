<?php

namespace App\Http\Controllers\Cms;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Cms_data_contact;
use App\Models\Cms_order;
use App\Models\Cms_post;
use App\Models\Cms_products;
use App\Models\Cms_log;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    const VIEW = "cms.pages.";

    public function __construct(){
    }
    
    public function index(){
        if(Auth::user()->status == 2)
        {
            return redirect(url('/'));
        }

        $product = Cms_products::getListProduct(null,['product_status' => 'published'])->count();
        $post = Cms_post::getListPost(null,['post_status' => 'published'])->count();
        $order = Cms_order::all()->count();
        $contact = Cms_data_contact::all()->count();
        return view(self::VIEW."home",compact(['product','post','order','contact']));
    }
    public function aboutCms(){
        return view(self::VIEW."about");
    }
}
