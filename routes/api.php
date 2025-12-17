<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\SubscriptionController;

// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API работает!', 'status' => 'success']);
});

// Subscribers CRUD
Route::get('/subscribers', [SubscriberController::class, 'index']);
Route::post('/subscribers', [SubscriberController::class, 'store']);
Route::get('/subscribers/{id}', [SubscriberController::class, 'show']);
Route::put('/subscribers/{id}', [SubscriberController::class, 'update']);
Route::delete('/subscribers/{id}', [SubscriberController::class, 'destroy']);

// Subscriptions CRUD
Route::get('/subscriptions', [SubscriptionController::class, 'index']);
Route::post('/subscriptions', [SubscriptionController::class, 'store']);
Route::get('/subscriptions/{id}', [SubscriptionController::class, 'show']);
Route::put('/subscriptions/{id}', [SubscriptionController::class, 'update']);
Route::delete('/subscriptions/{id}', [SubscriptionController::class, 'destroy']);