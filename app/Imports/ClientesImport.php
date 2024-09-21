<?php

namespace App\Imports;

use App\Models\Cliente;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ClientesImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Validar si la columna 'contrato' tiene un valor
        if (isset($row['contrato']) && !empty($row['contrato'])) {
            $nombreContrato = $row['contrato'];

            // Validar si el contrato ya existe
            if (!Cliente::where('nombre', $nombreContrato)->exists()) {
                // Si no existe, creamos un nuevo cliente
                return new Cliente([
                    'nombre' => $nombreContrato
                ]);
            }
        }

        // Si el contrato está vacío o ya existe, no hacemos nada
        return null;
    }
}
