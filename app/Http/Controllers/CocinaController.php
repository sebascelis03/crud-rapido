<?php

namespace App\Http\Controllers;

use App\Models\Cocina;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    public function index()
    {
        $cocinas = Cocina::latest()->paginate(10);
        return view('users.crud_rapido.index', compact('cocinas'));
    }

    public function create()
    {
        return view('users.crud_rapido.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo_cocina' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'estado' => 'required|in:activo,inactivo',
        ]);

        Cocina::create($request->all());

        return redirect()->route('cocinas.index')
                         ->with('success', 'Cocina creada exitosamente.');
    }

    public function show(Cocina $cocina)
    {
        return view('users.crud_rapido.show', compact('cocina'));
    }

    public function edit(Cocina $cocina)
    {
        return view('users.crud_rapido.edit', compact('cocina'));
    }

    public function update(Request $request, Cocina $cocina)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo_cocina' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $cocina->update($request->all());

        return redirect()->route('cocinas.index')
                         ->with('success', 'Cocina actualizada exitosamente.');
    }

    public function destroy(Cocina $cocina)
    {
        $cocina->delete();

        return redirect()->route('cocinas.index')
                         ->with('success', 'Cocina eliminada exitosamente.');
    }
}