<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

     protected $table = 'cliente';

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'nit',
        'fachada',
        'idsupervisora'
    ];

    protected $hidden = [
        'remember_token'
    ];
/*
    public function supervisora()
    {
        return $this->belongsTo(Supervisora::class);
    }
*/
    public function supervisora()
    {
        return $this->belongsTo(Supervisora::class, 'idsupervisora');
    }
}
