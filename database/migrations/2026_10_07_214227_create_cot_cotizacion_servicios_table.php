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
        Schema::create('cot_cotizacion_servicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cotizacion_id')->constrained('cot_cotizaciones');
            $table->foreignId('servicio_id')->constrained('cot_servicios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_cotizacion_servicios');
    }
};
