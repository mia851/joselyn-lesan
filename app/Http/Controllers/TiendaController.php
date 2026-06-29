<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoTalla;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TiendaController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();

        return Inertia::render('Tienda/Home', [
            'destacados' => Producto::with('categoria')
                ->where('activo', true)
                ->where('destacado', true)
                ->where('es_preventa', false)
                ->accesiblePara($user)
                ->latest()
                ->take(8)
                ->get(),
            'categorias' => Categoria::where('activo', true)
                ->withCount('productos')
                ->orderBy('nombre')
                ->get(),
            'hayPreventas' => Producto::where('activo', true)->where('es_preventa', true)->exists(),
        ]);
    }

    public function catalogo(Request $request)
    {
        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->where('es_preventa', false)
            ->accesiblePara($request->user())
            ->when($request->categoria, function ($q) use ($request) {
                $q->whereHas('categoria', fn ($c) => $c->where('slug', $request->categoria));
            })
            ->when($request->buscar, function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('nombre', 'like', '%'.$request->buscar.'%')
                        ->orWhere('marca', 'like', '%'.$request->buscar.'%');
                });
            })
            ->when($request->marca, fn ($q) => $q->where('marca', $request->marca))
            ->when($request->talla, function ($q) use ($request) {
                $q->whereHas('tallas', fn ($t) => $t->where('talla', $request->talla)->where('stock', '>', 0));
            })
            ->when($request->orden === 'precio_asc', fn ($q) => $q->orderBy('precio'))
            ->when($request->orden === 'precio_desc', fn ($q) => $q->orderByDesc('precio'))
            ->when(! in_array($request->orden, ['precio_asc', 'precio_desc']), fn ($q) => $q->latest())
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Tienda/Catalogo', [
            'productos' => $productos,
            'categorias' => Categoria::where('activo', true)->orderBy('nombre')->get(),
            'marcas' => Producto::where('activo', true)->whereNotNull('marca')->distinct()->orderBy('marca')->pluck('marca'),
            'tallas' => ProductoTalla::distinct()->orderByRaw('CAST(talla AS UNSIGNED)')->pluck('talla'),
            'filtros' => $request->only(['categoria', 'buscar', 'orden', 'marca', 'talla']),
        ]);
    }

    /** Sección exclusiva de preventas para clientes VIP. */
    public function preventas(Request $request)
    {
        $user = $request->user();

        if (! $user || ! $user->esVip()) {
            return redirect()->route('membresias.index')
                ->with('error', 'Las preventas son exclusivas para miembros VIP. ¡Únete para acceder!');
        }

        return Inertia::render('Tienda/Preventas', [
            'productos' => Producto::with('categoria')
                ->where('activo', true)
                ->where('es_preventa', true)
                ->accesiblePara($user)
                ->latest()
                ->get(),
            'nivelActual' => (int) $user->vip_level,
        ]);
    }

    public function show(Request $request, Producto $producto)
    {
        abort_unless($producto->activo, 404);
        // Productos exclusivos/VIP no son visibles para quien no tiene el nivel.
        abort_unless($producto->accesiblePor($request->user()), 404);

        $producto->load([
            'categoria',
            'tallas' => fn ($q) => $q->orderByRaw('CAST(talla AS UNSIGNED)'),
            'imagenes',
        ]);

        return Inertia::render('Tienda/Producto', [
            'producto' => $producto,
            'relacionados' => Producto::with('categoria')
                ->where('activo', true)
                ->where('categoria_id', $producto->categoria_id)
                ->where('id', '!=', $producto->id)
                ->where('es_preventa', false)
                ->accesiblePara($request->user())
                ->take(4)
                ->get(),
        ]);
    }
}
