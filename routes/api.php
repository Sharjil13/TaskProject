<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Task2;
use App\Http\Controllers\Task3Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/products' , [ProductController::class, 'createProduct']);
Route::get('/products' , [ProductController::class, 'getProducts']);
Route::delete('/products/{id}' , [ProductController::class, 'deleteProduct']);
Route::get('/task2' , [ProductController::class, 'task2']);


Route::get('/task3' , [Task3Controller::class, 'index']);
Route::get('/task4' , [Task3Controller::class, 'fetchApi']);

