<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Integración con la pasarela de pago Culqi (https://docs.culqi.com).
 *
 * Si config('services.culqi.fake') es true, simula un cargo exitoso
 * para poder probar la tienda sin llaves reales.
 */
class CulqiService
{
    public function estaEnModoPrueba(): bool
    {
        return (bool) config('services.culqi.fake');
    }

    /**
     * Crea un cargo a partir de un token de tarjeta generado en el frontend.
     *
     * @return array{ok: bool, charge_id: ?string, error: ?string}
     */
    public function crearCargo(string $token, int $montoCentimos, string $email, string $descripcion): array
    {
        // ---- Modo simulado (sin llaves reales) ----
        if ($this->estaEnModoPrueba()) {
            return [
                'ok' => true,
                'charge_id' => 'fake_'.Str::random(20),
                'error' => null,
            ];
        }

        // ---- Cargo real contra la API de Culqi ----
        try {
            $response = Http::withToken(config('services.culqi.secret_key'))
                ->acceptJson()
                ->post('https://api.culqi.com/v2/charges', [
                    'amount' => $montoCentimos,      // en céntimos (S/ 10.00 => 1000)
                    'currency_code' => 'PEN',
                    'email' => $email,
                    'source_id' => $token,
                    'description' => Str::limit($descripcion, 80),
                ]);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'charge_id' => $response->json('id'),
                    'error' => null,
                ];
            }

            return [
                'ok' => false,
                'charge_id' => null,
                'error' => $response->json('user_message')
                    ?? $response->json('merchant_message')
                    ?? 'No se pudo procesar el pago.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'charge_id' => null,
                'error' => 'Error de conexión con la pasarela de pago.',
            ];
        }
    }
}
