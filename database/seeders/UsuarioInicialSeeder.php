<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Estudiante;
use App\Models\User; // ✅ IMPORTANTE: Usamos el modelo User para la tabla 'users'

class UsuarioInicialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear Usuario Encargado (ID 1) en la tabla 'users'
        $usuarioEncargado = User::create([ // ✅ Usamos User::create
            'id_rol' => 2, // ID 2 = Encargado
            'nombre' => 'Jefe', // ✅ Campo 'nombre' añadido
            'apellido' => 'Encargado', // ✅ Campo 'apellido' añadido
            'email' => 'encargado@prueba.com',
            'password' => Hash::make('password'),
            'activo' => true,
            'email_verified_at' => now(),
        ]);

        // 2. Crear Usuario Estudiante (ID 2) en la tabla 'users'
        $usuarioEstudiante = User::create([ // ✅ Usamos User::create
            'id_rol' => 1, // ID 1 = Estudiante
            'nombre' => 'María', // ✅ Campo 'nombre' añadido
            'apellido' => 'Pérez', // ✅ Campo 'apellido' añadido
            'email' => 'estudiante@prueba.com',
            'password' => Hash::make('password'),
            'activo' => true,
            'email_verified_at' => now(),
        ]);

        // 3. Crear el registro del Estudiante (en la tabla 'estudiantes')
        Estudiante::create([
            'user_id' => $usuarioEstudiante->id, // ✅ Corregido a 'user_id'
            // ❌ Eliminados 'nombre' y 'apellido' de aquí, ya están en 'users'.
            'codigo_estudiantil' => 'E123456',
            'carrera' => 'Ingeniería de Sistemas',
            // Agregamos un email secundario
            'email_personal' => 'maria.perez.personal@mail.com',
            'estado_academico' => 'Activo',
        ]);

        // 4. Crear Empresa y Pasantía (Mínimo para el FormularioSolicitud)
        $empresa = DB::table('empresas')->insertGetId([
            'nombre' => 'Tech Solutions Corp',
            'ruc' => '20123456789',
            'sector' => 'Tecnología',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pasantias')->insert([
            'id_empresa' => $empresa,
            'encargado_id' => $usuarioEncargado->id, // Asignamos el encargado
            'cargo' => 'Desarrollador Junior',
            'descripcion' => 'Práctica en desarrollo web con Laravel y Livewire.',
            'duracion' => '6 meses',
            'fecha_inicio' => now()->addDays(30),
            'fecha_fin' => now()->addDays(30 + 180),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
