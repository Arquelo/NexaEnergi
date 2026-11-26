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
        Schema::create('cot_tarifa_residencial_configuraciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tarifa_id');
            $table->integer('kwh_mensuales')->nullable();
            $table->integer('kwh_anual')->nullable();
            $table->integer('promedio_consumo_mensual')->nullable();
            $table->integer('promedio_consumo_bimestral')->nullable();
            $table->integer('temperatura_promedio_verano')->nullable();
            $table->boolean('mostrar_descripcion_tarifa_domestica')->default(false);
            $table->boolean('mostrar_descripcion_tarifa_dac')->default(false);
            $table->boolean('subsidio_general')->default(false);
            $table->boolean('subsidio_verano')->default(false);
            $table->boolean('mostrar_detalles_generales')->default(false);
            $table->boolean('mostrar_consumo_fijo_anual')->default(false);
            $table->boolean('mostrar_consumo_temporada')->default(false);
            $table->boolean('mostrar_detalles_fuera_verano')->default(false);
            $table->boolean('mostrar_detalles_verano')->default(false);
            $table->boolean('mostrar_precios')->default(false);
            $table->boolean('mostrar_requisitos_salida_dac')->default(false);
            $table->timestamps();
            $table->foreign('tarifa_id')->references('id')->on('cot_tarifas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_tarifa_residencial_configuracion');
    }
};
