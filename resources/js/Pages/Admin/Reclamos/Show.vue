<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Pages/AdminLayout.vue';
import { money, reclamoLabels, reclamoColors, tipoReclamoLabels } from '@/helpers';
import { imagenUrl } from '@/helpers';

const props = defineProps({ reclamo: Object });

const form = useForm({ estado: props.reclamo.estado, respuesta: props.reclamo.respuesta ?? '' });

function guardar() {
    form.patch(route('admin.reclamos.update', props.reclamo.numero), { preserveScroll: true });
}

const evidenciaUrl = props.reclamo.evidencia ? `/storage/${props.reclamo.evidencia}` : null;
</script>

<template>
    <Head :title="`Reclamo ${reclamo.numero}`" />
    <AdminLayout>
        <template #titulo>Reclamo {{ reclamo.numero }}</template>
        <Link :href="route('admin.reclamos.index')" class="text-sm text-indigo-600 hover:underline">← Volver a reclamos</Link>

        <div class="mt-4 grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="font-bold text-gray-800">{{ reclamo.asunto }}</h2>
                        <span :class="['rounded-full px-3 py-1 text-xs font-semibold', reclamoColors[reclamo.estado]]">{{ reclamoLabels[reclamo.estado] }}</span>
                    </div>
                    <p class="mt-1 text-sm text-gray-400">{{ tipoReclamoLabels[reclamo.tipo] }} · {{ new Date(reclamo.created_at).toLocaleString('es-PE') }}</p>
                    <p class="mt-4 text-gray-700">{{ reclamo.descripcion }}</p>

                    <div v-if="evidenciaUrl" class="mt-4">
                        <p class="text-sm font-semibold text-gray-700">Evidencia adjunta</p>
                        <a :href="evidenciaUrl" target="_blank" class="mt-2 inline-block">
                            <img v-if="!reclamo.evidencia.endsWith('.pdf')" :src="evidenciaUrl" class="max-h-60 rounded-xl ring-1 ring-gray-200" />
                            <span v-else class="rounded-lg bg-indigo-50 px-4 py-2 text-sm text-indigo-600">📄 Ver PDF adjunto</span>
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-gray-800">Cliente y pedido</h2>
                    <div class="mt-3 grid gap-2 text-sm text-gray-600 sm:grid-cols-2">
                        <p><span class="text-gray-400">Cliente:</span> {{ reclamo.user?.name }}</p>
                        <p><span class="text-gray-400">Correo:</span> {{ reclamo.user?.email }}</p>
                        <p><span class="text-gray-400">Pedido:</span> {{ reclamo.pedido?.numero }}</p>
                        <p><span class="text-gray-400">Total pedido:</span> {{ money(reclamo.pedido?.total ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="h-fit rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Dictamen</h2>
                <label class="mt-4 block text-sm font-medium text-gray-700">Estado</label>
                <select v-model="form.estado" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                    <option v-for="(label, key) in reclamoLabels" :key="key" :value="key">{{ label }}</option>
                </select>

                <label class="mt-4 block text-sm font-medium text-gray-700">Respuesta / justificación <span v-if="form.estado === 'rechazado'" class="text-rose-500">*</span></label>
                <textarea v-model="form.respuesta" rows="4" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400"></textarea>
                <p v-if="form.errors.respuesta" class="mt-1 text-xs text-rose-500">{{ form.errors.respuesta }}</p>

                <button @click="guardar" :disabled="form.processing" class="mt-4 w-full rounded-xl bg-indigo-600 py-2.5 font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">Guardar dictamen</button>
            </div>
        </div>
    </AdminLayout>
</template>
