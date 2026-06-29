    <script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { money, imagenUrl } from '@/helpers';

const props = defineProps({
    producto: { type: Object, required: true },
});

const img = computed(() => imagenUrl(props.producto.imagen));
const tieneOferta = computed(() => props.producto.precio_oferta && Number(props.producto.precio_oferta) > 0);
</script>

<template>
    <Link
        :href="route('producto.show', producto.slug)"
        class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 transition hover:shadow-lg"
    >
        <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-indigo-50 to-gray-100">
            <img v-if="img" :src="img" :alt="producto.nombre" class="h-full w-full object-cover transition group-hover:scale-105" />
            <div v-else class="flex h-full w-full flex-col items-center justify-center text-indigo-300">
                <span class="text-6xl">👟</span>
            </div>
            <span v-if="tieneOferta" class="absolute left-3 top-3 rounded-full bg-rose-500 px-2.5 py-1 text-xs font-bold text-white">OFERTA</span>
            <div class="absolute right-3 top-3 flex flex-col items-end gap-1">
                <span v-if="producto.es_exclusivo" class="rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 px-2.5 py-1 text-[10px] font-bold text-white shadow">💎 EXCLUSIVO</span>
                <span v-else-if="producto.es_preventa" class="rounded-full bg-gradient-to-r from-amber-400 to-yellow-500 px-2.5 py-1 text-[10px] font-bold text-white shadow">👑 PREVENTA</span>
            </div>
        </div>
        <div class="flex flex-1 flex-col p-4">
            <p v-if="producto.categoria" class="text-xs font-medium uppercase tracking-wide text-indigo-500">
                {{ producto.categoria.nombre }}
            </p>
            <h3 class="mt-1 line-clamp-2 flex-1 text-sm font-semibold text-gray-800">{{ producto.nombre }}</h3>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-lg font-bold text-gray-900">{{ money(producto.precio_final) }}</span>
                <span v-if="tieneOferta" class="text-sm text-gray-400 line-through">{{ money(producto.precio) }}</span>
            </div>
        </div>
    </Link>
</template>
