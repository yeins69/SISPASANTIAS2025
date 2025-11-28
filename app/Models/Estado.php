<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'estados';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function solicitudes()
    {
        // Un Estado aplica a muchas Solicitudes
        return $this->hasMany(Solicitud::class, 'id_estado');
    }

    public function documentos()
    {
        // Un Estado aplica a muchos Documentos
        return $this->hasMany(Documento::class, 'id_estado');
    }
}
