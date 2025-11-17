<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageContrller;
use App\Http\Controllers\testController;


Route::get('/', function () {
    return view('welcome');
});

Route:: controller(pageContrller::class)->group(function(){
    Route::get('/', 'showHome');
    Route::get('/user', 'showUsers')->name('user');
    Route::get('/user/{id}',  'showUser');
});

Route::get('/test',testController::class)->name('test');
