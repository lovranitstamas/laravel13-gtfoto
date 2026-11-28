<?php

use App\Http\Controllers\TestController;
//use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
*/

Route::middleware('api')->group(function () {
  Route::get('simpleResponse', [TestController::class, 'simpleResponse']);
});

Route::middleware(['auth:sanctum'])->group(function () {
  //Route::group(['middleware' => 'api.json'], function () {
  Route::get('/me', [UserController::class, 'me']);
});