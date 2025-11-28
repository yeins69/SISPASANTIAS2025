<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorreoEnviado extends Model
{
    protected $table = 'correos_enviados';
    protected $primaryKey = 'id';

    // M:1 a Solicitud (puede ser nulo)
    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud');
    }

    // M:1 a TipoCorreo
    public function tipoCorreo()
    {
        return $this->belongsTo(TipoCorreo::class, 'id_tipo_correo');
    }
}
