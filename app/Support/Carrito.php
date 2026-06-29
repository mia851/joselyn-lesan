<?php

namespace App\Support;

use App\Models\Producto;
use Illuminate\Support\Facades\Session;

/**
 * Carrito de compras basado en sesión.
 * Cada ítem se identifica por "productoId-talla".
 */
class Carrito
{
    protected const KEY = 'carrito';

    /** @return array<string, array> */
    public static function items(): array
    {
        return Session::get(self::KEY, []);
    }

    public static function agregar(Producto $producto, string $talla, int $cantidad = 1): void
    {
        $items = self::items();
        $key = $producto->id.'-'.$talla;

        $cantidadActual = $items[$key]['cantidad'] ?? 0;

        $items[$key] = [
            'producto_id' => $producto->id,
            'nombre'      => $producto->nombre,
            'slug'        => $producto->slug,
            'talla'       => $talla,
            'precio'      => (float) $producto->precio_final,
            'imagen'      => $producto->imagen,
            'cantidad'    => $cantidadActual + $cantidad,
        ];

        Session::put(self::KEY, $items);
    }

    public static function actualizar(string $key, int $cantidad): void
    {
        $items = self::items();
        if (! isset($items[$key])) {
            return;
        }

        if ($cantidad <= 0) {
            unset($items[$key]);
        } else {
            $items[$key]['cantidad'] = $cantidad;
        }

        Session::put(self::KEY, $items);
    }

    public static function quitar(string $key): void
    {
        $items = self::items();
        unset($items[$key]);
        Session::put(self::KEY, $items);
    }

    public static function vaciar(): void
    {
        Session::forget(self::KEY);
    }

    public static function cantidadItems(): int
    {
        return array_sum(array_map(fn ($i) => $i['cantidad'], self::items()));
    }

    public static function subtotal(): float
    {
        return array_sum(array_map(fn ($i) => $i['precio'] * $i['cantidad'], self::items()));
    }
}
