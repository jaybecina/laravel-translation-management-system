<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TranslationController;
use App\Http\Controllers\Api\AuthController;

// Auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Protected translation routes
Route::middleware('auth:sanctum')->prefix('translations')->group(function () {
    Route::get('/', [TranslationController::class, 'index']); // Search/view all
    Route::post('/', [TranslationController::class, 'store']); // Create
    Route::get('{id}', [TranslationController::class, 'show']); // View by id
    Route::put('{id}', [TranslationController::class, 'update']); // Update
    Route::delete('{id}', [TranslationController::class, 'destroy']); // Delete
});

Route::get('test', function () { return 'ok'; });

Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);
