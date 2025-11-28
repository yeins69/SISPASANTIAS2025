<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'id';

    // Relación 1:1: Estudiante pertenece a un Usuario
    public function usuario()
    {
        // El FK 'id_usuario' está en esta tabla ('estudiantes')
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    // Relación 1:M: Un Estudiante tiene muchas Solicitudes
    public function solicitudes()
    {
        // El FK 'id_estudiante' está en la tabla 'solicitudes'
        return $this->hasMany(Solicitud::class, 'id_estudiante');
    }
}
