<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Pedidos/Index', [
            'pedidos' => Pedido::withCount('items')
                ->when($request->estado, fn ($q) => $q->where('estado', $request->estado))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'filtros' => $request->only('estado'),
        ]);
    }

    public function show(Pedido $pedido)
    {
        $pedido->load('items', 'user');

        return Inertia::render('Admin/Pedidos/Show', [
            'pedido' => $pedido,
        ]);
    }

    public function updateEstado(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado' => 'required|in:pendiente_pago,pagado,preparando,enviado,listo_retiro,entregado,cancelado',
            'courier' => 'nullable|string|max:50',
            'numero_seguimiento' => 'nullable|string|max:60',
        ]);

        $pedido->update($data);

        return back()->with('message', 'Estado del pedido actualizado.');
    }

    /** El encargado confirma que el pago manual (Yape/Plin/transf.) fue recibido. */
    public function confirmarPago(Pedido $pedido)
    {
        if ($pedido->estado !== 'pendiente_pago') {
            return back()->with('error', 'Este pedido ya no está pendiente de pago.');
        }

        $pedido->update(['estado' => 'pagado']);

        return back()->with('message', "Pago del pedido {$pedido->numero} confirmado.");
    }
}
