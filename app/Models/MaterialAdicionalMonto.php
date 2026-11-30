<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialAdicionalMonto extends Model
{
    use HasFactory;

    protected $table = 'materiales_adicionales_montos';

    protected $fillable = ['material_adicional_id', 'mes', 'anio', 'monto'];
}
