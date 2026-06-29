<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class MembresiaController extends Controller
{
    /** Planes de membresía VIP de Joselyn Lesan. */
    public static function planes(): array
    {
        return [
            1 => [
                'nivel' => 1, 'nombre' => 'VIP Plata', 'precio' => 49.00,
                'color' => 'slate',
                'beneficios' => [
                    'Acceso a preventas anticipadas',
                    'Hasta 1 par por campaña de preventa',
                    'Envío preferente',
                ],
            ],
            2 => [
                'nivel' => 2, 'nombre' => 'VIP Oro', 'precio' => 99.00,
                'color' => 'amber',
                'beneficios' => [
                    'Todo lo de VIP Plata',
                    'Pares ilimitados en preventas',
                    'Descuentos exclusivos en campañas',
                    'Atención prioritaria',
                ],
            ],
            3 => [
                'nivel' => 3, 'nombre' => 'VIP Diamante', 'precio' => 199.00,
                'color' => 'indigo',
                'beneficios' => [
                    'Todo lo de VIP Oro',
                    'Acceso a productos exclusivos de colección',
                    'Lanzamientos numerados y limitados',
                    'Asesor personal de compras',
                ],
            ],
        ];
    }

    public function index()
    {
        return Inertia::render('Cuenta/Membresias', [
            'planes' => array_values(self::planes()),
            'nivelActual' => (int) (auth()->user()?->vip_level ?? 0),
            // 👇 Cambiamos env() por config() para que nunca falle por la caché 👇
            'culqi_public_key' => config('services.culqi.public_key'),
        ]);
    }

    public function comprar(Request $request)
    {
        // 👇 Validación actualizada para recibir el token de Culqi desde la ventana flotante 👇
        $data = $request->validate([
            'nivel' => 'required|integer|between:1,3',
            'culqi_token' => 'required|string', 
        ]);

        $user = $request->user();

        if ($user->vip_level >= $data['nivel']) {
            return back()->with('error', 'Ya cuentas con este nivel VIP o uno superior.');
        }

        // Pago simulado de la membresía (modo prueba).
        $user->update(['vip_level' => $data['nivel']]);

        $nombre = self::planes()[$data['nivel']]['nombre'];

        return redirect()->route('membresias.index')
            ->with('message', "¡Felicidades! Ahora eres miembro {$nombre}. Ya tienes acceso a tus beneficios.");
    }
}