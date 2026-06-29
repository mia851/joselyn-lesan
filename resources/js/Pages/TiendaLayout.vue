<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const carritoCount = computed(() => page.props.carrito?.cantidad ?? 0);
const flashMessage = computed(() => page.props.flash?.message);
const flashError = computed(() => page.props.flash?.error);

const nivelVip = computed(() => user.value?.vip_level ?? 0);
const vipLabel = computed(() => ({ 1: 'VIP Plata', 2: 'VIP Oro', 3: 'VIP Diamante' }[nivelVip.value] ?? ''));

const buscar = ref(page.props.filtros?.buscar ?? '');

function submitBuscar() {
    router.get(route('catalogo'), { buscar: buscar.value }, { preserveState: false });
}

function logout() {
    router.post(route('logout'));
}
</script>

<template>
    <div class="min-h-screen bg-gray-50 text-gray-800">
        <div class="bg-gradient-to-r from-indigo-700 to-violet-700 text-center text-xs font-medium text-white">
            <p class="py-1.5">🚚 Envío a todo el Perú · Pago 100% seguro · 👑 Únete al club VIP y accede a preventas</p>
        </div>

        <header class="sticky top-0 z-30 border-b bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-[1440px] items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <Link :href="route('home')" class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-lg text-white shadow">JL</span>
                    <span class="text-lg font-extrabold leading-none text-gray-900">Joselyn <span class="text-indigo-600">Lesan</span><span class="block text-[10px] font-medium uppercase tracking-widest text-gray-400">Calzado premium</span></span>
                </Link>

                <form class="relative ml-2 hidden flex-1 md:block" @submit.prevent="submitBuscar">
                    <input
                        v-model="buscar"
                        type="text"
                        placeholder="Buscar zapatillas, marcas..."
                        class="w-full rounded-full border-gray-200 bg-gray-50 pl-5 pr-12 text-sm focus:border-indigo-400 focus:ring-indigo-400"
                    />
                    <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-full bg-indigo-600 px-3 py-1.5 text-sm text-white hover:bg-indigo-700">
                        🔍
                    </button>
                </form>

                <nav class="ml-auto flex items-center gap-1 text-sm font-medium">
                    <Link :href="route('catalogo')" class="hidden rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-100 sm:block">Catálogo</Link>
                    <Link :href="route('preventas')" class="hidden rounded-lg px-3 py-2 font-semibold text-amber-600 hover:bg-amber-50 sm:block">👑 Preventas</Link>

                    <template v-if="user">
                        <Link v-if="user.es_admin" :href="route('admin.dashboard')" class="hidden rounded-lg px-3 py-2 text-indigo-600 hover:bg-indigo-50 sm:block">Panel</Link>
                        <Link :href="route('membresias.index')" class="hidden rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-100 lg:block">Membresías</Link>
                        <Link :href="route('cuenta.pedidos')" class="hidden rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-100 sm:block">Mis pedidos</Link>
                        <Link :href="route('cuenta.perfil')" class="hidden rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-100 sm:block">Mi perfil</Link>
                        <span v-if="nivelVip > 0" class="hidden items-center gap-1 rounded-full bg-gradient-to-r from-amber-400 to-yellow-500 px-2.5 py-1 text-xs font-bold text-white shadow sm:inline-flex">👑 {{ vipLabel }}</span>
                        <button @click="logout" class="hidden rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-100 sm:block">Salir</button>
                    </template>
                    <template v-else>
                        <Link :href="route('membresias.index')" class="hidden rounded-lg px-3 py-2 font-semibold text-amber-600 hover:bg-amber-50 lg:block">Hazte VIP</Link>
                        <Link :href="route('login')" class="rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-100">Ingresar</Link>
                        <Link :href="route('register')" class="hidden rounded-lg bg-gray-100 px-3 py-2 text-gray-700 hover:bg-gray-200 sm:block">Crear cuenta</Link>
                    </template>

                    <Link :href="route('carrito.index')" class="relative ml-1 rounded-lg px-3 py-2 text-gray-700 hover:bg-gray-100">
                        🛒
                        <span v-if="carritoCount > 0" class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white">
                            {{ carritoCount }}
                        </span>
                    </Link>
                </nav>
            </div>
        </header>

        <div v-if="flashMessage" class="mx-auto mt-4 max-w-[1440px] px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">✅ {{ flashMessage }}</div>
        </div>
        <div v-if="flashError" class="mx-auto mt-4 max-w-[1440px] px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">⚠️ {{ flashError }}</div>
        </div>

        <main class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
            <slot />
        </main>

        <footer class="mt-16 border-t bg-white">
            <div class="mx-auto grid max-w-[1440px] gap-8 px-4 py-10 sm:grid-cols-4 sm:px-6 lg:px-8">
                <div class="sm:col-span-2">
                    <p class="flex items-center gap-2 text-lg font-extrabold text-gray-900"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-violet-600 text-sm text-white">JL</span> Joselyn Lesan</p>
                    <p class="mt-2 max-w-sm text-sm text-gray-500">Tu tienda online de zapatillas en Trujillo. Calzado deportivo, casual y urbano para damas, caballeros y niños.</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Tienda</p>
                    <ul class="mt-2 space-y-1 text-sm text-gray-500">
                        <li><Link :href="route('catalogo')" class="hover:text-indigo-600">Catálogo</Link></li>
                        <li><Link :href="route('preventas')" class="hover:text-indigo-600">Preventas VIP</Link></li>
                        <li><Link :href="route('membresias.index')" class="hover:text-indigo-600">Membresías</Link></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Pago seguro</p>
                    <p class="mt-2 text-sm text-gray-500">Tarjeta, Yape, Plin, transferencia y contra entrega.</p>
                </div>
            </div>
            <div class="border-t py-4 text-center text-xs text-gray-400">© {{ new Date().getFullYear() }} Joselyn Lesan · Trujillo, Perú</div>
        </footer>
    </div>
</template>