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
        // Esta tabla depende de: empresas y users (para el encargado).
        Schema::create('pasantias', function (Blueprint $table) {
            $table->id();

            // 🔑 Clave Foránea (FK) a 'empresas' (1:N)
            $table->foreignId('id_empresa')
                  ->constrained('empresas') // Asegura que la empresa exista
                  ->comment('FK: empresa que ofrece la pasantía');

            // 💡 AÑADIDO: Clave Foránea al usuario (Encargado/Admin) responsable
            // Apunta a la tabla 'users'
            $table->foreignId('encargado_id')
                  ->nullable() // Puede ser nulo si la pasantía aún no tiene un responsable asignado.
                  ->constrained('users')
                  ->comment('FK: Referencia al ID del usuario encargado/supervisor de esta pasantía.');

            $table->string('cargo', 100);
            $table->text('descripcion')->nullable();
            $table->string('duracion', 100)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasantias');
    }
};
