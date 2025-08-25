<?php

namespace App\Imports;

use App\Models\Cliente;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Session;

class PresupuestoImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Inicializar una lista para almacenar los contratos no encontrados
        $contratosNoEncontrados = Session::get('contratosNoEncontrados', []);

        // Validar si la columna 'contrato' tiene un valor
        if (isset($row['contrato']) && !empty($row['contrato'])) {
            $nombreContrato = $row['contrato'];
            $monto = $row['monto'];

            // Buscar el contrato en la tabla Cliente
            $cliente = Cliente::where('nombre', $nombreContrato)->first();

            if ($cliente) {
                // Si el contrato existe, actualizar el campo 'montoP'
                $cliente->montoP = $monto;
                $cliente->save(); // Guardar los cambios
            } else {
                // Si el contrato no existe, agregarlo a la lista
                if (!in_array($nombreContrato, $contratosNoEncontrados)) {
                    $contratosNoEncontrados[] = $nombreContrato;
                    Session::put('contratosNoEncontrados', $contratosNoEncontrados);
                }
            }
        }

        return null;
    }
}
