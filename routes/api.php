<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user'])->middleware('is-admin');
});
// Route::get('/categories', [CategoryController::class, 'index']);
// Route::get('/categories/{category}', [CategoryController::class, 'show']);
// Route::post('/categories', [CategoryController::class, 'store'])->middleware('auth:sanctum', 'is-admin');
// Route::post('/categories/{category}', [CategoryController::class, 'update'])->middleware('auth:sanctum', 'is-admin');
// Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('auth:sanctum', 'is-admin');
// Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->middleware('auth:sanctum', 'is-admin');
Route::apiResource('/categories', CategoryController::class)->only('index', 'show');
Route::middleware('auth:sanctum', 'is-admin')->group(function () {
    Route::apiResource('/categories', CategoryController::class)->only('store', 'destroy');
    Route::post('/categories', [CategoryController::class, 'update']);
    Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle']);
});
Route::apiResource('/events', EventController::class)->only('index', 'show');
Route::middleware('auth:sanctum', 'is-admin')->group(function () {
    Route::apiResource('/events', EventController::class)->only('store', 'destroy');
    Route::post('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::patch('/events/{event}/toggle', [EventController::class, 'toggle']);
});


Route::apiResource('/bookings', BookingController::class)->only('index', 'show');
Route::post('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
Route::patch('/bookings/{booking}/toggle', [BookingController::class, 'toggle']);