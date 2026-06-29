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
        Schema::table('productos', function (Blueprint $table) {
            $table->boolean('es_preventa')->default(false)->after('destacado');
            $table->boolean('es_exclusivo')->default(false)->after('es_preventa');
            // Nivel VIP mínimo para ver/comprar (0 = abierto a todos)
            $table->unsignedTinyInteger('vip_nivel_requerido')->default(0)->after('es_exclusivo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn(['es_preventa', 'es_exclusivo', 'vip_nivel_requerido']);
        });
    }
};
