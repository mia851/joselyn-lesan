<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\ProductoTalla;
use App\Models\Reclamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class CuentaController extends Controller
{
    /** Perfil del cliente con sus 3 apartados (datos, VIP, cupones). */
    public function perfil(Request $request)
    {
        $user = $request->user();

        return Inertia::render('Cuenta/Perfil', [
            // Solo cupones disponibles: activos, no gastados y no vencidos
            'cupones' => $user->cupones()
                ->where('activo', true)
                ->where(fn ($q) => $q->whereNull('usos_max')->orWhereColumn('usos', '<', 'usos_max'))
                ->where(fn ($q) => $q->whereNull('vigente_hasta')->orWhereDate('vigente_hasta', '>=', today()))
                ->latest()
                ->get(),
        ]);
    }

    public function actualizarPerfil(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'dni' => ['required', 'digits:8', Rule::unique('users', 'dni')->ignore($user->id)],
            'telefono' => 'required|digits:9',
        ], [
            'telefono.digits' => 'El teléfono debe tener exactamente 9 dígitos.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
        ]);

        if ($data['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->update($data);

        return back()->with('message', 'Tus datos fueron actualizados.');
    }

    public function actualizarPassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('message', 'Tu contraseña fue actualizada.');
    }

    public function pedidos(Request $request)
    {
        $pedidos = $request->user()
            ->pedidos()
            ->with('items')
            ->withCount('reclamos')
            ->latest()
            ->get()
            ->map(function ($pedido) {
                $pedido->puede_cancelar = $pedido->puedeCancelarse();
                // Puede reclamar si está dentro de los 7 días y aún no tiene reclamo
                $pedido->puede_reclamar = $pedido->created_at->gt(now()->subDays(7)) && $pedido->reclamos_count === 0;
                $pedido->requiere_comprobante = $pedido->requiereComprobante();

                return $pedido;
            });

        return Inertia::render('Cuenta/Pedidos', [
            'pedidos' => $pedidos,
        ]);
    }

    public function reclamos(Request $request)
    {
        return Inertia::render('Cuenta/Reclamos', [
            'reclamos' => $request->user()
                ->reclamos()
                ->with('pedido')
                ->latest()
                ->get(),
        ]);
    }

    /** El cliente sube el comprobante (voucher) de su pago Yape/Plin/transferencia. */
    public function subirComprobante(Request $request, Pedido $pedido)
    {
        if ($pedido->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $pedido->requiereComprobante()) {
            return back()->with('error', 'Este pedido no requiere comprobante.');
        }

        $data = $request->validate([
            'comprobante' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'numero_operacion' => 'nullable|string|max:60',
        ]);

        // Reemplazar comprobante anterior si lo hubiera
        if ($pedido->comprobante) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pedido->comprobante);
        }

        $pedido->update([
            'comprobante' => $request->file('comprobante')->store('comprobantes', 'public'),
            'numero_operacion' => $data['numero_operacion'] ?? null,
        ]);

        return back()->with('message', 'Comprobante enviado. Verificaremos tu pago y procesaremos tu pedido.');
    }

    /** CUS-19: el cliente cancela un pedido que aún no fue despachado. */
    public function cancelarPedido(Request $request, Pedido $pedido)
    {
        if ($pedido->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $pedido->puedeCancelarse()) {
            return back()->with('error', 'Este pedido ya no se puede cancelar.');
        }

        DB::transaction(function () use ($pedido) {
            // Devolver el stock reservado
            foreach ($pedido->items as $item) {
                ProductoTalla::where('producto_id', $item->producto_id)
                    ->where('talla', $item->talla)
                    ->increment('stock', $item->cantidad);
            }
            $pedido->update(['estado' => 'cancelado']);
        });

        return back()->with('message', 'Tu pedido fue cancelado y el stock fue restituido.');
    }
}
