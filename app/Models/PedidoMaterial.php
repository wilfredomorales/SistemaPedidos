<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoMaterial extends Model
{
    use HasFactory;
    protected $table = 'pedidomaterial';
    protected $fillable = [
        'nombreSucursal',
        'nombreSupervisora',
        'mes',
        'firma',
        'fecha'
    ];

    public function insumos()
    {
        return $this->hasMany(Insumos::class, 'pedido');
    }
    public function supervisora()
    {
        return $this->belongsTo(Supervisora::class);
    }
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    public function materialesAdicionales()
    {
        return $this->belongsToMany(MaterialAdicional::class, 'pedido_material_add')
                    ->withPivot('cantidad', 'unidad', 'observacion', 'foto');
    }

    public function utensilios()
    {
        return $this->belongsToMany(Utensilio::class, 'pedido_utensilio_add')
                    ->withPivot('cantidad', 'unidad', 'observacion', 'foto');
    }

}
