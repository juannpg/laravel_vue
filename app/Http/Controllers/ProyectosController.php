<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProyectosController extends Controller
{
    public function index()
    {
        return Inertia::render('Proyectos', [
            'proyectos' => Proyecto::all() // Can add pagination later if needed
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_creacion' => 'required|date',
            'descripcion' => 'required|string',
            'encargado' => 'required|string|max:255',
        ]);

        Proyecto::create($validated);

        return redirect()->route('proyectos.index');
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_creacion' => 'required|date',
            'descripcion' => 'required|string',
            'encargado' => 'required|string|max:255',
        ]);

        $proyecto->update($validated);

        return redirect()->route('proyectos.index');
    }

    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

        return redirect()->route('proyectos.index');
    }
}
