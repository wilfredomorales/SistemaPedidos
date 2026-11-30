<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\PedidoMaterial;
use DB;

class ReportesController extends Controller
{

    public function porclientescargar(Request $request)
    {
        $mesActual = date('m');
        $añoActual = date('Y');
        $clientes = Cliente::orderBy('nombre')->get();

        // Array de meses en español
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        
        $mes_inicio = $request->get('mes_inicio');
        $mes_fin    = $request->get('mes_fin');
        $año        = $request->get('año');
        $cliente_nombre        = $request->get('cliente_nombre');

        // Convierte los números de mes a los nombres en español
        $mes_inicio_nombre = $meses[$mes_inicio];
        $mes_fin_nombre = $meses[$mes_fin];


    // Consulta para obtener insumos agrupados por artículo y mes
    $insumos_detalle = PedidoMaterial::where('estado', 'CERRADO')
    ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
    ->whereYear('fecha', $año)
    ->where('pedidomaterial.nombreSucursal', $cliente_nombre)
    ->leftJoin('insumos', 'insumos.pedido', '=', 'pedidomaterial.id')
    ->leftJoin('insumo', 'insumos.articulo', '=', 'insumo.nombre')
    ->select(
        'insumos.articulo',
        'pedidomaterial.mes',
        'insumo.monto as costo_unitario', // Obtener directamente el costo
        DB::raw('SUM(insumos.pedidoextra) as cantidad_total'),
        DB::raw('SUM(insumos.pedidoextra * insumo.monto) as monto_total')
    )
    ->groupBy('insumos.articulo', 'pedidomaterial.mes', 'insumo.monto') // Agrupar también por costo
    ->orderBy('insumos.articulo')
    ->orderByRaw("FIELD(pedidomaterial.mes, '" . implode("','", array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1)) . "')")
    ->get();

    // Procesar los datos para la vista
    $insumos_organizados = [];
    $meses_rango = array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1);

    foreach ($insumos_detalle as $item) {
        $articulo = $item->articulo;
        $mes = $item->mes;
        
        if (!isset($insumos_organizados[$articulo])) {
            $insumos_organizados[$articulo] = [
                'articulo' => $articulo,
                'meses' => []
            ];
        }
        
        // Inicializar todos los meses en el rango
        foreach ($meses_rango as $nombre_mes) {
            if (!isset($insumos_organizados[$articulo]['meses'][$nombre_mes])) {
                $insumos_organizados[$articulo]['meses'][$nombre_mes] = [
                    'cantidad' => 0,
                    'costo' => 0,
                    'total' => 0
                ];
            }
        }
        
        // Asignar valores del mes actual
        $insumos_organizados[$articulo]['meses'][$mes] = [
            'cantidad' => $item->cantidad_total,
            'costo' => $item->costo_unitario, // Usar directamente el costo
            'total' => $item->monto_total
        ];
    }

    // También obtener información del cliente y supervisora
    $info_cliente = PedidoMaterial::where('estado', 'CERRADO')
        ->whereIn('mes', $meses_rango)
        ->whereYear('fecha', $año)
        ->where('nombreSucursal', $cliente_nombre)
        ->leftJoin('cliente', 'pedidomaterial.nombreSucursal', '=', 'cliente.nombre')
        ->leftJoin('supervisoras', 'pedidomaterial.supervisora_id', '=', 'supervisoras.id')
        ->select(
            'pedidomaterial.nombreSucursal',
            'cliente.montoP',
            'supervisoras.nombre as supervisora_nombre'
        )
        ->first();


