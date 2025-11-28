<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoDocumentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tipos_documento')->insert([
            ['nombre_tipo' => 'Curriculum Vitae (CV)'], // ID 1
            ['nombre_tipo' => 'Carta de Aceptación'], // ID 2
            ['nombre_tipo' => 'Copia de DNI'], // ID 3
            ['nombre_tipo' => 'Certificado de Notas'], // ID 4
        ]);
    }
}
