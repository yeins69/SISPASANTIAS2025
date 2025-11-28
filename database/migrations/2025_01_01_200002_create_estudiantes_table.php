<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // La tabla 'users' (autenticación) debe existir antes de crear esta tabla.
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();

            // 🔑 Clave Foránea (FK) a 'users' (Relación 1:1)
            // Cambiado: 'id_usuario' -> 'user_id' y 'usuarios' -> 'users'
            $table->foreignId('user_id')
                  ->unique() // CRUCIAL: Solo un estudiante por usuario
                  ->constrained('users') // Apunta a la tabla users (la de autenticación)
                  ->comment('FK 1:1 con la tabla users (Autenticación)');

            // CAMPOS ACADÉMICOS ESPECÍFICOS DEL ESTUDIANTE
            // NOTA: 'nombre' y 'apellido' se eliminan de aquí porque ya están en la tabla 'users'.
            $table->string('email_personal', 255)->nullable()
                  ->comment('Email secundario o de respaldo.');
            $table->string('codigo_estudiantil', 50)->unique()
                  ->comment('Ej: Matrícula o ID universitario.');
            $table->string('carrera', 100)->nullable();
            $table->string('estado_academico', 100)->nullable()
                  ->comment('Ej: Activo, Graduado, En Cursos Finales.');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
