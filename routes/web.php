<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
Route::get('/', function () {
    return view('category.home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/category/home' , [CategoryController::class , 'index']);

Route::get('/category/add_form', [CategoryController::class, 'add_form']);
Route::post('/category/save', [CategoryController::class, 'save']);

Route::get('/category/edit_form/{id}', [CategoryController::class, 'edit_form']);
Route::post('/category/save_edit', [CategoryController::class, 'save_edit']);

Route::post('/category/delete_form/{id}', [CategoryController::class, 'delete_form']);

Route::post('/test', [CategoryController::class, 'test']);

Route::resource('article',\App\Http\Controllers\ArticleController::class);
