<?php

namespace App\Exports\InformeFinal;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ResumenSheet implements FromArray, WithHeadings, WithTitle
{
    private string $periodo;
    private Collection $filas;

    public function __construct(string $periodo, Collection $filas)
    {
        $this->periodo = $periodo;
        $this->filas = $filas;
    }

    public function array(): array
    {
        return $this->filas->map(function ($fila) {
            return [
                $fila->contrato,
                (float) $fila->pedido,
                (float) $fila->adicional,
                (float) $fila->pedido_total,
                (float) $fila->presupuesto,
                $fila->excedido ? 'Se pasó del presupuesto' : 'Dentro del presupuesto',
                (float) $fila->monto_diferencia,
            ];
        })->all();
    }

    public function headings(): array
    {
        return [
            ['Informe final análisis', $this->periodo],
            ['CONTRATO', 'PEDIDO', 'ADICIONAL', 'PEDIDO TOTAL', 'PRESUPUESTO', 'REVISIÓN', 'MONTO DIFERENCIA'],
        ];
    }

    public function title(): string
    {
        return 'Resumen por contrato';
    }
}
