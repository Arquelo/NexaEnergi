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
        Schema::create('cot_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('categoria');
            $table->unsignedBigInteger('tipo_producto_id');
            $table->timestamps();
            $table->foreign('tipo_producto_id')->references('id')->on('cot_tipo_productos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_categorias');
    }
};
