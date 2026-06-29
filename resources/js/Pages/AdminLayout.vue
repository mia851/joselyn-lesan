<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flashMessage = computed(() => page.props.flash?.message);
const flashError = computed(() => page.props.flash?.error);

const rol = computed(() => user.value?.rol ?? 'cliente');

function puede(roles) {
    return rol.value === 'admin' || roles.includes(rol.value);
}

const nav = computed(() => [
    { label: 'Dashboard', icon: '📊', route: 'admin.dashboard', ver: true },
    { label: 'Productos', icon: '👟', route: 'admin.productos.index', ver: puede(['inventario']) },
    { label: 'Categorías', icon: '🏷️', route: 'admin.categorias.index', ver: puede(['inventario']) },
    { label: 'Pedidos', icon: '📦', route: 'admin.pedidos.index', ver: puede(['ventas']) },
    { label: 'Reclamos', icon: '📝', route: 'admin.reclamos.index', ver: puede(['atencion']) },
    { label: 'Reportes', icon: '📈', route: 'admin.reportes.index', ver: puede(['ventas']) },
    { label: 'Clientes', icon: '👥', route: 'admin.clientes.index', ver: puede(['ventas']) },
].filter((i) => i.ver));

function activo(name) {
    return route().current(name) || route().current(name.replace('.index', '') + '.*');
}

function logout() {
    router.post(route('logout'));
}
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <div class="flex">
            <!-- Sidebar -->
            <aside class="sticky top-0 hidden h-screen w-60 shrink-0 flex-col bg-gray-900 text-gray-300 lg:flex">
                <Link :href="route('admin.dashboard')" class="flex items-center gap-2 px-6 py-5 text-white">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-extrabold">JL</span>
                    <span class="text-base font-extrabold leading-none">Joselyn Lesan<span class="block text-[10px] font-medium uppercase tracking-widest text-gray-400">Admin</span></span>
                </Link>
                <nav class="flex-1 space-y-1 px-3">
                    <Link
                        v-for="item in nav"
                        :key="item.route"
                        :href="route(item.route)"
                        :class="['flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition', activo(item.route) ? 'bg-indigo-600 text-white' : 'hover:bg-gray-800']"
                    >
                        <span>{{ item.icon }}</span> {{ item.label }}
                    </Link>
                </nav>
                <div class="border-t border-gray-800 p-3">
                    <Link :href="route('home')" class="block rounded-lg px-3 py-2 text-sm hover:bg-gray-800">🏬 Ver tienda</Link>
                    <button @click="logout" class="mt-1 block w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-gray-800">🚪 Cerrar sesión</button>
                </div>
            </aside>

            <!-- Main -->
            <div class="flex-1">
                <header class="flex items-center justify-between border-b bg-white px-6 py-4">
                    <h1 class="text-lg font-bold text-gray-800"><slot name="titulo">Panel</slot></h1>
                    <div class="flex items-center gap-3 text-sm">
                        <span class="hidden text-gray-500 sm:inline">{{ user?.name }}</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700">{{ user?.name?.charAt(0) }}</span>
                    </div>
                </header>

                <div v-if="flashMessage" class="mx-6 mt-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">✅ {{ flashMessage }}</div>
                <div v-if="flashError" class="mx-6 mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">⚠️ {{ flashError }}</div>

                <main class="p-6">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
