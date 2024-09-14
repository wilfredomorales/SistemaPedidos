<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PedidoMaterial;
use App\Models\MaterialAdicional;
use App\Models\Utensilio;
use App\Models\Insumos;
use App\Models\Cliente;
use App\Models\Supervisora;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PedidosImport;


class PedidoMaterialController extends Controller
{

    public function getCerradosPedidos()
    {
        $cerradosPedidos = PedidoMaterial::where('estado', 'CERRADO')->count();
        return response()->json(['count' => $cerradosPedidos]);
    }

    public function getObservadosPedidos()
    {
        $observadosPedidos = PedidoMaterial::where('estado', 'OBSERVADO')->count();
        return response()->json(['count' => $observadosPedidos]);
    }

    public function getAsignadosPedidos()
    {
        $asignados = PedidoMaterial::where('estado', 'ASIGNADO')->count();
        $noAsignados = PedidoMaterial::where('estado', 'NUEVO')->count();
        return response()->json(['asignados' => $asignados, 'no_asignados' => $noAsignados]);
    }
    
     public function getNuevosPedidos()
    {
        $nuevosPedidos = PedidoMaterial::where('estado', 'NUEVO')->count();
        return response()->json(['count' => $nuevosPedidos]);
    }

    public function update(Request $request, $id)
    {
        $pedido = PedidoMaterial::findOrFail($id);

        // Actualizar los insumos, materiales adicionales y utensilios asociados
        foreach ($request->input('pedido_insumos') as $insumoId => $pedidoInsumo) {
            $insumo = Insumos::find($insumoId);
            $insumo->update(['pedidoextra' => $pedidoInsumo]);
        }
       
        return redirect()->route('operaciones.asignarpedido')
                         ->with('success', 'Pedido actualizado correctamente.');
    }

    public function editar($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        
        return view('operaciones.editarpedido', compact('pedido', 'materialesAdicionales', 'utensilios'));
    }
    public function cerrar($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);

        $pedido->estado = "CERRADO";
        $pedido->save();

        return redirect()->route('operaciones.asignarpedido')->with('success', 'Pedido Reasignado.');
    }

    public function reasignar($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);

        $pedido->estado = "ASIGNADO";
        $pedido->save();

        return redirect()->route('operaciones.asignarpedido')->with('success', 'Pedido Reasignado.');
    }
    public function index(){

        $pedidos = PedidoMaterial::with('insumos')->get();
        // Obtener todos los supervisoras usando Eloquent ORM
        $supervisoras = Supervisora::all();
        // Pasar los datos a la vista
        return view('operaciones.opepedidomaterial', compact('pedidos', 'supervisoras'));
    }

    // Método show para mostrar los detalles de un pedido
    public function show($id)
    {
        $pedido = PedidoMaterial::with('insumos')->findOrFail($id);
        return view('operaciones.verpedidomaterial', compact('pedido'));
    }
    
    public function upload(Request $request)
    {
        // Validar el archivo
        $request->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls',
                    'mes' => 'required' // Validar que el mes es uno de los valores permitidos
        ]);
        // Capturar el mes seleccionado
        $mesSeleccionado = $request->input('mes');

        // Cargar el archivo y procesar los datos
        $file = $request->file('archivoExcel');
        Excel::import(new PedidosImport($mesSeleccionado), $file);

        // Redirigir con un mensaje de éxito
        return redirect()->route('operaciones.pedidomaterial')->with('success', 'Archivo cargado y datos procesados exitosamente.');
    }


    public function asignarPedidos(Request $request)
    {
        $supervisoraId = $request->input('supervisora_id');
        $mes = $request->input('mes');
        $año = $request->input('anio');

        // 1. Identificar los clientes asociados a la supervisora seleccionada
        $clientes = Cliente::where('idsupervisora', $supervisoraId)->get();

        // 2. Encontrar todos los pedidos materiales de esos clientes para el mes y año seleccionados
        $pedidos = PedidoMaterial::whereIn('nombreSucursal', $clientes->pluck('nombre'))
                    ->whereMonth('fecha', $mes)
                    ->whereYear('fecha', $año)
                    ->get();

        // 3. Asignar los pedidos a la supervisora
        foreach ($pedidos as $pedido) {
            $pedido->estado = 'ASIGNADO';
            $pedido->supervisora_id = $supervisoraId;
            $pedido->nombreSupervisora = $pedido->supervisora->nombre; // Asume que existe una relación belongsTo en el modelo PedidoMaterial
            $pedido->save();
        }

        return redirect()->back()->with('success', 'Pedidos asignados correctamente.');
    }
}
