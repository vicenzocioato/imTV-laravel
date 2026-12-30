<?php

use App\Http\Controllers\ComentarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\filmeController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {return view('login.login');});
Route::get('/criaConta', function () {return view('login.newAcc');});
Route::post('/register', [UsuarioController::class, 'register']);
Route::post('/login', [UsuarioController::class, 'login']);

Route::get('/profile', function(){return view ('profile.show');})->middleware('auth');
Route::put('/profile/edit', [UsuarioController::class, 'edit'])->middleware('auth');
Route::delete('/profile/delete', [UsuarioController::class, 'delete'])->middleware('auth');

Route::get('/home', function () {return view('feed.home');})->middleware('auth');


Route::get('/watch', [filmeController::class, 'watch'])->middleware('auth');
Route::get('/filme/reviews', [filmeController::class, 'reviews'])->middleware('auth');

Route::get('/comentarios/{id}', [ComentarioController::class, 'index'])->middleware('auth');
Route::post('/comentar', [ComentarioController::class, 'store'])->middleware('auth');
Route::delete('/comentarios/delete/{id}', [ComentarioController::class, 'delete'])->middleware('auth');
Route::put('/comentarios/edit/{id}', [ComentarioController::class, 'edit'])->middleware('auth');

Route::get('/reviews', [ReviewController::class,'getById'])->middleware('auth');
Route::post('/reviews/create', [ReviewController::class, 'store'])->middleware('auth');
Route::post('/reviews/edit/{id}', [ReviewController::class, 'edit'])->middleware('auth');
Route::delete('/reviews/delete/{id}', [ReviewController::class, 'delete'])->middleware('auth');
Route::get('/populares', [ReviewController::class, 'populares'])->middleware('auth');
Route::get('/reviews/resume', [ReviewController::class, 'getMine'])->middleware('auth');