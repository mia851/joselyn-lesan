<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';

const props = defineProps({ cupon: Object });

const form = useForm({
    codigo: props.cupon.codigo,
    tipo: props.cupon.tipo,
    valor: props.cupon.valor,
    minimo_compra: props.cupon.minimo_compra,
    usos_max: props.cupon.usos_max ?? '',
    vigente_hasta: props.cupon.vigente_hasta ? props.cupon.vigente_hasta.substring(0, 10) : '',
    activo: props.cupon.activo,
});

function guardar() {
    form.put(route('admin.cupones.update', props.cupon.id));
}
</script>

<template>
    <Head title="Editar cupón" />
    <AdminLayout>
        <template #titulo>Editar cupón</template>
        <form @submit.prevent="guardar" class="max-w-xl space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            <div>
                <label class="text-sm font-medium text-gray-700">Código</label>
                <input v-model="form.codigo" type="text" class="mt-1 w-full rounded-lg border-gray-200 uppercase focus:border-indigo-400 focus:ring-indigo-400" />
                <p v-if="form.errors.codigo" class="mt-1 text-xs text-rose-500">{{ form.errors.codigo }}</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-gray-700">Tipo</label>
                    <select v-model="form.tipo" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400">
                        <option value="porcentaje">Porcentaje (%)</option>
                        <option value="monto">Monto fijo (S/)</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Valor</label>
                    <input v-model="form.valor" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Compra mínima (S/)</label>
                    <input v-model="form.minimo_compra" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Usos máximos (opcional)</label>
                    <input v-model="form.usos_max" type="number" min="1" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Vigente hasta (opcional)</label>
                    <input v-model="form.vigente_hasta" type="date" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input v-model="form.activo" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" /> Activo
            </label>
            <div class="flex justify-end gap-3 pt-2">
                <Link :href="route('admin.cupones.index')" class="rounded-xl border border-gray-200 px-5 py-2.5 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</Link>
                <button type="submit" :disabled="form.processing" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-semibold text-white shadow hover:bg-indigo-700 disabled:opacity-50">Actualizar</button>
            </div>
        </form>
    </AdminLayout>
</template>
