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
        $pedidosCreados = PedidoMaterial::where('estado', 'creado')->get();
        $pedidosAsignados = PedidoMaterial::where('estado', 'asignado')->get();
        $pedidosConfirmados = PedidoMaterial::where('estado', 'confirmado')->get();
        $pedidosObservados = PedidoMaterial::where('estado', 'observado')->get();
        $pedidosCerrados = PedidoMaterial::where('estado', 'cerrado')->get();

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
        $pedido->estado = 'asignado';
        $pedido->save();

        return redirect()->route('asignar_pedido.index')->with('success', 'Pedido asignado exitosamente.');
    }

    public function actualizarEstado(Request $request, $pedidoId)
    {
        $request->validate([
            'estado' => 'required|in:asignado,confirmado,observado',
        ]);

        $pedido = PedidoMaterial::findOrFail($pedidoId);
        $pedido->estado = $request->estado;
        $pedido->save();

        return redirect()->route('asignar_pedido.index')->with('success', 'Estado del pedido actualizado exitosamente.');
    }
}
