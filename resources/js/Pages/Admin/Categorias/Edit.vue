<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';

const props = defineProps({ categoria: Object });

const form = useForm({
    nombre: props.categoria.nombre,
    descripcion: props.categoria.descripcion ?? '',
    activo: props.categoria.activo,
});

function guardar() {
    form.put(route('admin.categorias.update', props.categoria.id));
}
</script>

<template>
    <Head title="Editar categoría" />
    <AdminLayout>
        <template #titulo>Editar categoría</template>

        <form @submit.prevent="guardar" class="max-w-xl rounded-2xl bg-white p-6 shadow-sm">
            <div>
                <label class="text-sm font-medium text-gray-700">Nombre</label>
                <input v-model="form.nombre" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                <p v-if="form.errors.nombre" class="mt-1 text-xs text-rose-500">{{ form.errors.nombre }}</p>
            </div>
            <div class="mt-4">
                <label class="text-sm font-medium text-gray-700">Descripción (opcional)</label>
                <textarea v-model="form.descripcion" rows="3" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400"></textarea>
            </div>
            <label class="mt-4 flex items-center gap-2 text-sm text-gray-700">
                <input v-model="form.activo" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" /> Activa
            </label>
            <div class="mt-6 flex justify-end gap-3">
                <Link :href="route('admin.categorias.index')" class="rounded-xl border border-gray-200 px-5 py-2.5 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</Link>
                <button type="submit" :disabled="form.processing" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-semibold text-white shadow hover:bg-indigo-700 disabled:opacity-50">Actualizar</button>
            </div>
        </form>
    </AdminLayout>
</template>
