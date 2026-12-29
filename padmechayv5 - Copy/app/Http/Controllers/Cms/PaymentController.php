<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_one;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    const VIEW = "cms.pages.payment.";

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $list_menuCat = Cms_one::where('status', 1)->get();
        return view(self::VIEW.'list', compact('list_menuCat'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = Cms_products::getListProduct(null, ['product_status' => 'published']);
        $category = Cms_category::getCategoryByType([1, 9]);
        return view(self::VIEW . 'create', compact('data', 'category'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $data_ = array(
                'name' => $data['name'],
                'desc' => $data['desc']
            );
            if(Cms_one::create($data_)) {
                return response()->json([
                    'success' => true
                ]);
            }
        }
        abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    
    public function edit($id)
    {
        $payment = Cms_one::where(['type' => 'payment'])->get();
        return view(self::VIEW . 'edit', compact('payment'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //if ($request->ajax()) {
        //dd($request->dataRaw);
            $array = [
                'metadata' => (!empty($request->dataRaw)) ? $request->dataRaw : ''
            ];

            Cms_one::where(['id' => $id])->update($array);
            return redirect(route('payment.edit', $id));
        // }
        //abort(404);
    }

    public function updateStatus(Request $request, $id)
    {
        if ($request->ajax()) {

            $user = Auth::user();

            if ($user['id'] != '') {
                if ($user->status == 1) {
                    $status = 0;
                } else {
                    $status = 1;
                }

                $checkUser = Auth::user()->update(['status' => $status]);

                if ($checkUser) {
                    return response()->json([
                        'success' => true,
                        'status' => $status
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'User không tồn tại'
                ]);
            }
        }
        abort(404);
    }
}
