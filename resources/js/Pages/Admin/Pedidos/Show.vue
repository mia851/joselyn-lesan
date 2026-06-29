<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '@/Pages/AdminLayout.vue';
import SeguimientoPedido from '@/Components/SeguimientoPedido.vue';
import { money, estadoLabels, estadoColors, couriers } from '@/helpers';

const props = defineProps({ pedido: Object });

const comprobanteUrl = computed(() => (props.pedido.comprobante ? `/storage/${props.pedido.comprobante}` : null));
const esPagoManual = computed(() => ['yape', 'plin', 'transferencia'].includes(props.pedido.metodo_pago));

function confirmarPago() {
    router.patch(route('admin.pedidos.confirmar-pago', props.pedido.numero), {}, { preserveScroll: true });
}

const form = useForm({
    estado: props.pedido.estado,
    courier: props.pedido.courier ?? '',
    numero_seguimiento: props.pedido.numero_seguimiento ?? '',
});

function actualizarEstado() {
    form.patch(route('admin.pedidos.estado', props.pedido.numero), { preserveScroll: true });
}
</script>

<template>
    <Head :title="`Pedido ${pedido.numero}`" />
    <AdminLayout>
        <template #titulo>Pedido {{ pedido.numero }}</template>

        <Link :href="route('admin.pedidos.index')" class="text-sm text-indigo-600 hover:underline">← Volver a pedidos</Link>

        <!-- Seguimiento -->
        <div class="mt-4 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-bold text-gray-800">Seguimiento</h2>
            <SeguimientoPedido :pedido="pedido" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <!-- Detalle -->
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-gray-800">Productos</h2>
                    <table class="mt-4 w-full text-sm">
                        <thead class="text-left text-xs uppercase text-gray-400">
                            <tr><th class="pb-2">Producto</th><th class="pb-2">Talla</th><th class="pb-2 text-center">Cant.</th><th class="pb-2 text-right">Subtotal</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="item in pedido.items" :key="item.id">
                                <td class="py-2 text-gray-700">{{ item.nombre_producto }}</td>
                                <td class="py-2 text-gray-500">{{ item.talla }}</td>
                                <td class="py-2 text-center">{{ item.cantidad }}</td>
                                <td class="py-2 text-right font-medium">{{ money(item.subtotal) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <dl class="mt-4 space-y-1 border-t pt-4 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>{{ money(pedido.subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Envío</dt><dd>{{ money(pedido.envio) }}</dd></div>
                        <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd class="text-indigo-600">{{ money(pedido.total) }}</dd></div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-gray-800">Datos de envío</h2>
                    <div class="mt-3 grid gap-2 text-sm text-gray-600 sm:grid-cols-2">
                        <p><span class="text-gray-400">Cliente:</span> {{ pedido.nombre_cliente }}</p>
                        <p><span class="text-gray-400">Correo:</span> {{ pedido.email_cliente }}</p>
                        <p><span class="text-gray-400">Teléfono:</span> {{ pedido.telefono }}</p>
                        <p><span class="text-gray-400">Ciudad:</span> {{ pedido.ciudad }}</p>
                        <p class="sm:col-span-2"><span class="text-gray-400">Dirección:</span> {{ pedido.direccion_envio }}</p>
                        <p v-if="pedido.referencia" class="sm:col-span-2"><span class="text-gray-400">Referencia:</span> {{ pedido.referencia }}</p>
                    </div>
                </div>

                <!-- Comprobante de pago manual -->
                <div v-if="esPagoManual" class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-gray-800">Comprobante de pago ({{ pedido.metodo_pago }})</h2>
                    <div v-if="comprobanteUrl" class="mt-3">
                        <p v-if="pedido.numero_operacion" class="text-sm text-gray-600">N° de operación: <span class="font-mono font-semibold">{{ pedido.numero_operacion }}</span></p>
                        <a :href="comprobanteUrl" target="_blank" class="mt-3 inline-block">
                            <img v-if="!pedido.comprobante.endsWith('.pdf')" :src="comprobanteUrl" class="max-h-72 rounded-xl ring-1 ring-gray-200" />
                            <span v-else class="rounded-lg bg-indigo-50 px-4 py-2 text-sm text-indigo-600">📄 Ver comprobante (PDF)</span>
                        </a>
                    </div>
                    <p v-else class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-700">⏳ El cliente aún no ha subido su comprobante.</p>
                </div>
            </div>

            <!-- Estado -->
            <div class="h-fit rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Estado del pedido</h2>
                <span :class="['mt-3 inline-block rounded-full px-3 py-1 text-xs font-semibold', estadoColors[pedido.estado]]">{{ estadoLabels[pedido.estado] }}</span>

                <!-- Confirmar pago manual -->
                <div v-if="pedido.estado === 'pendiente_pago' && esPagoManual" class="mt-4 rounded-xl border border-green-200 bg-green-50 p-3">
                    <p class="text-sm text-green-800">Verifica el comprobante y confirma que recibiste el pago.</p>
                    <button @click="confirmarPago" class="mt-2 w-full rounded-xl bg-green-600 py-2.5 font-semibold text-white hover:bg-green-700">✓ Confirmar pago recibido</button>
                </div>

                <label class="mt-5 block text-sm font-medium text-gray-700">Cambiar estado</label>
                <select v-model="form.estado" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                    <option v-for="(label, key) in estadoLabels" :key="key" :value="key">{{ label }}</option>
                </select>
                <!-- Datos de seguimiento del courier (para envío a domicilio) -->
                <div v-if="pedido.tipo_entrega !== 'recojo'" class="mt-4 space-y-3 rounded-xl bg-gray-50 p-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Seguimiento del courier</p>
                    <div>
                        <label class="text-xs font-medium text-gray-600">Courier</label>
                        <select v-model="form.courier" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                            <option value="">— Sin asignar —</option>
                            <option v-for="(url, nombre) in couriers" :key="nombre" :value="nombre">{{ nombre }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-600">N° de seguimiento</label>
                        <input v-model="form.numero_seguimiento" type="text" placeholder="Ej. OLV123456789" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
                    </div>
                </div>

                <button @click="actualizarEstado" :disabled="form.processing" class="mt-3 w-full rounded-xl bg-indigo-600 py-2.5 font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">Actualizar estado</button>

                <div class="mt-6 border-t pt-4 text-sm text-gray-500">
                    <p><span class="text-gray-400">Método de pago:</span> {{ pedido.metodo_pago }}</p>
                    <p class="mt-1"><span class="text-gray-400">Ref. pago:</span> {{ pedido.culqi_charge_id ?? '—' }}</p>
                    <p class="mt-1"><span class="text-gray-400">Fecha:</span> {{ new Date(pedido.created_at).toLocaleString('es-PE') }}</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
