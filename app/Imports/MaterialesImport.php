<?php

namespace App\Imports;

use App\Models\MaterialAdicional;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MaterialesImport implements ToModel, WithHeadingRow
{
    private $mes;
    private $anio;
    private $esMesActual;
    private $materialesCreados = [];

    public function __construct(string $mes, int $anio, bool $esMesActual)
    {
        $this->mes = $mes;
        $this->anio = $anio;
        $this->esMesActual = $esMesActual;
    }

    public function model(array $row)
    {
        if (!isset($row['codigo']) || trim((string) $row['codigo']) === '') {
            return null;
        }

        $codigo = trim((string) $row['codigo']);
        $costo = $row['costo'] ?? null;

        if (!is_numeric($costo) || !is_finite((float) $costo) || (float) $costo < 0) {
            throw ValidationException::withMessages([
                'file' => "El costo del material con código {$codigo} debe ser numérico y no negativo.",
            ]);
        }

        $material = MaterialAdicional::where('codigo', $codigo)->first();
        $esNuevo = !$material;

        if (!$material) {
            $material = new MaterialAdicional(['codigo' => $codigo]);
        }

        $material->nombre = $row['articulo'] ?? 'Desconocido';
        $material->unidad = $row['unidad'] ?? 'N/A';

        if ($esNuevo || $this->esMesActual) {
            $material->monto = (float) $costo;
        }

        $material->save();
        $material->montos()->updateOrCreate(
            ['mes' => $this->mes, 'anio' => $this->anio],
            ['monto' => (float) $costo]
        );

        if ($esNuevo) {
            $this->materialesCreados[] = [
                'codigo' => $codigo,
                'nombre' => $material->nombre,
            ];
        }

        return null;
    }

    public function materialesCreados(): array
    {
        return $this->materialesCreados;
    }

}
