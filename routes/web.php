<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;



Route::group(['prefix' => "/tags", 'as' => 'tag.'], function(){
    Route::get('/', \App\Http\Controllers\Tag\IndexController::class)->name('index');
    Route::post('/', \App\Http\Controllers\Tag\StoreController::class)->name('store');
    Route::get('/create', \App\Http\Controllers\Tag\CreateController::class)->name('create');
    Route::delete('/{tag}', \App\Http\Controllers\Tag\DestroyController::class)->name('destroy');
});


Route::group(['prefix' => "/orders", 'as' => 'order.'], function(){
    Route::get('/', \App\Http\Controllers\Order\IndexController::class)->name('index');
    Route::post('/', \App\Http\Controllers\Order\StoreController::class)->name('store');
    Route::get('/create', \App\Http\Controllers\Order\CreateController::class)->name('create');
    Route::get('/{order_number}', \App\Http\Controllers\Order\ShowController::class)->name('show');
    Route::delete('/{order}', \App\Http\Controllers\Order\DestroyController::class)->name('destroy');
});
