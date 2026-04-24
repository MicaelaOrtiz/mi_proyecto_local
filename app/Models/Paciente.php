<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    // Campos que se pueden asignar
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