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

             // Verificar si ya existe un pedido de material para este cliente en el mes seleccionado
            $pedidoExistente = PedidoMaterial::where('nombreSucursal', $cliente->nombre)
                                             ->where('mes', $this->mes) // Usar el mes seleccionado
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
