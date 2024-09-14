<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PedidoMaterial;
use App\Models\MaterialAdicional;
use App\Models\Utensilio;

class MaterialAdicionalController extends Controller
{
    public function agregarMaterialAdicional(Request $request, PedidoMaterial $pedido)
    {
        $request->validate([
            'material_adicional_id' => 'required|exists:materiales_adicionales,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $material = MaterialAdicional::findOrFail($request->material_adicional_id);

        $pedido->materialesAdicionales()->attach($request->material_adicional_id, [
            'cantidad' => $request->cantidad,
            'unidad' => $material->unidad
        ]);

        return response()->json(['success' => true, 'message' => 'Material Adicional agregado correctamente.', 'material'=>$material]);
    }

    public function agregarUtensilio(Request $request, PedidoMaterial $pedido)
    {

        $request->validate([
            'utensilio_id' => 'required|exists:utensilios,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $utensilio = Utensilio::findOrFail($request->utensilio_id);

        $pedido->utensilios()->attach($request->utensilio_id, [
            'cantidad' => $request->cantidad,
            'unidad' => $utensilio->unidad
        ]);

        return response()->json(['success' => true, 'message' => 'Utensilio agregado correctamente.', 'utensilio'=>$utensilio]);
    }
}
