<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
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


    public function eliminarflotante ($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);
        //Cambiar el estado del pedido a ELIMINADO(eliminacion logica)
        $pedido->estado = 'ELIMINADO';
        $pedido->save();
        

        // Redireccionar a la página anterior o a una ruta específica
        return redirect()->back()->with('success', 'Pedido eliminado correctamente');
           
    }

     public function destroyUtensilio($pedidoId, $utensilioId)
    {
        // Obtener el pedido y desvincular el utensilio
        $pedido = PedidoMaterial::findOrFail($pedidoId);

        if ($pedido->utensilios()->detach($utensilioId)) {
            return redirect()->back()->with('success', 'Utensilio eliminado exitosamente.');
        }

        return redirect()->back()->with('error', 'No se pudo eliminar el material adicional.');
    }

    public function destroyMaterialAdicional($pedidoId, $materialId)
    {
        // Obtener el pedido y desvincular el material adicional
        $pedido = PedidoMaterial::findOrFail($pedidoId);

        if ($pedido->materialesAdicionales()->detach($materialId)) {
            return redirect()->back()->with('success', 'Material adicional eliminado exitosamente.');
        }

        return redirect()->back()->with('error', 'No se pudo eliminar el material adicional.');
    }

    public function adjuntarPdf(Request $request, $pedidoId)
    {
        $pedido = PedidoMaterial::findOrFail($pedidoId);

        // Validar que se suba un archivo PDF
        $request->validate([
            'pdf' => 'required|mimes:pdf|max:2048'
        ]);

        // Verifica si existe un archivo adjunto
        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');

            // Define la ruta donde se guardará el archivo dentro de la carpeta public
            $destinationPath = public_path('pedidos_pdfs');
            
            // Define un nombre único para el archivo
            $fileName = 'pedido_' . $pedido->id . '.' . $file->getClientOriginalExtension();
            
            // Mueve el archivo a la carpeta public/pedidos_pdfs
            $file->move($destinationPath, $fileName);
            
            // Guarda el nombre del archivo en la base de datos
            $pedido->pdf_respaldo = $fileName;
            $pedido->save();
        }

        return redirect()->back()->with('success', 'PDF adjuntado correctamente.');
    }

    public function getCerradosPedidos()
    {
        $cerradosPedidos = PedidoMaterial::where('estado', 'CERRADO')->count();
        return response()->json(['count' => $cerradosPedidos]);
    }

    public function getDashboardMetrics(Request $request)
    {
        $validated = $request->validate([
            'mes' => ['required', 'integer', 'between:1,12'],
            'anio' => ['sometimes', 'required', 'integer', 'between:1900,2100'],
        ]);
        $anio = (int) ($validated['anio'] ?? now()->year);

        $pedidos = PedidoMaterial::query()
            ->whereYear('fecha', $anio)
            ->whereMonth('fecha', (int) $validated['mes'])
            ->selectRaw("SUM(CASE WHEN estado = 'NUEVO' THEN 1 ELSE 0 END) AS nuevos")
            ->selectRaw("SUM(CASE WHEN estado = 'ASIGNADO' THEN 1 ELSE 0 END) AS asignados")
            ->selectRaw("SUM(CASE WHEN estado = 'OBSERVADO' THEN 1 ELSE 0 END) AS observados")
            ->selectRaw("SUM(CASE WHEN estado = 'CERRADO' THEN 1 ELSE 0 END) AS cerrados")
            ->first();

        return response()->json([
            'mes' => (int) $validated['mes'],
            'anio' => $anio,
            'nuevos' => (int) $pedidos->nuevos,
            'asignados' => (int) $pedidos->asignados,
            'observados' => (int) $pedidos->observados,
            'cerrados' => (int) $pedidos->cerrados,
        ]);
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

        $validated = $request->validate([
            'pedido_insumos' => 'required|array',
            'pedido_insumos.*' => 'nullable|string|max:255',
        ]);

        // Actualizar los insumos asociados
        foreach ($validated['pedido_insumos'] as $insumoId => $pedidoInsumo) {
            $insumo = Insumos::findOrFail($insumoId);
            if ((int) $insumo->pedido !== (int) $pedido->id) {
                abort(403, 'Uno de los insumos no pertenece a este pedido.');
            }
            $insumo->update(['pedidoextra' => $pedidoInsumo]);
        }

        return redirect()->route('operaciones.asignarpedido')
                         ->with('success', 'Pedido actualizado correctamente.');
    }

    public function ver($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        
        return view('operaciones.verpedido', compact('pedido', 'materialesAdicionales', 'utensilios'));
    }

    public function editar($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        

        //La union con insumo fue cambiado a materiales_adicionales por que la lista de materiales_adicionales son los insumos
        $total_insumos = PedidoMaterial::where('pedidomaterial.id', $id)
                    ->leftJoin('insumos', 'insumos.pedido', '=', 'pedidomaterial.id') // Unir insumos por pedido
                    ->leftJoin('materiales_adicionales', 'insumos.articulo', '=', 'materiales_adicionales.nombre') // Unir la tabla maestra insumo
                    ->select( 
                        DB::raw('SUM(insumos.pedidoextra * materiales_adicionales.monto) as total_insumos') // Total de insumos
                    )
                    ->first();

        $total_materialadi = PedidoMaterial::where('pedidomaterial.id', $id)
                    ->leftJoin('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
                     ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
                    ->select(
                        DB::raw('SUM(pedido_material_add.cantidad * materiales_adicionales.monto) as total_materialadi') // Total de materiales
                    )
                    ->first();

        $total_utensilios = PedidoMaterial::where('pedidomaterial.id', $id)
                    ->leftJoin('pedido_utensilio_add', 'pedido_utensilio_add.pedido_material_id', '=', 'pedidomaterial.id')
                     ->leftJoin('utensilios', 'utensilios.id', '=', 'pedido_utensilio_add.utensilio_id')
                    ->select(
                        DB::raw('SUM(pedido_utensilio_add.cantidad * utensilios.monto) as total_utensilios') // Total de materiales
                    )
                    ->first();


        return view('operaciones.editarpedido', compact('pedido', 'materialesAdicionales', 'utensilios', 'total_insumos', 'total_materialadi', 'total_utensilios'));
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
        $validated = $request->validate([
            'supervisora_id' => 'required|exists:supervisoras,id',
            'mes' => 'required|string|max:25',
            'anio' => 'required|integer|between:1900,2100',
        ]);

        $supervisora = Supervisora::findOrFail($validated['supervisora_id']);

        // 1. Identificar los clientes asociados a la supervisora seleccionada
        $clientes = Cliente::where('idsupervisora', $supervisora->id)->get();

        // 2. Encontrar todos los pedidos materiales de esos clientes para el mes y año seleccionados
        $pedidos = PedidoMaterial::whereIn('nombreSucursal', $clientes->pluck('nombre'))
                    ->where('mes', $validated['mes'])
                    ->whereYear('fecha', $validated['anio'])
                    ->get();

        // 3. Asignar los pedidos a la supervisora
        foreach ($pedidos as $pedido) {
            $pedido->estado = 'ASIGNADO';
            $pedido->supervisora_id = $supervisora->id;
            $pedido->nombreSupervisora = $supervisora->nombre;
            $pedido->save();
        }

        return redirect()->back()->with('success', 'Pedidos asignados correctamente.');
    }
}
