<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Schema listo para fase 2 (sin escritura en fase 1).
     */
    public function up(): void
    {
        Schema::create('ia_ejecuciones_herramientas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mensaje_id');
            $table->string('llamada_herramienta_id', 255)->nullable();
            $table->string('nombre_herramienta', 150);
            $table->string('estado', 30)->default('pendiente');
            $table->json('argumentos')->nullable();
            $table->json('resultado')->nullable();
            $table->unsignedBigInteger('duracion_ms')->nullable();
            $table->timestamp('iniciado_at')->nullable();
            $table->timestamp('completado_at')->nullable();
            $table->timestamps();

            $table->foreign('mensaje_id')
                ->references('id')
                ->on('ia_mensajes')
                ->cascadeOnDelete();

            $table->index('mensaje_id');
            $table->index('nombre_herramienta');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ia_ejecuciones_herramientas');
    }
};
