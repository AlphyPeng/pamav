<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

// Route::middleware('web')->group(function () {
//     Route::post('/login', [AuthController::class, 'login']);
// });
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');


Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
