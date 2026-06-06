<?php

use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('demands', DemandController::class);
    Route::apiResource('offers', OfferController::class);

    Route::get('connections', [ConnectionController::class, 'index']);
    Route::post('connections', [ConnectionController::class, 'store']);
    Route::put('connections/{connection}', [ConnectionController::class, 'updateStatus']);

    Route::get('graph', [GraphController::class, 'index']);
    Route::get('suggestions', [SuggestionController::class, 'index']);

    Route::get('messages', [MessageController::class, 'index']);
    Route::post('messages', [MessageController::class, 'store']);
});

Route::get('insights', [SuggestionController::class, 'insights']);
