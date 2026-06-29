<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { reclamoLabels, reclamoColors, tipoReclamoLabels } from '@/helpers';

const props = defineProps({ reclamos: Object, filtros: Object });

function filtrar(estado) {
    router.get(route('admin.reclamos.index'), estado ? { estado } : {}, { preserveScroll: true });
}
</script>

<template>
    <Head title="Reclamos" />
    <AdminLayout>
        <template #titulo>Reclamos y postventa</template>

        <div class="mb-4 flex flex-wrap gap-2">
            <button @click="filtrar('')" :class="['rounded-full px-4 py-1.5 text-sm font-medium', !filtros.estado ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200']">Todos</button>
            <button v-for="(label, key) in reclamoLabels" :key="key" @click="filtrar(key)" :class="['rounded-full px-4 py-1.5 text-sm font-medium', filtros.estado === key ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200']">{{ label }}</button>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-400">
                    <tr><th class="px-4 py-3">Reclamo</th><th class="px-4 py-3">Cliente</th><th class="px-4 py-3">Motivo</th><th class="px-4 py-3">Pedido</th><th class="px-4 py-3">Estado</th></tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="r in reclamos.data" :key="r.id" class="cursor-pointer hover:bg-gray-50" @click="router.visit(route('admin.reclamos.show', r.numero))">
                        <td class="px-4 py-3 font-mono text-xs text-indigo-600">{{ r.numero }}</td>
                        <td class="px-4 py-3">{{ r.user?.name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ tipoReclamoLabels[r.tipo] }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ r.pedido?.numero }}</td>
                        <td class="px-4 py-3"><span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', reclamoColors[r.estado]]">{{ reclamoLabels[r.estado] }}</span></td>
                    </tr>
                    <tr v-if="!reclamos.data.length"><td colspan="5" class="px-4 py-8 text-center text-gray-400">No hay reclamos.</td></tr>
                </tbody>
            </table>
        </div>

        <div v-if="reclamos.last_page > 1" class="mt-6 flex flex-wrap justify-center gap-1">
            <Link v-for="link in reclamos.links" :key="link.label" :href="link.url ?? ''" v-html="link.label"
                :class="['rounded-lg px-3 py-2 text-sm', link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50', !link.url && 'pointer-events-none opacity-40']" />
        </div>
    </AdminLayout>
</template>
