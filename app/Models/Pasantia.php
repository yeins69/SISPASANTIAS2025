<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasantia extends Model
{
    protected $table = 'pasantias';
    protected $primaryKey = 'id';

    // Relación M:1: Pasantia pertenece a una Empresa
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa');
    }

    // Relación 1:M: Una Pasantia tiene muchas Solicitudes
    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class, 'id_pasantia');
    }
}
