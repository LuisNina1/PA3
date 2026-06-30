<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        return Categoria::with('libros')->get();
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $categoria = Categoria::create($datos);

        return response()->json($categoria, 201);
    }

    public function show(string $id)
    {
        $categoria = Categoria::with('libros')->find($id);

        if (! $categoria) {
            return response()->json(['mensaje' => 'Categoria no encontrada'], 404);
        }

        return response()->json($categoria);
    }

    public function update(Request $request, string $id)
    {
        $categoria = Categoria::find($id);

        if (! $categoria) {
            return response()->json(['mensaje' => 'Categoria no encontrada'], 404);
        }

        $datos = $request->validate([
            'nombre'      => 'sometimes|string|max:255',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $categoria->update($datos);

        return response()->json($categoria);
    }

    public function destroy(string $id)
    {
        $categoria = Categoria::find($id);

        if (! $categoria) {
            return response()->json(['mensaje' => 'Categoria no encontrada'], 404);
        }

        $categoria->delete();

        return response()->json(['mensaje' => 'Categoria eliminada correctamente']);
    }
}