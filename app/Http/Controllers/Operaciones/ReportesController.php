<?php

namespace App\Http\Controllers\Operaciones;

use App\Http\Controllers\Controller;
use App\Exports\InformeFinalExport;
use App\Models\Cliente;
use App\Models\PedidoMaterial;
use Illuminate\Http\Request;
use DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportesController extends Controller
{
    private const MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    private function reportPeriod(Request $request): array
    {
        $validated = $request->validate([
            'mes_inicio' => ['required', 'integer', 'between:1,12'],
            'mes_fin' => ['required', 'integer', 'between:1,12'],
            'año' => ['required', 'integer', 'between:1900,2100'],
        ]);

        $mesInicio = (int) $validated['mes_inicio'];
        $mesFin = (int) $validated['mes_fin'];

        if ($mesInicio > $mesFin) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'mes_fin' => 'El mes final debe ser igual o posterior al mes inicial.',
            ]);
        }

        return $this->makeReportPeriod($mesInicio, $mesFin, (int) $validated['año']);
    }

    private function reportMonth(Request $request): array
    {
        $validated = $request->validate([
            'mes' => ['required', 'integer', 'between:1,12'],
            'año' => ['required', 'integer', 'between:1900,2100'],
        ]);

        return $this->makeMonthlyPeriod((int) $validated['mes'], (int) $validated['año']);
    }

    private function defaultReportPeriod(): array
    {
        $mes = (int) date('n');

        return $this->makeReportPeriod($mes, $mes, (int) date('Y'));
    }

    private function defaultMonthlyPeriod(): array
    {
        return $this->makeMonthlyPeriod((int) date('n'), (int) date('Y'));
    }

    private function makeReportPeriod(int $mesInicio, int $mesFin, int $anio): array
    {
        return [
            'meses' => self::MESES,
            'mesInicio' => $mesInicio,
            'mesFin' => $mesFin,
            'anio' => $anio,
            'periodo' => self::MESES[$mesInicio] . ' - ' . self::MESES[$mesFin] . ' ' . $anio,
            'mesesRango' => array_slice(
                array_values(self::MESES),
                $mesInicio - 1,
                $mesFin - $mesInicio + 1
            ),
        ];
    }

    private function makeMonthlyPeriod(int $mes, int $anio): array
    {
        return [
            'meses' => self::MESES,
            'mesSeleccionado' => $mes,
            'mesNombre' => self::MESES[$mes],
            'anio' => $anio,
            'periodo' => self::MESES[$mes] . ' ' . $anio,
        ];
    }

    private function closedOrdersForMonth(array $period)
    {
        return DB::table('pedidomaterial as pedido')
            ->where('pedido.estado', 'CERRADO')
            ->where('pedido.mes', $period['mesNombre'])
            ->whereYear('pedido.fecha', $period['anio']);
    }

    private function monthOrder(array $monthNames): array
    {
        $cases = [];
        $bindings = [];

        foreach ($monthNames as $order => $monthName) {
            $cases[] = 'WHEN ? THEN ?';
            $bindings[] = $monthName;
            $bindings[] = $order;
        }

        return [
            'CASE pedidomaterial.mes ' . implode(' ', $cases) . ' ELSE ' . count($monthNames) . ' END',
            $bindings,
        ];
    }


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
        $meses_rango = array_slice($meses, $mes_inicio - 1, $mes_fin - $mes_inicio + 1);
        [$monthOrderSql, $monthOrderBindings] = $this->monthOrder($meses_rango);


    // Consulta para obtener insumos agrupados por artículo y mes
    $insumos_detalle = PedidoMaterial::where('estado', 'CERRADO')
    ->whereIn('pedidomaterial.mes', $meses_rango)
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
    ->orderByRaw($monthOrderSql, $monthOrderBindings)
    ->get();

    // Procesar los datos para la vista
    $insumos_organizados = [];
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
        ->whereIn('pedidomaterial.mes', $meses_rango)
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
            ->whereIn('pedidomaterial.mes', $meses_rango)
            ->whereYear('fecha', $año)
            ->where('pedidomaterial.nombreSucursal', $cliente_nombre)
            ->leftJoin('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
            ->leftJoin('materiales_adicionales_montos as tarifa', function ($join) use ($año) {
                $join->on('tarifa.material_adicional_id', '=', 'materiales_adicionales.id')
                    ->on('tarifa.mes', '=', 'pedidomaterial.mes')
                    ->where('tarifa.anio', '=', $año);
            })
            ->select(
                'pedidomaterial.mes',
                'materiales_adicionales.nombre as nombre_material',
                DB::raw('SUM(pedido_material_add.cantidad) as cantidad_total'),
                DB::raw('MAX(COALESCE(tarifa.monto, materiales_adicionales.monto)) as costo_unitario'),
                DB::raw('SUM(pedido_material_add.cantidad * COALESCE(tarifa.monto, materiales_adicionales.monto)) as monto_total')
            )
            ->whereNotNull('materiales_adicionales.nombre')
            ->groupBy('pedidomaterial.mes', 'materiales_adicionales.nombre')
            ->orderBy('materiales_adicionales.nombre')
            ->orderByRaw($monthOrderSql, $monthOrderBindings)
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
    ->whereIn('pedidomaterial.mes', $meses_rango)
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
    ->orderByRaw($monthOrderSql, $monthOrderBindings)
    ->get();


    // Procesar utensilios para la vista
    $utensilios_organizados = [];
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


    public function materialadicargar(Request $request)
    {
        $period = $this->reportPeriod($request);
        $base = DB::table('pedidomaterial')
            ->where('pedidomaterial.estado', 'CERRADO')
            ->whereIn('pedidomaterial.mes', $period['mesesRango'])
            ->whereYear('pedidomaterial.fecha', $period['anio']);

        $materiales = (clone $base)
            ->join('pedido_material_add', 'pedido_material_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('materiales_adicionales', 'materiales_adicionales.id', '=', 'pedido_material_add.material_adicional_id')
            ->selectRaw("
                pedidomaterial.nombreSucursal AS nombreSucursal,
                pedidomaterial.mes AS mes,
                pedidomaterial.fecha AS fecha,
                materiales_adicionales.nombre AS nombreMaterial,
                pedido_material_add.cantidad AS cantidadMaterial,
                pedido_material_add.observacion AS observacionMaterial,
                NULL AS nombreUtensilio,
                NULL AS cantidadUtensilio,
                NULL AS observacionUtensilio
            ");

        $utensilios = (clone $base)
            ->join('pedido_utensilio_add', 'pedido_utensilio_add.pedido_material_id', '=', 'pedidomaterial.id')
            ->leftJoin('utensilios', 'utensilios.id', '=', 'pedido_utensilio_add.utensilio_id')
            ->selectRaw("
                pedidomaterial.nombreSucursal AS nombreSucursal,
                pedidomaterial.mes AS mes,
                pedidomaterial.fecha AS fecha,
                NULL AS nombreMaterial,
                NULL AS cantidadMaterial,
                NULL AS observacionMaterial,
                utensilios.nombre AS nombreUtensilio,
                pedido_utensilio_add.cantidad AS cantidadUtensilio,
                pedido_utensilio_add.observacion AS observacionUtensilio
            ");

        $pedidos = DB::query()
            ->fromSub($materiales->unionAll($utensilios), 'reporte')
            ->orderBy('nombreSucursal')
            ->orderBy('fecha')
            ->orderBy('nombreMaterial')
            ->orderBy('nombreUtensilio')
            ->get();

        return view('operaciones.materialadi', array_merge($period, ['pedidos' => $pedidos]));
    }

    public function materialadi()
    {
        return view('operaciones.materialadi', array_merge(
            $this->defaultReportPeriod(),
            ['pedidos' => collect()]
        ));
    }

    public function pedidodemcargar(Request $request)
    {
        $period = $this->reportPeriod($request);
        $pedidos = DB::table('pedidomaterial')
            ->where('pedidomaterial.estado', 'CERRADO')
            ->whereIn('pedidomaterial.mes', $period['mesesRango'])
            ->whereYear('pedidomaterial.fecha', $period['anio'])
            ->join('insumos', 'insumos.pedido', '=', 'pedidomaterial.id')
            ->leftJoin('supervisoras', 'supervisoras.id', '=', 'pedidomaterial.supervisora_id')
            ->select(
                'pedidomaterial.nombreSucursal',
                'pedidomaterial.mes',
                'pedidomaterial.fecha',
                'insumos.articulo',
                'insumos.cantidad',
                'supervisoras.nombre as supervisora',
                'insumos.pedidoextra',
                'insumos.observacion'
            )
            ->orderBy('pedidomaterial.nombreSucursal')
            ->orderBy('pedidomaterial.fecha')
            ->orderBy('insumos.articulo')
            ->get();

        return view('operaciones.pedidodem', array_merge($period, ['pedidos' => $pedidos]));
    }

    public function pedidodem()
    {
        return view('operaciones.pedidodem', array_merge(
            $this->defaultReportPeriod(),
            ['pedidos' => collect()]
        ));
    }

    public function informeFinal()
    {
        return view('operaciones.informefinal', array_merge(
            $this->defaultMonthlyPeriod(),
            [
                'informeGenerado' => false,
                'resumen' => collect(),
                'pedidoMaterial' => collect(),
                'materialesAdicionales' => collect(),
            ]
        ));
    }

    public function informeFinalCargar(Request $request)
    {
        $period = $this->reportMonth($request);

        return view('operaciones.informefinal', array_merge($period, [
            'informeGenerado' => true,
        ], $this->informeFinalData($period)));
    }

    public function informeFinalExportar(Request $request)
    {
        $period = $this->reportMonth($request);
        $data = $this->informeFinalData($period);
        $export = new InformeFinalExport(
            $period['periodo'],
            $data['resumen'],
            $data['pedidoMaterial'],
            $data['materialesAdicionales']
        );
        $filename = 'informe-final-analisis-' . $period['mesSeleccionado'] . '-' . $period['anio'] . '.xlsx';

        return Excel::download($export, $filename);
    }

    private function informeFinalData(array $period): array
    {
        $pedidoTotales = $this->closedOrdersForMonth($period)
            ->leftJoin('insumos as detalle', 'detalle.pedido', '=', 'pedido.id')
            ->leftJoin('insumo as articulo', 'articulo.nombre', '=', 'detalle.articulo')
            ->select('pedido.nombreSucursal')
            ->selectRaw(
                'COALESCE(SUM(COALESCE(detalle.pedidoextra, 0) * COALESCE(articulo.monto, 0)), 0) AS total_pedido'
            )
            ->groupBy('pedido.nombreSucursal');

        $adicionalesTotales = $this->closedOrdersForMonth($period)
            ->join('pedido_material_add as detalle', 'detalle.pedido_material_id', '=', 'pedido.id')
            ->leftJoin('materiales_adicionales as articulo', 'articulo.id', '=', 'detalle.material_adicional_id')
            ->leftJoin('materiales_adicionales_montos as tarifa', function ($join) use ($period) {
                $join->on('tarifa.material_adicional_id', '=', 'articulo.id')
                    ->on('tarifa.mes', '=', 'pedido.mes')
                    ->where('tarifa.anio', '=', $period['anio']);
            })
            ->select('pedido.nombreSucursal')
            ->selectRaw(
                'COALESCE(SUM(COALESCE(detalle.cantidad, 0) * COALESCE(tarifa.monto, articulo.monto, 0)), 0) AS total_adicional'
            )
            ->groupBy('pedido.nombreSucursal');

        $resumen = DB::table('cliente')
            ->leftJoinSub($pedidoTotales, 'pedido_mes', function ($join) {
                $join->on('pedido_mes.nombreSucursal', '=', 'cliente.nombre');
            })
            ->leftJoinSub($adicionalesTotales, 'adicional_mes', function ($join) {
                $join->on('adicional_mes.nombreSucursal', '=', 'cliente.nombre');
            })
            ->select('cliente.nombre as contrato')
            ->selectRaw('COALESCE(cliente.montoP, 0) AS presupuesto')
            ->selectRaw('COALESCE(pedido_mes.total_pedido, 0) AS pedido')
            ->selectRaw('COALESCE(adicional_mes.total_adicional, 0) AS adicional')
            ->selectRaw(
                'COALESCE(pedido_mes.total_pedido, 0) + COALESCE(adicional_mes.total_adicional, 0) AS pedido_total'
            )
            ->selectRaw(
                'COALESCE(cliente.montoP, 0) - COALESCE(pedido_mes.total_pedido, 0) - COALESCE(adicional_mes.total_adicional, 0) AS monto_diferencia'
            )
            ->selectRaw(
                'CASE WHEN COALESCE(pedido_mes.total_pedido, 0) + COALESCE(adicional_mes.total_adicional, 0) > COALESCE(cliente.montoP, 0) THEN 1 ELSE 0 END AS excedido'
            )
            ->orderBy('cliente.nombre')
            ->get();

        $pedidoMaterial = $this->closedOrdersForMonth($period)
            ->join('insumos as detalle', 'detalle.pedido', '=', 'pedido.id')
            ->leftJoin('insumo as articulo', 'articulo.nombre', '=', 'detalle.articulo')
            ->select(
                'pedido.nombreSucursal as contrato',
                'detalle.articulo as producto',
                'detalle.cantidad',
                'detalle.pedidoextra',
                'detalle.observacion'
            )
            ->selectRaw('COALESCE(articulo.monto, 0) AS precio_unitario')
            ->selectRaw(
                'COALESCE(detalle.pedidoextra, 0) * COALESCE(articulo.monto, 0) AS costo_total'
            )
            ->orderBy('pedido.nombreSucursal')
            ->orderBy('detalle.articulo')
            ->get();

        $materialesAdicionales = $this->closedOrdersForMonth($period)
            ->join('pedido_material_add as detalle', 'detalle.pedido_material_id', '=', 'pedido.id')
            ->leftJoin('materiales_adicionales as articulo', 'articulo.id', '=', 'detalle.material_adicional_id')
            ->leftJoin('materiales_adicionales_montos as tarifa', function ($join) use ($period) {
                $join->on('tarifa.material_adicional_id', '=', 'articulo.id')
                    ->on('tarifa.mes', '=', 'pedido.mes')
                    ->where('tarifa.anio', '=', $period['anio']);
            })
            ->select(
                'pedido.nombreSucursal as contrato',
                'articulo.nombre as producto',
                'detalle.cantidad',
                'detalle.observacion'
            )
            ->selectRaw('COALESCE(tarifa.monto, articulo.monto, 0) AS precio_unitario')
            ->selectRaw(
                'COALESCE(detalle.cantidad, 0) * COALESCE(tarifa.monto, articulo.monto, 0) AS costo_total'
            )
            ->orderBy('pedido.nombreSucursal')
            ->orderBy('articulo.nombre')
            ->get();

        return [
            'resumen' => $resumen,
            'pedidoMaterial' => $pedidoMaterial,
            'materialesAdicionales' => $materialesAdicionales,
        ];
    }


    public function controldeccargar(Request $request)
    {
        $period = $this->reportPeriod($request);
        $gastos = DB::table('pedidomaterial as pedido')
            ->where('pedido.estado', 'CERRADO')
            ->whereIn('pedido.mes', $period['mesesRango'])
            ->whereYear('pedido.fecha', $period['anio'])
            ->leftJoin('insumos as detalle', 'detalle.pedido', '=', 'pedido.id')
            ->leftJoin('insumo as articulo', 'articulo.nombre', '=', 'detalle.articulo')
            ->select('pedido.nombreSucursal', 'pedido.supervisora_id')
            ->selectRaw('COALESCE(SUM(COALESCE(detalle.pedidoextra, 0) * COALESCE(articulo.monto, 0)), 0) AS total_insumos')
            ->groupBy('pedido.nombreSucursal', 'pedido.supervisora_id');

        $pedidos = DB::query()
            ->fromSub($gastos, 'gastos')
            ->leftJoin('cliente', 'cliente.nombre', '=', 'gastos.nombreSucursal')
            ->leftJoin('supervisoras', 'supervisoras.id', '=', 'gastos.supervisora_id')
            ->select(
                'gastos.nombreSucursal',
                DB::raw('COALESCE(cliente.montoP, 0) AS montoP'),
                'supervisoras.nombre',
                'gastos.total_insumos'
            )
            ->groupBy('gastos.nombreSucursal', 'cliente.montoP', 'supervisoras.nombre', 'gastos.total_insumos')
            ->orderBy('gastos.nombreSucursal')
            ->get();

        return view('operaciones.controldec', array_merge($period, ['pedidos' => $pedidos]));
    }

    public function controldec()
    {
        return view('operaciones.controldec', array_merge(
            $this->defaultReportPeriod(),
            ['pedidos' => collect()]
        ));
    }
}
