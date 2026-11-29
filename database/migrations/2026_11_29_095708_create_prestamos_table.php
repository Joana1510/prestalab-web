<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 30)->unique();
            $table->foreignId('equipo_id')->constrained('equipos')->restrictOnDelete();
            $table->foreignId('solicitante_id')->constrained('solicitantes')->restrictOnDelete();
            $table->foreignId('usuario_salida_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('usuario_devolucion_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('fecha_salida');
            $table->timestamp('fecha_limite');
            $table->timestamp('fecha_devolucion')->nullable();
            $table->string('foto_salida');                       // solo la ruta
            $table->string('foto_devolucion')->nullable();       // solo la ruta
            $table->string('lugar_uso', 100);
            $table->string('estado_salida', 20)->default('bueno');
            $table->string('estado_devolucion', 20)->nullable(); // bueno | dano
            $table->text('observaciones')->nullable();
            $table->string('estatus', 20)->default('activo');    // activo|vencido|devuelto|devuelto_tarde
            $table->timestamps();

            $table->index('estatus');
            $table->index('fecha_limite');
            $table->index(['equipo_id', 'estatus']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};