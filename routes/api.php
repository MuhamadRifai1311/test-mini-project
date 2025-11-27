<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\MahasiswaController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

Route::middleware(['auth:api', 'category', 'role:admin', 'check.admin'])->group(function () {
    Route::resource('products', ProductController::class)->withoutMiddleware('category');
    Route::get('product-fliter', [ProductController::class, 'filterByCategory']);
});


Route::post('register', [AuthenticationController::class, 'register']);
Route::post('login', [AuthenticationController::class, 'login']);
