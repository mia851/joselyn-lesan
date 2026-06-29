<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money, estadoLabels, estadoColors } from '@/helpers';

defineProps({
    stats: Object,
    ultimos_pedidos: Array,
    top_productos: Array,
});

// Agregamos `?? 0` para proteger la vista en caso de que el backend envíe datos nulos
const tarjetas = (s) => [
    { label: 'Ingresos', valor: money(s?.ingresos ?? 0), icon: '💰', color: 'bg-green-50 text-green-700' },
    { label: 'Pedidos', valor: s?.pedidos_total ?? 0, icon: '📦', color: 'bg-blue-50 text-blue-700' },
    { label: 'Por enviar', valor: s?.pedidos_pendientes ?? 0, icon: '🚚', color: 'bg-amber-50 text-amber-700' },
    { label: 'Productos', valor: s?.productos ?? 0, icon: '👟', color: 'bg-indigo-50 text-indigo-700' },
    { label: 'Clientes', valor: s?.clientes ?? 0, icon: '👥', color: 'bg-violet-50 text-violet-700' },
    { label: 'Stock bajo', valor: s?.stock_bajo ?? 0, icon: '⚠️', color: 'bg-rose-50 text-rose-700' },
];
</script>

<template>
    <Head title="Dashboard" />
    <AdminLayout>
        <template #titulo>Dashboard</template>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            <div v-for="t in tarjetas(stats)" :key="t.label" class="rounded-2xl bg-white p-5 shadow-sm">
                <div :class="['flex h-10 w-10 items-center justify-center rounded-xl text-xl', t.color]">{{ t.icon }}</div>
                <p class="mt-3 text-2xl font-extrabold text-gray-900">{{ t.valor }}</p>
                <p class="text-sm text-gray-500">{{ t.label }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-gray-800">Últimos pedidos</h2>
                    <Link :href="route('admin.pedidos.index')" class="text-sm text-indigo-600 hover:underline">Ver todos</Link>
                </div>
                <table class="mt-4 w-full text-sm">
                    <thead class="text-left text-xs uppercase text-gray-400">
                        <tr><th class="pb-2">Pedido</th><th class="pb-2">Cliente</th><th class="pb-2">Estado</th><th class="pb-2 text-right">Total</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="p in ultimos_pedidos" :key="p.id">
                            <td class="py-2 font-mono text-xs">
                                <Link :href="route('admin.pedidos.show', p.numero)" class="text-indigo-600 hover:underline">{{ p.numero }}</Link>
                            </td>
                            <td class="py-2">{{ p.nombre_cliente }}</td>
                            <td class="py-2"><span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', estadoColors[p.estado]]">{{ estadoLabels[p.estado] }}</span></td>
                            <td class="py-2 text-right font-semibold">{{ money(p.total) }}</td>
                        </tr>
                        <tr v-if="!ultimos_pedidos.length"><td colspan="4" class="py-6 text-center text-gray-400">Aún no hay pedidos.</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Más vendidos</h2>
                <ul class="mt-4 space-y-3">
                    <li v-for="(t, i) in top_productos" :key="i" class="flex items-center gap-3 text-sm">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">{{ i + 1 }}</span>
                        <span class="flex-1 text-gray-700">{{ t.nombre_producto }}</span>
                        <span class="font-semibold text-gray-900">{{ t.unidades }}</span>
                    </li>
                    <li v-if="!top_productos.length" class="py-4 text-center text-gray-400">Sin ventas todavía.</li>
                </ul>
            </div>
        </div>
    </AdminLayout>
</template>