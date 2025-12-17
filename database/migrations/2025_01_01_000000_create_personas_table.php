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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('carnet_identidad',20)->unique();
            $table->string('nombre',100);
            $table->string('apellido',100);
            $table->date('fecha_nacimiento');
            $table->enum('sexo',['MASCULINO','FEMENINO']);
            $table->string('direccion',150);
            $table->string('correo',100)->unique();
            $table->string('num_ref',20);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
