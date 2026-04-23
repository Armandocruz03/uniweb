<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'universidad_id',
        'carrera_id'
    ];

    public function universidad()
    {
        return $this->belongsTo(Universidad::class);
    }

    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }
}
