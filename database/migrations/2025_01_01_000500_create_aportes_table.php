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
        Schema::create('aportes', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_pago');
            $table->date('fecha_desde', 10);
            $table->date('fecha_hasta', 10);
            $table->string('tipo_pago', 200);
            $table->integer('cuotas');
            $table->integer('aporte_solidario')->default('30');
            $table->integer('monto');
            $table->string('glosa', 200);

            $table->foreignId('afiliado_id')->constrained('afiliados')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aportes');
    }
};
