<?php

namespace App\Imports;

use App\Models\MaterialAdicional;
use App\Models\Utensilio;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Session;

class UtensiliosImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
        // Inicializar una lista para almacenar los utensilios creados
        $utensiliosCreados = Session::get('utensiliosCreados', []);
        
        // Validar si la columna 'nombre' tiene un valor
        if (isset($row['nombre']) && !empty($row['nombre'])) {
            $nombre = $row['nombre'];  // Capturar el valor del nombre
            $unidad = $row['unidad'] ?? 'N/A'; // Asignar 'N/A' si el campo 'unidad' está vacío
            $monto = $row['monto'] ?? 0;      // Asignar 0 si el campo 'monto' está vacío

            // Consultar si el utensilio ya existe por el atributo 'nombre'
            $utensilio = Utensilio::where('nombre', $nombre)->first();

            if ($utensilio) {
                // Si existe, actualizar el campo 'monto' y, opcionalmente, 'unidad'
                $utensilio->unidad = $unidad; // Si también se debe actualizar
                $utensilio->monto = $monto;
                $utensilio->save(); // Guardar los cambios
            } else {
                // Si no existe, crear un nuevo registro en la tabla
                $nuevoUtensilio = new Utensilio([
                    'nombre' => $nombre,
                    'unidad' => $unidad,
                    'monto'  => $monto,
                ]);
                $nuevoUtensilio->save();

                // Agregar el utensilio a la lista de utensilios creados
                $utensiliosCreados[] = $nombre;
                Session::put('utensiliosCreados', $utensiliosCreados);
            }
        }

        // Retornar null para que no se inserte automáticamente en la base de datos
        return null;
    }
}
