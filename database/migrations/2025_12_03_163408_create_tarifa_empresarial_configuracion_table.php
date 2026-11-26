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
        Schema::create('cot_tarifa_empresarial_configuraciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tarifa_id');
            $table->string('descripcion_siglas')->nullable();
            $table->integer('limite_demanda_kw')->nullable();
            $table->boolean('mostrar_mensaje_promocional')->default(false);
            $table->boolean('mostrar_demanda_poca_tension')->default(false);
            $table->boolean('mostrar_demanda_media_tension')->default(false);
            $table->boolean('mostrar_demanda_alta_tension')->default(false);
            $table->timestamps();
            $table->foreign('tarifa_id')->references('id')->on('cot_tarifas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_tarifa_empresarial_configuracion');
    }
};
