<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SpeakingController;

Route::get('/users', function (Request $request) {
    return UserController::all();
});
 
// Untuk lihat semua user
Route::get('/users', [UserController::class, 'index']);

// Untuk tambah user
Route::post('/users', [UserController::class, 'store']);

// Untuk hapus user
Route::delete('/users/{id}', [UserController::class, 'destroy']);

// Update pakai PUT atau PATCH
Route::put('/users/{id}', [UserController::class, 'update']);

// Hapus pakai DELETE
Route::delete('/users/{id}', [UserController::class, 'destroy']);

Route::post('/login', [UserController::class, 'login']);

Route::post('/logout', [UserController::class, 'logout']);

// Speaking Materials API
Route::get('/speaking-materials', [SpeakingController::class, 'index']);
Route::post('/speaking-materials', [SpeakingController::class, 'store']);
Route::post('/speaking-materials/progress', [SpeakingController::class, 'saveProgress']);

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
