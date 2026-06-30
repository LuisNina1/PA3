<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // Lista todos los libros con sus relaciones
    public function index()
    {
        return Libro::with(['editorial', 'categoria', 'autores'])->get();
    }

    // Crea un nuevo libro
    public function store(Request $request)
    {
        $datos = $request->validate([
            'titulo'           => 'required|string|max:255',
            'isbn'             => 'required|string|unique:libros,isbn',
            'anio_publicacion' => 'required|integer',
            'num_paginas'      => 'required|integer',
            'editorial_id'     => 'required|exists:editoriales,id',
            'categoria_id'     => 'required|exists:categorias,id',
        ]);

        $libro = Libro::create($datos);

        return response()->json($libro, 201);
    }

    // Muestra un libro especifico
    public function show(string $id)
    {
        $libro = Libro::with(['editorial', 'categoria', 'autores', 'prestamos'])->find($id);

        if (! $libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }

        return response()->json($libro);
    }

    // Actualiza un libro existente
    public function update(Request $request, string $id)
    {
        $libro = Libro::find($id);

        if (! $libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }

        $datos = $request->validate([
            'titulo'           => 'sometimes|string|max:255',
            'isbn'             => 'sometimes|string|unique:libros,isbn,' . $libro->id,
            'anio_publicacion' => 'sometimes|integer',
            'num_paginas'      => 'sometimes|integer',
            'editorial_id'     => 'sometimes|exists:editoriales,id',
            'categoria_id'     => 'sometimes|exists:categorias,id',
        ]);

        $libro->update($datos);

        return response()->json($libro);
    }

    // Elimina un libro
    public function destroy(string $id)
    {
        $libro = Libro::find($id);

        if (! $libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }

        $libro->delete();

        return response()->json(['mensaje' => 'Libro eliminado correctamente']);
    }
}