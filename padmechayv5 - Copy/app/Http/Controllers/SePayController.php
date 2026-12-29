<?php

namespace App\Http\Controllers;

use App\Models\Cms_order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SePayController extends Controller
{
    public function webhook(Request $request)
    {
        // 1. Xác thực API Key
        $apiKey = $request->header('Authorization');
        
        if ($apiKey !== 'Apikey ' . env('SEPAY_WEBHOOK_API_KEY')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $data = $request->all();

        // 2. Chỉ nhận giao dịch tiền vào
        if (($data['transferType'] ?? '') !== 'in') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid transfer type'
            ], 400);
        }

        $transactionId = $data['id'] ?? null;
        $amount = $data['transferAmount'] ?? 0;
        $content = $data['content'] ?? '';

        if (!$transactionId || !$amount || !$content) {
            return response()->json([
                'success' => false,
                'message' => 'Missing transaction data'
            ], 400);
        }

        try {

            $order = Cms_order::where('order_status', '2')->where('order_code', $data['content'])->first();

            // 3.kiểm tra có đơn không
            if (!$order) {
                return;
            }
            // 4. Kiểm tra số tiền 
            if ((float) $amount != (float) $order->total_amount) {
                return;
            }
            // 5. Chống xử lý giao dịch trùng
            $exists = Cms_order::where(
                'transaction_id',
                $transactionId
            )->exists();

            if ($exists) {
                return;
            }

            // Xác nhận thanh toán
            $order->transaction_id = $transactionId;
            $order->order_status = '3';
            $order->save();

            return response()->json([
                'success' => true,
                'message' => $data['content']
            ], 200);
        } catch (\Exception $e) {

            \Log::error('SePay webhook error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    public function paymentCheck(Request $request)
    {

        $order = Cms_order::where('order_code', $request->orderCode)->first();
        return response()->json([
            'status' => $order->order_status
        ]);
    }
    public function paymentSuccess(Request $request)
    {
        $order = Cms_order::where('order_code', $request->orderCode)->first();
        if (!$order) {
            abort(404);
        }
        if ($order->order_status == '3') {
            return view('frontend.paymentsuccess', compact('order'));
        }
    }
}
