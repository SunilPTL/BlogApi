<?php

use App\Http\Controllers\api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
  Route::post('/post',[UserController::class, 'addPost']);


Route::middleware('auth:sanctum')->group(function(){
  Route::post('/logout',[UserController::class, 'logout']);
});
