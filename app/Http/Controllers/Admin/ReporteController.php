<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        [$desde, $hasta] = $this->rango($request);
        $datos = $this->consolidar($desde, $hasta);

        return Inertia::render('Admin/Reportes/Index', array_merge($datos, [
            'filtros' => ['desde' => $desde->toDateString(), 'hasta' => $hasta->toDateString()],
            'generadoPor' => $request->user()->name,
        ]));
    }

    public function exportar(Request $request): StreamedResponse
    {
        [$desde, $hasta] = $this->rango($request);
        $datos = $this->consolidar($desde, $hasta);

        $nombre = 'reporte_ventas_'.$desde->toDateString().'_a_'.$hasta->toDateString().'.csv';

        return response()->streamDownload(function () use ($datos, $desde, $hasta, $request) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Joselyn Lesan - Reporte de Ventas']);
            fputcsv($out, ['Periodo', $desde->toDateString().' a '.$hasta->toDateString()]);
            fputcsv($out, ['Generado por', $request->user()->name, now()->format('Y-m-d H:i')]);
            fputcsv($out, []);
            fputcsv($out, ['Ingresos totales', $datos['resumen']['ingresos']]);
            fputcsv($out, ['Pedidos', $datos['resumen']['pedidos']]);
            fputcsv($out, ['Unidades vendidas', $datos['resumen']['unidades']]);
            fputcsv($out, []);
            fputcsv($out, ['Producto', 'Unidades', 'Ingresos']);
            foreach ($datos['topProductos'] as $p) {
                fputcsv($out, [$p->nombre_producto, $p->unidades, $p->ingresos]);
            }
            fclose($out);
        }, $nombre, ['Content-Type' => 'text/csv']);
    }

    protected function rango(Request $request): array
    {
        $desde = $request->date('desde') ?? now()->startOfMonth();
        $hasta = $request->date('hasta') ?? now()->endOfDay();

        return [$desde->startOfDay(), $hasta->endOfDay()];
    }

    protected function consolidar($desde, $hasta): array
    {
        $base = Pedido::whereBetween('created_at', [$desde, $hasta])
            ->whereIn('estado', ['pagado', 'preparando', 'enviado', 'listo_retiro', 'entregado']);

        $itemsBase = DB::table('pedido_items')
            ->join('pedidos', 'pedidos.id', '=', 'pedido_items.pedido_id')
            ->whereBetween('pedidos.created_at', [$desde, $hasta])
            ->whereIn('pedidos.estado', ['pagado', 'preparando', 'enviado', 'listo_retiro', 'entregado']);

        return [
            'resumen' => [
                'ingresos' => (float) (clone $base)->sum('total'),
                'pedidos' => (clone $base)->count(),
                'unidades' => (int) (clone $itemsBase)->sum('pedido_items.cantidad'),
                'ticket_promedio' => round((float) (clone $base)->avg('total') ?? 0, 2),
            ],
            'porDia' => (clone $base)
                ->select(DB::raw('DATE(created_at) as dia'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as pedidos'))
                ->groupBy('dia')->orderBy('dia')->get(),
            'topProductos' => (clone $itemsBase)
                ->select('pedido_items.nombre_producto', DB::raw('SUM(pedido_items.cantidad) as unidades'), DB::raw('SUM(pedido_items.subtotal) as ingresos'))
                ->groupBy('pedido_items.nombre_producto')->orderByDesc('unidades')->take(10)->get(),
        ];
    }
}
