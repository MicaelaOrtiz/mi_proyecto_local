<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Turno;

class Paciente extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono'
    ];

    // Relación: un paciente tiene muchos turnos
    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }
}