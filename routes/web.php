<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('welcome',function (){
    return "hello";
});
Route::get('users',[UserController::class,'display_users']);
Route::get('users/details',[UserController::class,'display_details']);
Route::get('check/{user}',[UserController::class,'check']);