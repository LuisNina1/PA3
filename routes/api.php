<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LibroController;
use App\Http\Controllers\Api\AutorController;
use App\Http\Controllers\Api\EditorialController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\PrestamoController;

// Cada apiResource genera las 5 rutas: index, store, show, update, destroy
Route::apiResource('libros', LibroController::class);
Route::apiResource('autores', AutorController::class);
Route::apiResource('editoriales', EditorialController::class);
Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('prestamos', PrestamoController::class);