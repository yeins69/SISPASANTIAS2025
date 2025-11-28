<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';
    // Laravel asume 'id', pero es buena práctica ser explícito con el nombre de la PK si es custom
    protected $primaryKey = 'id';
    public $timestamps = false; // Las tablas de catálogo no suelen necesitar timestamps

    public function usuarios()
    {
        // Un Rol tiene muchos Usuarios
        return $this->hasMany(Usuario::class, 'id_rol');
    }
}
