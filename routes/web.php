<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

//Route::get('/', function () {
//    return view('bienvenido');
//});

Route::view('/{any}', 'bienvenido')->where('any', '.*');
