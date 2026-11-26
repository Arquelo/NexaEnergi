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
        Schema::create('cot_productos_iniciales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('producto_id');
            $table->boolean('sincroniza_con_paneles');
            $table->timestamps();
            $table->foreign('producto_id')->references('id')->on('cot_productos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_productos_iniciales');
    }
};
