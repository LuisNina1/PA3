<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/libros', [DashboardController::class, 'libros'])->name('libros');
    Route::get('/autores', [DashboardController::class, 'autores'])->name('autores');
    Route::get('/editoriales', [DashboardController::class, 'editoriales'])->name('editoriales');
    Route::get('/categorias', [DashboardController::class, 'categorias'])->name('categorias');
});