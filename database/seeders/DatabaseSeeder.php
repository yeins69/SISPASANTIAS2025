<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ❌ COMENTADO: Esta llamada manual a la factoría usa el campo 'name',
        // el cual fue reemplazado por 'nombre' y 'apellido' en la tabla 'users'.
        // También omite 'id_rol' y 'activo', que son obligatorios.
        /* User::factory()->create([
            'name' => 'Myyspy Jhosepmir',
            'email' => 'jjcc156asd@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        */

        // ✅ Se utiliza el UsuarioInicialSeeder que ya está alineado con la nueva estructura
        $this->call([
            // La siembra de roles (RolSeeder) y estados debe ir primero, ya que
            // las demás tablas (users, solicitudes) dependen de ellos.
            RolSeeder::class,
            EstadoSeeder::class,
            TipoDocumentoSeeder::class,

            UsuarioInicialSeeder::class, // Contiene los usuarios de prueba (Encargado y Estudiante)
        ]);
    }
}
