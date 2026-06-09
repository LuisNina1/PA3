<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LibroController;
use App\Http\Controllers\Api\AutorController;

Route::apiResource('libros', LibroController::class)->only(['index', 'store']);
Route::apiResource('autores', AutorController::class)->only(['index', 'store']);