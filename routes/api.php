<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public lookup
Route::post('/orders/lookup', [OrderApiController::class, 'lookup']);

// Admin listing (protected example using sanctum/session if set up)
Route::middleware('auth:sanctum')->get('/admin/orders', [OrderApiController::class, 'index']);
