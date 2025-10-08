<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\GenreController;
use App\Http\Controllers\api\BrandController;
use App\Http\Controllers\api\SongController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login',[AuthController::class,'login']);
Route::post('/register',[AuthController::class,'register']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user',[AuthController::class, 'getUser']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/user/update-profile', [AuthController::class, 'update_profile']);
});

Route::get('/genres', [GenreController::class,'index']);
Route::get('/brands', [BrandController::class,'index']);
Route::get('/songs', [SongController::class,'index']);