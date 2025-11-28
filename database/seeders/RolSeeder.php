<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['nombre_rol' => 'Estudiante'], // ID 1
            ['nombre_rol' => 'Encargado'], // ID 2
            ['nombre_rol' => 'Administrador'], // ID 3
        ]);
    }
}
