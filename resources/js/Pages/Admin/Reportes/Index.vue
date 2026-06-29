<script setup>
import { Head, router } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money } from '@/helpers';

const props = defineProps({
    resumen: Object,
    porDia: Array,
    topProductos: Array,
    filtros: Object,
    generadoPor: String,
});

const filtros = reactive({ desde: props.filtros.desde, hasta: props.filtros.hasta });

function aplicar() {
    router.get(route('admin.reportes.index'), { ...filtros }, { preserveScroll: true });
}

function exportar() {
    window.location.href = route('admin.reportes.exportar', { ...filtros });
}

function imprimir() {
    window.print();
}

// Función segura para convertir el total a número (limpia comas por si acaso)
const parseNum = (val) => Number(String(val).replace(/,/g, '')) || 0;

// Usamos parseNum para calcular el día con más ventas
const maxDia = computed(() => Math.max(1, ...props.porDia.map((d) => parseNum(d.total))));
</script>

<template>
    <Head title="Reportes" />
    <AdminLayout>
        <template #titulo>Reportes de ventas</template>

        <div class="mb-5 flex flex-wrap items-end gap-3 rounded-2xl bg-white p-4 shadow-sm">
            <div>
                <label class="text-xs font-medium text-gray-500">Desde</label>
                <input v-model="filtros.desde" type="date" class="mt-1 block rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Hasta</label>
                <input v-model="filtros.hasta" type="date" class="mt-1 block rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
            </div>
            <button @click="aplicar" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Aplicar</button>
            <button @click="exportar" class="rounded-lg border border-gray-200 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">⬇️ Exportar CSV</button>
            <button @click="imprimir" class="rounded-lg border border-gray-200 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">🖨️ Imprimir / PDF</button>
        </div>

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-2xl font-extrabold text-gray-900">{{ money(resumen.ingresos) }}</p><p class="text-sm text-gray-500">Ingresos</p></div>
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-2xl font-extrabold text-gray-900">{{ resumen.pedidos }}</p><p class="text-sm text-gray-500">Pedidos</p></div>
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-2xl font-extrabold text-gray-900">{{ resumen.unidades }}</p><p class="text-sm text-gray-500">Unidades vendidas</p></div>
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-2xl font-extrabold text-gray-900">{{ money(resumen.ticket_promedio) }}</p><p class="text-sm text-gray-500">Ticket promedio</p></div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
                <h2 class="font-bold text-gray-800">Ingresos por día</h2>
                <div v-if="porDia.length" class="mt-6 flex h-48 items-end gap-2">
                    <div v-for="d in porDia" :key="d.dia" class="group flex h-full flex-1 flex-col items-center justify-end">
                        <span class="mb-1 text-[10px] text-gray-400 opacity-0 transition-opacity group-hover:opacity-100">{{ money(d.total) }}</span>
                        
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t bg-gradient-to-t from-indigo-500 to-violet-500 transition-all duration-500" 
                                 :style="{ height: `${(parseNum(d.total) / maxDia) * 100}%` }">
                            </div>
                        </div>

                        <span class="mt-1 text-[10px] text-gray-400">{{ d.dia.substring(5) }}</span>
                    </div>
                </div>
                <p v-else class="mt-6 text-center text-sm text-gray-400">Sin ventas en el periodo seleccionado.</p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Más vendidos</h2>
                <ul class="mt-4 space-y-3">
                    <li v-for="(p, i) in topProductos" :key="i" class="flex items-center gap-3 text-sm">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">{{ i + 1 }}</span>
                        <span class="flex-1 text-gray-700">{{ p.nombre_producto }}</span>
                        <span class="font-semibold text-gray-900">{{ p.unidades }}u</span>
                    </li>
                    <li v-if="!topProductos.length" class="py-4 text-center text-gray-400">Sin datos.</li>
                </ul>
            </div>
        </div>

        <p class="mt-6 text-xs text-gray-400">Reporte generado por {{ generadoPor }} · {{ new Date().toLocaleString('es-PE') }} · Joselyn Lesan</p>
    </AdminLayout>
</template>