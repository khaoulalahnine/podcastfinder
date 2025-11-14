<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PodcastController;
use App\Http\Controllers\Api\EpisodeController;
use App\Http\Controllers\Api\HostController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);

    // Podcasts
    Route::apiResource('podcasts', PodcastController::class);
    Route::get('podcasts/{podcast}/episodes', [EpisodeController::class,'indexByPodcast']);
    Route::apiResource('episodes', EpisodeController::class);

    // Hosts
    Route::apiResource('hosts', HostController::class);

    // Users (Admin)
    Route::apiResource('users', UserController::class);
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
});


Route::middleware('auth:sanctum')->group(function() {
    Route::apiResource('podcasts', PodcastController::class);
    Route::apiResource('episodes', EpisodeController::class)->except(['store']);
    Route::post('podcasts/{podcast}/episodes', [EpisodeController::class, 'store']);
});

Route::get('search/podcasts', [SearchController::class,'podcasts']);
