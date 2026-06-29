<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import { money } from '@/helpers';

const props = defineProps({ cupones: Array });

const user = computed(() => usePage().props.auth.user);
const tab = ref('datos');

const tabs = [
    { key: 'datos', label: 'Datos personales', icon: '👤' },
    { key: 'vip', label: 'Mi nivel VIP', icon: '👑' },
];

const planes = { 0: 'Cliente', 1: 'VIP Plata', 2: 'VIP Oro', 3: 'VIP Diamante' };
const nivel = computed(() => user.value?.vip_level ?? 0);

// Datos personales
const formDatos = useForm({
    name: user.value?.name ?? '',
    email: user.value?.email ?? '',
    dni: user.value?.dni ?? '',
    telefono: user.value?.telefono ?? '',
});
function soloDigitos(campo, max) {
    formDatos[campo] = (formDatos[campo] || '').replace(/\D/g, '').slice(0, max);
}
function guardarDatos() {
    formDatos.patch(route('cuenta.perfil.update'), { preserveScroll: true });
}

// Contraseña
const formPass = useForm({ current_password: '', password: '', password_confirmation: '' });
function guardarPass() {
    formPass.put(route('cuenta.perfil.password'), {
        preserveScroll: true,
        onSuccess: () => formPass.reset(),
    });
}

// Cupones
function estadoCupon(c) {
    if (!c.activo) return { txt: 'Inactivo', cls: 'bg-gray-100 text-gray-500' };
    if (c.usos_max && c.usos >= c.usos_max) return { txt: 'Usado', cls: 'bg-gray-100 text-gray-400' };
    if (c.vigente_hasta && new Date(c.vigente_hasta) < new Date()) return { txt: 'Vencido', cls: 'bg-red-100 text-red-700' };
    return { txt: 'Disponible', cls: 'bg-green-100 text-green-700' };
}
function descuentoTexto(c) {
    return c.tipo === 'porcentaje' ? `${parseInt(c.valor)}% de descuento` : `${money(c.valor)} de descuento`;
}
const copiado = ref(null);
function copiar(codigo) {
    navigator.clipboard?.writeText(codigo);
    copiado.value = codigo;
    setTimeout(() => (copiado.value === codigo) && (copiado.value = null), 1500);
}
</script>

