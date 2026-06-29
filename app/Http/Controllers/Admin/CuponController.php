<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CuponController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Cupones/Index', [
            'cupones' => Cupon::latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Cupones/Create');
    }

    public function store(Request $request)
    {
        Cupon::create($this->validar($request));

        return redirect()->route('admin.cupones.index')->with('message', 'Cupón creado.');
    }

    public function edit(Cupon $cupon)
    {
        return Inertia::render('Admin/Cupones/Edit', ['cupon' => $cupon]);
    }

    public function update(Request $request, Cupon $cupon)
    {
        $cupon->update($this->validar($request, $cupon->id));

        return redirect()->route('admin.cupones.index')->with('message', 'Cupón actualizado.');
    }

    public function destroy(Cupon $cupon)
    {
        $cupon->delete();

        return redirect()->route('admin.cupones.index')->with('message', 'Cupón eliminado.');
    }

    protected function validar(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('cupones', 'codigo')->ignore($id)],
            'tipo' => 'required|in:porcentaje,monto',
            'valor' => 'required|numeric|min:0',
            'minimo_compra' => 'nullable|numeric|min:0',
            'usos_max' => 'nullable|integer|min:1',
            'vigente_hasta' => 'nullable|date',
            'activo' => 'boolean',
        ]);

        $data['codigo'] = strtoupper($data['codigo']);
        $data['minimo_compra'] = $data['minimo_compra'] ?? 0;
        $data['activo'] = $request->boolean('activo');

        return $data;
    }
}
