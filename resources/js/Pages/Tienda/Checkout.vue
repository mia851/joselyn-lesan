<script setup>
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import { money } from '@/helpers';

const props = defineProps({
    items: Array,
    subtotal: Number,
    descuento: Number,
    cuponCodigo: String,
    envioCosto: Number,
    paypalClientId: String,
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const fake = computed(() => page.props.culqi?.fake);

const metodo = ref('tarjeta');
const tipoEntrega = ref('envio');
const culqiListo = ref(false);
const codigoCupon = ref('');
const mostrarModalPago = ref(false);

// Variables para validar la tarjeta falsa
const fakeTarjeta = ref({ numero: '', vencimiento: '', cvv: '', titular: '' });
const errorFakeTarjeta = ref('');

// --- FUNCIONES PARA FORMATEAR LA TARJETA FALSA ---
function formatTarjeta(e) {
    // Quitamos todo lo que no sea número
    let val = e.target.value.replace(/\D/g, '');
    // Agregamos un espacio cada 4 números y limitamos a 19 caracteres (16 números + 3 espacios)
    fakeTarjeta.value.numero = val.replace(/(.{4})/g, '$1 ').trim().substring(0, 19);
}

function formatVencimiento(e) {
    let val = e.target.value.replace(/\D/g, '').substring(0, 4);
    if (val.length > 2) {
        val = val.substring(0, 2) + '/' + val.substring(2);
    }
    fakeTarjeta.value.vencimiento = val;
}

function formatCVV(e) {
    fakeTarjeta.value.cvv = e.target.value.replace(/\D/g, '').substring(0, 4);
}

function formatTitular(e) {
    // Solo permitimos letras, acentos, ñ y espacios
    fakeTarjeta.value.titular = e.target.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
}
// ------------------------------------------------

const envio = computed(() => (tipoEntrega.value === 'recojo' ? 0 : Number(props.envioCosto)));
const total = computed(() => Math.max(0, Number(props.subtotal) - Number(props.descuento) + envio.value));
const montoCentimos = computed(() => Math.round(total.value * 100));

const form = useForm({
    nombre_cliente: user.value?.name ?? '',
    email_cliente: user.value?.email ?? '',
    telefono: user.value?.telefono ?? '',
    tipo_entrega: 'envio',
    direccion_envio: '',
    ciudad: '',
    referencia: '',
    metodo_pago: 'tarjeta',
    culqi_token: '',
    paypal_order_id: '',
});

watch(metodo, (m) => { form.metodo_pago = m; });
watch(tipoEntrega, (t) => { form.tipo_entrega = t; });

const metodos = [
    { key: 'tarjeta', label: 'Tarjeta', icon: '💳', desc: 'Visa, Mastercard' },
    { key: 'yape', label: 'Yape', icon: '📱', desc: 'App Yape' },
    { key: 'plin', label: 'Plin', icon: '📲', desc: 'App Plin' },
    { key: 'transferencia', label: 'Transferencia', icon: '🏦', desc: 'BCP, BBVA' },
];

function aplicarCupon() {
    if (!codigoCupon.value) return;
    router.post(route('checkout.cupon'), { codigo: codigoCupon.value }, { preserveScroll: true, onSuccess: () => { codigoCupon.value = ''; } });
}
function quitarCupon() {
    router.delete(route('checkout.cupon'), { preserveScroll: true });
}

function camposValidos() {
    if (!form.nombre_cliente || !form.email_cliente || !form.telefono) { form.errors.nombre_cliente = 'Completa tus datos.'; return false; }
    if (tipoEntrega.value === 'envio' && (!form.direccion_envio || !form.ciudad)) { form.errors.direccion_envio = 'Completa la dirección de envío.'; return false; }
    return true;
}

function enviarPedido() { form.post(route('checkout.store')); }

function procesar() {
    if (!camposValidos()) return;
    
    if (metodo.value === 'paypal') {
        if (fake.value) {
            form.paypal_order_id = 'pp_test_simulado';
            enviarPedido();
        }
        return;
    }
    
    // Limpiamos los errores de la tarjeta falsa al abrir el modal
    errorFakeTarjeta.value = '';
    mostrarModalPago.value = true;
}

function procesarPagoModal() {
    // Validamos que los campos falsos estén llenos y correctos
    if (metodo.value === 'tarjeta' && fake.value) {
        if (fakeTarjeta.value.numero.length < 19 || fakeTarjeta.value.vencimiento.length < 5 || fakeTarjeta.value.cvv.length < 3 || fakeTarjeta.value.titular.trim() === '') {
            errorFakeTarjeta.value = 'Por favor, completa correctamente todos los datos de la tarjeta.';
            return; // Detenemos el proceso
        }
    }

    mostrarModalPago.value = false; 
    
    if (metodo.value === 'tarjeta') {
        if (fake.value) {
            form.culqi_token = 'tok_test_simulado';
            enviarPedido();
        } else {
            abrirCulqi(); 
        }
    } else {
        enviarPedido(); 
    }
}

const etiquetaBoton = computed(() => {
    const l = { paypal: 'Pagar con PayPal', mercadopago: 'Continuar a Mercado Pago' };
    return l[metodo.value] ?? `Pagar ${money(total.value)}`;
});

function abrirCulqi() {
    if (!window.Culqi) {
        alert('Error: Culqi no cargó. Revisa tu conexión.');
        return;
    }
    const llavePublica = page.props.culqi?.public_key;
    if (!llavePublica || llavePublica === '') {
        alert('Falta configurar la llave pública de Culqi en el servidor.');
        return;
    }
    window.Culqi.publicKey = llavePublica;
    window.Culqi.settings({ title: 'Joselyn Lesan', currency: 'PEN', amount: montoCentimos.value });
    window.Culqi.open();
}

onMounted(() => {
    const s = document.createElement('script');
    s.src = 'https://checkout.culqi.com/js/v4';
    s.onload = () => { culqiListo.value = true; };
    document.head.appendChild(s);
    
    window.culqi = function () {
        if (window.Culqi.token) { 
            form.culqi_token = window.Culqi.token.id; 
            enviarPedido(); 
        } else if (window.Culqi.error) { 
            form.errors.culqi_token = window.Culqi.error.user_message || 'El pago fue rechazado.'; 
        }
    };
    
    if (props.paypalClientId) {
        const p = document.createElement('script');
        p.src = `https://www.paypal.com/sdk/js?client-id=${props.paypalClientId}&currency=USD`;
        p.onload = renderPaypal;
        document.head.appendChild(p);
    }
});

function renderPaypal() {
    if (!window.paypal) return;
    window.paypal.Buttons({
        createOrder: (d, actions) => actions.order.create({ purchase_units: [{ amount: { value: total.value.toFixed(2) } }] }),
        onApprove: (d) => { if (!camposValidos()) return; form.paypal_order_id = d.orderID; enviarPedido(); },
    }).render('#paypal-buttons');
}
</script>

<template>
    <Head title="Finalizar compra" />
    <TiendaLayout>
        <h1 class="text-2xl font-bold text-gray-900">Finalizar compra</h1>

        <div class="mt-6 grid gap-8 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="font-bold text-gray-900">🚚 Modalidad de entrega</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <label :class="['flex cursor-pointer items-center gap-3 rounded-xl border p-4 transition', tipoEntrega === 'envio' ? 'border-indigo-500 bg-indigo-50 ring-1 ring-indigo-200' : 'border-gray-200 hover:border-indigo-300']">
                            <input type="radio" value="envio" v-model="tipoEntrega" class="text-indigo-600" />
                            <span><span class="block text-sm font-semibold">Envío a domicilio</span><span class="block text-xs text-gray-500">{{ money(envioCosto) }} · a todo el Perú</span></span>
                        </label>
                        <label :class="['flex cursor-pointer items-center gap-3 rounded-xl border p-4 transition', tipoEntrega === 'recojo' ? 'border-indigo-500 bg-indigo-50 ring-1 ring-indigo-200' : 'border-gray-200 hover:border-indigo-300']">
                            <input type="radio" value="recojo" v-model="tipoEntrega" class="text-indigo-600" />
                            <span><span class="block text-sm font-semibold">Recojo en tienda</span><span class="block text-xs text-gray-500">Gratis · Trujillo</span></span>
                        </label>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="font-bold text-gray-900">📦 Tus datos</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Nombre completo</label>
                            <input v-model="form.nombre_cliente" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                            <p v-if="form.errors.nombre_cliente" class="mt-1 text-xs text-rose-500">{{ form.errors.nombre_cliente }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Correo</label>
                            <input v-model="form.email_cliente" type="email" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Teléfono</label>
                            <input v-model="form.telefono" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                        </div>
                        <template v-if="tipoEntrega === 'envio'">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Ciudad</label>
                                <input v-model="form.ciudad" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Dirección</label>
                                <input v-model="form.direccion_envio" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                <p v-if="form.errors.direccion_envio" class="mt-1 text-xs text-rose-500">{{ form.errors.direccion_envio }}</p>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Referencia (opcional)</label>
                                <input v-model="form.referencia" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                            </div>
                        </template>
                        <p v-else class="sm:col-span-2 rounded-lg bg-gray-50 p-3 text-sm text-gray-500">🏬 Recogerás tu pedido en nuestra tienda de Trujillo. Te avisaremos cuando esté listo.</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="font-bold text-gray-900">💳 Método de pago</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label v-for="m in metodos" :key="m.key" :class="['flex cursor-pointer items-center gap-3 rounded-xl border p-3 transition', metodo === m.key ? 'border-indigo-500 bg-indigo-50 ring-1 ring-indigo-200' : 'border-gray-200 hover:border-indigo-300']">
                            <input type="radio" :value="m.key" v-model="metodo" class="text-indigo-600" />
                            <span class="text-2xl">{{ m.icon }}</span>
                            <span><span class="block text-sm font-semibold text-gray-800">{{ m.label }}</span><span class="block text-xs text-gray-500">{{ m.desc }}</span></span>
                        </label>
                    </div>
                    <div v-if="fake" class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800"><span class="font-semibold">Modo de prueba:</span> el pago se simula como aprobado.</div>
                    <p v-if="form.errors.culqi_token" class="mt-2 text-sm text-rose-500">{{ form.errors.culqi_token }}</p>
                </div>
            </div>

            <div class="h-fit rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <h2 class="font-bold text-gray-900">Tu pedido</h2>
                <ul class="mt-4 space-y-3">
                    <li v-for="item in items" :key="item.talla + '-' + item.producto_id" class="flex justify-between gap-2 text-sm">
                        <span class="text-gray-600">{{ item.cantidad }}× {{ item.nombre }} <span class="text-gray-400">(T{{ item.talla }})</span></span>
                        <span class="font-medium whitespace-nowrap">{{ money(item.precio * item.cantidad) }}</span>
                    </li>
                </ul>

                <dl class="mt-4 space-y-2 border-t pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>{{ money(subtotal) }}</dd></div>
                    <div v-if="descuento > 0" class="flex justify-between text-green-600"><dt>Descuento</dt><dd>- {{ money(descuento) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Envío</dt><dd>{{ envio > 0 ? money(envio) : 'Gratis' }}</dd></div>
                    <div class="flex justify-between border-t pt-2 text-base font-bold"><dt>Total</dt><dd class="text-indigo-600">{{ money(total) }}</dd></div>
                </dl>

                <div v-show="!fake && metodo === 'paypal'" id="paypal-buttons" class="mt-5"></div>
                <button v-if="fake || metodo !== 'paypal'" @click="procesar" :disabled="form.processing" class="mt-5 w-full rounded-xl bg-indigo-600 py-3 font-bold text-white shadow-lg transition hover:bg-indigo-700 disabled:opacity-50">
                    {{ form.processing ? 'Procesando…' : etiquetaBoton }}
                </button>
                <Link :href="route('carrito.index')" class="mt-3 block text-center text-sm text-gray-500 hover:text-indigo-600">← Volver al carrito</Link>
            </div>
        </div>

        <div v-if="mostrarModalPago" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="mostrarModalPago = false"></div>
                <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>
                
                <div class="inline-block transform overflow-hidden rounded-2xl bg-white p-6 text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md sm:align-middle">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h3 class="text-lg font-bold text-gray-900" id="modal-title">
                            <span v-if="metodo === 'tarjeta'">💳 Pago con Tarjeta</span>
                            <span v-else-if="metodo === 'yape'">📱 Pago con Yape</span>
                            <span v-else-if="metodo === 'plin'">📲 Pago con Plin</span>
                            <span v-else-if="metodo === 'transferencia'">🏦 Transferencia Bancaria</span>
                        </h3>
                        <button @click="mostrarModalPago = false" class="text-gray-400 hover:text-gray-500 text-xl font-bold">&times;</button>
                    </div>

                    <div class="mt-4 space-y-4">
                        <p v-if="metodo !== 'tarjeta'" class="text-sm text-gray-600">
                            Por favor, realiza el pago de <span class="font-bold text-indigo-600">{{ money(total) }}</span> utilizando los siguientes datos:
                        </p>

                        <div v-if="metodo === 'tarjeta'" class="py-2">
                            <div v-if="fake">
                                <div class="mb-4 text-center">
                                    <p class="text-sm text-gray-600 mt-2">Modo simulación: Ingresa datos ficticios.</p>
                                </div>
                                <div class="space-y-3 text-left bg-gray-50 p-4 rounded-xl border border-gray-200">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Número de tarjeta</label>
                                        <input v-model="fakeTarjeta.numero" @input="formatTarjeta" type="text" placeholder="0000 0000 0000 0000" maxlength="19" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="w-1/2">
                                            <label class="block text-xs font-medium text-gray-600">Vencimiento</label>
                                            <input v-model="fakeTarjeta.vencimiento" @input="formatVencimiento" type="text" placeholder="MM/AA" maxlength="5" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                        <div class="w-1/2">
                                            <label class="block text-xs font-medium text-gray-600">CVV</label>
                                            <input v-model="fakeTarjeta.cvv" @input="formatCVV" type="password" placeholder="123" maxlength="4" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Nombre del titular</label>
                                        <input v-model="fakeTarjeta.titular" @input="formatTitular" type="text" placeholder="Como aparece en la tarjeta" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                    <p v-if="errorFakeTarjeta" class="text-xs text-rose-500 font-semibold">{{ errorFakeTarjeta }}</p>
                                </div>
                            </div>
                            
                            <div v-else class="flex flex-col items-center text-center">
                                <div class="mx-auto flex h-32 w-32 items-center justify-center rounded-xl bg-blue-50 border border-blue-100 shadow-sm overflow-hidden mb-3">
                                    <span class="text-6xl text-blue-600">💳</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">Estás a punto de pagar <span class="font-bold text-indigo-600">{{ money(total) }}</span>.</p>
                                <p class="text-xs text-gray-500">Al continuar, se abrirá una ventana segura externa para que ingreses tu tarjeta de débito o crédito.</p>
                            </div>
                        </div>

                        <div v-else-if="metodo === 'yape'" class="flex flex-col items-center py-2 text-center">
                            <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-xl bg-gray-50 border border-gray-200 shadow-sm overflow-hidden mb-3">
                                <span class="text-6xl text-purple-600">📱</span>
                            </div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Yapea al número</p>
                            <p class="text-xl font-extrabold text-purple-700 mt-1">999 999 999</p>
                            <p class="text-sm text-gray-600">A nombre de <span class="font-semibold">Joselyn Lesan</span></p>
                        </div>

                        <div v-else-if="metodo === 'plin'" class="flex flex-col items-center py-2 text-center">
                            <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-xl bg-gray-50 border border-gray-200 shadow-sm overflow-hidden mb-3">
                                <span class="text-6xl text-teal-600">📲</span>
                            </div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Plinea al número</p>
                            <p class="text-xl font-extrabold text-teal-700 mt-1">999 999 999</p>
                            <p class="text-sm text-gray-600">A nombre de <span class="font-semibold">Joselyn Lesan</span></p>
                        </div>

                        <div v-else-if="metodo === 'transferencia'" class="space-y-3 bg-gray-50 p-4 rounded-xl text-sm border border-gray-100">
                            <div>
                                <p class="font-bold text-gray-800">BCP (Banco de Crédito)</p>
                                <p class="text-gray-600 font-mono text-xs">Cuenta: 193-XXXXXXXX-X-XX</p>
                                <p class="text-xs text-gray-400">CCI: 002-193-XXXXXXXXXXXX-XX</p>
                            </div>
                            <div class="border-t pt-2">
                                <p class="font-bold text-gray-800">BBVA</p>
                                <p class="text-gray-600 font-mono text-xs">Cuenta: 0011-XXXX-XXXXXXXXXX</p>
                                <p class="text-xs text-gray-400">CCI: 011-XXX-XXXXXXXXXXXXXXXX-XX</p>
                            </div>
                            <p class="text-xs text-gray-500 pt-1 text-center">Titular: Joselyn Lesan</p>
                        </div>

                        <div v-if="metodo !== 'tarjeta'" class="bg-amber-50 border border-amber-200 p-3 rounded-lg text-xs text-amber-800">
                            📌 Una vez realizado el pago, haz clic en <b>"Confirmar pedido"</b>. Podrás registrar la constancia en el siguiente paso.
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button @click="mostrarModalPago = false" type="button" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 sm:w-auto">
                            Cancelar
                        </button>
                        <button @click="procesarPagoModal" type="button" :disabled="form.processing" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-indigo-700 disabled:opacity-50 sm:w-auto">
                            <span v-if="form.processing">Procesando…</span>
                            <span v-else-if="metodo === 'tarjeta' && !fake">Ingresar tarjeta</span>
                            <span v-else>Confirmar pedido</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </TiendaLayout>
</template>