<template>
    <Head title="Mi perfil" />
    <TiendaLayout>
        <h1 class="text-2xl font-bold text-gray-900">Mi perfil</h1>

        <div class="mt-6 grid gap-6 lg:grid-cols-4">
            <!-- Tabs -->
            <aside class="lg:col-span-1">
                <div class="rounded-2xl bg-white p-3 shadow-sm ring-1 ring-gray-100">
                    <div class="mb-3 flex items-center gap-3 border-b px-2 pb-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-700">{{ user?.name?.charAt(0) }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-800">{{ user?.name }}</p>
                            <p class="truncate text-xs text-gray-400">{{ user?.email }}</p>
                        </div>
                    </div>
                    <nav class="space-y-1">
                        <button v-for="t in tabs" :key="t.key" @click="tab = t.key"
                            :class="['flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition', tab === t.key ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-50']">
                            <span>{{ t.icon }}</span> {{ t.label }}
                        </button>
                    </nav>
                </div>
            </aside>

            <!-- Contenido -->
            <section class="lg:col-span-3">
                <!-- DATOS PERSONALES -->
                <div v-if="tab === 'datos'" class="space-y-6">
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <h2 class="font-bold text-gray-900">Datos personales</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Nombre completo</label>
                                <input v-model="formDatos.name" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                <p v-if="formDatos.errors.name" class="mt-1 text-xs text-rose-500">{{ formDatos.errors.name }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">DNI</label>
                                <input v-model="formDatos.dni" @input="soloDigitos('dni', 8)" type="text" inputmode="numeric" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                <p v-if="formDatos.errors.dni" class="mt-1 text-xs text-rose-500">{{ formDatos.errors.dni }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Teléfono</label>
                                <div class="mt-1 flex">
                                    <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-200 bg-gray-50 px-3 text-sm text-gray-500">+51</span>
                                    <input v-model="formDatos.telefono" @input="soloDigitos('telefono', 9)" type="text" inputmode="numeric" class="w-full rounded-r-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                </div>
                                <p v-if="formDatos.errors.telefono" class="mt-1 text-xs text-rose-500">{{ formDatos.errors.telefono }}</p>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Correo electrónico</label>
                                <input v-model="formDatos.email" type="email" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                <p v-if="formDatos.errors.email" class="mt-1 text-xs text-rose-500">{{ formDatos.errors.email }}</p>
                            </div>
                        </div>
                        <div class="mt-5 flex justify-end">
                            <button @click="guardarDatos" :disabled="formDatos.processing" class="rounded-xl bg-indigo-600 px-6 py-2.5 font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">Guardar cambios</button>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <h2 class="font-bold text-gray-900">Cambiar contraseña</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Contraseña actual</label>
                                <input v-model="formPass.current_password" type="password" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                <p v-if="formPass.errors.current_password" class="mt-1 text-xs text-rose-500">{{ formPass.errors.current_password }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Nueva contraseña</label>
                                <input v-model="formPass.password" type="password" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                                <p v-if="formPass.errors.password" class="mt-1 text-xs text-rose-500">{{ formPass.errors.password }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Confirmar contraseña</label>
                                <input v-model="formPass.password_confirmation" type="password" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                            </div>
                        </div>
                        <div class="mt-5 flex justify-end">
                            <button @click="guardarPass" :disabled="formPass.processing" class="rounded-xl border border-gray-200 px-6 py-2.5 font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-50">Actualizar contraseña</button>
                        </div>
                    </div>
                </div>

                <!-- NIVEL VIP -->
                <div v-else-if="tab === 'vip'" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="font-bold text-gray-900">Mi nivel VIP</h2>
                    <div class="mt-5 overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 via-indigo-900 to-violet-900 p-8 text-white">
                        <p class="text-sm uppercase tracking-widest text-amber-300">Tu membresía actual</p>
                        <p class="mt-2 text-4xl font-extrabold">{{ nivel > 0 ? '👑 ' : '' }}{{ planes[nivel] }}</p>
                        <p v-if="nivel > 0" class="mt-2 text-indigo-200">Disfrutas de acceso a preventas y beneficios exclusivos.</p>
                        <p v-else class="mt-2 text-indigo-200">Aún no eres miembro VIP. ¡Únete y accede a preventas y productos exclusivos!</p>
                        <Link :href="route('membresias.index')" class="mt-5 inline-block rounded-full bg-gradient-to-r from-amber-400 to-yellow-500 px-6 py-2.5 font-bold text-gray-900 shadow-lg transition hover:scale-105">
                            {{ nivel >= 3 ? 'Ver beneficios' : (nivel > 0 ? 'Subir de nivel →' : 'Hazte VIP →') }}
                        </Link>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center text-xs">
                        <div :class="['rounded-xl p-4', nivel >= 1 ? 'bg-indigo-50 text-indigo-700' : 'bg-gray-50 text-gray-400']"><p class="text-2xl">🥈</p>Plata</div>
                        <div :class="['rounded-xl p-4', nivel >= 2 ? 'bg-amber-50 text-amber-700' : 'bg-gray-50 text-gray-400']"><p class="text-2xl">🥇</p>Oro</div>
                        <div :class="['rounded-xl p-4', nivel >= 3 ? 'bg-violet-50 text-violet-700' : 'bg-gray-50 text-gray-400']"><p class="text-2xl">💎</p>Diamante</div>
                    </div>
                </div>

                <!-- CUPONES -->
                <div v-else class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="font-bold text-gray-900">Mis cupones</h2>
                    <p class="mt-1 text-sm text-gray-500">Usa estos códigos en el carrito al finalizar tu compra.</p>

                    <div v-if="cupones.length" class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div v-for="c in cupones" :key="c.id" class="relative overflow-hidden rounded-2xl border border-dashed border-indigo-300 bg-indigo-50/50 p-5">
                            <div class="flex items-start justify-between">
                                <span class="text-2xl">🎟️</span>
                                <span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', estadoCupon(c).cls]">{{ estadoCupon(c).txt }}</span>
                            </div>
                            <p class="mt-2 text-lg font-extrabold text-indigo-700">{{ descuentoTexto(c) }}</p>
                            <p v-if="c.minimo_compra > 0" class="text-xs text-gray-500">Compra mínima {{ money(c.minimo_compra) }}</p>
                            <div class="mt-3 flex items-center gap-2">
                                <code class="flex-1 rounded-lg bg-white px-3 py-2 text-center font-mono text-sm font-bold tracking-wider text-gray-800 ring-1 ring-indigo-200">{{ c.codigo }}</code>
                                <button @click="copiar(c.codigo)" class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">{{ copiado === c.codigo ? '¡Copiado!' : 'Copiar' }}</button>
                            </div>
                        </div>
                    </div>

                    <div v-else class="mt-6 rounded-2xl bg-gray-50 p-10 text-center">
                        <p class="text-5xl">🎟️</p>
                        <p class="mt-3 font-semibold text-gray-700">Aún no tienes cupones</p>
                        <p class="text-sm text-gray-500">Te avisaremos cuando recibas uno.</p>
                    </div>
                </div>
            </section>
        </div>
    </TiendaLayout>
</template>
