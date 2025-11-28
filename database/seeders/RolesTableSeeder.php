<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Asegúrate de que la tabla 'roles' esté vacía antes de añadir datos
        DB::table('roles')->delete();

        // Insertar los roles necesarios:
        DB::table('roles')->insert([
            // ID 1: Estudiante - Accede a FormularioSolicitud
            ['id' => 1, 'nombre' => 'Estudiante'],

            // ID 2: Encargado - Accede a ListaVerificacion (Dashboard Admin)
            ['id' => 2, 'nombre' => 'Encargado'],

            // Puedes añadir más roles si es necesario (e.g., Administrador general)
            // ['id' => 3, 'nombre' => 'Administrador'],
        ]);
    }
}
