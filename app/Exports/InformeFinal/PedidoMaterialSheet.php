<?php

namespace App\Exports\InformeFinal;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class PedidoMaterialSheet implements FromArray, WithHeadings, WithTitle
{
    private Collection $filas;

    public function __construct(Collection $filas)
    {
        $this->filas = $filas;
    }

    public function array(): array
    {
        return $this->filas->map(function ($fila) {
            return [
                $fila->contrato,
                $fila->producto,
                $fila->cantidad ?? 0,
                $fila->pedidoextra ?? 0,
                $fila->observacion ?: '-',
                (float) $fila->precio_unitario,
                (float) $fila->costo_total,
            ];
        })->all();
    }

    public function headings(): array
    {
        return ['CONTRATO', 'PRODUCTO', 'CANTIDAD', 'PEDIDO', 'OBSERVACIONES', 'PRECIO UNITARIO', 'COSTO TOTAL'];
    }

    public function title(): string
    {
        return 'Pedido de material';
    }
}
