<?php

namespace App\Http\Controllers\Cta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Cta\Cta_list;
use App\Models\Cta\Cta_detail;
use App\Models\Cms_one;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @throws \Darryldecode\Cart\Exceptions\InvalidItemException
     */
    const VIEW = "frontend.";

    public function __construct(){
    }

    public function index(){
        $conversions = Cms_one::where('type', 'conversions')->first();
        $resultLap = Cta_list::where(['show_lap' => 1])->orderBy('sort', 'ASC')->get();
        $resultMb = Cta_list::where(['show_mb' => 1])->orderBy('sort', 'DESC')->get();
        $resultJs = Cta_list::orWhere(['show_mb' => 1, 'show_lap' => 1])->get();
        dd($resultMb);
        return view(self::VIEW.'cta', compact('resultJs', 'resultLap', 'resultMb', 'conversions'));
    }

    public function click(Request $request)
    {

        $id = (int)$request->id;

        $item = Cta_list::where('id', $id)->first();
        $number_click = $item->number_click + 1;
        $datefull = date('Y-m-d');
        $month = date('m');
        $year = date('Y');
        $countW = 1;
        $dateCurrent = date("d");
        
        for($i = 1; $i <= $dateCurrent; $i++)
        {
            $date = $i;
            if($i < 10)
            {
                $date = '0' . $date;
            }
            $dateItem = date("Y-m-" . $date);
            
            $dateWeek = date('l', strtotime($dateItem));
            
            $arr_dateW[$countW][$dateWeek] = $dateItem;
            if($dateWeek == 'Sunday')
            {
                $countW++;
            }
        }

        $results_click = Cta_detail::where(['type' => $item->url_type, 'date' => $date])->get();

        $ip = '';

        if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {

            //check ip from share internet

            $ip = $_SERVER['HTTP_CLIENT_IP'];

            } elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {

            //to check ip is pass from proxy

            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];

            } else {

            $ip = $_SERVER['REMOTE_ADDR'];

        }

        if(!empty($results_click) && count($results_click) > 0)
        {
            $exits = true;

            foreach ($results_click as $key => $value) {
                $click = $value->click;

                if($value->ip == $ip)
                {
                    $click++;
                    Cta_detail::where('id', $value->id)->update(array('click' => $click));
                }
                else{
                    $exits = false;
                }
            }

            if($exits == false)
            {
                $data = array(
                    'type' => $item->url_type,
                    'date' => $datefull,
                    'week' => $countW,
                    'month' => $month,
                    'year' => $year,
                    'ip' => $ip,
                    'click' => 1,
                );
                Cta_detail::insert($data);
            }
        }
        else{
            $data = array(
                'type' => $item->url_type,
                'date' => $datefull,
                'week' => $countW,
                'month' => $month,
                'year' => $year,
                'ip' => $ip,
                'click' => 1,
            );
            Cta_detail::insert($data);
        }
            //dd('kk');

        $count_click = 0;

        $detail_click = Cta_detail::where('type', $item->url_type)->get();

        if(!empty($detail_click))
        {
            foreach($detail_click as $key => $item)
            {
               $count_click += $item->click;
            }
        }

        $check = Cta_list::where('id', $id)->update(array('number_click' => $count_click));
                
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
}