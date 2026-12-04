<?php

namespace App\Http\Controllers\Cta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use WebPConvert\WebPConvert;

use App\Models\User;
use App\Models\Cta\Cta_list;
use App\Models\Cta\Cta_detail;
use App\Models\Cms_one;
use App\Models\Cms_language;

class CtaController extends Controller
{
    const VIEW = "cta.cms.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('auth');
    }
    
    function convertOneImg($data_image, $arr_img_type, $option_webp){
        
        $splice_url = url('/') . '/storage/photos/shares/';
        $public_path = public_path('storage/photos/shares/');
        
        $arr_ = explode($splice_url, $data_image);
        
        if(count($arr_) > 1)
        {
            $arr_folder = explode('/', $arr_[1]);
            $index_img = count($arr_folder)-1;
            $image = $arr_folder[$index_img];
            $arr_folder = array_slice($arr_folder, 0, $index_img);
            $path_folder = implode('/', $arr_folder);
    
            $dirname_public = $public_path . $path_folder;
            if($path_folder != '')
            {
                $dirname_public .= '/';
            }
                            
            $dirname_public_thumbs = $dirname_public;
            
            if(!in_array('thumbs', $arr_folder))
            {
                $dirname_public_thumbs .= 'thumbs/';
            }
            
            $thumbs_images = scandir($dirname_public_thumbs);
            $dots_thumbs_images = array_shift($thumbs_images);
            $dots_thumbs_images = array_shift($thumbs_images);
            
            //print_r($thumbs_images);
    
            $arr_img = explode('.', $image);
            $index_type = count($arr_img)-1;
            $image_type = strtolower($arr_img[$index_type]);
            $arr_img = array_slice($arr_img, 0, $index_type);
            $image_name = implode('.', $arr_img);
    
            if(in_array($image_type, $arr_img_type) == true)
            {
                if($image_type != 'webp')
                {
                    $public_input = $dirname_public . $image;
                    $public_output = $dirname_public . $image_name . '.webp';
    
                    if(!file_exists($public_output))
                    {
                        WebPConvert::convert($public_input, $public_output, $option_webp);
                    }
    
                    if(file_exists($public_output) && file_exists($public_input))
                    {
                        unlink($public_input);
                    }
        
                    //convert thumbs
                
                    if(!empty($thumbs_images))
                    {
                        $public_thumbs_input = $dirname_public_thumbs . $image;
                        $public_thumbs_output = $dirname_public_thumbs . $image_name . '.webp';
    
                        if(!file_exists($public_thumbs_output) && file_exists($public_thumbs_input))
                        {
                            WebPConvert::convert($public_thumbs_input, $public_thumbs_output, $option_webp);
                        }
    
                        if(file_exists($public_thumbs_output) && file_exists($public_thumbs_input))
                        {
                            unlink($public_thumbs_input);
                        }
                    }
                    
                    //end convert thumbs
    
                    $data_image = $splice_url . $path_folder;
                    
                    if($path_folder != '')
                    {
                        $data_image .= '/';
                    }
    
                    $data_image .= $image_name . '.webp';
                }
            }
        }
        
        return $data_image;
    }

    public function index(Request $request)
    {
        $cta_list = Cta_list::orderBy('sort', 'DESC')->get();
        $languages = Cms_language::where('status', 1)->get();
        if(!empty($cta_list))
        {
            foreach($cta_list as $key => $item)
            {
                if(!empty($item->language))
                {
                    $language_primary = Cms_language::where(['status' => 1, 'id' => $item->language])->first();
                }else{
                    $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();
                }
                $item->language = $language_primary;
            }
        }
        return view(self::VIEW.'list', compact('cta_list', 'languages'));
    }
    
    public function setting(){
        return view(self::VIEW.'layout');
    }

    public function show(Request $request, $id = null)
    {
        $item = Cta_list::where('id', $id)->first();
        return view(self::VIEW.'detail', compact('item'));
    }
    
    public function store(Request $request){
        if($request->ajax()){
            
            $data = $request->all();
            
            //dd($data);
            
            // convert ảnh
            $arr_img_type = ['jpg', 'jpeg', 'png', 'tiff'];
            $option_webp = [
                'quality' => 'auto',
                'max-quality' => 80,
                'converter-options' => ['cwebp']
            ];
        
            if(!empty($data['image']))
            {
                $data['image'] = $this->convertOneImg($data['image'], $arr_img_type, $option_webp);
            }
            // End convert ảnh
            
            if($data['url_type'] == 'messenger')
            {
                $check_https = explode('https://', $data['url']);
                if(count($check_https) == 1)
                {
                    $data['url'] = 'https://fb.com/msg/' . $data['url'];
                }
            }

            if(isset($data['id']) && !empty($data['id']))
            {
                $check = Cta_list::where('id', $data['id'])->update($data);
            }
            else{

                $language_primary = Cms_language::where(['status' => 1, 'is_primary' => 1])->first();
                if(!empty($language_primary))
                {
                    $data['language'] = $language_primary->id;
                }

                $check = Cta_list::insert($data);
            }
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }
        abort(403);
    }
    
    public function sort(Request $request)
    {
        if($request->ajax()){
            $id = $request->id;
            $sort = $request->sort;
            $check = Cta_list::where('id', $id)->update(array('sort' => $sort));
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }

        abort(403);
    }
    
    public function delete(Request $request)
    {
        if($request->ajax()){
            $id = $request->id;
            $check = Cta_list::where('id', $id)->delete();
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }

        abort(403);
    }

    function showLap(Request $request){

        if($request->ajax()){

            $id = (int)$request->id;
            $item = Cta_list::where('id', $id)->first();

            if ($item->show_lap == 1) {
                $status = 0;
            } else {
                $status = 1;
            }

            $check = Cta_list::where('id', $id)->update(array('show_lap' => $status));
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }

        abort(403);
    }

    function showMb(Request $request){

        if($request->ajax()){

            $id = (int)$request->id;
            $item = Cta_list::where('id', $id)->first();

            if ($item->show_mb == 1) {
                $status = 0;
            } else {
                $status = 1;
            }

            $check = Cta_list::where('id', $id)->update(array('show_mb' => $status));
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }

        abort(403);
    }

    public function show_click(Request $request)
    {
        //dd($request->all());
        $data = $request->all();
        $type = $data['type'];
        $where = ['type' => $type, 'month' => date('m')];
        
        $resultIP = Cta_detail::where($where)->get();
        
        $arr_ip = [];
        
        if(!empty($resultIP))
        {
            foreach ($resultIP as $key => $value) {
                if(!in_array($value->ip, $arr_ip))
                {
                    $arr_ip[] = $value->ip;
                }
            }
        }
        
        if(count($data) > 1)
        {
            if(!empty($data['date']))
            {
                $where['date'] = $data['date'];
            }
            if(!empty($data['sr_week']))
            {
                $where['week'] = $data['sr_week'];
            }
            if(!empty($data['month']))
            {
                $where['month'] = $data['month'];
            }
            if(!empty($data['sr_ip']))
            {
                $where['ip'] = $data['sr_ip'];
            }
        }
        
        $result = Cta_detail::where($where)->get();
        
        return view(self::VIEW.'detail-click', compact('result', 'arr_ip'));
    }

    public function conversions(Request $request, $id = null)
    {
        $item = Cms_one::where('type', 'conversions')->first();
        return view(self::VIEW.'conversions', compact('item'));
    }
    
    public function postConversions(Request $request){
        if($request->ajax()){
            
            $data['metadata'] =  $request->aw_conversion_id . ',' . $request->conversion_label;

            $check = Cms_one::where('type', 'conversions')->update($data);
                
            if($check)
            {
                return response()->json([
                    'success' => true
                ]);
            }
            else{
                return response()->json([
                    'success' => false
                ]);
            }
        }
        abort(403);
    }
    
    public function updateLanguage(Request $request)
    {
        if ($request->ajax()) {
            $id = (int)$request->id;
            $language = (int)$request->language;
            $cta = Cta_list::where('id', $id)->first();
            if(!empty($cta))
            {
                $updateLang = Cta_list::where('id', $id)->update(['language' => $language]);
                if($updateLang)
                {
                    return response()->json([
                        'success' => true
                    ]);
                }
                else{
                    return response()->json([
                        'success' => false
                    ]);
                }
            }
            else{
                return response()->json([
                    'success' => false,
                    'messenger' => 'CTA không tồn tại'
                ]);
            }
        }
        abort(404);
    }
}