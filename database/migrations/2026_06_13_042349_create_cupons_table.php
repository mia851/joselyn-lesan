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
        Schema::create('cupones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->enum('tipo', ['porcentaje', 'monto'])->default('porcentaje');
            $table->decimal('valor', 10, 2);
            $table->decimal('minimo_compra', 10, 2)->default(0);
            $table->unsignedInteger('usos_max')->nullable();
            $table->unsignedInteger('usos')->default(0);
            $table->date('vigente_hasta')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cupones');
    }
};
