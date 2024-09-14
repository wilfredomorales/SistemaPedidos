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
        // Validar si el contrato ya existe
        $nombreContrato = $row['contrato']; // Asumiendo que el encabezado en el archivo Excel es "contrato"

        if (!Cliente::where('nombre', $nombreContrato)->exists()) {
            // Si no existe, creamos un nuevo cliente
            return new Cliente([
                'nombre' => $nombreContrato
            ]);
        }
        
        // Si el contrato ya existe, no hacemos nada (omitimos la creación)
        return null;
    }
}
