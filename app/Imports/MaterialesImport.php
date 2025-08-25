<?php

namespace App\Imports;

use App\Models\MaterialAdicional;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Session;

class MaterialesImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
        // Inicializar una lista para almacenar los materiales creados
        $materialesCreados = Session::get('materialesCreados', []);

        // Validar si la columna 'codigo' tiene un valor
        if (isset($row['codigo']) && !empty($row['codigo'])) {
            $codigo = $row['codigo'];  // Capturar el valor del código
            $articulo = $row['articulo'] ?? 'Desconocido'; // Asignar 'Desconocido' si el campo 'articulo' está vacío
            $unidad = $row['unidad'] ?? 'N/A';            // Asignar 'N/A' si el campo 'unidad' está vacío
            $costo = $row['costo'] ?? 0;                 // Asignar 0 si el campo 'costo' está vacío

            // Consultar si el material adicional ya existe por el atributo 'codigo'
            $material = MaterialAdicional::where('codigo', $codigo)->first();

            if ($material) {
                // Si existe, actualizar los campos correspondientes
                $material->nombre = $articulo;
                $material->unidad = $unidad;
                $material->monto = $costo;
                $material->save(); // Guardar los cambios
            } else {
                // Si no existe, crear un nuevo registro en la tabla
                $nuevoMaterial = new MaterialAdicional([
                    'codigo' => $codigo,
                    'nombre' => $articulo,
                    'unidad' => $unidad,
                    'monto'  => $costo,
                ]);
                $nuevoMaterial->save();

                // Agregar el material creado a la lista
                $materialesCreados[] = [
                    'codigo' => $codigo,
                    'nombre' => $articulo,
                ];
                Session::put('materialesCreados', $materialesCreados);
            }
        }

        // Retornar null para que no se inserte automáticamente en la base de datos
        return null;
    }
}
