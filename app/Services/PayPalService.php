<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Pago con PayPal. El frontend (botones de PayPal) aprueba una orden y
 * entrega su orderID, que aquí se captura.
 */
class PayPalService
{
    public function estaEnModoPrueba(): bool
    {
        return (bool) config('services.paypal.fake');
    }

    /**
     * @return array{ok: bool, referencia: ?string, error: ?string}
     */
    public function capturar(string $orderId, float $monto, string $email): array
    {
        if ($this->estaEnModoPrueba()) {
            return ['ok' => true, 'referencia' => 'pp_fake_'.Str::random(16), 'error' => null];
        }

        try {
            $token = Http::asForm()
                ->withBasicAuth(config('services.paypal.client_id'), config('services.paypal.secret'))
                ->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', ['grant_type' => 'client_credentials'])
                ->json('access_token');

            $captura = Http::withToken($token)
                ->post("https://api-m.sandbox.paypal.com/v2/checkout/orders/{$orderId}/capture");

            if ($captura->successful() && $captura->json('status') === 'COMPLETED') {
                return ['ok' => true, 'referencia' => $captura->json('id'), 'error' => null];
            }

            return ['ok' => false, 'referencia' => null, 'error' => 'No se pudo confirmar el pago con PayPal.'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'referencia' => null, 'error' => 'Error de conexión con PayPal.'];
        }
    }
}
