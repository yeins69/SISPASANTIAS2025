<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoCorreo extends Model
{
    protected $table = 'tipos_correo';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function correosEnviados()
    {
        // Un TipoCorreo aplica a muchos CorreosEnviados
        return $this->hasMany(CorreoEnviado::class, 'id_tipo_correo');
    }
}
