<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['descripcion', 'user_id', 'completed'];
    protected $casts = ['completed' => 'boolean'];

    // Relación con el modelo de usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
