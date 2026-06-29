<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cupon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ClienteController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Clientes/Index', [
            'clientes' => User::where('es_admin', false)
                ->withCount('pedidos')
                ->withCount('cupones')
                ->withSum('pedidos as total_gastado', 'total')
                ->latest()
                ->paginate(15),
        ]);
    }

    /** El admin entrega un cupón personal a un cliente. */
    public function darCupon(Request $request, User $cliente)
    {
        $data = $request->validate([
            'tipo' => 'required|in:porcentaje,monto',
            'valor' => 'required|numeric|min:1',
            'minimo_compra' => 'nullable|numeric|min:0',
        ]);

        Cupon::create([
            'user_id' => $cliente->id,
            'codigo' => 'REGALO-'.Str::upper(Str::random(6)),
            'tipo' => $data['tipo'],
            'valor' => $data['valor'],
            'minimo_compra' => $data['minimo_compra'] ?? 0,
            'usos_max' => 1,
            'activo' => true,
        ]);

        return back()->with('message', "Cupón entregado a {$cliente->name}.");
    }

    /** CUS-25: asignar o modificar el nivel VIP de un cliente. */
    public function updateVip(Request $request, User $cliente)
    {
        $data = $request->validate([
            'vip_level' => 'required|integer|between:0,3',
        ]);

        $cliente->update(['vip_level' => $data['vip_level']]);

        return back()->with('message', "Nivel VIP de {$cliente->name} actualizado.");
    }
}
