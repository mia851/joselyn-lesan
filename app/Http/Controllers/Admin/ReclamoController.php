<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReclamoController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Reclamos/Index', [
            'reclamos' => Reclamo::with('user', 'pedido')
                ->when($request->estado, fn ($q) => $q->where('estado', $request->estado))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'filtros' => $request->only('estado'),
        ]);
    }

    public function show(Reclamo $reclamo)
    {
        $reclamo->load('user', 'pedido.items');

        return Inertia::render('Admin/Reclamos/Show', [
            'reclamo' => $reclamo,
        ]);
    }

    public function update(Request $request, Reclamo $reclamo)
    {
        $data = $request->validate([
            'estado' => 'required|in:pendiente,en_revision,aprobado,rechazado',
            // El dictamen requiere justificación al rechazar
            'respuesta' => 'required_if:estado,rechazado|nullable|string|max:2000',
        ]);

        $reclamo->update($data);

        return back()->with('message', 'Reclamo actualizado.');
    }
}
