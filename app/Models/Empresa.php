<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'id';

    public function pasantias()
    {
        // Una Empresa ofrece muchas Pasantias
        return $this->hasMany(Pasantia::class, 'id_empresa');
    }
}
