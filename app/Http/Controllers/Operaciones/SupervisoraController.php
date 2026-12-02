<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supervisora;
use App\Models\Cliente;

class SupervisoraController extends Controller
{
     public function index()
    {
        $supervisoras = Supervisora::all();
        return view('operaciones.opsupervisoras', compact('supervisoras'));
    }

    public function create()
    {
        return view('operaciones.crearsupervisora');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:15',
            'ci' => 'required|string|max:19',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $supervisora = new Supervisora();
        $supervisora->nombre = $request->nombre;
        $supervisora->direccion = $request->direccion;
        $supervisora->telefono = $request->telefono;
        $supervisora->ci = $request->ci;

         // Manejar la carga de la imagen
        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/fotos'), $imageName);
            $supervisora->foto = 'images/fotos/'.$imageName;
        }

        $supervisora->save();

        return redirect()->route('supervisoras.index')->with('success', 'Supervisora creada exitosamente.');
    }

    public function show(Supervisora $supervisora)
    {
        return view('operaciones.versupervisora', compact('supervisora'));
    }

    public function edit(Supervisora $supervisora)
    {
        return view('operaciones.editarsupervisora', compact('supervisora'));
    }

    public function update(Request $request, Supervisora $supervisora)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:15',
            'ci' => 'required|string|max:19',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $supervisora->nombre = $request->nombre;
        $supervisora->direccion = $request->direccion;
        $supervisora->telefono = $request->telefono;
        $supervisora->ci = $request->ci;

        /*
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos', 'public');
            $supervisora->foto = $path;
        }
        */
        $firma = $request->input('firma');
        $prefijoFirma = 'data:image/png;base64,';

        if (is_string($firma) && strpos($firma, $prefijoFirma) === 0) {
            $image = base64_decode(substr($firma, strlen($prefijoFirma)), true);

            if ($image === false) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'firma' => 'La firma enviada no tiene un formato válido.',
                ]);
            }

            // Sanitizar el CI para evitar path traversal en el nombre del archivo
            $imageName = preg_replace('/[^A-Za-z0-9._-]/', '_', $supervisora->ci) . '.png'; // Asumimos que el campo CI es único

            // Guardar la imagen en la carpeta "firmas"
            \File::put(public_path('firmas') . '/' . $imageName, $image);

            // Guardar la dirección de la imagen en el campo "firma"
            $supervisora->firma = $imageName;
        }

        // Manejar la carga de la imagen
        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/fotos'), $imageName);
            $supervisora->foto = 'images/fotos/'.$imageName;
        }

        $supervisora->save();

        return redirect()->route('supervisoras.edit', $supervisora->id)
                         ->with('success', 'Supervisora actualizada exitosamente.');
        //return redirect()->route('supervisoras.index')->with('success', 'Supervisora actualizada exitosamente.');
    
    }

    public function destroy(Supervisora $supervisora)
    {
        $supervisora->delete();
        return redirect()->route('supervisoras.index')->with('success', 'Supervisora eliminada exitosamente.');
    }

    public function contratos($id)
    {
        $supervisora = Supervisora::findOrFail($id);
        $clientes = Cliente::all();

        return view('operaciones.supervisoras_contratos', compact('supervisora', 'clientes'));
    }

    public function asignarContratos(Request $request, $id)
    {
        $supervisora = Supervisora::findOrFail($id);

        $validated = $request->validate([
            'clientes' => 'nullable|array',
            'clientes.*' => 'integer|exists:cliente,id',
        ]);

        // Desasignar todos los clientes previamente asignados
        Cliente::where('idsupervisora', $supervisora->id)->update(['idsupervisora' => null]);

        // Asignar los nuevos clientes seleccionados
        if (! empty($validated['clientes'])) {
            Cliente::whereIn('id', $validated['clientes'])->update(['idsupervisora' => $supervisora->id]);
        }

        return redirect()->route('supervisoras.index')->with('success', 'Contratos asignados con éxito.');
    }
}
