<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen bg-gray-50">
        <!-- Panel de marca (izquierda, solo en pantallas grandes) -->
        <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-gray-900 via-indigo-900 to-violet-900 p-12 text-white lg:flex">
            <Link href="/" class="relative z-10 flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-lg font-extrabold backdrop-blur">JL</span>
                <span class="text-xl font-extrabold leading-none">Joselyn <span class="text-indigo-300">Lesan</span><span class="block text-[10px] font-medium uppercase tracking-widest text-indigo-300/70">Calzado premium</span></span>
            </Link>

            <div class="relative z-10">
                <p class="text-sm font-semibold uppercase tracking-widest text-amber-300">Bienvenido a la tienda</p>
                <h2 class="mt-3 text-4xl font-extrabold leading-tight">Las mejores zapatillas, al alcance de un clic.</h2>
                <p class="mt-4 max-w-md text-indigo-200">Crea tu cuenta y disfruta de envíos a todo el Perú, preventas exclusivas del club VIP y un cupón de bienvenida del 10%.</p>
                <div class="mt-8 flex gap-6 text-sm text-indigo-200">
                    <div><p class="text-2xl">👟</p>Catálogo real</div>
                    <div><p class="text-2xl">👑</p>Club VIP</div>
                    <div><p class="text-2xl">🚚</p>Envío Perú</div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-indigo-300/60">© {{ new Date().getFullYear() }} Joselyn Lesan · Trujillo, Perú</p>

            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 right-10 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
        </div>

        <!-- Formulario (derecha / pantalla completa en móvil) -->
        <div class="flex w-full flex-col items-center justify-center px-6 py-12 lg:w-1/2">
            <div class="w-full max-w-md">
                <Link href="/" class="mb-8 flex items-center justify-center gap-2 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-base font-extrabold text-white">JL</span>
                    <span class="text-lg font-extrabold text-gray-900">Joselyn <span class="text-indigo-600">Lesan</span></span>
                </Link>

                <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-gray-100">
                    <slot />
                </div>

                <p class="mt-6 text-center text-xs text-gray-400">
                    <Link href="/" class="hover:text-indigo-600">← Volver a la tienda</Link>
                </p>
            </div>
        </div>
    </div>
</template>
