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
        Schema::create('cot_productos', function (Blueprint $table) {
            $table->id();
            $table->string('producto')->nullable();
            $table->string('foto')->nullable();
            $table->text('caracteristicas')->nullable();
            $table->decimal('precio_mxn', 10, 2)->nullable();
            $table->decimal('precio_usd', 10, 2)->nullable();
            $table->unsignedBigInteger('moneda_id')->nullable();
            $table->integer('descuento')->nullable();
            $table->string('marca')->nullable();
            $table->decimal('capacidad', 10, 2)->nullable();
            $table->unsignedBigInteger('categoria_id')->nullable();
            $table->decimal('consumo_bimestral', 10, 2)->nullable();
            $table->integer('orden')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('moneda_id')->references('id')->on('cot_monedas');
            $table->foreign('categoria_id')->references('id')->on('cot_categorias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cot_productos');
    }
};
