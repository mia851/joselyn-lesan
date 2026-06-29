<?php

namespace App\Services;

use App\Models\Pedido;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Pago con Mercado Pago (Checkout Pro). En modo real se crea una "preferencia"
 * y se redirige al usuario al checkout de Mercado Pago.
 */
class MercadoPagoService
{
    public function estaEnModoPrueba(): bool
    {
        return (bool) config('services.mercadopago.fake');
    }

    /**
     * Crea una preferencia y devuelve la URL de pago (init_point).
     *
     * @return array{ok: bool, init_point: ?string, error: ?string}
     */
    public function crearPreferencia(Pedido $pedido): array
    {
        if ($this->estaEnModoPrueba()) {
            // En modo prueba no redirigimos: el pago se simula como aprobado.
            return ['ok' => true, 'init_point' => null, 'error' => null];
        }

        try {
            $response = Http::withToken(config('services.mercadopago.access_token'))
                ->post('https://api.mercadopago.com/checkout/preferences', [
                    'items' => $pedido->items->map(fn ($i) => [
                        'title' => $i->nombre_producto,
                        'quantity' => (int) $i->cantidad,
                        'unit_price' => (float) $i->precio_unitario,
                        'currency_id' => 'PEN',
                    ])->push([
                        'title' => 'Envío',
                        'quantity' => 1,
                        'unit_price' => (float) $pedido->envio,
                        'currency_id' => 'PEN',
                    ])->all(),
                    'external_reference' => $pedido->numero,
                    'back_urls' => [
                        'success' => route('checkout.gracias', $pedido->numero),
                        'failure' => route('checkout.create'),
                    ],
                    'auto_return' => 'approved',
                ]);

            if ($response->successful()) {
                return ['ok' => true, 'init_point' => $response->json('init_point'), 'error' => null];
            }

            return ['ok' => false, 'init_point' => null, 'error' => 'No se pudo iniciar el pago con Mercado Pago.'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'init_point' => null, 'error' => 'Error de conexión con Mercado Pago.'];
        }
    }

    public function referenciaFake(): string
    {
        return 'mp_fake_'.Str::random(16);
    }
}
