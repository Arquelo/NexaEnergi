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
        Schema::create('cot_tarifa_informacion_dac', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tarifa_id');
            $table->string('region');
            $table->decimal('cargo_mensual', 10, 2);
            $table->decimal('cargo_energia', 10, 2);
            $table->timestamps();
            $table->foreign('tarifa_id')->references('id')->on('cot_tarifas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_tarifa_informacion_dac');
    }
};
