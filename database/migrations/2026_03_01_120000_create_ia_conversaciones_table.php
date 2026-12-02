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
        Schema::create('ia_conversaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->string('azure_conversacion_id', 255)->nullable()->unique();
            $table->string('titulo', 150)->nullable();
            $table->unsignedTinyInteger('estado')->default(1);
            $table->timestamp('ultimo_mensaje_at')->nullable();
            $table->timestamps();

            $table->foreign('usuario_id')
                ->references('id')
                ->on('sys_usuarios');

            $table->index('usuario_id');
            $table->index('estado');
            $table->index('ultimo_mensaje_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ia_conversaciones');
    }
};
