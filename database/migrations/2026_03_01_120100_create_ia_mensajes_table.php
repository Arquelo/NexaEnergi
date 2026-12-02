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
        Schema::create('ia_mensajes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('conversacion_id');
            $table->string('azure_respuesta_id', 255)->nullable();
            $table->string('rol', 20);
            $table->longText('contenido')->nullable();
            $table->string('estado', 30)->default('pendiente');
            $table->string('modelo', 100)->nullable();
            $table->unsignedInteger('tokens_entrada')->nullable();
            $table->unsignedInteger('tokens_salida')->nullable();
            $table->unsignedInteger('tokens_totales')->nullable();
            $table->unsignedBigInteger('duracion_ms')->nullable();
            $table->json('metadatos')->nullable();
            $table->timestamps();

            $table->foreign('conversacion_id')
                ->references('id')
                ->on('ia_conversaciones')
                ->cascadeOnDelete();

            $table->index(['conversacion_id', 'created_at']);
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ia_mensajes');
    }
};
