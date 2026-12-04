<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_category;
use App\Models\Cms_gallery;
use App\Models\Cms_log;
use App\Models\Cms_module;
use App\Models\Cms_post;
use App\Models\Cms_products;
use App\Models\Cms_seeding;
use App\Models\Cms_template;
use App\Models\Cms_domain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    const VIEW = "cms.pages.module.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $type = $request->type;
        $subtype = $request->subtype;
        $layout = $request->layout;
        $list = null;
        $cond = $feature = [];
        if (!empty($layout)) {
            $cond['module_type'] = $layout;
        }
        if (!empty($type)) {
            $cond['module_data_type'] = $type;
        }
        if (!empty($subtype)) {
            $cond['module_subtype'] = $subtype;
        }
        if (!empty($cond)) {
            $list = Cms_module::getByCond($cond);
        } else {
            $list = Cms_module::getAll();
        }
        return view(self::VIEW . 'list', compact('list'));
    }

    public function selectLayout()
    {
        return view(self::VIEW . 'select-layout');
    }

    public function duplicate($id)
    {
        $module = Cms_module::find($id);
        $bladeName = $module->module_blade;
        $new_bladeName = $bladeName . '-fk' . time();
        $module->module_name = $module->module_name . ' Copy';
        $module->module_blade = $new_bladeName;
        $module->module_root = $module->module_id;
        $newModule = $module->replicate();
        $newModule->save();
        $newId = $newModule->module_id;
        $this->duplicateFileBlade($bladeName, $new_bladeName, $module->module_id, $newId);
        $uri = '';
        if (isset($_GET['layout'])) {
            $uri = '?layout=' . $_GET['layout'];
            if (isset($_GET['type'])) {
                $uri .= '&type=' . $_GET['type'];
            } else {
                if ($_GET['layout'] == 'slides')
                    $uri .= '&type=normal';
            }
            if (isset($_GET['subtype'])) {
                $uri .= '&subtype=' . $_GET['subtype'];
            }
        }
        Cms_log::writeLog('create', 'info', 'module', $newId);
        $url = route('module.edit', $newId) . $uri;
        return redirect($url);
    }

    private function duplicateFileBlade($old, $new, $oldID, $newID)
    {
        $resource_path = resource_path('views/frontend/components/');
        $newFileName = $resource_path . $new . '.blade.php';
        file_put_contents($newFileName, "");
        copy($resource_path . $old . '.blade.php', $newFileName);
        $raw = file_get_contents($newFileName);
        $oldStr = 'getModule(' . $oldID . ')';
        $raw = str_replace($oldStr, "getModule(" . $newID . ")", $raw);
        file_put_contents($newFileName, $raw);
    }

    private function cloneBlade($nameBlade, $idModule)
    {
        $new = $nameBlade . '-' . time();
        $old = $nameBlade . '.blade.php';
        $resource_path = resource_path('views/frontend/module/');
        $newFileName = resource_path('views/frontend/components/') . $new . '.blade.php';
        file_put_contents($newFileName, "");
        if (file_exists($resource_path . $old)) {
            copy($resource_path . $old, $newFileName);
            $raw = file_get_contents($newFileName);
            $oldStr = "__ID";
            $raw = str_replace($oldStr, $idModule, $raw);
            file_put_contents($newFileName, $raw);
            return $new;
        }
        return 'normal.blade.php';
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $layout = $request->layout;
        $type = $request->type;
        $subtype = $request->subtype;
        if (empty($layout)) return redirect()->route('module.list');
        $data = null;
        $textType = null;
        $template_slider = null;
        $products = Cms_products::getListProduct(null, ['product_status' => 'published']);
        $gallery = Cms_gallery::getListGallery(null, ['gallery_status' => 'published']);
        if ($type === "product") {
            $textType = "Sản phẩm";
            $data = Cms_products::getListProduct(null, ['product_status' => 'published']);
        } elseif ($type === "post") {
            $textType = "Bài viết";
            $data = Cms_post::getListPost(null, ['post_status' => 'published']);
        } elseif ($type === "gallery") {
            $textType = "Bộ sưu tập";
            $data = Cms_gallery::getListGallery(null, ['gallery_status' => 'published']);
        } elseif ($type === "seeding") {
            $textType = "Seeding";
            $data = Cms_seeding::where([
                'seeding_status' => 'published',
                'seeding_type' => 'facebook'
            ])->get();
        } elseif ($type === "category") {
            $textType = "Danh mục";
            $data = Cms_category::getAll(['category_status' => 'published']);
        } elseif ($layout == 'intro') {
            $textType = "2 cột Media & Nội dung";
        } elseif ($layout == 'cta') {
            $textType = "Chi tiết sản phẩm";
        } elseif ($layout == 'cta_form') {
            $textType = "Kêu gọi hành động - Form";
        } elseif ($subtype == 'banner') {
            $textType = "Banner";
            $template_slider = Cms_template::where('type', 'slider')->get();
        } elseif ($subtype == 'banner-category') {
            $textType = "Banner Danh mục";
        } elseif ($subtype == 'statistic') {
            $textType = "Thống kê";
        } elseif ($subtype == 'after-sale') {
            $textType = "Hậu mãi";
        } elseif ($subtype == 'customer') {
            $textType = "Cảm nhận khách hàng";
        }elseif ($subtype == 'personnel') {
            $textType = "Nhân sự";
        }elseif ($subtype == 'procedure') {
            $textType = "Quy trình";
        } elseif ($subtype == 'partner') {
            $textType = "Đối tác";
        } else {
            $textType = "Slide Tuỳ chỉnh";
        }

        if($layout == 'price' || $layout == 'commit' || $layout == 'mission' || $layout == 'intro_editor')
        {
            $subtype = $layout;
            switch($layout){
                case 'price':
                    $textType = "Bảng giá";
                    break;
                case 'commit':
                    $textType = "Cam kết";
                    break;
                case 'mission':
                    $textType = "Sứ mệnh";
                    break;
            }
        }

        $domains = Cms_domain::where('status', 1)->get();
        return view(self::VIEW . 'create', compact(['layout', 'data', 'type', 'subtype', 'data', 'textType', 'products', 'gallery', 'template_slider', 'domains']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $uri = '';

        $subtype = $request->subtype;
        if (empty($subtype)) {
            $subtype = $request->data_type ?? 'normal';
        }
        $array = [
            'module_name' => $request->module_name,
            'module_name_second' => $request->module_name_second,
            'module_title' => $request->module_title,
            'module_avatar' => $request->module_avatar,
            'module_background' => $request->module_background,
            'module_background_color' => $request->module_background_color,
            'module_description' => $request->module_description,
            'module_title_button' => $request->module_title_button,
            'module_url_button' => $request->module_url_button,
            'module_button_color' => $request->module_button_color,
            'module_title_url_button' => $request->module_title_url_button,
            'module_icon_button' => $request->module_icon_button,
            'module_icon_button_color' => $request->module_icon_button_color,
            'module_icon_button_size' => $request->module_icon_button_size,
            'module_metadata' => (!empty($request->dataRaw)) ? $request->dataRaw : '',
            'module_type' => $request->type,
            'module_subtype' => $subtype,
            'module_data_type' => $request->data_type ?? 'normal',
            'module_status' => 'published',
            'module_author' => Auth::id()
        ];
        
        if(!empty($request->module_avatar_small))
        {
            $array['module_avatar_small'] = $request->module_avatar_small;
        }
        
        if (isset($_GET['layout'])) {
            $uri = '?layout=' . $_GET['layout'];
            if (isset($_GET['type'])) {
                $uri .= '&type=' . $_GET['type'];
            } else {
                if ($_GET['layout'] == 'slides')
                    $uri .= '&type=normal';
            }
            if (isset($_GET['subtype'])) {
                $uri .= '&subtype=' . $_GET['subtype'];
            }
        
            if($_GET['layout'] == 'cta')
            {
                $pro_id = json_decode($request->dataRaw, false);
                $array['cta_product'] = $pro_id->import_from_product;
            }
        }
        
        $check = Cms_module::create($array);
        if ($check->exists) {
            $idModule = $check->module_id;
            $blade = $this->cloneBlade($subtype, $idModule);
            // Update blade name
            Cms_module::where('module_id', $idModule)->update(['module_blade' => $blade]);
            $message = [
                'sucess' => true,
                'message' => 'Tạo module ' . $check->module_name . " thành công."
            ];
            $request->session()->flash('message', $message);
            Cms_log::writeLog('create', 'info', 'module', $idModule);
            if ($request->event == 'save-out') {
                return redirect(route('module.list') . $uri);
            }
            return redirect(route('module.edit', $idModule) . $uri);
        }
        Cms_log::writeLog('create', 'error', 'module', $idModule);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $module = Cms_module::where('module_id', $id)->first();
        if (empty($module)) return redirect()->route('module.list');
        $type = $module->module_data_type;
        $layout = $module->module_type;
        $subtype = $module->module_subtype;
        $data = null;
        $textType = null;
        $template_slider = null;
        $products = Cms_products::getListProduct(null, ['product_status' => 'published']);
        $gallery = Cms_gallery::getListGallery(null, ['gallery_status' => 'published']);
        if ($type === "product") {
            $textType = "Sản phẩm";
            $data = Cms_products::getListProduct(null, ['product_status' => 'published']);
        } elseif ($type === "post") {
            $textType = "Bài viết";
            $data = Cms_post::getListPost(null, ['post_status' => 'published']);
        } elseif ($type === "gallery") {
            $textType = "Bộ sưu tập";
            $data = Cms_gallery::getListGallery(null, ['gallery_status' => 'published']);
        } elseif ($type === "seeding") {
            $textType = "Seeding";
            $data = Cms_seeding::where([
                'seeding_status' => 'published',
                'seeding_type' => 'facebook'
            ])->get();
        } elseif ($type === "category") {
            $textType = "Danh mục";
            $data = Cms_category::getAll(['category_status' => 'published']);
        } elseif ($layout == 'intro') {
            $textType = "2 cột Media & Nội dung";
        } elseif ($layout == 'cta') {
            $textType = "Chi tiết sản phẩm";
        } elseif ($layout == 'cta_form') {
            $textType = "Kêu gọi hành động - Form";
        } elseif ($subtype == 'statistic') {
            $textType = "Thống kê";
        }elseif ($subtype == 'personnel') {
            $textType = "Nhân sự";
        }elseif ($subtype == 'customer') {
            $textType = "Cảm nhận khách hàng";
        }elseif ($subtype == 'procedure') {
            $textType = "Quy trình";
        }

        if ($subtype == 'banner') {
            $template_slider = Cms_template::where('type', 'slider')->get();
        }
        
        if($layout == 'price' || $layout == 'commit' || $layout == 'mission')
        {
            $subtype = $layout;
            switch($layout){
                case 'price':
                    $textType = "Bảng giá";
                    break;
                case 'commit':
                    $textType = "Cam kết";
                    break;
                case 'mission':
                    $textType = "Sứ mệnh";
                    break;
            }
        }
        
        if($subtype == 'domain')
        {
            $metadata = json_decode($module->module_metadata, false);
            $content_data = (isset($metadata) && !empty($metadata)) ? $metadata->content_data : null;
            if(!empty($content_data))
            {
                foreach ($content_data as $key => $value) {
                    $item_domain = Cms_domain::where([
                        'id' => $value->item_domain,
                        'status' => 1
                    ])->first();
                    $value->item_domain = $item_domain;
                }
            }
            $metadata->content_data = $content_data;
            $module->module_metadata = json_encode($metadata);
        }

        $domains = Cms_domain::where('status', 1)->get();
        
        return view(self::VIEW . 'edit', compact(['module', 'data', 'textType', 'type', 'products', 'gallery', 'template_slider', 'domains']));
    }

    public function getInfoByIdAjax(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;

            $convertArr = json_decode($id);

            if(is_array($convertArr))
            {

                $module = Cms_module::whereIn('module_id', $convertArr)->get();
                if(!empty($module))
                {
                    $arrModule = $arrId = $arrBlade = $arrName = [];
                    foreach ($convertArr as $key => $item) {
                        foreach ($module as $key => $value) {
                            if($value->module_id == $item)
                            {
                                $arrId[] = $value->module_id;
                                $arrBlade[] = $value->module_blade;
                                $arrName[] = $value->module_name;
                            }
                        }
                    }

                    $arrModule['module_id'] = '|' . implode('|', $arrId) . '|';
                    $arrModule['module_blade'] = '|' . implode('|', $arrBlade) . '|';
                    $arrModule['module_name'] = implode(', ', $arrName);

                    return response()->json([
                        'success' => true,
                        'data' => $arrModule
                    ]);
                }
            }
            else{
                $module = Cms_module::where('module_id', $id)->first();

                if (!empty($module)) {
                    return response()->json([
                        'success' => true,
                        'data' => $module
                    ]);
                }
            }
            
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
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
        $array = [
            'module_name' => $request->module_name,
            'module_name_second' => $request->module_name_second,
            'module_title' => $request->module_title,
            'module_avatar' => $request->module_avatar,
            'module_background' => $request->module_background,
            'module_background_color' => $request->module_background_color,
            'module_description' => $request->module_description,
            'module_title_button' => $request->module_title_button,
            'module_url_button' => $request->module_url_button,
            'module_button_color' => $request->module_button_color,
            'module_title_url_button' => $request->module_title_url_button,
            'module_icon_button' => $request->module_icon_button,
            'module_icon_button_color' => $request->module_icon_button_color,
            'module_icon_button_size' => $request->module_icon_button_size,
            'module_metadata' => $request->dataRaw,
            'module_type' => $request->type,
            'module_subtype' => $request->subtype,
            'module_status' => 'published'
        ];
        if(!empty($request->module_avatar_small))
        {
            $array['module_avatar_small'] = $request->module_avatar_small;
        }
        
        if($request->subtype == 'banner')
        {
            //dd($array);
        }

        $uri = '';
        if (isset($_GET['layout'])) {
            $uri = '?layout=' . $_GET['layout'];
            if (isset($_GET['type'])) {
                $uri .= '&type=' . $_GET['type'];
            } else {
                if ($_GET['layout'] == 'slides')
                    $uri .= '&type=normal';
            }
            if (isset($_GET['subtype'])) {
                $uri .= '&subtype=' . $_GET['subtype'];
            }
        
            if($_GET['layout'] == 'cta')
            {
                $pro_id = json_decode($request->dataRaw, false);
                $array['cta_product'] = $pro_id->import_from_product;
            }
        }
        dd($array);
        $check = Cms_module::where('module_id', $id)->update($array);
        if ($check) {
            Cms_log::writeLog('update', 'info', 'module', $id);
            $message = [
                'sucess' => true,
                'message' => 'Cập nhật module ' . $request->module_name . " thành công."
            ];
            $request->session()->flash('message', $message);
            if ($request->event == 'save-out') {
                return redirect(route('module.list') . $uri);
            }
            return redirect(route('module.edit', $id) . $uri);
        }
        Cms_log::writeLog('update', 'error', 'module', $id);
        $message = [
            'sucess' => false,
            'message' => "Đã có lỗi xảy ra"
        ];
        $request->session()->flash('message', $message);
        if ($request->event == 'save-out') {
            return redirect(route('module.list') . $uri);
        }
        return redirect(route('module.edit', $id) . $uri);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, int $id)
    {
        if ($request->ajax()) {
            $module = Cms_module::where('module_id', $id)->first();
            if (empty($module->module_blade)) {
                Cms_module::where('module_id', $id)->delete();
                return response()->json([
                    'success' => true
                ]);
            }
            $blade = $module->module_blade . ".blade.php";
            $path = resource_path('views/frontend/components/');
            if (file_exists($path . $blade)) {
                unlink($path . $blade);
            }
            $check = Cms_module::where('module_id', $id)->delete();
            if ($check == 1) {
                Cms_log::writeLog('delete', 'info', 'module', $id,'Xoá Module '.$module->module_name);
                return response()->json([
                    'success' => true
                ]);
            }
            Cms_log::writeLog('delete', 'error', 'module', $id,'Xoá Module '.$module->module_name);
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
    }
}
