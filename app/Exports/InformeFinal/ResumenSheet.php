<?php

namespace App\Exports\InformeFinal;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ResumenSheet implements FromArray, WithHeadings, WithStyles, WithTitle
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

    public function styles(Worksheet $sheet): array
    {
        $styles = [];

        foreach ($this->filas->values() as $index => $fila) {
            if (!$fila->excedido) {
                continue;
            }

            $row = $index + 3;
            $styles["F{$row}"] = [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F8D7DA'],
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '721C24'],
                ],
            ];
            $styles["G{$row}"] = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'DC3545'],
                ],
            ];
        }

        return $styles;
    }

    public function title(): string
    {
        return 'Resumen por contrato';
    }
}
