<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'solicitudes';
    protected $primaryKey = 'id';

    // M:1
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante');
    }

    // M:1
    public function pasantia()
    {
        return $this->belongsTo(Pasantia::class, 'id_pasantia');
    }

    // M:1
    public function estado()
    {
        return $this->belongsTo(Estado::class, 'id_estado');
    }

    // 1:M
    public function verificaciones()
    {
        return $this->hasMany(Verificacion::class, 'id_solicitud');
    }

    // 1:M
    public function documentos()
    {
        return $this->hasMany(Documento::class, 'id_solicitud');
    }

    // 1:M
    public function correosEnviados()
    {
        return $this->hasMany(CorreoEnviado::class, 'id_solicitud');
    }
}
