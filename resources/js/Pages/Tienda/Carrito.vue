<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import { money, imagenUrl } from '@/helpers';

const props = defineProps({
    items: Array,
    subtotal: Number,
    envio: Number,
});

const total = computed(() => Number(props.subtotal) + (props.items.length ? Number(props.envio) : 0));

function cambiarCantidad(item, delta) {
    const nueva = item.cantidad + delta;
    if (nueva < 1) return;
    router.patch(route('carrito.update', item.key), { cantidad: nueva }, { preserveScroll: true });
}

function quitar(item) {
    router.delete(route('carrito.destroy', item.key), { preserveScroll: true });
}
</script>

<template>
    <Head title="Carrito" />
    <TiendaLayout>
        <h1 class="text-2xl font-bold text-gray-900">Mi carrito</h1>

        <div v-if="items.length" class="mt-6 grid gap-8 lg:grid-cols-3">
            <!-- Lista -->
            <div class="space-y-3 lg:col-span-2">
                <div v-for="item in items" :key="item.key" class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-indigo-50 to-gray-100">
                        <img v-if="imagenUrl(item.imagen)" :src="imagenUrl(item.imagen)" class="h-full w-full object-cover" />
                        <span v-else class="text-3xl text-indigo-300">👟</span>
                    </div>
                    <div class="flex-1">
                        <Link :href="route('producto.show', item.slug)" class="font-semibold text-gray-800 hover:text-indigo-600">{{ item.nombre }}</Link>
                        <p class="text-sm text-gray-500">Talla: {{ item.talla }}</p>
                        <p class="text-sm font-bold text-gray-900">{{ money(item.precio) }}</p>
                    </div>
                    <div class="flex items-center rounded-lg border border-gray-200">
                        <button @click="cambiarCantidad(item, -1)" class="px-2.5 py-1 text-gray-500 hover:text-gray-800">−</button>
                        <span class="w-8 text-center text-sm font-semibold">{{ item.cantidad }}</span>
                        <button @click="cambiarCantidad(item, 1)" class="px-2.5 py-1 text-gray-500 hover:text-gray-800">+</button>
                    </div>
                    <div class="w-24 text-right font-bold text-gray-900">{{ money(item.precio * item.cantidad) }}</div>
                    <button @click="quitar(item)" class="text-gray-300 hover:text-rose-500">🗑️</button>
                </div>
            </div>

            <!-- Resumen -->
            <div class="h-fit rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <h2 class="font-bold text-gray-900">Resumen</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd class="font-medium">{{ money(subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Envío</dt><dd class="font-medium">{{ money(envio) }}</dd></div>
                    <div class="flex justify-between border-t pt-3 text-base font-bold"><dt>Total</dt><dd class="text-indigo-600">{{ money(total) }}</dd></div>
                </dl>
                <Link :href="route('checkout.create')" class="mt-5 block rounded-xl bg-indigo-600 py-3 text-center font-bold text-white shadow-lg transition hover:bg-indigo-700">
                    Finalizar compra →
                </Link>
                <Link :href="route('catalogo')" class="mt-3 block text-center text-sm text-gray-500 hover:text-indigo-600">Seguir comprando</Link>
            </div>
        </div>

        <div v-else class="mt-10 rounded-2xl bg-white p-16 text-center shadow-sm ring-1 ring-gray-100">
            <p class="text-6xl">🛒</p>
            <p class="mt-4 text-lg font-semibold text-gray-700">Tu carrito está vacío</p>
            <p class="mt-1 text-sm text-gray-500">Agrega productos para verlos aquí.</p>
            <Link :href="route('catalogo')" class="mt-6 inline-block rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white hover:bg-indigo-700">Ir al catálogo</Link>
        </div>
    </TiendaLayout>
</template>
