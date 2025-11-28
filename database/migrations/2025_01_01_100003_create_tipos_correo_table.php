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
        // Tabla de catálogo. Se crea en la fase inicial.
        Schema::create('tipos_correo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_tipo', 100)->unique(); // Ej: Notificación Aprobación, Rechazo, Alerta
            $table->text('descripcion')->nullable();
            // No $table->timestamps()
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_correo');
    }
};
