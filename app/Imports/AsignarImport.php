<?php

namespace App\Imports;

use App\Models\Cliente;
use App\Models\Supervisora;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AsignarImport implements ToModel, WithHeadingRow
{
    // Arreglos estáticos para almacenar los datos no encontrados
    private static $clientesNoEncontrados = [];
    private static $supervisorasNoEncontradas = [];

    public function model(array $row)
    {
        // Validar que las columnas 'contrato' y 'supervisora' no estén vacías
        if (isset($row['contrato'], $row['supervisora']) && !empty($row['contrato']) && !empty($row['supervisora'])) {
            $nombreContrato = $row['contrato'];
            $nombreSupervisora = $row['supervisora'];

            // Buscar el contrato en la tabla Cliente
            $cliente = Cliente::where('nombre', $nombreContrato)->first();

            // Buscar la supervisora en la tabla Supervisoras
            $supervisora = Supervisora::where('nombre', $nombreSupervisora)->first();

            if ($cliente && $supervisora) {
                // Si existen, actualizar el id de la supervisora en el cliente
                $cliente->idsupervisora = $supervisora->id;
                $cliente->save();
            } else {
                // Registrar los no encontrados
                if (!$cliente) {
                    self::$clientesNoEncontrados[] = $nombreContrato;
                }
                if (!$supervisora) {
                    self::$supervisorasNoEncontradas[] = $nombreSupervisora;
                }
            }
        }

        return null; // No insertar automáticamente en la base de datos
    }

    // Métodos estáticos para recuperar los no encontrados
    public static function getClientesNoEncontrados()
    {
        return self::$clientesNoEncontrados;
    }

    public static function getSupervisorasNoEncontradas()
    {
        return self::$supervisorasNoEncontradas;
    }

}
