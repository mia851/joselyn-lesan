<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';

defineProps({ categorias: Array });

function eliminar(cat) {
    if (confirm(`¿Eliminar la categoría "${cat.nombre}"?`)) {
        router.delete(route('admin.categorias.destroy', cat.id), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Categorías" />
    <AdminLayout>
        <template #titulo>Categorías</template>

        <div class="mb-4 flex justify-end">
            <Link :href="route('admin.categorias.create')" class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-indigo-700">+ Nueva categoría</Link>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-400">
                    <tr><th class="px-4 py-3">Nombre</th><th class="px-4 py-3">Productos</th><th class="px-4 py-3">Estado</th><th class="px-4 py-3 text-right">Acciones</th></tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="c in categorias" :key="c.id" class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ c.nombre }}</p>
                            <p class="text-xs text-gray-400">{{ c.descripcion }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ c.productos_count }}</td>
                        <td class="px-4 py-3"><span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', c.activo ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">{{ c.activo ? 'Activa' : 'Inactiva' }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('admin.categorias.edit', c.id)" class="rounded-lg px-3 py-1.5 text-indigo-600 hover:bg-indigo-50">Editar</Link>
                            <button @click="eliminar(c)" class="rounded-lg px-3 py-1.5 text-rose-500 hover:bg-rose-50">Eliminar</button>
                        </td>
                    </tr>
                    <tr v-if="!categorias.length"><td colspan="4" class="px-4 py-8 text-center text-gray-400">No hay categorías.</td></tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
