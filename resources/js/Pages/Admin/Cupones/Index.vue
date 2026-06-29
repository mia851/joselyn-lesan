<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money } from '@/helpers';

defineProps({ cupones: Array });

function eliminar(cupon) {
    if (confirm(`¿Eliminar el cupón ${cupon.codigo}?`)) {
        router.delete(route('admin.cupones.destroy', cupon.id), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Cupones" />
    <AdminLayout>
        <template #titulo>Cupones de descuento</template>

        <div class="mb-4 flex justify-end">
            <Link :href="route('admin.cupones.create')" class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-indigo-700">+ Nuevo cupón</Link>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-400">
                    <tr><th class="px-4 py-3">Código</th><th class="px-4 py-3">Descuento</th><th class="px-4 py-3">Mínimo</th><th class="px-4 py-3">Usos</th><th class="px-4 py-3">Estado</th><th class="px-4 py-3 text-right">Acciones</th></tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="c in cupones" :key="c.id" class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono font-bold text-indigo-600">{{ c.codigo }}</td>
                        <td class="px-4 py-3">{{ c.tipo === 'porcentaje' ? c.valor + '%' : money(c.valor) }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ money(c.minimo_compra) }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ c.usos }}{{ c.usos_max ? ' / ' + c.usos_max : '' }}</td>
                        <td class="px-4 py-3"><span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', c.activo ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500']">{{ c.activo ? 'Activo' : 'Inactivo' }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('admin.cupones.edit', c.id)" class="rounded-lg px-3 py-1.5 text-indigo-600 hover:bg-indigo-50">Editar</Link>
                            <button @click="eliminar(c)" class="rounded-lg px-3 py-1.5 text-rose-500 hover:bg-rose-50">Eliminar</button>
                        </td>
                    </tr>
                    <tr v-if="!cupones.length"><td colspan="6" class="px-4 py-8 text-center text-gray-400">No hay cupones.</td></tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
