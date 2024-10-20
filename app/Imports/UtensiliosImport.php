<?php

namespace App\Imports;

use App\Models\MaterialAdicional;
use App\Models\Utensilio;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UtensiliosImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
     public function model(array $row)
    {
        // Validar si la columna 'nombre' tiene un valor
        if (isset($row['nombre']) && !empty($row['nombre'])) {
            return new Utensilio([
                'nombre' => $row['nombre'],
                'unidad' => $row['unidad'] ?? 'N/A',  // Asignar 'N/A' si el campo 'unidad' está vacío
                'monto'  => $row['monto'] ?? 0,       // Asignar 0 si el campo 'monto' está vacío
            ]);
        }

        // Si el campo 'nombre' está vacío, no hacemos nada
        return null;
    }
}
