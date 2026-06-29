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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nombre_cliente', 150);
            $table->string('email_cliente', 150);
            $table->string('telefono', 20);
            $table->enum('tipo_entrega', ['envio', 'recojo'])->default('envio');
            $table->string('direccion_envio', 255)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('referencia', 255)->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->string('cupon_codigo', 30)->nullable();
            $table->decimal('envio', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('estado', ['pendiente_pago', 'pagado', 'preparando', 'enviado', 'listo_retiro', 'entregado', 'cancelado'])->default('pendiente_pago');
            $table->string('metodo_pago', 30)->default('tarjeta');
            $table->string('culqi_charge_id')->nullable();
            $table->string('comprobante')->nullable();
            $table->string('numero_operacion', 60)->nullable();
            $table->string('courier', 50)->nullable();
            $table->string('numero_seguimiento', 60)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
