<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialAdicional extends Model
{
    use HasFactory;

    protected $table = 'materiales_adicionales';

    protected $fillable = ['codigo', 'nombre', 'unidad', 'monto'];

    public function pedidos()
    {
        return $this->belongsToMany(PedidoMaterial::class, 'pedido_material_add')
                    ->withPivot('cantidad', 'unidad');
    }

    public function montos()
    {
        return $this->hasMany(MaterialAdicionalMonto::class, 'material_adicional_id');
    }
    
}
