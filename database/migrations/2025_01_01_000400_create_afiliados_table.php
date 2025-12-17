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
        Schema::create('afiliados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_afiliado', 10)->unique();
            $table->date('fecha_titulo');
            $table->date('fecha_inscripcion');
            $table->string('universidad_egreso', 150);
            $table->string('institucion_trabajo', 150);
            $table->string('titulo_academico', 100);
            $table->enum('estado', ['ACTIVO', 'PASIVO', 'FALLECIDO', 'BAJA'])->default('ACTIVO');

            //$table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            //$table->foreignId('asistente_id')->constrained('asistentes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('afiliados');
    }
};
