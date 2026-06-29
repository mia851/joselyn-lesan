<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import ProductoCard from '@/Components/ProductoCard.vue';
import { money, imagenUrl } from '@/helpers';

const props = defineProps({
    producto: Object,
    relacionados: Array,
});

const img = computed(() => imagenUrl(props.producto.imagen));
const tieneOferta = computed(() => props.producto.precio_oferta && Number(props.producto.precio_oferta) > 0);
const tallaSeleccionada = ref(null);

const form = useForm({
    producto_id: props.producto.id,
    talla: '',
    cantidad: 1,
});

function seleccionarTalla(t) {
    if (t.stock < 1) return;
    tallaSeleccionada.value = t;
    form.talla = t.talla;
    if (form.cantidad > t.stock) form.cantidad = t.stock;
}

function agregar() {
    if (!form.talla) return;
    form.post(route('carrito.store'), { preserveScroll: true });
}
</script>

<template>
    <Head :title="producto.nombre" />
    <TiendaLayout>
        <nav class="mb-6 text-sm text-gray-500">
            <Link :href="route('home')" class="hover:text-indigo-600">Inicio</Link> /
            <Link :href="route('catalogo')" class="hover:text-indigo-600">Catálogo</Link> /
            <span class="text-gray-700">{{ producto.nombre }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-2">
            <!-- Imagen -->
            <div class="relative aspect-square overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-50 to-gray-100 ring-1 ring-gray-100">
                <img v-if="img" :src="img" :alt="producto.nombre" class="h-full w-full object-cover" />
                <div v-else class="flex h-full w-full items-center justify-center text-[10rem] text-indigo-200">👟</div>
                <span v-if="tieneOferta" class="absolute left-5 top-5 rounded-full bg-rose-500 px-3 py-1 text-sm font-bold text-white">OFERTA</span>
                <div class="absolute right-5 top-5 flex flex-col items-end gap-2">
                    <span v-if="producto.es_exclusivo" class="rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 px-3 py-1 text-sm font-bold text-white shadow">💎 EXCLUSIVO</span>
                    <span v-else-if="producto.es_preventa" class="rounded-full bg-gradient-to-r from-amber-400 to-yellow-500 px-3 py-1 text-sm font-bold text-white shadow">👑 PREVENTA VIP</span>
                </div>
            </div>

            <!-- Info -->
            <div>
                <p v-if="producto.categoria" class="text-sm font-medium uppercase tracking-wide text-indigo-500">{{ producto.categoria.nombre }}</p>
                <h1 class="mt-1 text-3xl font-extrabold text-gray-900">{{ producto.nombre }}</h1>
                <p v-if="producto.marca" class="mt-1 text-sm text-gray-500">Marca: <span class="font-semibold">{{ producto.marca }}</span></p>

                <div class="mt-4 flex items-baseline gap-3">
                    <span class="text-3xl font-extrabold text-gray-900">{{ money(producto.precio_final) }}</span>
                    <span v-if="tieneOferta" class="text-lg text-gray-400 line-through">{{ money(producto.precio) }}</span>
                </div>

                <p class="mt-5 text-gray-600">{{ producto.descripcion }}</p>

                <!-- Tallas -->
                <div class="mt-7">
                    <p class="text-sm font-semibold text-gray-800">Selecciona tu talla</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button
                            v-for="t in producto.tallas"
                            :key="t.id"
                            @click="seleccionarTalla(t)"
                            :disabled="t.stock < 1"
                            :class="[
                                'flex h-12 w-12 items-center justify-center rounded-xl border text-sm font-semibold transition',
                                t.stock < 1 ? 'cursor-not-allowed border-gray-100 bg-gray-50 text-gray-300 line-through' :
                                tallaSeleccionada?.id === t.id ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-gray-200 bg-white text-gray-700 hover:border-indigo-400',
                            ]"
                        >{{ t.talla }}</button>
                    </div>
                    <p v-if="tallaSeleccionada" class="mt-2 text-xs text-gray-500">{{ tallaSeleccionada.stock }} disponibles en talla {{ tallaSeleccionada.talla }}</p>
                </div>

                <!-- Cantidad + agregar -->
                <div class="mt-6 flex items-center gap-3">
                    <div class="flex items-center rounded-xl border border-gray-200">
                        <button @click="form.cantidad > 1 && form.cantidad--" class="px-3 py-2 text-lg text-gray-500 hover:text-gray-800">−</button>
                        <span class="w-10 text-center font-semibold">{{ form.cantidad }}</span>
                        <button @click="(!tallaSeleccionada || form.cantidad < tallaSeleccionada.stock) && form.cantidad++" class="px-3 py-2 text-lg text-gray-500 hover:text-gray-800">+</button>
                    </div>
                    <button
                        @click="agregar"
                        :disabled="!form.talla || form.processing"
                        class="flex-1 rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white shadow-lg transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{ form.talla ? '🛒 Agregar al carrito' : 'Elige una talla' }}
                    </button>
                </div>

                <div class="mt-6 grid grid-cols-3 gap-3 text-center text-xs text-gray-500">
                    <div class="rounded-xl bg-white p-3 ring-1 ring-gray-100">🚚<br />Envío Perú</div>
                    <div class="rounded-xl bg-white p-3 ring-1 ring-gray-100">🔒<br />Pago seguro</div>
                    <div class="rounded-xl bg-white p-3 ring-1 ring-gray-100">↩️<br />Cambios fáciles</div>
                </div>
            </div>
        </div>

        <!-- Relacionados -->
        <section v-if="relacionados.length" class="mt-16">
            <h2 class="text-xl font-bold text-gray-900">También te puede gustar</h2>
            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                <ProductoCard v-for="p in relacionados" :key="p.id" :producto="p" />
            </div>
        </section>
    </TiendaLayout>
</template>
