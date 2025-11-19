<?php

use App\Http\Controllers\Auth\Logincontroller;
use App\Http\Controllers\Auth\Registercontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome to the laravel page';
});


Route::view('register','auth.Register')->middleware('guest');
Route::post('store',[Registercontroller::class,'store']);
Route::view('home','Home')->middleware('auth');

Route::view('login','auth.Login')->middleware('guest')->name('login');
Route::post('authenticate',[Logincontroller::class,'authenticate']);
Route::get('logout',[Logincontroller::class,'logout']);