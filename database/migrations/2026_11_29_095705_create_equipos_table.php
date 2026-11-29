<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_inventario', 40)->unique();
            $table->string('nombre', 120);
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('marca', 80)->nullable();
            $table->string('modelo', 80)->nullable();
            $table->string('num_serie', 80)->nullable();
            $table->foreignId('laboratorio_id')->constrained('laboratorios')->restrictOnDelete();
            $table->string('estado', 20)->default('disponible'); // disponible|prestado|mantenimiento|baja
            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};