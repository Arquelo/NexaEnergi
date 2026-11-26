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
        Schema::create('cot_tarifas', function (Blueprint $table) {
            $table->id();
            $table->string('tarifa');
            $table->decimal('costo', 10,4);
            $table->integer('pago_bimestral');
            $table->integer('pago_anual');
            $table->unsignedBigInteger('tipo_tarifa_id');
            $table->integer('aplica_informacion_dac')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('tipo_tarifa_id')->references('id')->on('cot_tipo_tarifas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarifa');
    }
};
