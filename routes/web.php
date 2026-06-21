<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcomes');
});
Route::get('/home', [HomeController::class, 'index']);
Route::get('/posts',[PostController::class,'index']);
Route::get('/post',[PostController::class,'dbe']);
Route::get('/visualiser',[PostController::class,'afficher']);
Route::get('/formlaire', [PostController::class, 'formulaire']);
Route::get('/liste',[PostController::class,'index'])->name('index');
Route::get('/create', [PostController::class,'create'])->name('create');
Route::post('/store',[PostController::class,'store']);