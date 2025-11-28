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
        // Esta es una tabla maestra y no tiene dependencias de otras tablas.
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 255);
            $table->string('ruc', 20)->unique()->nullable();
            $table->string('sector', 100)->nullable();
            $table->string('contacto_nombre', 150)->nullable();
            $table->string('contacto_email', 255)->nullable();
            $table->string('contacto_telefono', 50)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
