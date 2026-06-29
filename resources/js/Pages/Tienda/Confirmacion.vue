<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import { money } from '@/helpers';

const props = defineProps({
    pedido: Object,
    pagos: Object,
});

const user = computed(() => usePage().props.auth.user);
const pagado = computed(() => props.pedido.estado === 'pagado');

const metodoLabels = {
    tarjeta: 'Tarjeta', yape: 'Yape', plin: 'Plin', transferencia: 'Transferencia bancaria',
    contraentrega: 'Pago contra entrega', paypal: 'PayPal', mercadopago: 'Mercado Pago',
};
</script>

<template>
    <Head title="¡Gracias por tu compra!" />
    <TiendaLayout>
        <div class="mx-auto max-w-2xl">
            <div class="rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-gray-100">
                <div :class="['mx-auto flex h-20 w-20 items-center justify-center rounded-full text-5xl', pagado ? 'bg-green-100' : 'bg-amber-100']">
                    {{ pagado ? '✅' : '🧾' }}
                </div>
                <h1 class="mt-5 text-2xl font-extrabold text-gray-900">{{ pagado ? '¡Pago confirmado!' : '¡Pedido registrado!' }}</h1>
                <p class="mt-2 text-gray-500">Gracias por tu compra, {{ pedido.nombre_cliente }}.
                    <span v-if="pagado">Tu pedido está siendo preparado.</span>
                    <span v-else>Completa tu pago con las instrucciones de abajo.</span>
                </p>
                <p class="mt-4 inline-block rounded-full bg-indigo-50 px-4 py-1.5 font-mono text-sm font-bold text-indigo-700">N° {{ pedido.numero }}</p>

                <!-- Instrucciones de pago (pendiente) -->
                <div v-if="!pagado" class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-left text-sm text-amber-900">
                    <p class="font-bold">💳 Cómo pagar — {{ metodoLabels[pedido.metodo_pago] }}</p>

                    <div v-if="pedido.metodo_pago === 'yape'" class="mt-2 space-y-1">
                        <p>Yapea <b>{{ money(pedido.total) }}</b> al número:</p>
                        <p class="text-lg font-extrabold tracking-wide">{{ pagos.yape_numero }}</p>
                        <p class="text-xs">A nombre de {{ pagos.yape_nombre }}. Luego envíanos tu comprobante por WhatsApp.</p>
                    </div>

                    <div v-else-if="pedido.metodo_pago === 'plin'" class="mt-2 space-y-1">
                        <p>Plinea <b>{{ money(pedido.total) }}</b> al número:</p>
                        <p class="text-lg font-extrabold tracking-wide">{{ pagos.plin_numero }}</p>
                        <p class="text-xs">Luego envíanos tu comprobante por WhatsApp.</p>
                    </div>

                    <div v-else-if="pedido.metodo_pago === 'transferencia'" class="mt-2 space-y-1">
                        <p>Transfiere <b>{{ money(pedido.total) }}</b> a una de nuestras cuentas:</p>
                        <ul class="mt-1 space-y-1">
                            <li v-for="(b, i) in pagos.bancos" :key="i" class="rounded bg-white/60 px-2 py-1 font-mono text-xs">{{ b }}</li>
                        </ul>
                    </div>

                    <div v-else-if="pedido.metodo_pago === 'contraentrega'" class="mt-2">
                        <p>Pagarás <b>{{ money(pedido.total) }}</b> en efectivo cuando recibas tu pedido. 🚚</p>
                    </div>

                    <div v-else class="mt-2">
                        <p>Sigue las indicaciones de la pasarela para completar tu pago de <b>{{ money(pedido.total) }}</b>.</p>
                    </div>

                    <div v-if="['yape','plin','transferencia'].includes(pedido.metodo_pago)" class="mt-3 border-t border-amber-200 pt-3">
                        <p>📌 Pon este código en el <b>concepto</b> de tu pago: <span class="font-mono font-bold">{{ pedido.numero }}</span></p>
                        <p class="mt-1">Luego <Link :href="route('cuenta.pedidos')" class="font-semibold underline">sube tu comprobante en "Mis pedidos"</Link> para que confirmemos tu pago.</p>
                    </div>
                </div>

                <!-- Resumen del pedido -->
                <div class="mt-6 rounded-2xl border border-gray-100 bg-gray-50 p-6 text-left">
                    <h2 class="font-bold text-gray-800">Resumen del pedido</h2>
                    <ul class="mt-3 space-y-2">
                        <li v-for="item in pedido.items" :key="item.id" class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ item.cantidad }}× {{ item.nombre_producto }} <span class="text-gray-400">(T{{ item.talla }})</span></span>
                            <span class="font-medium">{{ money(item.subtotal) }}</span>
                        </li>
                    </ul>
                    <dl class="mt-4 space-y-1 border-t pt-3 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>{{ money(pedido.subtotal) }}</dd></div>
                        <div v-if="pedido.descuento > 0" class="flex justify-between text-green-600"><dt>Descuento ({{ pedido.cupon_codigo }})</dt><dd>- {{ money(pedido.descuento) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Envío</dt><dd>{{ pedido.envio > 0 ? money(pedido.envio) : 'Gratis' }}</dd></div>
                        <div class="flex justify-between text-base font-bold"><dt>{{ pagado ? 'Total pagado' : 'Total a pagar' }}</dt><dd class="text-indigo-600">{{ money(pedido.total) }}</dd></div>
                    </dl>
                    <p class="mt-4 text-sm text-gray-500">
                        <template v-if="pedido.tipo_entrega === 'recojo'">🏬 Recojo en tienda: <span class="font-medium text-gray-700">Joselyn Lesan, Trujillo</span></template>
                        <template v-else>📦 Enviaremos a: <span class="font-medium text-gray-700">{{ pedido.direccion_envio }}, {{ pedido.ciudad }}</span></template>
                    </p>
                </div>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <Link :href="route('catalogo')" class="rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white hover:bg-indigo-700">Seguir comprando</Link>
                    <Link v-if="user" :href="route('cuenta.pedidos')" class="rounded-xl border border-gray-200 px-6 py-3 font-semibold text-gray-700 hover:bg-gray-50">Ver mis pedidos</Link>
                </div>
            </div>
        </div>
    </TiendaLayout>
</template>
