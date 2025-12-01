<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TestMiddleware;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

// Public Routes
Route::get('/home',[ArticleController::class, 'home']); 
Route::get('/authorForm/{lang?}',[ArticleController::class, 'authorForm']);
Route::post('/authorProcess',[ArticleController::class, 'authorProcess']);
Route::get('/login', [ArticleController::class, 'showLogin']);
Route::post('/loginProcess', [ArticleController::class, 'processLogin']);
Route::get('/logout', [ArticleController::class, 'logout']);

// Protected Routes (Harus Login)
Route::middleware(['check.author'])->group(function () {
    Route::get('/articleForm', [ArticleController::class, 'articleForm']);
    Route::post('/articleProcess', [ArticleController::class, 'articleProcess']);
});


