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
        // Esta tabla depende de: solicitudes, tipos_documento, estados, y users.
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();

            // 🔑 FK a solicitudes (1:N)
            $table->foreignId('id_solicitud')
                  ->constrained('solicitudes')
                  ->comment('FK: solicitud a la que pertenece el documento');

            // 💡 AÑADIDO: FK al usuario propietario o quien subió el documento
            $table->foreignId('user_id')
                  ->constrained('users') // Apunta a la tabla 'users'
                  ->comment('FK: usuario que es propietario/subió el documento');


            // 🔑 FK a tipos_documento (1:N)
            $table->foreignId('id_tipo_documento')
                  ->constrained('tipos_documento')
                  ->comment('FK: tipo de documento (CV, Carta, etc.)');

            // 🔑 FK a estados (1:N)
            $table->foreignId('id_estado')
                  ->constrained('estados')
                  ->comment('FK: estado del documento (Pendiente, Aprobado)');

            $table->string('nombre_archivo', 255);
            $table->string('ruta_archivo', 255); // Ruta física en el disco
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
