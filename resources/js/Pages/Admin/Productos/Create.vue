<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import Form from '@/Pages/Admin/Productos/Form.vue';

defineProps({ categorias: Array });

const form = useForm({
    nombre: '',
    sku: '',
    marca: '',
    categoria_id: null,
    descripcion: '',
    precio: '',
    precio_oferta: '',
    imagen: null,
    destacado: false,
    activo: true,
    es_preventa: false,
    es_exclusivo: false,
    vip_nivel_requerido: 0,
    tallas: [{ talla: '', stock: 0 }],
});

function guardar() {
    form.post(route('admin.productos.store'));
}
</script>

<template>
    <Head title="Nuevo producto" />
    <AdminLayout>
        <template #titulo>Nuevo producto</template>

        <form @submit.prevent="guardar">
            <Form :form="form" :categorias="categorias" />
            <div class="mt-6 flex justify-end gap-3">
                <Link :href="route('admin.productos.index')" class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</Link>
                <button type="submit" :disabled="form.processing" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-semibold text-white shadow hover:bg-indigo-700 disabled:opacity-50">Guardar producto</button>
            </div>
        </form>
    </AdminLayout>
</template>
