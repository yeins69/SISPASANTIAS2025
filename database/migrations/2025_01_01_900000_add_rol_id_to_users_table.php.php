<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones.
     * Aquí añadimos la columna `id_rol` a la tabla `users` y definimos la clave foránea.
     */
    public function up(): void
    {
        // Modificar la tabla 'users'
        Schema::table('users', function (Blueprint $table) {

            // 1. Añadir la columna 'id_rol'
            // unsignedBigInteger para que coincida con el tipo de 'id' de la tabla 'roles'
            // default(1) asigna automáticamente el rol 'Estudiante'
            $table->unsignedBigInteger('id_rol')->default(1)->after('id');

            // 2. Definir la clave foránea
            $table->foreign('id_rol')
                  ->references('id')
                  ->on('roles')
                  ->onDelete('cascade'); // La tabla 'roles' debe existir antes de esta migración
        });
    }

    /**
     * Revierte las migraciones.
     * Aquí revertimos los cambios eliminando la clave foránea y la columna.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar primero la clave foránea y luego la columna
            $table->dropForeign(['id_rol']);
            $table->dropColumn('id_rol');
        });
    }
};
