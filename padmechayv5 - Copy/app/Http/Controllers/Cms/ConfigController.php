<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_schema;
use App\Models\Cms_config;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Session\Session;
// use Illuminate\Support\Facades\Storage;
use File;
use Symfony\Component\Finder\Finder;

class ConfigController extends Controller
{
    const VIEW = "cms.pages.config.";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($type)
    {
        $id = 1;
        switch ($type) {
            case 'header':
                $view = 'overviewHeader';
                break;
            case 'body':
                $view = 'overviewBody';
                break;
            case 'footer':
                $view = 'overviewFooter';
                break;
            case 'robot':
                $view = 'overviewRobot';
                break;
            case 'logo':
                $view = 'overviewLogo';
                break;
            default:
                $view = 'overview';
                break;
        }
        $data = Cms_config::where('id', 1)->first();
        return view(self::VIEW.$view,compact('data'));
    }

    public function indexRobot($type)
    {
        $path = public_path('robots.txt');
        $data = File::get($path);
        return view(self::VIEW.'overviewRobot',compact('data', 'type'));
    }

    public function storeRobot(Request $request, $type)
    {
        if($request->ajax()){
            $value = $request->all();

            $file = 'robots.txt';
            $data = $value['value_txt'];

            if ($type == 'sitemap') {
                $file = 'sitemap.xml';
                $data = $value['value_xml'];
            }

            $path = public_path($file);
            File::put($path, $data);
            $status = [
                'success' => true
            ];
            return $status;
        }
        abort(404);
    }

    /**
     * Display contact view
     */
    public function contact(){
        $data = Cms_config::where('id',2)->first();
        $company = Cms_config::where('id',1)->first();
        if(!empty($company))
        {
            $company = json_decode($company->value, false);
        }

        $schema_bussiness = Cms_schema::where(['type' => 'localbusiness'])->first();
        return view(self::VIEW.'contact',compact('data', 'company', 'schema_bussiness'));
    }

