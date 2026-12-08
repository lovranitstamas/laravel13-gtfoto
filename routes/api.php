<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MessageController;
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
  Route::post('/messages', [MessageController::class, 'store'])->withoutMiddleware(['csrf.disable']);

  Route::get('/galleries', [GalleryController::class, 'index'])->withoutMiddleware(['csrf.disable']);
});

Route::middleware(['auth:sanctum'])->group(function () {
  //Route::group(['middleware' => 'api.json'], function () {
  Route::get('/me', [UserController::class, 'me']);

  //Galleries
  Route::post('/galleries', [GalleryController::class, 'store']);
  Route::post('/images/uploadImagesTemporarily', [ImageController::class, 'uploadImagesTemporarily']);

  Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy']);

  //Messages
  Route::get('/messages', [MessageController::class, 'index']);
  Route::delete('/messages/{message}', [MessageController::class, 'destroy']);
});