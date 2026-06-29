<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money } from '@/helpers';

defineProps({ clientes: Object });

const nivelesVip = { 0: 'Normal', 1: 'VIP Plata', 2: 'VIP Oro', 3: 'VIP Diamante' };

function cambiarVip(cliente, nivel) {
    router.patch(route('admin.clientes.vip', cliente.id), { vip_level: Number(nivel) }, { preserveScroll: true });
}
</script>

<template>
    <Head title="Clientes" />
    <AdminLayout>
        <template #titulo>Clientes</template>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-center text-xs uppercase text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-left w-1/3">Cliente</th>
                        <th class="px-4 py-3">Pedidos</th>
                        <th class="px-4 py-3">Cupones</th>
                        <th class="px-4 py-3">Total gastado</th>
                        <th class="px-4 py-3">Nivel VIP</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-center">
                    <tr v-for="c in clientes.data" :key="c.id" class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-left">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700">{{ c.name.charAt(0) }}</span>
                                <div>
                                    <p class="font-medium text-gray-800">{{ c.name }} <span v-if="c.vip_level > 0" class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700">👑 {{ nivelesVip[c.vip_level] }}</span></p>
                                    <p class="text-xs text-gray-400">{{ c.email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ c.pedidos_count }}</td>
                        <td class="px-4 py-3">{{ c.cupones_count }}</td>
                        <td class="px-4 py-3 font-semibold">{{ money(c.total_gastado ?? 0) }}</td>
                        <td class="px-4 py-3">
                            <select :value="c.vip_level" @change="cambiarVip(c, $event.target.value)" class="mx-auto block rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                                <option v-for="(label, nivel) in nivelesVip" :key="nivel" :value="Number(nivel)">{{ label }}</option>
                            </select>
                        </td>
                    </tr>
                    <tr v-if="!clientes.data.length"><td colspan="5" class="px-4 py-8 text-center text-gray-400">No hay clientes registrados.</td></tr>
                </tbody>
            </table>
        </div>

        <div v-if="clientes.last_page > 1" class="mt-6 flex flex-wrap justify-center gap-1">
            <Link v-for="link in clientes.links" :key="link.label" :href="link.url ?? ''" v-html="link.label"
                :class="['rounded-lg px-3 py-2 text-sm', link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50', !link.url && 'pointer-events-none opacity-40']" />
        </div>
    </AdminLayout>
</template>