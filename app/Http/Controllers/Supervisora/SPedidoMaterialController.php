<?php

namespace App\Http\Controllers\Supervisora;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PedidoMaterial;
use App\Models\Insumos;
use App\Models\Cliente;
use App\Models\MaterialAdicional;
use App\Models\Utensilio;
use DB;

class SPedidoMaterialController extends Controller
{

    public function guardarObservaciones(Request $request, $pedidoId)
    {
        $observaciones = $request->input('observaciones');

        // Validar que las observaciones no excedan los 250 caracteres
        foreach ($observaciones as $observacion) {
            if (strlen($observacion) > 250) {
                return response()->json([
                    'success' => false,
                    'message' => 'Las observaciones no deben exceder los 250 caracteres.'
                ], 400); // Bad Request
            }
        }

        try {
            // Guardar las observaciones en los insumos correspondientes
            foreach ($observaciones as $insumoId => $observacion) {
                $insumo = Insumos::findOrFail($insumoId);
                $insumo->observacion = $observacion;
                $insumo->save();
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Error al guardar las observaciones: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }


    public function guardarInsumos(Request $request, $pedidoId)
    {
        // Validar y guardar los insumos
        $insumos = $request->input('pedido_insumos');
        
        foreach ($insumos as $insumoId => $pedidoextra) {
            $insumo = Insumos::findOrFail($insumoId);
            $insumo->pedidoextra = $pedidoextra;
            $insumo->save();
        }

        return response()->json(['success' => true]);
    }

    // Mostrar los pedidos asignados a la supervisora actual
    public function index()
    {
        $idUserp = auth()->user()->id_userp;

        //$supervisoraId = auth()->user()->supervisora->id;
        $pedidosAsig = PedidoMaterial::where('supervisora_id', $idUserp)
                        ->where('estado','ASIGNADO')
                        ->get();
        $pedidosConf = PedidoMaterial::where('supervisora_id', $idUserp)
                        ->where('estado','CONFIRMADO')
                        ->get();
        $pedidosObse = PedidoMaterial::where('supervisora_id', $idUserp)
                        ->where('estado','OBSERVADO')
                        ->get();


        return view('supervisora.suppedidomaterial', compact('pedidosAsig','pedidosConf','pedidosObse'));
    }
    // Mostrar el detalle del pedido con la opción de editar
    public function edit($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        
        return view('supervisora.editarpedido', compact('pedido', 'materialesAdicionales', 'utensilios'));
    }

    public function ver($id)
    {
        $pedido = PedidoMaterial::findOrFail($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        
        return view('supervisora.verpedido', compact('pedido', 'materialesAdicionales', 'utensilios'));
    }

    public function update(Request $request, $id)
    {
        $pedido = PedidoMaterial::findOrFail($id);

       /* 
        $pedido->update([
            'firma' => $request->input('ci'),
        ]);
        */


        // Actualizar los insumos, materiales adicionales y utensilios asociados
        foreach ($request->input('pedido_insumos') as $insumoId => $pedidoInsumo) {
            $insumo = Insumos::find($insumoId);
            $insumo->update(['pedidoextra' => $pedidoInsumo]);
        }
       
        return redirect()->route('supervisora.pedidos.index')
                         ->with('success', 'Pedido actualizado correctamente.');
    }
    public function updateFirma(Request $request, $id)
    {
        $pedido = PedidoMaterial::findOrFail($id);

       
        $pedido->update([
            'firma' => $request->input('ci'),
        ]);
               
        return redirect()->route('supervisora.pedidos.index')
                         ->with('success', 'Pedido actualizado correctamente.');
    }
    public function confirmar($id)
    {
        // Obtener el pedido de material por ID
        $pedidoMaterial = PedidoMaterial::findOrFail($id);

        // Obtener los insumos, materiales adicionales y utensilios relacionados al pedido
        $insumos = Insumos::where('pedido', $id)->get();
        
        $materialesAdicionalesExist = DB::table('pedido_material_add')
            ->join('materiales_adicionales', 'pedido_material_add.material_adicional_id', '=', 'materiales_adicionales.id')
            ->where('pedido_material_add.pedido_material_id', $id)
            ->select('materiales_adicionales.*') // Selecciona todos los campos de la tabla materiales_adicionales
            ->get();

        $utensiliosExist = DB::table('pedido_utensilio_add')
            ->join('utensilios', 'pedido_utensilio_add.utensilio_id', '=', 'utensilios.id')
            ->where('pedido_utensilio_add.pedido_material_id', $id)
            ->select('utensilios.*') // Seleccionar todos los campos de la tabla utensilios
            ->get();

        // Verificar si el valor original de algún insumo ha cambiado
        foreach ($insumos as $insumo) {
            if ($insumo->cantidad != $insumo->pedidoextra) { // Cambia 'cantidad_original' al nombre real del campo
                $pedidoMaterial->estado = 'OBSERVADO';
                $pedidoMaterial->save();
                return redirect()->back()->with('status', 'Pedido observado por cambio en insumos.');
            }
        }

        // Verificar si se han agregado materiales adicionales o utensilios
        if (!$materialesAdicionalesExist->isEmpty() || !$utensiliosExist->isEmpty()) {
            $pedidoMaterial->estado = 'OBSERVADO';
            $pedidoMaterial->save();
            return redirect()->back()->with('status', 'Pedido observado por agregar materiales adicionales o utensilios.');
        }
        

        /* EVALUAR ESTO NUEVAMENTE, POR QUE POR QUE EVALUAR LOS MONTOS DE LOS INSUMOS, MATERIALES Y UTENSILIOS SI A CUALQUIER CAMBIO YA ESTA OBSERVADO
        */

        /*
        // Calcular el importe total de insumos, materiales adicionales y utensilios
        $importeTotal = 0;
        $importeMaximoContrato = 0;

        foreach ($insumos as $insumo) {
            $importeTotal += $insumo->cantidad * $insumo->monto; // Asegúrate de que exista un campo 'precio' o ajusta según tu modelo
        }

        foreach ($materialesAdicionalesExist as $materialAdicional) {
            $importeTotal += $materialAdicional->cantidad * $materialAdicional->monto;
        }

        dd($importeTotal);
        foreach ($utensiliosExist as $utensilio) {
            //$importeTotal += $utensilio->cantidad * $utensilio->monto;
        }

        if ($pedidoMaterial) {
            // Paso 2: Obtener el nombreSucursal del PedidoMaterial
            $nombreSucursal = $pedidoMaterial->nombreSucursal;

            // Paso 3: Buscar el cliente utilizando el nombreSucursal
            $cliente = Cliente::where('nombre', $nombreSucursal)->first();

            if ($cliente) {
                // Paso 4: Obtener el monto máximo asignado al cliente (montoP)
                $importeMaximoContrato = $cliente->montoP; // Reemplaza 'montoP' con el nombre correcto del campo en la tabla 'clientes'
            } else {
                // Manejar el caso cuando el cliente no se encuentra
                return redirect()->back()->with('error', 'Cliente no encontrado para el nombre de sucursal proporcionado.');
            }
        } else {
            // Manejar el caso cuando el pedido de material no se encuentra
            return redirect()->back()->with('error', 'Pedido de material no encontrado.');
        }


        // Verificar si el importe total excede el importe máximo del contrato
        if ($importeTotal > $importeMaximoContrato) {
            $pedidoMaterial->estado = 'OBSERVADO';
            $pedidoMaterial->save();
            return redirect()->back()->with('status', 'Pedido observado por exceder el importe máximo permitido.');
        }
        */


        // Si ninguna de las condiciones anteriores se cumple, marcar como CONFIRMADO
        $pedidoMaterial->estado = 'CONFIRMADO';
        $pedidoMaterial->save();

        //return redirect()->back()->with('status', 'Pedido confirmado exitosamente.');

        return redirect()->route('supervisora.pedidos.index')
                         ->with('success', 'Pedido actualizado correctamente.');
    }

    public function buscarFirma(Request $request)
    {
        $ci = $request->input('ci');
        $path = storage_path("app/public/firmas/{$ci}.png");

        if (file_exists($path)) {
            return response()->json(['exists' => true, 'path' => asset("storage/firmas/{$ci}.png")]);
        } else {
            return response()->json(['exists' => false]);
        }
    }
}
