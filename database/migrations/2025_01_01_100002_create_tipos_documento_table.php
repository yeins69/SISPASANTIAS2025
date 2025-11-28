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
        Schema::create('tipos_documento', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_tipo', 100)->unique(); // Ej: CV, Carta de Postulación, Certificado de Notas
            $table->text('descripcion')->nullable();
            // No $table->timestamps() ya que es una tabla estática.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_documento');
    }
};
