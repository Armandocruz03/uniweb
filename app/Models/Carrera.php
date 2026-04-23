<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $table = 'carreras';

    protected $fillable = [
        'nombre',
        'imagen',
        'descripcion',
        'perfil_ingreso',
        'perfil_egreso',
        'contacto'
    ];

    // Relación muchos a muchos con universidades
    public function universidad()
    {
        return $this->belongsToMany(
            Universidads::class,
            'universidad_carrera',
            'carrera_id',
            'universidad_id'
        );
    }

    // Relación uno a muchos con aspirantes
    public function aspirante()
    {
        return $this->hasMany(Aspirante::class);
    }
}