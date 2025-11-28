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
        // Esta tabla depende de: solicitudes y users.
        Schema::create('verificaciones', function (Blueprint $table) {
            $table->id();

            // 🔑 FK a solicitudes (1:N)
            $table->foreignId('id_solicitud')
                  ->constrained('solicitudes')
                  ->comment('FK: solicitud verificada');

            // 🔑 FK a users (el verificador debe ser un usuario, generalmente un Encargado/Admin)
            // ❌ Antes: $table->foreignId('id_encargado')->constrained('usuarios');
            // ✅ Ahora: Usa encargado_id y apunta a la tabla users.
            $table->foreignId('encargado_id')
                  ->constrained('users')
                  ->comment('FK: usuario (Encargado/Admin) que realiza la verificación');

            $table->text('comentario')->nullable()->comment('Comentarios del encargado sobre la revisión');
            $table->boolean('veredicto')->comment('True=Aprobado, False=Rechazado');

            $table->timestamps(); // Registra la fecha de la verificación (fecha_verificacion)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verificaciones');
    }
};
