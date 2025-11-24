<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\LikeController;
use App\Http\Controllers\Api\V1\BlogController;

Route::post('user/register', [AuthController::class, 'register']);
Route::post('user/login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {
	Route::post('user/logout', [AuthController::class,'logout']);
	Route::apiResource('blogs', BlogController::class);
	Route::post('blogs/{id}/update', [BlogController::class, 'update']);
	Route::post('blogs/{blog}/like', [LikeController::class, 'toggle']);
});