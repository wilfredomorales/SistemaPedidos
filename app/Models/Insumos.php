<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insumos extends Model
{
    use HasFactory;
    protected $fillable = [
        'articulo',
        'cantidad',
        'unidad',
        'pedido',
        'pedidoextra'
    ];

    public function pedidoMaterial()
    {
        return $this->belongsTo(PedidoMaterial::class, 'pedido');
    }
}
