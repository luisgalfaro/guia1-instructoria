<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\DetallePrestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        return response()->json(Prestamo::with(['usuario', 'detalles.libro'])->get());
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_usuario' => 'required|exists:users,id',
            'fecha_prestamo' => 'required|date',
            'fecha_devolucion' => 'nullable|date',
            'libros' => 'required|array',
            'libros.*' => 'exists:libros,id',
        ]);

        $prestamo = Prestamo::create([
            'id_usuario' => $validatedData['id_usuario'],
            'fecha_prestamo' => $validatedData['fecha_prestamo'],
            'fecha_devolucion' => $validatedData['fecha_devolucion'] ?? null,
        ]);

        foreach ($validatedData['libros'] as $id_libro) {
            DetallePrestamo::create([
                'id_prestamo' => $prestamo->id,
                'id_libro' => $id_libro,
            ]);
        }

        return response()->json($prestamo->load(['usuario', 'detalles.libro']), 201);
    }

    public function show(Prestamo $prestamo)
    {
        return response()->json($prestamo->load(['usuario', 'detalles.libro']));
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $validatedData = $request->validate([
            'id_usuario' => 'nullable|exists:users,id',
            'fecha_prestamo' => 'nullable|date',
            'fecha_devolucion' => 'nullable|date',
            'libros' => 'nullable|array',
            'libros.*' => 'exists:libros,id',
        ]);

        $prestamo->update($validatedData);

        if ($request->has('libros')) {
            // Delete existing details
            $prestamo->detalles()->delete();
            // Create new details
            foreach ($validatedData['libros'] as $id_libro) {
                DetallePrestamo::create([
                    'id_prestamo' => $prestamo->id,
                    'id_libro' => $id_libro,
                ]);
            }
        }

        return response()->json($prestamo->fresh(['usuario', 'detalles.libro']));
    }

    public function destroy(Prestamo $prestamo)
    {
        $prestamo->delete();

        return response()->json(null, 204);
    }
}
