<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReclamoRequest;
use App\Models\Pedido;
use App\Models\Reclamo;
use Illuminate\Support\Str;

class ReclamoController extends Controller
{
    public function store(StoreReclamoRequest $request)
    {
        $pedido = Pedido::findOrFail($request->input('pedido_id'));

        if ($pedido->user_id !== $request->user()->id) {
            abort(403);
        }

        // RN-04: plazo máximo de 7 días calendario
        if ($pedido->created_at->lt(now()->subDays(7))) {
            return back()->with('error', 'El plazo de 7 días para reclamar este pedido ya venció.');
        }

        $ruta = null;
        if ($request->hasFile('evidencia')) {
            $ruta = $request->file('evidencia')->store('reclamos', 'public');
        }

        Reclamo::create([
            'numero' => 'REC-'.now()->format('ymd').'-'.Str::upper(Str::random(4)),
            'user_id' => $request->user()->id,
            'pedido_id' => $pedido->id,
            'tipo' => $request->input('tipo'),
            'asunto' => $request->input('asunto'),
            'descripcion' => $request->input('descripcion'),
            'evidencia' => $ruta,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('cuenta.reclamos')->with('message', 'Tu reclamo fue registrado. Te responderemos pronto.');
    }
}
