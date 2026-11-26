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
        Schema::create('cot_cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->string('telefono');
            $table->string('correo');
            $table->text('direccion');
            $table->string('numero_servicio');
            $table->unsignedBigInteger('tarifa_id');
            $table->unsignedBigInteger('recibo_id');
            $table->json('consumo');
            $table->decimal('total', 10, 2)->nullable();
            $table->unsignedBigInteger('status_id')->default(1);
            $table->string('pdf_path')->nullable();
            $table->date('fecha_inicial')->nullable();
            $table->date('fecha_final')->nullable();
            $table->timestamps();
            $table->foreign('cliente_id')->references('id')->on('cot_clientes');
            $table->foreign('tarifa_id')->references('id')->on('cot_tarifas');
            $table->foreign('status_id')->references('id')->on('cot_status_cotizaciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
