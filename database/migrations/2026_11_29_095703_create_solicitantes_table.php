<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitantes', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 30)->unique();      // matrícula o no. de empleado
            $table->string('nombre', 120);
            $table->string('tipo', 10);                  // alumno | docente
            $table->string('grupo', 30)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 150)->nullable();    // para avisos de vencimiento (Fase 5)
            $table->timestamps();
            $table->softDeletes();

            $table->index('tipo');
            $table->index('nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitantes');
    }
};