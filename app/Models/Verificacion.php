<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Verificacion extends Model
{
    protected $table = 'verificaciones';
    protected $primaryKey = 'id';

    // M:1 a Solicitud
    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud');
    }

    // M:1 a Usuario (el encargado)
    public function encargado()
    {
        return $this->belongsTo(Usuario::class, 'id_encargado');
    }
}
