<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    const VIEW = 'cms.pages.order.';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $cond = $request->all();
        
        $orders = Cms_order::orderBy('created_at','desc');
        
        if(!empty($cond))
        {
            $where = $cond;
            $orders = $orders->where($where);
        }
        
        $orders = $orders->get();
        return view(self::VIEW.'list',compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(int $id)
    {
        if (empty($id)) return redirect()->route('cms');
        $order = Cms_order::where('order_id',$id)->first();
        return view(self::VIEW . 'detail',compact(['order']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if ($request->ajax()){
           $array = $request->all();
           $check = Cms_order::where('order_id',$id)->update($array);
           if ($check){
               return response()->json([
                   'success' => true
               ]);
           }
            return response()->json([
                'success' => false
            ]);
        }
        abort(404);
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
