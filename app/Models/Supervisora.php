<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supervisora extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'direccion', 'telefono', 'foto', 'ci', 'firma'
    ];

    public function pedidos()
    {
        return $this->hasMany(PedidoMaterial::class);
    }
    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }
}
