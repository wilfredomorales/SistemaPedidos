<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ClientesImport;
use App\Imports\AsignarImport;
use App\Imports\PresupuestoImport;

class ClienteController extends Controller
{

    public function uploadPresupuesto(Request $request)
    {
        // Validar el archivo Excel directamente en la función
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);

        // Importar el archivo Excel usando la clase ClientesImport
        Excel::import(new PresupuestoImport, $request->file('excel_file'));

        return redirect()->back()->with('success', 'Clientes cargados exitosamente desde el Excel.');
    }

    public function asignarExcel(Request $request)
    {
        // Validar el archivo Excel directamente en la función
        $request->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls'
        ]);

        // Importar el archivo Excel usando la clase ClientesImport
        Excel::import(new AsignarImport, $request->file('archivoExcel'));

        // Obtener los no encontrados
        $clientesNoEncontrados = AsignarImport::getClientesNoEncontrados();
        $supervisorasNoEncontradas = AsignarImport::getSupervisorasNoEncontradas();


        return redirect()->back()->with([
            'success' => 'Contratos asignados exitosamente.',
            'clientesNoEncontrados' => $clientesNoEncontrados,
            'supervisorasNoEncontradas' => $supervisorasNoEncontradas,
        ]);
    }

    public function uploadExcel(Request $request)
    {
        // Validar el archivo Excel directamente en la función
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);

        // Importar el archivo Excel usando la clase ClientesImport
        Excel::import(new ClientesImport, $request->file('excel_file'));

        return redirect()->back()->with('success', 'Clientes cargados exitosamente desde el Excel.');
    }

    public function index(){
         // Obtener todos los clientes usando Eloquent ORM
        $clientes = Cliente::all();

        // Retornar la vista con los datos de los clientes
        return view('operaciones.opeclientes', compact('clientes'));
        
    }
    public function store(Request $request)
    {
       
        // Validar los datos del formulario
        //dd($request);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'montop' => 'required|int',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'nit' => 'nullable|string|max:20',
            'fachada' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    

 
        // Crear una nueva instancia de Cliente
        $cliente = new Cliente();
        $cliente->nombre = $request->input('nombre');
        $cliente->montoP = $request->input('montop');
        $cliente->direccion = $request->input('direccion');
        $cliente->telefono = $request->input('telefono');
        $cliente->nit = $request->input('nit');
        $cliente->responsable = $request->input('responsable');

        // Manejar la carga de la imagen
        if ($request->hasFile('fachada')) {
            $image = $request->file('fachada');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/fachadas'), $imageName);
            $cliente->fachada = 'images/fachadas/'.$imageName;
        }

        // Guardar el cliente en la base de datos
        $cliente->save();
    
        // Redirigir con un mensaje de éxito
        return redirect()->route('operaciones.clientes')->with('success', 'Cliente creado exitosamente.');
    }

    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('operaciones.vercliente', compact('cliente'));
    }

    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('operaciones.editarcliente', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'nit' => 'nullable|string|max:20',
            'responsable' => 'nullable|string|max:255',
            'fachada' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Encontrar el cliente por su ID
        $cliente = Cliente::findOrFail($id);
        $cliente->nombre = $request->input('nombre');
        $cliente->direccion = $request->input('direccion');
        $cliente->telefono = $request->input('telefono');
        $cliente->nit = $request->input('nit');
        $cliente->responsable = $request->input('responsable');

        // Manejar la carga de la nueva imagen
        if ($request->hasFile('fachada')) {
            // Eliminar la imagen anterior si existe
            if ($cliente->fachada && file_exists(public_path($cliente->fachada))) {
                unlink(public_path($cliente->fachada));
            }

            $image = $request->file('fachada');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/fachadas'), $imageName);
            $cliente->fachada = 'images/fachadas/'.$imageName;
        }

        // Guardar los cambios en la base de datos
        $cliente->save();

        // Redirigir con un mensaje de éxito
        return redirect()->route('operaciones.clientes')->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return redirect()->route('operaciones.clientes')->with('success', 'Cliente eliminado exitosamente.');
    }
}
