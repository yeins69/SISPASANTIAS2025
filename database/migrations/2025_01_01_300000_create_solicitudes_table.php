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
        // Esta tabla depende de: estudiantes, pasantias, y estados.
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();

            // 🔑 FK a estudiantes (1:N)
            $table->foreignId('id_estudiante')
                  ->constrained('estudiantes')
                  ->comment('FK: estudiante que realiza la solicitud');

            // 🔑 FK a pasantias (1:N)
            $table->foreignId('id_pasantia')
                  ->constrained('pasantias')
                  ->comment('FK: pasantía a la que se postula');

            // 🔑 FK a estados (1:N)
            $table->foreignId('id_estado')
                  ->constrained('estados')
                  ->comment('FK: estado actual de la solicitud (Pendiente, Aprobado, Rechazado)');

            $table->string('tipo_solicitud', 50); // Ej: 'Postulacion', 'SolicitudPropia'
            $table->boolean('cumple_requisitos_base')->nullable()->comment('Verificación preliminar automática');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};
