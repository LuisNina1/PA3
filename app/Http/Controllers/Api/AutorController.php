<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    // Lista todos los autores con sus libros
    public function index()
    {
        return Autor::with('libros')->get();
    }

    // Crea un nuevo autor
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'       => 'required|string|max:255',
            'apellido'     => 'required|string|max:255',
            'nacionalidad' => 'required|string|max:255',
        ]);

        $autor = Autor::create($datos);

        return response()->json($autor, 201);
    }

    // Muestra un autor especifico
    public function show(string $id)
    {
        $autor = Autor::with('libros')->find($id);

        if (! $autor) {
            return response()->json(['mensaje' => 'Autor no encontrado'], 404);
        }

        return response()->json($autor);
    }

    // Actualiza un autor existente
    public function update(Request $request, string $id)
    {
        $autor = Autor::find($id);

        if (! $autor) {
            return response()->json(['mensaje' => 'Autor no encontrado'], 404);
        }

        $datos = $request->validate([
            'nombre'       => 'sometimes|string|max:255',
            'apellido'     => 'sometimes|string|max:255',
            'nacionalidad' => 'sometimes|string|max:255',
        ]);

        $autor->update($datos);

        return response()->json($autor);
    }

    // Elimina un autor
    public function destroy(string $id)
    {
        $autor = Autor::find($id);

        if (! $autor) {
            return response()->json(['mensaje' => 'Autor no encontrado'], 404);
        }

        $autor->delete();

        return response()->json(['mensaje' => 'Autor eliminado correctamente']);
    }
}