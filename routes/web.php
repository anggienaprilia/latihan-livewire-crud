<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Article;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tutorial', function () {
    return view('tutorial');
});

Route::get('/users', function () {
    return view('users.index');
})->name('users.home');

Route::get('/user/{id}', [UserController::class,'show'])->name('users.details');
Route::get('/user/{id}/edit', [UserController::class,'edit'])->name('users.edit');

Route::get('article/{name}',Article::class)->name('article');