    public function storeContact(Request $request){
        $value = $request->all();
        $value['facebook_icon '] = '';
        $array = [
            'id' => 2,
            'title' => 'Cấu hình liên hệ',
            'value' => json_encode($value)
        ];

        $check = Cms_config::create($array);
        if($check->exists){
            $message = [
                'sucess' => true,
                'message' => 'Lưu thành công'
            ];
            $request->session()->flash('message', $message);
            return redirect(route('config.contact'));
        }else{
            $message = [
                'sucess' => false,
                'message' => 'Lưu không thành công'
            ];
            $request->session()->flash('message', $message);
            return redirect(route('config.contact'));
        }
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeOverview(Request $request, $type)
    {
        $value = $request->all();
        $get = Cms_config::where('id',1)->get();

        if(count($get) > 0){
            $raw = json_decode($get);
            $checkData = json_decode($raw[0]->value, true);
        }
        else{
            $data = $value;
        }

        switch ($type) {
            case 'header':
                if(count($get) > 0){
                    $checkData['script_in_head'] = $value['script_in_head'];
                    $data = $checkData;
                }
                break;
            case 'body':
                if(count($get) > 0){
                    $checkData['script_in_after_open_body_tag'] = $value['script_in_after_open_body_tag'];
                    $data = $checkData;
                }
                break;
            case 'footer':
                if(count($get) > 0){
                    $checkData['script_in_before_close_body_tag'] = $value['script_in_before_close_body_tag'];
                    $data = $checkData;
                }
                break;
            case 'logo':
                if(count($get) > 0){
                    $checkData['favicon'] = $value['favicon'];
                    $checkData['logo_header'] = $value['logo_header'];
                    $checkData['logo_footer'] = $value['logo_footer'];
                    $data = $checkData;
                }
                break;
            default:
                $view = 'overview';
                break;
        }

        //dd($data);

        $message = [
            'sucess' => true,
            'message' => 'Lưu thành công'
        ];

        $array = [
            'id' => 1,
            'title' => 'Cấu hình tổng quan',
            'value' => json_encode($data)
        ];

        if(count($get) > 0){
            $check = Cms_config::where('id',1)->update(['value'=> json_encode($data)]);
        }
        else{
            $check = Cms_config::create($array);
        }

        /*Schema*/
        $dataSchema_Breadrum = json_decode($request->dataSchema_localbusiness, true);
        $dataSchema_localbusiness['type'] = 'localbusiness';

        $schema_product = Cms_schema::where(['type' => 'localbusiness'])->first();

        if(!empty($dataSchema_localbusiness['data']))
        {
            Cms_schema::create($dataSchema_localbusiness);
        }

        //Schema Breadrum
        $dataSchema_Breadrum = json_decode($request->dataSchema_breadrum, true);
        $dataSchema_Breadrum['type'] = 'breadrum-localbusiness';

        if(!empty($dataSchema_Breadrum['data']))
        {
            Cms_schema::create($dataSchema_Breadrum);
        }

        /*End Schema*/

        if($check){
            $message = [
                'sucess' => true,
                'message' => 'Lưu thành công'
            ];
            $request->session()->flash('message', $message);
            return redirect(route('config.overview', $type));
        }else{
            $message = [
                'sucess' => false,
                'message' => 'Lưu không thành công'
            ];
            $request->session()->flash('message', $message);
            return redirect(route('config.'.$view));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $type, $id)
    {
        $data = $request->all();

        $get = Cms_config::where('id',1)->get();

        $script_in_head = $script_in_after_open_body_tag = $script_in_before_close_body_tag = null;

        if(count($get) > 0){
            $raw = json_decode($get);
            $checkData = json_decode($raw[0]->value, true);
            $script_in_head = $checkData['script_in_head'];
            $script_in_after_open_body_tag = $checkData['script_in_after_open_body_tag'];
            $script_in_before_close_body_tag = $checkData['script_in_before_close_body_tag'];
        }

        switch ($type) {
            case 'header':
                if(count($get) > 0){
                    $checkData['script_in_head'] = $data['script_in_head'];
                    $data = $checkData;
                }
                break;
            case 'body':
                if(count($get) > 0){
                    $checkData['script_in_after_open_body_tag'] = $data['script_in_after_open_body_tag'];
                    $data = $checkData;
                }
                break;
            case 'footer':
                if(count($get) > 0){
                    $checkData['script_in_before_close_body_tag'] = $data['script_in_before_close_body_tag'];
                    $data = $checkData;
                }
                break;
            case 'logo':
                if(count($get) > 0){
                    $checkData['favicon'] = $data['favicon'];
                    $checkData['logo_header'] = $data['logo_header'];
                    $checkData['logo_footer'] = $data['logo_footer'];
                    $data = $checkData;
                }
                break;
            default:
                $data['script_in_head'] = $script_in_head;
                $data['script_in_after_open_body_tag'] = $script_in_after_open_body_tag;
                $data['script_in_before_close_body_tag'] = $script_in_before_close_body_tag;
                break;
        }

        Cms_config::where('id',$id)->update(['value'=> json_encode($data)]);

        //Schema localbusiness

        $dataSchema_localbusiness = json_decode($request->dataSchema_localbusiness, true);
        $dataSchema_localbusiness['type'] = 'localbusiness';

        $schema_localbusiness = Cms_schema::where(['type' => 'localbusiness'])->first();

        //dd($dataSchema_localbusiness);

        if(!empty($dataSchema_localbusiness['data']))
        {
            if(!empty($schema_localbusiness))
            {
                Cms_schema::where(['type' => 'localbusiness'])->update($dataSchema_localbusiness);
            }
            else{
                Cms_schema::create($dataSchema_localbusiness);
            }
        }

        //Schema Breadrum

        $dataSchema_Breadrum = json_decode($request->dataSchema_breadrum, true);
        $dataSchema_Breadrum['type'] = 'breadrum-localbusiness';

        $schema_breadrum = Cms_schema::where(['type' => 'breadrum-localbusiness'])->first();

        if(!empty($dataSchema_Breadrum['data']))
        {
            if(!empty($schema_breadrum))
            {
                Cms_schema::where(['type' => 'breadrum-localbusiness'])->update($dataSchema_Breadrum);
            }
            else{
                Cms_schema::create($dataSchema_Breadrum);
            }
        }

        //dd($dataSchema_localbusiness);
        //dd($dataSchema_Breadrum);

        $message = [
            'sucess' => true,
            'message' => 'Lưu thành công'
        ];
        $request->session()->flash('message', $message);
        if ($id == 1){
            return redirect(route('config.overview', $type));
        }elseif ($id == 2){
            return redirect(route('config.contact'));
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
