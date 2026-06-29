<script setup>
import { computed } from 'vue';
import { pasosSeguimiento, couriers } from '@/helpers';

const props = defineProps({
    pedido: { type: Object, required: true },
});

const cancelado = computed(() => props.pedido.estado === 'cancelado');
const pasos = computed(() => pasosSeguimiento(props.pedido));
const courierUrl = computed(() => couriers[props.pedido.courier] || '');
</script>

<template>
    <div>
        <!-- Cancelado -->
        <div v-if="cancelado" class="flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
            ❌ Este pedido fue cancelado
        </div>

        <!-- Línea de tiempo -->
        <div v-else>
            <div class="flex items-start">
                <template v-for="(p, i) in pasos" :key="p.n">
                    <div class="flex flex-1 flex-col items-center text-center">
                        <div :class="['flex h-9 w-9 items-center justify-center rounded-full text-sm transition',
                            p.completado ? 'bg-indigo-600 text-white shadow' : 'bg-gray-100 text-gray-400',
                            p.activo ? 'ring-4 ring-indigo-200' : '']">
                            <span v-if="p.completado && !p.activo">✓</span>
                            <span v-else>{{ p.icon }}</span>
                        </div>
                        <span :class="['mt-2 text-[11px] leading-tight', p.completado ? 'font-semibold text-gray-800' : 'text-gray-400']">{{ p.label }}</span>
                    </div>
                    <!-- conector -->
                    <div v-if="i < pasos.length - 1" :class="['mt-4 h-0.5 flex-1', pasos[i + 1].completado ? 'bg-indigo-600' : 'bg-gray-200']"></div>
                </template>
            </div>

            <!-- Número de seguimiento del courier -->
            <div v-if="pedido.numero_seguimiento" class="mt-4 flex flex-wrap items-center gap-2 rounded-xl bg-indigo-50 px-4 py-3 text-sm">
                <span class="text-gray-600">🚚 {{ pedido.courier || 'Courier' }} · Seguimiento:</span>
                <span class="font-mono font-bold text-indigo-700">{{ pedido.numero_seguimiento }}</span>
                <a v-if="courierUrl" :href="courierUrl" target="_blank" rel="noopener" class="ml-auto rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">Rastrear envío →</a>
            </div>
        </div>
    </div>
</template>
