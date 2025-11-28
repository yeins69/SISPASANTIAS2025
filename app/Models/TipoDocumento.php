<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $table = 'tipos_documento';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function documentos()
    {
        // Un TipoDocumento aplica a muchos Documentos
        return $this->hasMany(Documento::class, 'id_tipo_documento');
    }
}
