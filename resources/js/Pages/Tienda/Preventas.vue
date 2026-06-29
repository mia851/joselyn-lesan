<script setup>
import { Head, Link } from '@inertiajs/vue3';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import ProductoCard from '@/Components/ProductoCard.vue';

defineProps({
    productos: Array,
    nivelActual: Number,
});

const niveles = { 1: 'VIP Plata', 2: 'VIP Oro', 3: 'VIP Diamante' };
</script>

<template>
    <Head title="Preventas VIP" />
    <TiendaLayout>
        <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-amber-500 via-amber-600 to-yellow-600 px-8 py-12 text-white sm:px-14">
            <p class="text-sm font-semibold uppercase tracking-widest text-amber-100">Acceso anticipado</p>
            <h1 class="mt-2 text-4xl font-extrabold sm:text-5xl">👑 Preventas exclusivas VIP</h1>
            <p class="mt-3 max-w-2xl text-amber-50">Eres miembro <b>{{ niveles[nivelActual] }}</b>. Reserva estos modelos antes que nadie.</p>
        </section>

        <div v-if="productos.length" class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            <ProductoCard v-for="p in productos" :key="p.id" :producto="p" />
        </div>
        <div v-else class="mt-10 rounded-2xl bg-white p-16 text-center shadow-sm ring-1 ring-gray-100">
            <p class="text-6xl">👑</p>
            <p class="mt-4 text-lg font-semibold text-gray-700">Aún no hay preventas activas para tu nivel</p>
            <p class="mt-1 text-sm text-gray-500">Sube de nivel VIP para acceder a más lanzamientos exclusivos.</p>
            <Link :href="route('membresias.index')" class="mt-6 inline-block rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white hover:bg-indigo-700">Ver membresías</Link>
        </div>
    </TiendaLayout>
</template>
