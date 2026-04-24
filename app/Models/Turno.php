<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{

    protected $fillable = [
        'fecha',
        'hora',
        'paciente_id'
    ];

    // Relación: un turno pertenece a un paciente
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}