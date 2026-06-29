<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money, imagenUrl } from '@/helpers';

defineProps({ productos: Object });

function eliminar(producto) {
    if (confirm(`¿Eliminar "${producto.nombre}"?`)) {
        router.delete(route('admin.productos.destroy', producto.slug), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Productos" />
    <AdminLayout>
        <template #titulo>Productos</template>

        <div class="mb-4 flex justify-end">
            <Link :href="route('admin.productos.create')" class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-indigo-700">+ Nuevo producto</Link>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Producto</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="p in productos.data" :key="p.id" class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-indigo-50 to-gray-100">
                                    <img v-if="imagenUrl(p.imagen)" :src="imagenUrl(p.imagen)" class="h-full w-full object-cover" />
                                    <span v-else class="text-xl text-indigo-300">👟</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        {{ p.nombre }}
                                    </p>
                                    <p class="text-xs text-gray-400">{{ p.sku }}</p>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2 text-gray-600">
                                <span>{{ p.categoria?.nombre ?? '—' }}</span>
                                <span v-if="Number(p.stock_total ?? 0) === 0" class="inline-flex items-center gap-1 rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">🚨 Agotado</span>
                                <span v-else-if="Number(p.stock_total ?? 0) <= 10" class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">⚠️ Stock bajo</span>
                            </div>
                        </td>
                        
                        <td class="px-4 py-3 font-medium">{{ money(p.precio_final) }}</td>
                        
                        <td class="px-4 py-3">
                            <span :class="[
                                'rounded-full px-2 py-0.5 text-xs font-semibold', 
                                Number(p.stock_total ?? 0) > 10 ? 'bg-green-100 text-green-700' : 
                                Number(p.stock_total ?? 0) > 0 ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700'
                            ]">
                                {{ p.stock_total ?? 0 }} u.
                            </span>
                        </td>
                        
                        <td class="px-4 py-3">
                            <span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', p.activo ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">{{ p.activo ? 'Activo' : 'Inactivo' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('admin.productos.edit', p.slug)" class="rounded-lg px-3 py-1.5 text-indigo-600 hover:bg-indigo-50">Editar</Link>
                            <button @click="eliminar(p)" class="rounded-lg px-3 py-1.5 text-rose-500 hover:bg-rose-50">Eliminar</button>
                        </td>
                    </tr>
                    <tr v-if="!productos.data.length"><td colspan="6" class="px-4 py-8 text-center text-gray-400">No hay productos.</td></tr>
                </tbody>
            </table>
        </div>

        <div v-if="productos.last_page > 1" class="mt-6 flex flex-wrap justify-center gap-1">
            <Link v-for="link in productos.links" :key="link.label" :href="link.url ?? ''" v-html="link.label"
                :class="['rounded-lg px-3 py-2 text-sm', link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50', !link.url && 'pointer-events-none opacity-40']" />
        </div>
    </AdminLayout>
</template>