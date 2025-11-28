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
        // Tabla de catálogo. Se crea muy pronto en la secuencia.
        Schema::create('estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_estado', 50)->unique(); // Ej: Pendiente, Aprobado, Rechazado, Activo, Inactivo
            // No $table->timestamps() ya que es una tabla estática.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estados');
    }
};
