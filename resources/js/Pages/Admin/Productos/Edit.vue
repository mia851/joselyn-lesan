<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import Form from '@/Pages/Admin/Productos/Form.vue';

const props = defineProps({
    producto: Object,
    categorias: Array,
});

const form = useForm({
    nombre: props.producto.nombre,
    sku: props.producto.sku,
    marca: props.producto.marca ?? '',
    categoria_id: props.producto.categoria_id,
    descripcion: props.producto.descripcion ?? '',
    precio: props.producto.precio,
    precio_oferta: props.producto.precio_oferta ?? '',
    imagen: null,
    destacado: props.producto.destacado,
    activo: props.producto.activo,
    es_preventa: props.producto.es_preventa,
    es_exclusivo: props.producto.es_exclusivo,
    vip_nivel_requerido: props.producto.vip_nivel_requerido,
    tallas: props.producto.tallas.map((t) => ({ talla: t.talla, stock: t.stock })),
});

function guardar() {
    form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.productos.update', props.producto.slug));
}
</script>

<template>
    <Head title="Editar producto" />
    <AdminLayout>
        <template #titulo>Editar producto</template>

        <form @submit.prevent="guardar">
            <Form :form="form" :categorias="categorias" :imagen-actual="producto.imagen" />
            <div class="mt-6 flex justify-end gap-3">
                <Link :href="route('admin.productos.index')" class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</Link>
                <button type="submit" :disabled="form.processing" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-semibold text-white shadow hover:bg-indigo-700 disabled:opacity-50">Actualizar producto</button>
            </div>
        </form>
    </AdminLayout>
</template>
