<?php

namespace App\Exports;

use App\Exports\InformeFinal\MaterialesAdicionalesSheet;
use App\Exports\InformeFinal\PedidoMaterialSheet;
use App\Exports\InformeFinal\ResumenSheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class InformeFinalExport implements WithMultipleSheets
{
    public function __construct(
        private string $periodo,
        private Collection $resumen,
        private Collection $pedidoMaterial,
        private Collection $materialesAdicionales
    ) {
    }

    public function sheets(): array
    {
        return [
            new ResumenSheet($this->periodo, $this->resumen),
            new PedidoMaterialSheet($this->pedidoMaterial),
            new MaterialesAdicionalesSheet($this->materialesAdicionales),
        ];
    }
}
