<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('estados')->insert([
            ['nombre_estado' => 'Pendiente'], // ID 1 (CRÍTICO para Solicitudes)
            ['nombre_estado' => 'Aprobado'], // ID 2
            ['nombre_estado' => 'Rechazado'], // ID 3
            ['nombre_estado' => 'Activo'], // ID 4
            ['nombre_estado' => 'Inactivo'], // ID 5
        ]);
    }
}
