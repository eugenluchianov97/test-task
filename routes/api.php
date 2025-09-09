<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;





Route::group(['prefix' =>'orders'], function(){
    Route::get('/',\App\Http\Controllers\Api\Order\IndexController::class);
    Route::post('/',\App\Http\Controllers\Api\Order\StoreController::class);
    Route::patch('/{id}',\App\Http\Controllers\Api\Order\UpdateController::class);
    Route::get('/{order_number}',\App\Http\Controllers\Api\Order\ShowController::class);
});
