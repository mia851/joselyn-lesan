<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Mail\PedidoConfirmado;
use App\Models\Cupon;
use App\Models\Pedido;
use App\Models\ProductoTalla;
use App\Services\CulqiService;
use App\Services\MercadoPagoService;
use App\Services\PayPalService;
use App\Support\Carrito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    public function create()
    {
        if (Carrito::cantidadItems() === 0) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        [$cuponCodigo, $descuento] = $this->cuponDeSesion(Carrito::subtotal());

        return Inertia::render('Tienda/Checkout', [
            'items' => collect(Carrito::items())->values(),
            'subtotal' => Carrito::subtotal(),
            'descuento' => $descuento,
            'cuponCodigo' => $cuponCodigo,
            'envioCosto' => (float) config('services.tienda.envio'),
            'paypalClientId' => config('services.paypal.client_id'),
        ]);
    }

    public function aplicarCupon(Request $request)
    {
        $data = $request->validate(['codigo' => 'required|string']);
        $codigo = strtoupper(trim($data['codigo']));

        $cupon = Cupon::where('codigo', $codigo)->first();
        if (! $cupon || ! $cupon->esValido(Carrito::subtotal(), $request->user())) {
            session()->forget('cupon');

            return back()->with('error', 'El cupón no es válido o no aplica a tu compra.');
        }

        session()->put('cupon', $codigo);

        return back()->with('message', "Cupón {$codigo} aplicado.");
    }

    public function quitarCupon()
    {
        session()->forget('cupon');

        return back()->with('message', 'Cupón retirado.');
    }

    public function store(CheckoutRequest $request, CulqiService $culqi, PayPalService $paypal, MercadoPagoService $mp)
    {
        $items = Carrito::items();
        if (count($items) === 0) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        $subtotal = Carrito::subtotal();
        [$cuponCodigo, $descuento] = $this->cuponDeSesion($subtotal);
        $envio = $request->input('tipo_entrega') === 'recojo' ? 0.0 : (float) config('services.tienda.envio');
        $total = max(0, $subtotal - $descuento + $envio);
        $metodo = $request->input('metodo_pago');

        $extra = compact('cuponCodigo', 'descuento');

        if ($metodo === 'tarjeta') {
            $cargo = $culqi->crearCargo($request->input('culqi_token'), (int) round($total * 100), $request->input('email_cliente'), 'Pedido Joselyn Lesan');
            if (! $cargo['ok']) {
                return back()->with('error', $cargo['error'] ?? 'El pago con tarjeta fue rechazado.');
            }

            return $this->finalizar($request, $items, $subtotal, $envio, $total, 'pagado', 'tarjeta', $cargo['charge_id'], $extra);
        }

        if ($metodo === 'paypal') {
            $cap = $paypal->capturar($request->input('paypal_order_id'), $total, $request->input('email_cliente'));
            if (! $cap['ok']) {
                return back()->with('error', $cap['error'] ?? 'El pago con PayPal fue rechazado.');
            }

            return $this->finalizar($request, $items, $subtotal, $envio, $total, 'pagado', 'paypal', $cap['referencia'], $extra);
        }

        if ($metodo === 'mercadopago') {
            if ($mp->estaEnModoPrueba()) {
                return $this->finalizar($request, $items, $subtotal, $envio, $total, 'pagado', 'mercadopago', $mp->referenciaFake(), $extra);
            }

            $pedido = $this->crearPedido($request, $items, $subtotal, $envio, $total, 'pendiente_pago', 'mercadopago', null, $extra);
            $pref = $mp->crearPreferencia($pedido->load('items'));
            if (! $pref['ok']) {
                return back()->with('error', $pref['error']);
            }
            Carrito::vaciar();
            session()->forget('cupon');

            return Inertia::location($pref['init_point']);
        }

        return $this->finalizar($request, $items, $subtotal, $envio, $total, 'pendiente_pago', $metodo, null, $extra);
    }

    public function gracias(Pedido $pedido)
    {
        $pedido->load('items');

        return Inertia::render('Tienda/Confirmacion', [
            'pedido' => $pedido,
            'pagos' => config('services.tienda.pagos'),
        ]);
    }

    protected function finalizar($request, array $items, float $subtotal, float $envio, float $total, string $estado, string $metodo, ?string $referencia, array $extra = [])
    {
        try {
            $pedido = $this->crearPedido($request, $items, $subtotal, $envio, $total, $estado, $metodo, $referencia, $extra);
        } catch (\Throwable $e) {
            return back()->with('error', 'Ocurrió un error al registrar tu pedido. Si pagaste, tu pago será verificado.');
        }

        Carrito::vaciar();
        session()->forget('cupon');

        // Correo de confirmación (CUS-15)
        try {
            Mail::to($pedido->email_cliente)->send(new PedidoConfirmado($pedido->load('items')));
        } catch (\Throwable $e) {
            // No bloquear el pedido si falla el correo
        }

        return redirect()->route('checkout.gracias', $pedido->numero);
    }

    protected function crearPedido($request, array $items, float $subtotal, float $envio, float $total, string $estado, string $metodo, ?string $referencia = null, array $extra = []): Pedido
    {
        return DB::transaction(function () use ($request, $items, $subtotal, $envio, $total, $estado, $metodo, $referencia, $extra) {
            $pedido = Pedido::create([
                'numero' => $this->generarNumero(),
                'user_id' => $request->user()?->id,
                'nombre_cliente' => $request->input('nombre_cliente'),
                'email_cliente' => $request->input('email_cliente'),
                'telefono' => $request->input('telefono'),
                'tipo_entrega' => $request->input('tipo_entrega', 'envio'),
                'direccion_envio' => $request->input('tipo_entrega') === 'recojo' ? 'Recojo en tienda' : $request->input('direccion_envio'),
                'ciudad' => $request->input('tipo_entrega') === 'recojo' ? 'Trujillo' : $request->input('ciudad'),
                'referencia' => $request->input('referencia'),
                'subtotal' => $subtotal,
                'descuento' => $extra['descuento'] ?? 0,
                'cupon_codigo' => $extra['cuponCodigo'] ?? null,
                'envio' => $envio,
                'total' => $total,
                'estado' => $estado,
                'metodo_pago' => $metodo,
                'culqi_charge_id' => $referencia,
            ]);

            foreach ($items as $item) {
                $pedido->items()->create([
                    'producto_id' => $item['producto_id'],
                    'nombre_producto' => $item['nombre'],
                    'talla' => $item['talla'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'subtotal' => $item['precio'] * $item['cantidad'],
                ]);

                $talla = ProductoTalla::where('producto_id', $item['producto_id'])
                    ->where('talla', $item['talla'])
                    ->lockForUpdate()
                    ->first();

                if ($talla) {
                    $talla->decrement('stock', min($item['cantidad'], $talla->stock));
                }
            }

            // Registrar uso del cupón
            if (! empty($extra['cuponCodigo'])) {
                Cupon::where('codigo', $extra['cuponCodigo'])->increment('usos');
            }

            return $pedido;
        });
    }

    /** Devuelve [codigo, descuento] del cupón guardado en sesión, validado. */
    protected function cuponDeSesion(float $subtotal): array
    {
        $codigo = session('cupon');
        if (! $codigo) {
            return [null, 0.0];
        }

        $cupon = Cupon::where('codigo', $codigo)->first();
        if (! $cupon || ! $cupon->esValido($subtotal, auth()->user())) {
            return [null, 0.0];
        }

        return [$codigo, $cupon->calcularDescuento($subtotal)];
    }

    protected function generarNumero(): string
    {
        $base = 'PED-'.now()->format('ymd');
        do {
            $numero = $base.'-'.Str::upper(Str::random(4));
        } while (Pedido::where('numero', $numero)->exists());

        return $numero;
    }
}
