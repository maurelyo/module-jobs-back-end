<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth')->group(function () {
        Route::get('/',                     'IndexController@index');
        Route::get('/{endereco}',           'IndexController@show');
        Route::post('/',                    'IndexController@store');
        Route::put('/{endereco}',           'IndexController@update');
        Route::delete('/{endereco}',        'IndexController@destroy');

        Route::get('/tipo-endereco',        'TipoEnderecoController@index');
        Route::get('/unidade-federativa',   'UnidadeFederativaController@index');
    });
});
