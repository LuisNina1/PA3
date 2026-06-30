<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        return Prestamo::with(['libro', 'user'])->get();
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'libro_id'         => 'required|exists:libros,id',
            'user_id'          => 'required|exists:users,id',
            'fecha_prestamo'   => 'required|date',
            'fecha_devolucion' => 'nullable|date',
            'estado'           => 'nullable|string|in:prestado,devuelto',
        ]);

        $prestamo = Prestamo::create($datos);

        return response()->json($prestamo, 201);
    }

    public function show(string $id)
    {
        $prestamo = Prestamo::with(['libro', 'user'])->find($id);

        if (! $prestamo) {
            return response()->json(['mensaje' => 'Prestamo no encontrado'], 404);
        }

        return response()->json($prestamo);
    }

    public function update(Request $request, string $id)
    {
        $prestamo = Prestamo::find($id);

        if (! $prestamo) {
            return response()->json(['mensaje' => 'Prestamo no encontrado'], 404);
        }

        $datos = $request->validate([
            'libro_id'         => 'sometimes|exists:libros,id',
            'user_id'          => 'sometimes|exists:users,id',
            'fecha_prestamo'   => 'sometimes|date',
            'fecha_devolucion' => 'nullable|date',
            'estado'           => 'nullable|string|in:prestado,devuelto',
        ]);

        $prestamo->update($datos);

        return response()->json($prestamo);
    }

    public function destroy(string $id)
    {
        $prestamo = Prestamo::find($id);

        if (! $prestamo) {
            return response()->json(['mensaje' => 'Prestamo no encontrado'], 404);
        }

        $prestamo->delete();

        return response()->json(['mensaje' => 'Prestamo eliminado correctamente']);
    }
}