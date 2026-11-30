<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supervisora;
use App\Models\PedidoMaterial;

class AsignarPedidoController extends Controller
{
    public function index()
    {
        $supervisoras = Supervisora::all();
        $pedidosCreados = PedidoMaterial::where('estado', 'NUEVO')->get();
        $pedidosAsignados = PedidoMaterial::where('estado', 'ASIGNADO')->get();
        $pedidosConfirmados = PedidoMaterial::where('estado', 'CONFIRMADO')->get();
        $pedidosObservados = PedidoMaterial::where('estado', 'OBSERVADO')->get();
        $pedidosCerrados = PedidoMaterial::where('estado', 'CERRADO')->get();

        return view('operaciones.opasignarpedidos', compact('supervisoras', 'pedidosCreados', 'pedidosAsignados', 'pedidosConfirmados', 'pedidosObservados','pedidosCerrados'));
    }

    public function asignar(Request $request)
    {
        $request->validate([
            'supervisora_id' => 'required|exists:supervisoras,id',
            'pedido_material_id' => 'required|exists:pedido_materials,id',
        ]);

        $pedido = PedidoMaterial::findOrFail($request->pedido_material_id);
        $pedido->supervisora_id = $request->supervisora_id;
        $pedido->estado = 'ASIGNADO';
        $pedido->save();

        return redirect()->route('operaciones.asignarpedido')->with('success', 'Pedido asignado exitosamente.');
    }

    public function actualizarEstado(Request $request, $pedidoId)
    {
        $request->validate([
            'estado' => 'required|in:ASIGNADO,CONFIRMADO,OBSERVADO',
        ]);

        $pedido = PedidoMaterial::findOrFail($pedidoId);
        $pedido->estado = $request->estado;
        $pedido->save();

        return redirect()->route('operaciones.asignarpedido')->with('success', 'Estado del pedido actualizado exitosamente.');
    }
}
