<?php

namespace App\Imports;

use App\Models\PedidoMaterial;
use Maatwebsite\Excel\Concerns\ToModel;

use App\Models\Insumos;
use App\Models\Cliente;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PedidosImport implements ToCollection, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new PedidoMaterial([
            //
        ]);
    }

    protected $mes;

    public function __construct($mes)
    {
        $this->mes = $mes;
    }


public function collection(Collection $rows)
{
    // Obtener todos los clientes de una sola vez
    $nombresClientes = $rows->pluck('contrato')->unique()->toArray();
    $clientes = Cliente::whereIn('nombre', $nombresClientes)->get()->keyBy('nombre');
    
    // Obtener todos los pedidos existentes de una sola vez
    $pedidosExistentes = PedidoMaterial::whereIn('nombreSucursal', $nombresClientes)
        ->where('mes', $this->mes)
        ->whereYear('fecha', date('Y'))
        ->get()
        ->keyBy('nombreSucursal');
    
    $clientesNoEncontrados = [];
    $nuevosPedidos = []; // Pedidos a crear
    $pedidosActualizados = []; // Para mantener referencia
    
    // PRIMERA PASADA: Crear/identificar todos los pedidos
    foreach ($rows as $row) {
        $nombreCliente = $row['contrato'];
        
        if (!isset($clientes[$nombreCliente])) {
            if (!in_array($nombreCliente, $clientesNoEncontrados)) {
                $clientesNoEncontrados[] = $nombreCliente;
            }
            continue;
        }

        $cliente = $clientes[$nombreCliente];

        // Si no existe pedido, crear uno nuevo
        if (!isset($pedidosExistentes[$nombreCliente])) {
            $pedidoMaterial = new PedidoMaterial();
            $pedidoMaterial->nombreSucursal = $cliente->nombre;
            $pedidoMaterial->nombreSupervisora = 'Supervisora';
            $pedidoMaterial->mes = $this->mes;
            $pedidoMaterial->firma = 'Firma';
            $pedidoMaterial->fecha = now();
            $pedidoMaterial->estado = 'NUEVO';
            
            $nuevosPedidos[] = $pedidoMaterial;
            $pedidosExistentes[$nombreCliente] = $pedidoMaterial;
        }
    }

    // GUARDAR TODOS LOS PEDIDOS NUEVOS (así obtienen ID)
    foreach ($nuevosPedidos as $pedido) {
        $pedido->save();
    }

    // SEGUNDA PASADA: Crear los insumos (ahora los pedidos tienen ID)
    $nuevosInsumos = [];
    $insumosExistentes = [];
    
    // Obtener insumos existentes para todos los pedidos
    $pedidosIds = PedidoMaterial::whereIn('nombreSucursal', $nombresClientes)
        ->where('mes', $this->mes)
        ->whereYear('fecha', date('Y'))
        ->pluck('id')
        ->toArray();
    
    if (!empty($pedidosIds)) {
        $insumosExistentes = Insumos::whereIn('pedido', $pedidosIds)
            ->get()
            ->groupBy('pedido')
            ->map(function($items) {
                return $items->pluck('articulo')->toArray();
            })
            ->toArray();
    }

    foreach ($rows as $row) {
        $nombreCliente = $row['contrato'];
        
        if (!isset($clientes[$nombreCliente])) {
            continue;
        }

        $pedidoMaterial = $pedidosExistentes[$nombreCliente];
        
        // Verificar si el insumo ya existe
        $pedidoId = $pedidoMaterial->id;
        $articulo = $row['producto'];
        
        $insumoExiste = isset($insumosExistentes[$pedidoId]) && 
                        in_array($articulo, $insumosExistentes[$pedidoId]);
        
        if (!$insumoExiste) {
            $insumo = new Insumos();
            $insumo->articulo = $articulo;
            $insumo->cantidad = $row['cantidad'];
            $insumo->unidad = 'unidad';
            $insumo->pedido = $pedidoId; // AHORA TIENE EL ID CORRECTO
            $nuevosInsumos[] = $insumo;
        }
    }

    // Guardar todos los insumos nuevos en lote
    if (!empty($nuevosInsumos)) {
        // Opción 1: Guardar uno por uno (más seguro)
        foreach ($nuevosInsumos as $insumo) {
            $insumo->save();
        }
        
        // Opción 2: Insert en lote (más rápido)
        /*
        $insumosData = [];
        foreach ($nuevosInsumos as $insumo) {
            $insumosData[] = [
                'articulo' => $insumo->articulo,
                'cantidad' => $insumo->cantidad,
                'unidad' => $insumo->unidad,
                'pedido' => $insumo->pedido,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        Insumos::insert($insumosData);
        */
    }

    // Manejar clientes no encontrados
    if (!empty($clientesNoEncontrados)) {
        session()->flash('clientes_no_encontrados', $clientesNoEncontrados);
        return redirect()->back()->with('clientes_no_encontrados', $clientesNoEncontrados);
    }
    
    return redirect()->back()->with('success', 'Pedidos cargados exitosamente.');
}


    public function collection_oldd(Collection $rows)
    {

        // Aumentar tiempo de ejecución y memoria
        set_time_limit(300); // 5 minutos
        ini_set('memory_limit', '512M');
        
        $clientesNoEncontrados = [];
        $pedidoMaterial = null;

        foreach ($rows as $row) {
            // Buscar el cliente por su nombre (contrato)
            $cliente = Cliente::where('nombre', $row['contrato'])->first();

            if (!$cliente) {
                // Agregar el cliente no encontrado al array si no está ya presente
                if (!in_array($row['contrato'], $clientesNoEncontrados)) {
                    $clientesNoEncontrados[] = $row['contrato'];
                }
                continue; // Si el cliente no existe, continuar con la siguiente fila
            }


/*
             // Verificar si ya existe un pedido de material para este cliente en el mes seleccionado
            $pedidoExistente = PedidoMaterial::where('nombreSucursal', $cliente->nombre)
                                             ->where('mes', $this->mes) // Usar el mes seleccionado
                                             ->first();*/

            $pedidoExistente = PedidoMaterial::where('nombreSucursal', $cliente->nombre)
                                 ->where('mes', $this->mes)
                                 ->whereYear('fecha', date('Y')) // Año actual
                                 ->first();
            
            if (!$pedidoExistente) {
                // Crear un nuevo pedido de material para este cliente
                $pedidoMaterial = new PedidoMaterial();
                $pedidoMaterial->nombreSucursal = $cliente->nombre;
                $pedidoMaterial->nombreSupervisora = 'Supervisora'; // Ajusta esto según tu lógica
                $pedidoMaterial->mes = $this->mes; // Usar el mes seleccionado
                $pedidoMaterial->firma = 'Firma'; // Ajusta esto según tu lógica
                $pedidoMaterial->fecha = now();
                $pedidoMaterial->estado = 'NUEVO';
                $pedidoMaterial->save();

                // Almacenar el pedido material creado en el array
                $pedidosMateriales[$cliente->id] = $pedidoMaterial;
            } else {
                // Usar el pedido de material existente para el cliente
                $pedidosMateriales[$cliente->id] = $pedidoExistente;
            }

            // Asegurarse de que el pedidoMaterial esté definido antes de usarlo
            if (isset($pedidosMateriales[$cliente->id])) {
                $pedidoMaterial = $pedidosMateriales[$cliente->id];

                 // Verificar si el insumo ya existe para este pedido de material
                $insumoExistente = Insumos::where('pedido', $pedidoMaterial->id)
                                          ->where('articulo', $row['producto'])
                                          ->first();
                
                if (!$insumoExistente) {
                    // Crear el insumo asociado si no existe
                    $insumo = new Insumos();
                    $insumo->articulo = $row['producto'];
                    $insumo->cantidad = $row['cantidad'];
                    $insumo->unidad = 'unidad'; // Ajusta esto según tu lógica
                    $insumo->pedido = $pedidoMaterial->id;
                    $insumo->save();
                }
            }
        }

        // Si hay clientes no encontrados, almacenarlos en la sesión y redirigir
        if (!empty($clientesNoEncontrados)) {
            return redirect()->back()->with('clientes_no_encontrados', $clientesNoEncontrados);
        }
        return redirect()->back()->with('success', 'Pedidos cargados exitosamente.');

    }
}
