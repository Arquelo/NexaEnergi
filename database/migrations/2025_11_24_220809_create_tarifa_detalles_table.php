<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cot_tarifa_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tarifa_id');
            $table->string('mes')->nullable();
            $table->decimal('consumo_basico', 10, 2)->nullable();
            $table->decimal('consumo_intermedio_bajo', 10, 2)->nullable();
            $table->decimal('consumo_intermedio_alto', 10, 2)->nullable();
            $table->decimal('consumo_excedente', 10, 2)->nullable();
            $table->timestamps();
            $table->foreign('tarifa_id')->references('id')->on('cot_tarifas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_tarifa_detalles');
    }
};
