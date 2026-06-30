<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Editorial;
use Illuminate\Http\Request;

class EditorialController extends Controller
{
    public function index()
    {
        return Editorial::with('libros')->get();
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'pais'   => 'required|string|max:255',
            'ciudad' => 'nullable|string|max:255',
        ]);

        $editorial = Editorial::create($datos);

        return response()->json($editorial, 201);
    }

    public function show(string $id)
    {
        $editorial = Editorial::with('libros')->find($id);

        if (! $editorial) {
            return response()->json(['mensaje' => 'Editorial no encontrada'], 404);
        }

        return response()->json($editorial);
    }

    public function update(Request $request, string $id)
    {
        $editorial = Editorial::find($id);

        if (! $editorial) {
            return response()->json(['mensaje' => 'Editorial no encontrada'], 404);
        }

        $datos = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'pais'   => 'sometimes|string|max:255',
            'ciudad' => 'nullable|string|max:255',
        ]);

        $editorial->update($datos);

        return response()->json($editorial);
    }

    public function destroy(string $id)
    {
        $editorial = Editorial::find($id);

        if (! $editorial) {
            return response()->json(['mensaje' => 'Editorial no encontrada'], 404);
        }

        $editorial->delete();

        return response()->json(['mensaje' => 'Editorial eliminada correctamente']);
    }
}