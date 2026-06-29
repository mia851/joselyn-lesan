<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import ProductoCard from '@/Components/ProductoCard.vue';

const props = defineProps({
    productos: Object,
    categorias: Array,
    marcas: Array,
    tallas: Array,
    filtros: Object,
});

const filtros = reactive({
    categoria: props.filtros.categoria ?? '',
    buscar: props.filtros.buscar ?? '',
    orden: props.filtros.orden ?? '',
    marca: props.filtros.marca ?? '',
    talla: props.filtros.talla ?? '',
});

function aplicar() {
    router.get(route('catalogo'), { ...filtros }, { preserveScroll: true, preserveState: true });
}

function limpiar() {
    filtros.categoria = '';
    filtros.buscar = '';
    filtros.orden = '';
    filtros.marca = '';
    filtros.talla = '';
    aplicar();
}
</script>

<template>
    <Head title="Catálogo" />
    <TiendaLayout>
        <div class="flex flex-col gap-8 lg:flex-row">
            <!-- Filtros -->
            <aside class="w-full shrink-0 lg:w-64">
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                    <h3 class="font-bold text-gray-900">Categorías</h3>
                    <ul class="mt-3 space-y-1 text-sm">
                        <li>
                            <button
                                @click="filtros.categoria = ''; aplicar()"
                                :class="['w-full rounded-lg px-3 py-2 text-left', filtros.categoria === '' ? 'bg-indigo-50 font-semibold text-indigo-600' : 'text-gray-600 hover:bg-gray-50']"
                            >Todas</button>
                        </li>
                        <li v-for="cat in categorias" :key="cat.id">
                            <button
                                @click="filtros.categoria = cat.slug; aplicar()"
                                :class="['w-full rounded-lg px-3 py-2 text-left', filtros.categoria === cat.slug ? 'bg-indigo-50 font-semibold text-indigo-600' : 'text-gray-600 hover:bg-gray-50']"
                            >{{ cat.nombre }}</button>
                        </li>
                    </ul>

                    <h3 class="mt-6 font-bold text-gray-900">Marca</h3>
                    <select v-model="filtros.marca" @change="aplicar" class="mt-3 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                        <option value="">Todas las marcas</option>
                        <option v-for="m in marcas" :key="m" :value="m">{{ m }}</option>
                    </select>

                    <h3 class="mt-6 font-bold text-gray-900">Talla</h3>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button
                            @click="filtros.talla = ''; aplicar()"
                            :class="['rounded-lg px-3 py-1.5 text-sm', filtros.talla === '' ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-600 hover:bg-gray-100']"
                        >Todas</button>
                        <button
                            v-for="t in tallas" :key="t"
                            @click="filtros.talla = t; aplicar()"
                            :class="['h-9 w-9 rounded-lg text-sm font-semibold', filtros.talla === t ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-600 hover:bg-gray-100']"
                        >{{ t }}</button>
                    </div>

                    <h3 class="mt-6 font-bold text-gray-900">Ordenar</h3>
                    <select v-model="filtros.orden" @change="aplicar" class="mt-3 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                        <option value="">Más recientes</option>
                        <option value="precio_asc">Precio: menor a mayor</option>
                        <option value="precio_desc">Precio: mayor a menor</option>
                    </select>

                    <button @click="limpiar" class="mt-5 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                        Limpiar filtros
                    </button>
                </div>
            </aside>

            <!-- Resultados -->
            <div class="flex-1">
                <div class="mb-5 flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">Catálogo</h1>
                    <p class="text-sm text-gray-500">{{ productos.total }} producto(s)</p>
                </div>

                <div v-if="productos.data.length" class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                    <ProductoCard v-for="p in productos.data" :key="p.id" :producto="p" />
                </div>
                <div v-else class="rounded-2xl bg-white p-12 text-center text-gray-500 ring-1 ring-gray-100">
                    No se encontraron productos con esos filtros.
                </div>

                <!-- Paginación -->
                <div v-if="productos.last_page > 1" class="mt-8 flex flex-wrap justify-center gap-1">
                    <Link
                        v-for="link in productos.links"
                        :key="link.label"
                        :href="link.url ?? ''"
                        v-html="link.label"
                        :class="[
                            'rounded-lg px-3 py-2 text-sm',
                            link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50',
                            !link.url && 'pointer-events-none opacity-40',
                        ]"
                        preserve-scroll
                    />
                </div>
            </div>
        </div>
    </TiendaLayout>
</template>
