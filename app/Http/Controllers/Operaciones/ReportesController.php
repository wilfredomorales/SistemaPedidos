<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\PedidoMaterial;
use DB;

class ReportesController extends Controller
{

    public function materialadicargar_old(Request $request)
    {
        $meses = [
            1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',
            5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',
            9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'
        ];

        $mes_inicio = $request->get('mes_inicio');
        $mes_fin    = $request->get('mes_fin');
        $año        = $request->get('año');

        // MATERIAL ADICIONAL
        $materiales = PedidoMaterial::query()
            ->from('pedidomaterial')
            ->where('estado', 'CERRADO')
            ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
            ->whereYear('fecha', $año)
            ->leftJoin('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
            ->selectRaw("
                pedidomaterial.nombreSucursal                                   AS nombreSucursal,
                materiales_adicionales.nombre                                    AS nombreMaterial,
                pedido_material_add.cantidad                                     AS cantidadMaterial,
                pedido_material_add.observacion                                  AS observacionMaterial,
                NULL                                                             AS nombreUtensilio,
                NULL                                                             AS cantidadUtensilio,
                NULL                                                             AS observacionUtensilio
            ");

        // UTENSILIOS
        $utensilios = PedidoMaterial::query()
            ->from('pedidomaterial')
            ->where('estado', 'CERRADO')
            ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
            ->whereYear('fecha', $año)
            ->leftJoin('pedido_utensilio_add', 'pedido_utensilio_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('utensilios', 'utensilios.id', '=', 'pedido_utensilio_add.utensilio_id')
            ->selectRaw("
                pedidomaterial.nombreSucursal                                   AS nombreSucursal,
                NULL                                                             AS nombreMaterial,
                NULL                                                             AS cantidadMaterial,
                NULL                                                             AS observacionMaterial,
                utensilios.nombre                                                AS nombreUtensilio,
                pedido_utensilio_add.cantidad                                    AS cantidadUtensilio,
                pedido_utensilio_add.observacion                                 AS observacionUtensilio
            ");

        // Unir y (opcional) ordenar
        $union = $materiales->unionAll($utensilios);

        // Si quieres ordenar el resultado del UNION:
        
        $pedidos = DB::query()
            ->fromSub($union, 't')
            ->orderBy('nombreSucursal')
            ->get();

        $mesActual = date('m');
        $añoActual = date('Y');

        return view('operaciones.materialadi', compact('mesActual', 'añoActual', 'pedidos'));
    }


    //esta funcion ya fue reemplazada
    public function materialadicargar(Request $request)
    {
        $mesActual = date('m');
        $añoActual = date('Y');



        // Array de meses en español
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        

        $mes_inicio = $request->get('mes_inicio');
        $mes_fin    = $request->get('mes_fin');
        $año        = $request->get('año');

        // Convierte los números de mes a los nombres en español
        $mes_inicio_nombre = $meses[$mes_inicio];
        $mes_fin_nombre = $meses[$mes_fin];

        /*
        // Consulta basada en el mes y año
        $pedidos = PedidoMaterial::where('estado', 'CERRADO')
                    ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
                    ->whereYear('fecha', $año) // Filtrar por año
                    ->leftJoin('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
                    ->leftJoin('pedido_utensilio_add', 'pedido_utensilio_add.pedido_material_id', '=', 'pedidomaterial.id')//nuevo para utensilio
                    ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
                    ->leftJoin('utensilios', 'utensilios.id', '=', 'pedido_utensilio_add.utensilio_id')//nuevo para utensilio
                    ->select(
                        'pedidomaterial.nombreSucursal', 
                        'pedido_material_add.material_adicional_id',
                        'pedido_material_add.cantidad as cantidadMaterial',
                        //'pedido_utensilio_add.cantidad',//nuevo para utensilio
                        'materiales_adicionales.nombre as nombreMaterial',
                        //'utensilios.nombre as nombreUtensilio',// nuevo para utensilio
                        // Utensilios
                        'pedido_utensilio_add.utensilio_id',
                        'pedido_utensilio_add.cantidad as cantidadUtensilio',
                        'utensilios.nombre as nombreUtensilio'

                    )
                    ->with('supervisora:nombre,id') // Traer solo el campo 'nombre' de la tabla supervisora
                    ->groupBy('pedidomaterial.nombreSucursal', 'pedido_material_add.material_adicional_id', 'pedido_material_add.cantidad', 'materiales_adicionales.nombre', 'pedido_utensilio_add.utensilio_id', 'pedido_utensilio_add.cantidad', 'utensilios.nombre')
                    ->get();
        */

        // Obtener materiales adicionales
        $materiales = PedidoMaterial::where('estado', 'CERRADO')
            ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
            ->whereYear('fecha', $año)
            ->leftJoin('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
            ->selectRaw("
                pedidomaterial.nombreSucursal                                   AS nombreSucursal,
                materiales_adicionales.nombre                                    AS nombreMaterial,
                pedido_material_add.cantidad                                     AS cantidadMaterial,
                pedido_material_add.observacion                                  AS observacionMaterial,
                NULL                                                             AS nombreUtensilio,
                NULL                                                             AS cantidadUtensilio,
                NULL                                                             AS observacionUtensilio
            ");

        // Obtener utensilios
        $utensilios = PedidoMaterial::where('estado', 'CERRADO')
            ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
            ->whereYear('fecha', $año)
            ->leftJoin('pedido_utensilio_add', 'pedido_utensilio_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('utensilios', 'utensilios.id', '=', 'pedido_utensilio_add.utensilio_id')
            ->selectRaw("
                pedidomaterial.nombreSucursal                                   AS nombreSucursal,
                NULL                                                             AS nombreMaterial,
                NULL                                                             AS cantidadMaterial,
                NULL                                                             AS observacionMaterial,
                utensilios.nombre                                                AS nombreUtensilio,
                pedido_utensilio_add.cantidad                                    AS cantidadUtensilio,
                pedido_utensilio_add.observacion                                 AS observacionUtensilio
            ");

        // Unir ambas consultas en una sola lista
        $pedidos = $materiales->union($utensilios)->get();

        return view('operaciones.materialadi', compact('mesActual', 'añoActual', 'pedidos'));
    }

    public function materialadi(){
        $mesActual = date('m');
        $añoActual = date('Y');

        $pedidos=[];
        return view('operaciones.materialadi', compact('mesActual', 'añoActual','pedidos'));
    }

    public function pedidodemcargar(Request $request)
    {
        $mesActual = date('m');
        $añoActual = date('Y');



        // Array de meses en español
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        

        $mes_inicio = $request->get('mes_inicio');
        $mes_fin    = $request->get('mes_fin');
        $año        = $request->get('año');

        // Convierte los números de mes a los nombres en español
        $mes_inicio_nombre = $meses[$mes_inicio];
        $mes_fin_nombre = $meses[$mes_fin];

        // Consulta basada en el mes y año
        $pedidos = PedidoMaterial::where('estado', 'CERRADO')
                    ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
                    ->whereYear('fecha', $año) // Filtrar por año
                    ->leftJoin('cliente', 'pedidomaterial.nombreSucursal', '=', 'cliente.nombre')
                    ->leftJoin('supervisoras', 'pedidomaterial.supervisora_id', '=', 'supervisoras.id')
                    ->leftJoin('insumos', 'insumos.pedido', '=', 'pedidomaterial.id') // Unir insumos por pedido
                    ->leftJoin('insumo', 'insumos.articulo', '=', 'insumo.nombre') // Unir la tabla maestra insumo
                    ->select(
                        'pedidomaterial.nombreSucursal', 
                        'supervisoras.nombre',
                        'insumos.articulo',
                        'insumos.cantidad',
                        'insumos.pedidoextra',
                        'insumos.observacion', 
                        DB::raw('SUM(insumos.cantidad * insumo.monto) as total_insumos') // Total de insumos
                    )
                    //->select('pedidomaterial.*', 'cliente.montoP')
                    ->with('supervisora:nombre,id') // Traer solo el campo 'nombre' de la tabla supervisora
                    ->groupBy('pedidomaterial.nombreSucursal', 'supervisoras.nombre', 'insumos.articulo', 'insumos.cantidad', 'insumos.pedidoextra', 'insumos.observacion') 
                    ->get();
        

        return view('operaciones.pedidodem', compact('mesActual', 'añoActual', 'pedidos'));
    }
    public function pedidodem(){
        $mesActual = date('m');
        $añoActual = date('Y');
        $pedidos=[];

        return view('operaciones.pedidodem', compact('mesActual', 'añoActual','pedidos'));
    }


    public function controldeccargar(Request $request)
    {
        $mesActual = date('m');
        $añoActual = date('Y');



        // Array de meses en español
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        

        $mes_inicio = $request->get('mes_inicio');
        $mes_fin    = $request->get('mes_fin');
        $año        = $request->get('año');

        // Convierte los números de mes a los nombres en español
        $mes_inicio_nombre = $meses[$mes_inicio];
        $mes_fin_nombre = $meses[$mes_fin];

        // Consulta basada en el mes y año
        $pedidos = PedidoMaterial::where('estado', 'CERRADO')
                    ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
                    ->whereYear('fecha', $año) // Filtrar por año
                    ->leftJoin('cliente', 'pedidomaterial.nombreSucursal', '=', 'cliente.nombre')
                    ->leftJoin('supervisoras', 'pedidomaterial.supervisora_id', '=', 'supervisoras.id')
                    ->leftJoin('insumos', 'insumos.pedido', '=', 'pedidomaterial.id') // Unir insumos por pedido
                    ->leftJoin('insumo', 'insumos.articulo', '=', 'insumo.nombre') // Unir la tabla maestra insumo
                    ->select(
                        'pedidomaterial.nombreSucursal', 
                        'cliente.montoP',
                        'supervisoras.nombre', 
                        DB::raw('SUM(insumos.cantidad * insumo.monto) as total_insumos') // Total de insumos
                    )
                    //->select('pedidomaterial.*', 'cliente.montoP')
                    ->with('supervisora:nombre,id') // Traer solo el campo 'nombre' de la tabla supervisora
                    ->groupBy('pedidomaterial.nombreSucursal', 'cliente.montoP', 'supervisoras.nombre') // Agrupar por el ID de PedidoMaterial para sumar correctamente
                    ->get();
        

        return view('operaciones.controldec', compact('mesActual', 'añoActual', 'pedidos'));
    }
    public function controldec(){
        $mesActual = date('m');
        $añoActual = date('Y');

        $pedidos=[];
        return view('operaciones.controldec', compact('mesActual', 'añoActual','pedidos'));
    }
}
