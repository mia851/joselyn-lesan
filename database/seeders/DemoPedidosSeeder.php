<?php

namespace Database\Seeders;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Pedidos de demostración para el cliente demo, para poder ver el seguimiento
 * y el comprobante sin tener que comprar. Se ejecuta MANUALMENTE:
 *   php artisan db:seed --class=DemoPedidosSeeder
 * (No está en DatabaseSeeder para no afectar a los tests.)
 */
class DemoPedidosSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        if (! $cliente) {
            return;
        }

        $p1 = Producto::where('sku', 'SKU-00001')->first(); // Nike Air Force 1
        $p2 = Producto::where('sku', 'SKU-00003')->first(); // Nike Air Max 90
        $p3 = Producto::where('sku', 'SKU-00012')->first(); // Adidas Superstar

        // 1) Yape PENDIENTE con comprobante subido -> el admin puede "Confirmar pago"
        $this->crear('PED-DEMO-0001', $cliente, 'yape', 'pendiente_pago', [
            [$p1, '40', 1],
        ], [
            'comprobante' => 'comprobantes/voucher-demo.svg',
            'numero_operacion' => '01234567',
        ]);

        // 2) Pagado y EN CAMINO con courier -> seguimiento a media ruta
        $this->crear('PED-DEMO-0002', $cliente, 'tarjeta', 'enviado', [
            [$p2, '41', 1],
            [$p3, '39', 1],
        ], [
            'courier' => 'Olva',
            'numero_seguimiento' => 'OLV987654321',
        ]);

        // 3) ENTREGADO -> seguimiento completo
        $this->crear('PED-DEMO-0003', $cliente, 'contraentrega', 'entregado', [
            [$p3, '40', 1],
        ]);
    }

    protected function crear(string $numero, User $cliente, string $metodo, string $estado, array $items, array $extra = []): void
    {
        $subtotal = collect($items)->sum(fn ($i) => (float) $i[0]->precio_final * $i[2]);
        $envio = 10.0;

        $pedido = Pedido::updateOrCreate(['numero' => $numero], array_merge([
            'user_id' => $cliente->id,
            'nombre_cliente' => $cliente->name,
            'email_cliente' => $cliente->email,
            'telefono' => $cliente->telefono ?? '988777666',
            'tipo_entrega' => 'envio',
            'direccion_envio' => 'Av. La Marina 122, Moche',
            'ciudad' => 'Trujillo',
            'subtotal' => $subtotal,
            'descuento' => 0,
            'envio' => $envio,
            'total' => $subtotal + $envio,
            'estado' => $estado,
            'metodo_pago' => $metodo,
        ], $extra));

        $pedido->items()->delete();
        foreach ($items as [$producto, $talla, $cantidad]) {
            $pedido->items()->create([
                'producto_id' => $producto->id,
                'nombre_producto' => $producto->nombre,
                'talla' => $talla,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio_final,
                'subtotal' => (float) $producto->precio_final * $cantidad,
            ]);
        }
    }
}
