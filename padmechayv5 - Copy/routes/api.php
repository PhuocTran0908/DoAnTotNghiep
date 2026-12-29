<?php

use Illuminate\Http\Request;
use App\Http\Controllers\SePayController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/sepay/webhook', [SePayController::class, 'webhook']);

Route::get('/payment/check', [SePayController::class, 'paymentCheck'])->name('payment.check');

Route::get('/payment/success', [SePayController::class, 'paymentSuccess'])->name('payment.success');
