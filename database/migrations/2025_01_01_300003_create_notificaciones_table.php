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
        // Esta tabla depende de: users (el destinatario).
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();

            // 🔑 FK a users (1:N)
            // ❌ Antes: $table->foreignId('id_usuario')->constrained('usuarios');
            // ✅ Ahora: Apunta a 'user_id' y la tabla 'users'
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->comment('FK: usuario destinatario de la notificación');

            $table->string('tipo', 50)->comment('Ej: Solicitud_Aprobada, Documento_Rechazado');
            $table->text('mensaje');
            $table->boolean('leido')->default(false);
            $table->string('url_accion')->nullable()->comment('Enlace al recurso relacionado');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
