<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PedidoMaterial;
use App\Models\MaterialAdicional;
use App\Models\Utensilio;
use App\Imports\MaterialesImport;
use App\Imports\UtensiliosImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

//use Intervention\Image\Facades\Image;
//use Illuminate\Support\Facades\Storage;

use Imagine\Gd\Imagine;
use Imagine\Image\Box;

class MaterialAdicionalController extends Controller
{
    private const MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    // Método para procesar el archivo Excel e importar los materiales
    public function importUtensilios(Request $request)
    {
        // Validar el archivo subido
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        // Procesar el archivo y cargar los materiales
        Excel::import(new UtensiliosImport, $request->file('file'));

        // Redireccionar con un mensaje de éxito
        return redirect()->route('utensilios.index')->with('success', 'Materiales importados correctamente.');
    }

    // Método para procesar el archivo Excel e importar los materiales
    public function import(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|between:1900,2100',
        ]);

        $import = new MaterialesImport(
            self::MESES[(int) $validated['mes']],
            (int) $validated['anio'],
            $this->isCurrentPricePeriod($validated)
        );

        Session::forget('materialesCreados');
        DB::transaction(function () use ($import, $request) {
            Excel::import($import, $request->file('file'));
        });
        Session::put('materialesCreados', $import->materialesCreados());

        return redirect()->route('materiales.index')->with('success', 'Materiales importados correctamente.');
    }

    public function create()
    {
        return view('operaciones.create_materialadicional', $this->defaultPricePeriod());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'unidad' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|between:1900,2100',
        ]);

        $material = MaterialAdicional::create([
            'nombre' => $validated['nombre'],
            'unidad' => $validated['unidad'],
            'monto' => $validated['monto'],
        ]);
        $this->saveMonthlyPrice($material, $validated);

        return redirect()->route('materiales.index')->with('success', 'Material adicional creado exitosamente.');
    }

    public function edit($id)
    {
        $material = MaterialAdicional::findOrFail($id);
        return view('operaciones.edit_materialadicional', array_merge(
            ['material' => $material],
            $this->defaultPricePeriod()
        ));
    }

    public function update(Request $request, $id)
    {
        $material = MaterialAdicional::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'unidad' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|between:1900,2100',
        ]);

        $material->nombre = $validated['nombre'];
        $material->unidad = $validated['unidad'];

        if ($this->isCurrentPricePeriod($validated)) {
            $material->monto = $validated['monto'];
        }

        $material->save();
        $this->saveMonthlyPrice($material, $validated);

        return redirect()->route('materiales.index')->with('success', 'Material adicional actualizado.');
    }

    public function destroy($id)
    {
        $material = MaterialAdicional::findOrFail($id);
        $material->delete();
        return redirect()->route('materiales.index')->with('success', 'Material adicional eliminado.');
    }

    public function index()
    {
        $materiales = MaterialAdicional::all();
        return view('operaciones.index_materialadicional', array_merge(
            compact('materiales'),
            $this->defaultPricePeriod()
        ));
    }

    private function defaultPricePeriod(): array
    {
        return [
            'meses' => self::MESES,
            'mesActual' => (int) date('n'),
            'anioActual' => (int) date('Y'),
        ];
    }

    private function saveMonthlyPrice(MaterialAdicional $material, array $validated): void
    {
        $material->montos()->updateOrCreate(
            [
                'mes' => self::MESES[(int) $validated['mes']],
                'anio' => (int) $validated['anio'],
            ],
            ['monto' => $validated['monto']]
        );
    }

    private function isCurrentPricePeriod(array $validated): bool
    {
        return (int) $validated['mes'] === (int) date('n')
            && (int) $validated['anio'] === (int) date('Y');
    }

    public function agregarMaterialAdicional(Request $request, PedidoMaterial $pedido)
    {
        $request->validate([
            'material_adicional_id' => 'required|exists:materiales_adicionales,id',
            'cantidad' => 'required|integer|min:1',
            'observaciones' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:10240' // hasta 10 MB
        ]);

        $material = MaterialAdicional::findOrFail($request->material_adicional_id);

        // Manejo de la foto con compresión
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $imagine = new Imagine();
            $image = $imagine->open($request->file('foto')->getPathname());
            
            // Redimensionar (máx 1920px de ancho)
            //$image->resize(new Box(1920, 3820));
            
            $filename = uniqid() . '.jpg';
            $path = 'materiales_adicionales/' . $filename;
            
            // Guardar con calidad 75%
            $image->save(storage_path('app/public/' . $path), ['quality' => 25]);
            
            $fotoPath = $path;
        }

        // Guardar en la relación pivot
        $pedido->materialesAdicionales()->attach($request->material_adicional_id, [
            'cantidad' => $request->cantidad,
            'unidad' => $material->unidad,
            'observacion' => $request->observaciones,
            'foto' => $fotoPath
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Material Adicional agregado correctamente.',
            'material' => [
                'nombre' => $material->nombre,
                'unidad' => $material->unidad,
                'foto_url' => $fotoPath ? asset('storage/' . $fotoPath) : null
            ]
        ]);
    }



    public function agregarUtensilio(Request $request, PedidoMaterial $pedido)
    {
        $request->validate([
            'utensilio_id' => 'required|exists:utensilios,id',
            'cantidad' => 'required|integer|min:1',
            'observaciones' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:10240'
        ]);

        $utensilio = Utensilio::findOrFail($request->utensilio_id);

        // Manejo de la foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $imagine = new Imagine();
            $image = $imagine->open($request->file('foto')->getPathname());
            
            // Redimensionar (máx 1920px de ancho)
            //$image->resize(new Box(1920, 3820));
            
            $filename = uniqid() . '.jpg';
            $path = 'utensilios/' . $filename;
            
            // Guardar con calidad 75%
            $image->save(storage_path('app/public/' . $path), ['quality' => 25]);
            
            $fotoPath = $path;
        }
        
        // Guardar en la relación pivot
        $pedido->utensilios()->attach($request->utensilio_id, [
            'cantidad' => $request->cantidad,
            'unidad' => $utensilio->unidad,
            'observacion' => $request->observaciones,
            'foto' => $fotoPath
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Utensilio agregado correctamente.',
            'utensilio' => [
                'nombre' => $utensilio->nombre,
                'unidad' => $utensilio->unidad,
                'foto_url' => $fotoPath ? asset('storage/' . $fotoPath) : null
            ]
        ]);
    }

}
