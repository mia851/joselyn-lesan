<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import SeguimientoPedido from '@/Components/SeguimientoPedido.vue';
import { money, estadoLabels, estadoColors } from '@/helpers';

defineProps({ pedidos: Array });

const reclamoPedido = ref(null);
const form = useForm({ pedido_id: null, tipo: 'falla_fabrica', asunto: '', descripcion: '', evidencia: null });

const comprobantePedido = ref(null);
const formComp = useForm({ comprobante: null, numero_operacion: '' });

function abrirComprobante(pedido) {
    comprobantePedido.value = pedido;
    formComp.reset();
}

function enviarComprobante() {
    formComp.post(route('cuenta.pedidos.comprobante', comprobantePedido.value.numero), {
        onSuccess: () => { comprobantePedido.value = null; },
    });
}

function abrirReclamo(pedido) {
    reclamoPedido.value = pedido;
    form.reset();
    form.pedido_id = pedido.id;
    form.tipo = 'falla_fabrica';
}

function enviarReclamo() {
    form.post(route('reclamos.store'), { onSuccess: () => { reclamoPedido.value = null; } });
}

function cancelar(pedido) {
    if (confirm('¿Seguro que deseas cancelar este pedido?')) {
        router.patch(route('cuenta.pedidos.cancelar', pedido.numero), {}, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Mis pedidos" />
    <TiendaLayout>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Mis pedidos</h1>
            <Link :href="route('cuenta.reclamos')" class="text-sm font-medium text-indigo-600 hover:underline">Ver mis reclamos →</Link>
        </div>

        <div v-if="pedidos.length" class="mt-6 space-y-4">
            <div v-for="pedido in pedidos" :key="pedido.id" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b pb-3">
                    <div>
                        <p class="font-mono font-bold text-gray-800">{{ pedido.numero }}</p>
                        <p class="text-xs text-gray-400">{{ new Date(pedido.created_at).toLocaleDateString('es-PE') }} · {{ pedido.tipo_entrega === 'recojo' ? 'Recojo en tienda' : 'Envío a domicilio' }}</p>
                    </div>
                    <span :class="['rounded-full px-3 py-1 text-xs font-semibold', estadoColors[pedido.estado]]">{{ estadoLabels[pedido.estado] }}</span>
                </div>
                <!-- Seguimiento del pedido -->
                <div class="mt-4 rounded-xl bg-gray-50 p-4">
                    <SeguimientoPedido :pedido="pedido" />
                </div>

                <ul class="mt-3 space-y-1">
                    <li v-for="item in pedido.items" :key="item.id" class="flex justify-between text-sm">
                        <span class="text-gray-600">{{ item.cantidad }}× {{ item.nombre_producto }} <span class="text-gray-400">(T{{ item.talla }})</span></span>
                        <span class="font-medium">{{ money(item.subtotal) }}</span>
                    </li>
                </ul>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t pt-3">
                    <div class="flex flex-wrap gap-2">
                        <button v-if="pedido.requiere_comprobante && !pedido.comprobante" @click="abrirComprobante(pedido)" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">📤 Subir comprobante de pago</button>
                        <button v-else-if="pedido.requiere_comprobante && pedido.comprobante" @click="abrirComprobante(pedido)" class="rounded-lg border border-green-200 px-3 py-1.5 text-xs font-semibold text-green-700 hover:bg-green-50">✓ Comprobante enviado · cambiar</button>
                        <button v-if="pedido.puede_cancelar" @click="cancelar(pedido)" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Cancelar pedido</button>
                        <button v-if="pedido.puede_reclamar" @click="abrirReclamo(pedido)" class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-600 hover:bg-amber-50">Registrar reclamo</button>
                        <span v-if="pedido.reclamos_count > 0" class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs text-gray-500">Reclamo registrado</span>
                    </div>
                    <span class="text-sm font-bold text-indigo-600">Total: {{ money(pedido.total) }}</span>
                </div>
            </div>
        </div>

        <div v-else class="mt-10 rounded-2xl bg-white p-16 text-center shadow-sm ring-1 ring-gray-100">
            <p class="text-6xl">📦</p>
            <p class="mt-4 text-lg font-semibold text-gray-700">Aún no tienes pedidos</p>
            <Link :href="route('catalogo')" class="mt-6 inline-block rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white hover:bg-indigo-700">Explorar catálogo</Link>
        </div>

        <!-- Modal de comprobante de pago -->
        <div v-if="comprobantePedido" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @click.self="comprobantePedido = null">
            <div class="w-full max-w-lg rounded-3xl bg-white p-7 shadow-2xl">
                <h3 class="text-xl font-extrabold text-gray-900">Subir comprobante de pago</h3>
                <p class="mt-1 text-sm text-gray-500">Sube la captura de tu Yape / Plin / transferencia para confirmar tu pago.</p>

                <div class="mt-4 rounded-xl border border-indigo-200 bg-indigo-50 p-4 text-sm text-indigo-900">
                    <p>👉 Al pagar, pon este código en el <b>concepto/mensaje</b> de tu Yape:</p>
                    <p class="mt-1 text-center font-mono text-lg font-extrabold tracking-wider text-indigo-700">{{ comprobantePedido.numero }}</p>
                    <p class="mt-1 text-center text-xs">Monto a pagar: <b>{{ money(comprobantePedido.total) }}</b></p>
                </div>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Comprobante (foto o PDF)</label>
                        <input type="file" accept="image/*,application/pdf" @input="formComp.comprobante = $event.target.files[0]" class="mt-1 w-full text-sm text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-4 file:py-2 file:text-green-700" />
                        <p v-if="formComp.errors.comprobante" class="mt-1 text-xs text-rose-500">{{ formComp.errors.comprobante }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">N° de operación (opcional)</label>
                        <input v-model="formComp.numero_operacion" type="text" placeholder="Ej. 01234567" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button @click="comprobantePedido = null" class="flex-1 rounded-xl border border-gray-200 py-3 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</button>
                    <button @click="enviarComprobante" :disabled="formComp.processing" class="flex-1 rounded-xl bg-green-600 py-3 font-bold text-white hover:bg-green-700 disabled:opacity-50">Enviar comprobante</button>
                </div>
            </div>
        </div>

        <!-- Modal de reclamo -->
        <div v-if="reclamoPedido" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @click.self="reclamoPedido = null">
            <div class="w-full max-w-lg rounded-3xl bg-white p-7 shadow-2xl">
                <h3 class="text-xl font-extrabold text-gray-900">Registrar reclamo</h3>
                <p class="mt-1 text-sm text-gray-500">Pedido {{ reclamoPedido.numero }}</p>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Motivo</label>
                        <select v-model="form.tipo" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                            <option value="falla_fabrica">Falla de fábrica</option>
                            <option value="cambio_talla">Cambio de talla</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Asunto</label>
                        <input v-model="form.asunto" type="text" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
                        <p v-if="form.errors.asunto" class="mt-1 text-xs text-rose-500">{{ form.errors.asunto }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Descripción</label>
                        <textarea v-model="form.descripcion" rows="3" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400"></textarea>
                        <p v-if="form.errors.descripcion" class="mt-1 text-xs text-rose-500">{{ form.errors.descripcion }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Evidencia (foto o PDF) <span v-if="form.tipo === 'falla_fabrica'" class="text-rose-500">*</span></label>
                        <input type="file" accept="image/*,application/pdf" @input="form.evidencia = $event.target.files[0]" class="mt-1 w-full text-sm text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-600" />
                        <p v-if="form.errors.evidencia" class="mt-1 text-xs text-rose-500">{{ form.errors.evidencia }}</p>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button @click="reclamoPedido = null" class="flex-1 rounded-xl border border-gray-200 py-3 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</button>
                    <button @click="enviarReclamo" :disabled="form.processing" class="flex-1 rounded-xl bg-indigo-600 py-3 font-bold text-white hover:bg-indigo-700 disabled:opacity-50">Enviar reclamo</button>
                </div>
            </div>
        </div>
    </TiendaLayout>
</template>