//------------------------------------------------------------------------


        // Consulta para materiales adicionales
        $materiales_adicionales_detalle = PedidoMaterial::where('estado', 'CERRADO')
            ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
            ->whereYear('fecha', $año)
            ->where('pedidomaterial.nombreSucursal', $cliente_nombre)
            ->leftJoin('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
            ->select(
                'pedidomaterial.mes',
                'materiales_adicionales.nombre as nombre_material',
                DB::raw('SUM(pedido_material_add.cantidad) as cantidad_total'),
                DB::raw('MAX(materiales_adicionales.monto) as costo_unitario'), // Asumiendo que el campo se llama 'monto'
                DB::raw('SUM(pedido_material_add.cantidad * materiales_adicionales.monto) as monto_total')
            )
            ->whereNotNull('materiales_adicionales.nombre')
            ->groupBy('pedidomaterial.mes', 'materiales_adicionales.nombre')
            ->orderBy('materiales_adicionales.nombre')
            ->orderByRaw("FIELD(pedidomaterial.mes, '" . implode("','", array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1)) . "')")
            ->get();

        // Procesar materiales adicionales para la vista
        $materiales_adicionales_organizados = [];

        foreach ($materiales_adicionales_detalle as $item) {
            $material = $item->nombre_material;
            $mes = $item->mes;
            
            if (!isset($materiales_adicionales_organizados[$material])) {
                $materiales_adicionales_organizados[$material] = [
                    'nombre' => $material,
                    'meses' => []
                ];
            }
            
            // Inicializar todos los meses en el rango
            foreach ($meses_rango as $nombre_mes) {
                if (!isset($materiales_adicionales_organizados[$material]['meses'][$nombre_mes])) {
                    $materiales_adicionales_organizados[$material]['meses'][$nombre_mes] = [
                        'cantidad' => 0,
                        'costo' => 0,
                        'total' => 0
                    ];
                }
            }
            
            // Asignar valores del mes actual
            $materiales_adicionales_organizados[$material]['meses'][$mes] = [
                'cantidad' => $item->cantidad_total,
                'costo' => $item->costo_unitario,
                'total' => $item->monto_total
            ];
        }



//-----------------------------------------------------------------------
    $utensilios_detalle = PedidoMaterial::where('estado', 'CERRADO')
    ->whereIn('mes', array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1))
    ->whereYear('fecha', $año)
    ->where('pedidomaterial.nombreSucursal', $cliente_nombre)
    ->leftJoin('pedido_utensilio_add', 'pedido_utensilio_add.pedido_material_id', '=', 'pedidomaterial.id')
    ->leftJoin('utensilios', 'utensilios.id', '=', 'pedido_utensilio_add.utensilio_id')
    ->select(
        'pedidomaterial.mes',
        'utensilios.nombre as nombre_utensilio',
        DB::raw('SUM(pedido_utensilio_add.cantidad) as cantidad_total'),
        DB::raw('MAX(utensilios.monto) as costo_unitario'), // O AVG() si hay diferentes precios
        DB::raw('SUM(pedido_utensilio_add.cantidad * utensilios.monto) as monto_total')
    )
    ->whereNotNull('utensilios.nombre')
    ->groupBy('pedidomaterial.mes', 'utensilios.nombre')
    ->orderBy('utensilios.nombre')
    ->orderByRaw("FIELD(pedidomaterial.mes, '" . implode("','", array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1)) . "')")
    ->get();


    // Procesar utensilios para la vista
    $utensilios_organizados = [];
    $meses_rango = array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1);

    foreach ($utensilios_detalle as $item) {
        $utensilio = $item->nombre_utensilio;
        $mes = $item->mes;
        
        if (!isset($utensilios_organizados[$utensilio])) {
            $utensilios_organizados[$utensilio] = [
                'nombre' => $utensilio,
                'meses' => []
            ];
        }
        
        // Inicializar todos los meses en el rango
        foreach ($meses_rango as $nombre_mes) {
            if (!isset($utensilios_organizados[$utensilio]['meses'][$nombre_mes])) {
                $utensilios_organizados[$utensilio]['meses'][$nombre_mes] = [
                    'cantidad' => 0,
                    'costo' => 0,
                    'total' => 0
                ];
            }
        }
        
        // Asignar valores del mes actual
        $utensilios_organizados[$utensilio]['meses'][$mes] = [
            'cantidad' => $item->cantidad_total,
            'costo' => $item->costo_unitario,
            'total' => $item->monto_total
        ];
    }


