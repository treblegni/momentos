<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ShareController;
use Illuminate\Support\Facades\Route;

// Public endpoints
Route::post('/auth/magic-link', [AuthController::class, 'magicLink']);
Route::get('/auth/verify', [AuthController::class, 'verify']);
Route::get('/s/{token}', [ShareController::class, 'show']);

// Authenticated endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::apiResource('images', ImageController::class);

    Route::apiResource('albums', AlbumController::class);
    Route::post('/albums/{album}/images', [AlbumController::class, 'addImages']);
    Route::delete('/albums/{album}/images', [AlbumController::class, 'removeImages']);

    Route::post('/shares', [ShareController::class, 'store']);
    Route::delete('/shares/{share}', [ShareController::class, 'destroy']);
});
