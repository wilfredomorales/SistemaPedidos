<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Utensilio;

class UtensilioController extends Controller
{
    public function index()
    {
        $utensilios = Utensilio::all();
        return view('operaciones.index_utensilio', compact('utensilios'));
    }

    public function create()
    {
        return view('operaciones.create_utensilio');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'unidad' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
        ]);

        Utensilio::create($validated);
        return redirect()->route('utensilios.index')->with('success', 'Material adicional creado exitosamente.');
    }

    public function edit($id)
    {
        $utensilio = Utensilio::findOrFail($id);
        return view('operaciones.edit_utensilio', compact('utensilio'));
    }

    public function update(Request $request, $id)
    {
        $utensilio = Utensilio::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'unidad' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
        ]);

        $utensilio->update($validated);
        return redirect()->route('utensilios.index')->with('success', 'Material adicional actualizado.');
    }

    public function destroy($id)
    {
        $utensilio = Utensilio::findOrFail($id);
        $utensilio->delete();
        return redirect()->route('utensilios.index')->with('success', 'Material adicional eliminado.');
    }
}