//----------------------------------------------------------------------


    // En tu controlador, define la lista de insumos higiénicos
    $insumos_higienicos = [
           'JABON LIQUIDO AVAL',
           'JABON LIQUIDO LIZ',
           'JABON LIQUIDO NATURESSA',
           'JABON LIQUIDO OZONO',
           'PAPEL HIGIENICO DH CLASSIC CELESTE 25M',
           'PAPEL HIGIENICO JUMBO H/D 8X250',
           'PAPEL HIGIENICO JUMBO H/S 8X500',
           'PAPEL HIGIENICO JUMBO NACIONAL H/D 4X250',
           'PAPEL HIGIENICO JUMBO NACIONAL H/S 4X500',
           'PAPEL HIGIENICO PH JUMBO BLANCO HD 4X250M TORK',
           'PAPEL HIGIENICO PH JUMBO BLANCO HS 4X550M TORK',
           'PAPEL HIGIENICO ROLLO 8X250 DOBLE HOJA CELULOS',
           'PAPEL HIGIENICO SCOTT GOLD 2PLY',
           'PAPEL TOALLA 6X200 BENEFIT',
           'PAPEL TOALLA DE MANOS TORK H/S 2X200MT',
           'PAPEL TOALLA INTERFOLIADA 10X200',
           'PAPEL TOALLA MULTIF AIRFLEX KLEENEX 18X150',
           'PAPEL TOALLA MULTIUSO P/COCINA HOGAR',
           'PAPEL TOALLA MULTIUSOS P/COCINA NACIONAL',
           'PAPEL TOALLA P/MANO 2X200 NACIONAL',
           'PAPEL TOALLA SCOTT 4X200MTS',
           'PASTILLA DE BANO',
           'PASTILLA PARA TANQUE'
    ];

    // También puedes usar una comparación parcial si los nombres no son exactos
    $patrones_higienicos = [
        //'ALCOHOL',
        //'AMBIENTADOR',
        //'BOLSA',
        //'DESENGRASANTE',
        //'DETERGENTE',
        'JABON',
        //'LAVANDINA',
        //'LAVAVAJILLA',
        //'LIMPIA VIDRIO',
        //'LIMPIADOR SANITARIO',
        //'MULTIUSO',
        //'SILICONA',
        //'TOALLA',
        'PAPEL HIGIENICO',
        //'CLORO',
        //'DESINFECTANTE',
        //'GUANTES',
        'PASTILLA'
    ];



    // Separar insumos higiénicos de otros insumos
    $insumos_higienicos_organizados = [];
    $insumos_a_eliminar = []; // Array para guardar qué eliminar

    foreach ($insumos_organizados as $articulo => $datos) {
        $articulo_nombre = $datos['articulo'];
        $es_higienico = false;
        
        // Verificar si el artículo está en la lista de higiénicos (comparación exacta)
        if (in_array($articulo_nombre, $insumos_higienicos)) {
            $es_higienico = true;
        } 
        // O verificar por patrones (comparación parcial)
        else {
            foreach ($patrones_higienicos as $patron) {
                if (stripos($articulo_nombre, $patron) !== false) {
                    $es_higienico = true;
                    break;
                }
            }
        }
        
        // Separar en la lista correspondiente
        if ($es_higienico) {
            $insumos_higienicos_organizados[$articulo] = $datos;
            $insumos_a_eliminar[] = $articulo; // Marcar para eliminar
        }
    }

    // ELIMINAR los higiénicos de $insumos_organizados
    foreach ($insumos_a_eliminar as $articulo) {
        unset($insumos_organizados[$articulo]);
    }

    // Ahora $insumos_organizados solo tiene insumos NO higiénicos
    // Y $insumos_higienicos_organizados tiene solo higiénicos


    return view('operaciones.porclientes', compact(
        'mesActual', 
        'añoActual', 
        'clientes', 
        'insumos_higienicos_organizados',  // Insumos higiénicos
        'insumos_organizados',    // Datos de insumos
        'utensilios_organizados', // Datos de utensilios
        'materiales_adicionales_organizados', // Materiales adicionales
        'insumos_organizados',
        'meses_rango',
        'mes_inicio_nombre',
        'mes_fin_nombre',
        'cliente_nombre',
        'info_cliente'
    ));

    }

    public function porclientes(Request $request)
    {
        $mesActual = date('m');
        $añoActual = date('Y');
        $clientes = Cliente::orderBy('nombre')->get();
        $pedidos = [];
        $info_cliente = [];
        $meses_rango = [];
        $insumos_organizados = [];
        $mes_inicio_nombre = "";
        $mes_fin_nombre = "";
        $cliente_nombre = "";
        $utensilios_organizados = [];
        $insumos_higienicos_organizados = [];
        $materiales_adicionales_organizados = [];

        return view('operaciones.porclientes', compact('mesActual', 'añoActual','clientes', 'pedidos', 'info_cliente', 'meses_rango', 'insumos_organizados', 'mes_inicio_nombre', 'mes_fin_nombre', 'cliente_nombre', 'utensilios_organizados', 'insumos_higienicos_organizados', 'materiales_adicionales_organizados'));
    }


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
                        DB::raw('SUM(insumos.pedidoextra * insumo.monto) as total_insumos') // Total de insumos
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
