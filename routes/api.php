<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MotorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

// Motor routes
Route::get('/motors', [MotorController::class, 'index']);
Route::get('/motors/{id}', [MotorController::class, 'show']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/motors', [MotorController::class, 'store']);
    Route::put('/motors/{id}', [MotorController::class, 'update']);
    Route::delete('/motors/{id}', [MotorController::class, 'destroy']);
});
