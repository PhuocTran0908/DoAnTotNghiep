<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms_config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilterController extends Controller
{
    const VIEW = "cms.pages.filter.";

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    
    public function filterPrice()
    {
        $user = Auth()->user();
        return view(self::VIEW . 'edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function post_filterPrice(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            
            $user = Auth::user();

            if ($user['id'] > 0) {
                $checkEmail = User::where(['email' => $data['email'], ['id', '!=', Auth::user()->id]])->get();

                if (count($checkEmail) > 0) {
                    $message = 'Email đã tồn tại, vui lòng nhập email khác';

                    return response()->json([
                        'success' => false,
                        'message' => 'Email đã tồn tại, vui lòng nhập email khác'
                    ]);
                } else {
                    $dataUser = array(
                        'name' => $data['name'],
                        'email' => $data['email'],
                        // 'password' => Hash::make($data['password']),
                    );

                    if (Auth::user()->update($dataUser)) {
                        return response()->json([
                            'success' => true
                        ]);
                    }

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
