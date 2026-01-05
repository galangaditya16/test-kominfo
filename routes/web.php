<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('test-api',[App\Http\Controllers\CrawlingDataApi::class,'crawlin_data']);

Route::get('home/',[App\Http\Controllers\HomeController::class,'index']);
