<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use  App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::post('logout',[UserController::class,'logout'])->middleware('auth:sanctum');

Route::apiResource('tasks',TaskController::class);
Route::post('profiles',[ProfileController::class,'store']);
Route::put('profiles/{id}',[ProfileController::class,'update']);
Route::get('profiles',[ProfileController::class,'index']);
Route::get('users/{id}/profile',[UserController::class,'get_profile']);
Route::get('task/{id}/user',[TaskController::class,'task_get_user']);
Route::get('user/{id}/tasks',[UserController::class,'user_get_tasks']);
Route::post('categories',[CategoryController::class,'store']);
Route::get('categories',[CategoryController::class,'index']);
Route::get('category/{task_id}/task',[TaskController::class,'addCategoryToTask']);