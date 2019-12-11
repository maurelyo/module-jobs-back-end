<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth')->group(function () {
        Route::get('/',                     'IndexController@index');
        Route::get('/{importacao}', 'IndexController@show');
        Route::post('/',                    'IndexController@store');
        Route::put('/{importacao}', 'IndexController@update');
        Route::delete('/{importacao}', 'IndexController@destroy');
    });
});
