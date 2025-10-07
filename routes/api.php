<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\CategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('phones', PhoneController::class);
Route::get('categories/active', [CategoryController::class, 'activeCategories']);
Route::apiResource('categories', CategoryController::class);

