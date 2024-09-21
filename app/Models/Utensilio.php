<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utensilio extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'unidad', 'monto'];

    public function pedidos()
    {
        return $this->belongsToMany(PedidoMaterial::class, 'pedido_utensilio_add')
                    ->withPivot('cantidad', 'unidad');
    }
}
