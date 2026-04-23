<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universidad extends Model
{
    protected $table = 'universidads';

    protected $fillable = [
        'nombre',
        'imagen',
        'descripcion',
        'web',
        'telefono',
        'contacto',
        'youtube',
        'facebook',
        'instagram'
    ];

    public function carrera()
    {
        return $this->belongsToMany(
            Carrera::class,
            'universidad_carrera',
            'universidad_id',
            'carrera_id'
        );
    }

    public function aspirante()
    {
        return $this->hasMany(Aspirante::class);
    }
}