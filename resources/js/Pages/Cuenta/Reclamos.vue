<script setup>
import { Head, Link } from '@inertiajs/vue3';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import { reclamoLabels, reclamoColors, tipoReclamoLabels } from '@/helpers';

defineProps({ reclamos: Array });
</script>

<template>
    <Head title="Mis reclamos" />
    <TiendaLayout>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Mis reclamos</h1>
            <Link :href="route('cuenta.pedidos')" class="text-sm font-medium text-indigo-600 hover:underline">← Mis pedidos</Link>
        </div>

        <div v-if="reclamos.length" class="mt-6 space-y-4">
            <div v-for="r in reclamos" :key="r.id" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3">
                    <div>
                        <p class="font-mono font-bold text-gray-800">{{ r.numero }}</p>
                        <p class="text-xs text-gray-400">{{ tipoReclamoLabels[r.tipo] }} · Pedido {{ r.pedido?.numero }} · {{ new Date(r.created_at).toLocaleDateString('es-PE') }}</p>
                    </div>
                    <span :class="['rounded-full px-3 py-1 text-xs font-semibold', reclamoColors[r.estado]]">{{ reclamoLabels[r.estado] }}</span>
                </div>
                <p class="mt-3 font-semibold text-gray-800">{{ r.asunto }}</p>
                <p class="mt-1 text-sm text-gray-600">{{ r.descripcion }}</p>
                <div v-if="r.respuesta" class="mt-3 rounded-lg bg-indigo-50 p-3 text-sm text-indigo-800">
                    <span class="font-semibold">Respuesta de la tienda:</span> {{ r.respuesta }}
                </div>
            </div>
        </div>

        <div v-else class="mt-10 rounded-2xl bg-white p-16 text-center shadow-sm ring-1 ring-gray-100">
            <p class="text-6xl">📝</p>
            <p class="mt-4 text-lg font-semibold text-gray-700">No tienes reclamos</p>
            <p class="mt-1 text-sm text-gray-500">Puedes registrar un reclamo desde tus pedidos (hasta 7 días después de la entrega).</p>
        </div>
    </TiendaLayout>
</template>
