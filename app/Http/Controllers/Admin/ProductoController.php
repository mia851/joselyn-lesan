<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductoController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Productos/Index', [
            'productos' => Producto::with('categoria')
                ->withSum('tallas as stock_total', 'stock')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Productos/Create', [
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function store(StoreProductoRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->slugUnico($data['nombre']);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($data);
        $this->sincronizarTallas($producto, $request->input('tallas', []));

        return redirect()->route('admin.productos.index')->with('message', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $producto->load('tallas');

        return Inertia::render('Admin/Productos/Edit', [
            'producto' => $producto,
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(StoreProductoRequest $request, Producto $producto)
    {
        $data = $request->validated();

        if ($data['nombre'] !== $producto->nombre) {
            $data['slug'] = $this->slugUnico($data['nombre'], $producto->id);
        }

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);
        $this->sincronizarTallas($producto, $request->input('tallas', []));

        return redirect()->route('admin.productos.index')->with('message', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        $producto->delete();

        return redirect()->route('admin.productos.index')->with('message', 'Producto eliminado.');
    }

    /** @param array<int, array{talla: string, stock: int}> $tallas */
    protected function sincronizarTallas(Producto $producto, array $tallas): void
    {
        $producto->tallas()->delete();
        foreach ($tallas as $t) {
            if (! empty($t['talla'])) {
                $producto->tallas()->create([
                    'talla' => (string) $t['talla'],
                    'stock' => (int) ($t['stock'] ?? 0),
                ]);
            }
        }
    }

    protected function slugUnico(string $nombre, ?int $ignorarId = null): string
    {
        $base = Str::slug($nombre);
        $slug = $base;
        $i = 1;
        while (Producto::where('slug', $slug)->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
