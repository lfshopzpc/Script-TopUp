<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\CheckBalanceController;
use App\Http\Controllers\Api\PriceListController;
use App\Http\Controllers\Provider\Tripay\TripayCallbackController;
use App\Http\Controllers\Provider\Duitku\DuitkuCallbackController;
use App\Http\Controllers\Provider\Digiflazz\WebhookController;


Route::prefix('v1')->group(function () {
    Route::post('/cek-saldo', [CheckBalanceController::class, 'check'])->middleware('throttle:api-limit');
    Route::post('/price-list', [PriceListController::class, 'priceList'])->middleware('throttle:api-limit');
    Route::post('/transaction', [TransactionController::class, 'store']);
    Route::post('/webhook/digiflazz', [WebhookController::class, 'handleWebhook']);
    Route::post('/callback/tripay', [TripayCallbackController::class, 'handle']);
    Route::post('/callback/duitku', [DuitkuCallbackController::class, 'handle']);
});