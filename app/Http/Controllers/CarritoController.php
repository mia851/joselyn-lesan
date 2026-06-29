<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Support\Carrito;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CarritoController extends Controller
{
    public function index()
    {
        return Inertia::render('Tienda/Carrito', [
            'items' => $this->itemsConClave(),
            'subtotal' => Carrito::subtotal(),
            'envio' => (float) config('services.tienda.envio'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'talla' => 'required|string',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = Producto::with('tallas')->findOrFail($data['producto_id']);
        $user = $request->user();

        // Control de acceso VIP
        if (! $producto->accesiblePor($user)) {
            return back()->with('error', 'Este producto no está disponible para tu nivel de cliente.');
        }

        if ($producto->es_preventa) {
            if (! $user || ! $user->esVip()) {
                return back()->with('error', 'Las preventas son exclusivas para miembros VIP.');
            }
            // RN-02: VIP Plata (Nivel 1) → máximo 1 par en preventa por campaña
            if ($user->vip_level == 1 && ($this->paresPreventaEnCarrito() + $data['cantidad']) > 1) {
                return back()->with('error', 'Como VIP Plata puedes comprar máximo 1 par en preventa. Sube de nivel para llevar más.');
            }
        }

        $talla = $producto->tallas->firstWhere('talla', $data['talla']);

        if (! $talla || $talla->stock < 1) {
            return back()->with('error', 'La talla seleccionada no tiene stock disponible.');
        }

        $enCarrito = Carrito::items()[$producto->id.'-'.$data['talla']]['cantidad'] ?? 0;
        if ($enCarrito + $data['cantidad'] > $talla->stock) {
            return back()->with('error', 'No hay stock suficiente para esa cantidad.');
        }

        Carrito::agregar($producto, $data['talla'], $data['cantidad']);

        return back()->with('message', 'Producto agregado al carrito.');
    }

    public function update(Request $request, string $key)
    {
        $data = $request->validate([
            'cantidad' => 'required|integer|min:0',
        ]);

        Carrito::actualizar($key, $data['cantidad']);

        return back()->with('message', 'Carrito actualizado.');
    }

    public function destroy(string $key)
    {
        Carrito::quitar($key);

        return back()->with('message', 'Producto eliminado del carrito.');
    }

    /** Cuenta los pares de productos en preventa que ya hay en el carrito. */
    protected function paresPreventaEnCarrito(): int
    {
        $items = Carrito::items();
        if (empty($items)) {
            return 0;
        }

        $ids = collect($items)->pluck('producto_id')->unique();
        $preventaIds = Producto::whereIn('id', $ids)->where('es_preventa', true)->pluck('id')->all();

        return (int) collect($items)
            ->filter(fn ($i) => in_array($i['producto_id'], $preventaIds))
            ->sum('cantidad');
    }

    /** Devuelve los ítems incluyendo su clave para poder actualizarlos/eliminarlos. */
    protected function itemsConClave(): array
    {
        return collect(Carrito::items())
            ->map(fn ($item, $key) => array_merge($item, ['key' => $key]))
            ->values()
            ->all();
    }
}
