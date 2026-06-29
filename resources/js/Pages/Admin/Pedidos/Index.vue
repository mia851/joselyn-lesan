<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money, estadoLabels, estadoColors } from '@/helpers';

const props = defineProps({ pedidos: Object, filtros: Object });

function filtrar(estado) {
    router.get(route('admin.pedidos.index'), estado ? { estado } : {}, { preserveScroll: true });
}
</script>

<template>
    <Head title="Pedidos" />
    <AdminLayout>
        <template #titulo>Pedidos</template>

        <div class="mb-4 flex flex-wrap gap-2">
            <button @click="filtrar('')" :class="['rounded-full px-4 py-1.5 text-sm font-medium', !filtros.estado ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200']">Todos</button>
            <button v-for="(label, key) in estadoLabels" :key="key" @click="filtrar(key)" :class="['rounded-full px-4 py-1.5 text-sm font-medium', filtros.estado === key ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200']">{{ label }}</button>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Pedido</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Ítems</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="p in pedidos.data" :key="p.id" class="cursor-pointer hover:bg-gray-50" @click="router.visit(route('admin.pedidos.show', p.numero))">
                        <td class="px-4 py-3 font-mono text-xs text-indigo-600">{{ p.numero }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ p.nombre_cliente }}</p>
                            <p class="text-xs text-gray-400">{{ p.email_cliente }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ new Date(p.created_at).toLocaleDateString('es-PE') }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ p.items_count }}</td>
                        <td class="px-4 py-3"><span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', estadoColors[p.estado]]">{{ estadoLabels[p.estado] }}</span></td>
                        <td class="px-4 py-3 text-right font-semibold">{{ money(p.total) }}</td>
                    </tr>
                    <tr v-if="!pedidos.data.length"><td colspan="6" class="px-4 py-8 text-center text-gray-400">No hay pedidos.</td></tr>
                </tbody>
            </table>
        </div>

        <div v-if="pedidos.last_page > 1" class="mt-6 flex flex-wrap justify-center gap-1">
            <Link v-for="link in pedidos.links" :key="link.label" :href="link.url ?? ''" v-html="link.label"
                :class="['rounded-lg px-3 py-2 text-sm', link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50', !link.url && 'pointer-events-none opacity-40']" />
        </div>
    </AdminLayout>
</template>
