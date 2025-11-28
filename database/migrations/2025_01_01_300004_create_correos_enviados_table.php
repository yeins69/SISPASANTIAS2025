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
        // Esta es la última tabla de log. Depende de solicitudes y tipos_correo.
        Schema::create('correos_enviados', function (Blueprint $table) {
            $table->id();

            // 🔑 FK a solicitudes (1:N)
            $table->foreignId('id_solicitud')
                  ->nullable() // Puede haber correos que no están ligados a una solicitud
                  ->constrained('solicitudes')
                  ->comment('FK: solicitud relacionada con el correo');

            // 🔑 FK a tipos_correo (1:N)
            $table->foreignId('id_tipo_correo')
                  ->constrained('tipos_correo')
                  ->comment('FK: tipo de correo enviado (Aprobación, Rechazo, etc.)');

            $table->string('destinatario', 255);
            $table->string('asunto', 255);
            $table->text('cuerpo')->nullable(); // Contenido completo del correo

            $table->timestamps(); // Registra la fecha de envío
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correos_enviados');
    }
};
