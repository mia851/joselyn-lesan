<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CategoriaController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Categorias/Index', [
            'categorias' => Categoria::withCount('productos')->orderBy('nombre')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Categorias/Create');
    }

    public function store(StoreCategoriaRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->slugUnico($data['nombre']);
        $data['activo'] = $request->boolean('activo');

        Categoria::create($data);

        return redirect()->route('admin.categorias.index')->with('message', 'Categoría creada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return Inertia::render('Admin/Categorias/Edit', [
            'categoria' => $categoria,
        ]);
    }

    public function update(StoreCategoriaRequest $request, Categoria $categoria)
    {
        $data = $request->validated();

        if ($data['nombre'] !== $categoria->nombre) {
            $data['slug'] = $this->slugUnico($data['nombre'], $categoria->id);
        }
        $data['activo'] = $request->boolean('activo');

        $categoria->update($data);

        return redirect()->route('admin.categorias.index')->with('message', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('message', 'Categoría eliminada.');
    }

    protected function slugUnico(string $nombre, ?int $ignorarId = null): string
    {
        $base = Str::slug($nombre);
        $slug = $base;
        $i = 1;
        while (Categoria::where('slug', $slug)->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
