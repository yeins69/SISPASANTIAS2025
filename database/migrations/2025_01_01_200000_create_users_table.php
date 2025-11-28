<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Esto crea las tablas en la base de datos.
     */
    public function up(): void
    {
        // 1. Creación de la tabla 'users'
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // CAMPOS DE IDENTIFICACIÓN PERSONAL
            $table->string('nombre');
            $table->string('apellido')->nullable();

            // CAMPOS DE AUTENTICACIÓN
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // CAMPOS PERSONALIZADOS PARA LA LÓGICA DE NEGOCIO (Roles y Estado)
            // *** LÍNEA ELIMINADA: La columna 'id_rol' se añade en la migración posterior (900000). ***
            $table->boolean('activo')->default(true); // Estado: 1=Activo, 0=Inactivo

            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Tablas de soporte de Laravel Fortify/Autenticación

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     * Esto elimina las tablas de la base de datos al hacer rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
