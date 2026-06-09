<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // Lista todos los libros
    public function index()
    {
        return Libro::all();
    }

    // Crea un nuevo libro
    public function store(Request $request)
    {
        $libro = Libro::create($request->all());
        return response()->json($libro, 201);
    }
}