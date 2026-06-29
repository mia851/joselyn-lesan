<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\ProductoTalla;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $pagados = Pedido::where('estado', '!=', 'cancelado');

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'ingresos' => (float) (clone $pagados)->whereIn('estado', ['pagado', 'enviado', 'entregado'])->sum('total'),
                'pedidos_total' => Pedido::count(),
                'pedidos_pendientes' => Pedido::whereIn('estado', ['pagado'])->count(),
                'productos' => Producto::count(),
                'clientes' => User::where('es_admin', false)->count(),
                'stock_bajo' => ProductoTalla::where('stock', '<=', 5)->count(),
            ],
            'ultimos_pedidos' => Pedido::latest()->take(6)->get(),
            'top_productos' => DB::table('pedido_items')
                ->select('nombre_producto', DB::raw('SUM(cantidad) as unidades'))
                ->groupBy('nombre_producto')
                ->orderByDesc('unidades')
                ->take(5)
                ->get(),
        ]);
    }
}
