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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('nombre', 150);
            $table->string('slug', 180)->unique();
            $table->string('sku', 40)->unique();
            $table->text('descripcion')->nullable();
            $table->string('marca', 80)->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->decimal('precio_oferta', 10, 2)->nullable();
            $table->string('imagen')->nullable();
            $table->boolean('destacado')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
