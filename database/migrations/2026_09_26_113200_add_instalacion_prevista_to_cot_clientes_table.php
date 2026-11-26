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
        Schema::table('cot_clientes', function (Blueprint $table) {
            $table->string('instalacion_prevista')->nullable()->after('servicio_cfe');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cot_clientes', function (Blueprint $table) {
            $table->dropColumn('instalacion_prevista');
        });
    }
};
