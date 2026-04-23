<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        return response()->json(Libro::with(['categoria', 'autores'])->get());
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'año_publicacion' => 'nullable|integer',
            'id_categoria' => 'required|exists:categorias,id',
            'autores' => 'array',
            'autores.*' => 'exists:autores,id',
        ]);

        $libro = Libro::create($validatedData);

        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']), 201);
    }

    public function show(Libro $libro)
    {
        return response()->json($libro->load(['categoria', 'autores']));
    }

    public function update(Request $request, Libro $libro)
    {
        $validatedData = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'año_publicacion' => 'nullable|integer',
            'id_categoria' => 'nullable|exists:categorias,id',
            'autores' => 'array',
            'autores.*' => 'exists:autores,id',
        ]);

        $libro->update($validatedData);

        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']));
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();

        return response()->json(null, 204);
    }
}
