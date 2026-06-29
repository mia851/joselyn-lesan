<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import { money } from '@/helpers';

const props = defineProps({
    planes: Array,
    nivelActual: Number,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const estilos = {
    slate: { ring: 'ring-slate-200', badge: 'from-slate-400 to-slate-600', btn: 'bg-slate-700 hover:bg-slate-800' },
    amber: { ring: 'ring-amber-300', badge: 'from-amber-400 to-yellow-500', btn: 'bg-amber-500 hover:bg-amber-600' },
    indigo: { ring: 'ring-indigo-300', badge: 'from-indigo-500 to-violet-600', btn: 'bg-indigo-600 hover:bg-indigo-700' },
};

const planSeleccionado = ref(null);

// Agregamos culqi_token al form para que el backend lo reciba sin problemas
const form = useForm({ nivel: null, culqi_token: '' });

// Variables para nuestra tarjeta simulada
const fakeTarjeta = ref({ numero: '', vencimiento: '', cvv: '', titular: '' });
const errorFakeTarjeta = ref('');

// --- FUNCIONES PARA FORMATEAR Y VALIDAR LA TARJETA FALSA ---
function formatTarjeta(e) {
    let val = e.target.value.replace(/\D/g, '');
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
    fakeTarjeta.value.titular = e.target.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
}
// ---------------------------------------------------------

function abrir(plan) {
    planSeleccionado.value = plan;
    form.nivel = plan.nivel;
    // Limpiamos los datos de la tarjeta y errores al abrir el modal
    errorFakeTarjeta.value = '';
    fakeTarjeta.value = { numero: '', vencimiento: '', cvv: '', titular: '' };
}

function procesarPagoSimulado() {
    // Validamos que los campos visuales estén llenos
    if (fakeTarjeta.value.numero.length < 19 || fakeTarjeta.value.vencimiento.length < 5 || fakeTarjeta.value.cvv.length < 3 || fakeTarjeta.value.titular.trim() === '') {
        errorFakeTarjeta.value = 'Por favor, completa correctamente todos los datos de la tarjeta.';
        return;
    }

    // Si todo está correcto, asignamos un token falso y enviamos al controlador
    form.culqi_token = 'tok_simulacion_exitosa';
    form.post(route('membresias.comprar'), {
        onSuccess: () => { planSeleccionado.value = null; },
    });
}
</script>

<template>
    <Head title="Membresías VIP" />
    <TiendaLayout>
        <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900 via-indigo-900 to-violet-900 px-8 py-12 text-center text-white sm:px-14">
            <p class="text-sm font-semibold uppercase tracking-widest text-amber-300">Club Joselyn Lesan</p>
            <h1 class="mt-2 text-4xl font-extrabold sm:text-5xl">👑 Conviértete en cliente VIP</h1>
            <p class="mx-auto mt-4 max-w-2xl text-indigo-100">Accede a preventas anticipadas, productos exclusivos de colección y beneficios pensados solo para ti.</p>
            <p v-if="nivelActual > 0" class="mt-5 inline-block rounded-full bg-white/10 px-4 py-2 text-sm font-semibold">
                Tu nivel actual: <span class="text-amber-300">{{ planes.find(p => p.nivel === nivelActual)?.nombre }}</span>
            </p>
        </section>

        <section class="mt-10 grid gap-6 lg:grid-cols-3">
            <div
                v-for="plan in planes"
                :key="plan.nivel"
                :class="['relative flex flex-col rounded-3xl bg-white p-7 shadow-sm ring-1', estilos[plan.color].ring, plan.nivel === 2 ? 'lg:-translate-y-3 lg:shadow-xl' : '']"
            >
                <span v-if="plan.nivel === 2" class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-amber-500 px-3 py-1 text-xs font-bold text-white shadow">MÁS POPULAR</span>

                <div :class="['flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br text-2xl text-white shadow', estilos[plan.color].badge]">👑</div>
                <h3 class="mt-4 text-xl font-extrabold text-gray-900">{{ plan.nombre }}</h3>
                <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ money(plan.precio) }} <span class="text-sm font-medium text-gray-400">/ único pago</span></p>

                <ul class="mt-5 flex-1 space-y-2 text-sm text-gray-600">
                    <li v-for="b in plan.beneficios" :key="b" class="flex items-start gap-2">
                        <span class="text-green-500">✓</span> {{ b }}
                    </li>
                </ul>

                <div class="mt-6">
                    <span v-if="nivelActual >= plan.nivel" class="block rounded-xl bg-green-50 py-3 text-center text-sm font-semibold text-green-700">✓ Ya tienes este nivel</span>
                    <button v-else-if="user" @click="abrir(plan)" :class="['w-full rounded-xl py-3 font-bold text-white shadow transition', estilos[plan.color].btn]">
                        Suscribirme
                    </button>
                    <Link v-else :href="route('login')" class="block rounded-xl bg-gray-100 py-3 text-center font-semibold text-gray-700 hover:bg-gray-200">
                        Inicia sesión para unirte
                    </Link>
                </div>
            </div>
        </section>

        <div v-if="planSeleccionado" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @click.self="planSeleccionado = null">
            <div class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
                <h3 class="text-xl font-extrabold text-gray-900">Suscribirme a {{ planSeleccionado.nombre }}</h3>
                <p class="mt-1 text-sm text-gray-500">Pago único de <b>{{ money(planSeleccionado.precio) }}</b></p>

                <div class="mt-6 space-y-3 bg-gray-50 p-4 rounded-xl border border-gray-200 text-left">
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

                <div class="mt-6 flex gap-3">
                    <button @click="planSeleccionado = null" class="flex-1 rounded-xl border border-gray-200 py-3 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</button>
                    <button @click="procesarPagoSimulado" :disabled="form.processing" class="flex-1 rounded-xl bg-indigo-600 py-3 font-bold text-white hover:bg-indigo-700 disabled:opacity-50 shadow-md">
                        {{ form.processing ? 'Procesando…' : `Confirmar pago` }}
                    </button>
                </div>
            </div>
        </div>
    </TiendaLayout>
</template>