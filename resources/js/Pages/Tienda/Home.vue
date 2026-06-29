<script setup>
import { Head, Link } from '@inertiajs/vue3';
import TiendaLayout from '@/Pages/TiendaLayout.vue';
import ProductoCard from '@/Components/ProductoCard.vue';

defineProps({
    destacados: Array,
    categorias: Array,
    hayPreventas: Boolean,
});

// Diccionario de iconos SVG coloridos y profesionales
const iconoCatColorido = {
    urbanas: `
        <svg viewBox="0 0 24 24" fill="none" class="h-8 w-8">
            <defs>
                <linearGradient id="urbanGrad1" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#8B5CF6" />
                    <stop offset="100%" stop-color="#EC4899" />
                </linearGradient>
            </defs>
            <circle cx="12" cy="12" r="10" fill="url(#urbanGrad1)" opacity="0.15" />
            <path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="6.75" cy="5.25" r="0.75" fill="#FBBF24" />
            <rect x="9.75" y="5.25" width="0.75" height="0.75" fill="#FBBF24" />
            <rect x="12.75" y="5.25" width="0.75" height="0.75" fill="#FBBF24" />
        </svg>
    `,
    running: `
        <svg viewBox="0 0 24 24" fill="none" class="h-8 w-8">
            <defs>
                <linearGradient id="runGrad1" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#FBBF24" />
                    <stop offset="100%" stop-color="#F97316" />
                </linearGradient>
            </defs>
            <circle cx="12" cy="12" r="10" fill="url(#runGrad1)" opacity="0.15" />
            <path d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M11 6l3 3" stroke="#FBBF24" stroke-width="1.5" stroke-linecap="round" />
            <path d="M13 12l2 2" stroke="#FBBF24" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    `,
    casuales: `
        <svg viewBox="0 0 24 24" fill="none" class="h-8 w-8">
            <defs>
                <linearGradient id="casualGrad1" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#4ADE80" />
                    <stop offset="100%" stop-color="#06B6D4" />
                </linearGradient>
            </defs>
            <circle cx="12" cy="12" r="10" fill="url(#casualGrad1)" opacity="0.15" />
            <path d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09l2.846.813-2.846.813a4.5 4.5 0 00-3.09 3.09z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" stroke="#EC4899" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="16.5" cy="18.75" r="1.5" fill="#4ADE80" />
            <circle cx="21" cy="16.5" r="1.5" fill="#06B6D4" />
        </svg>
    `,
    basquet: `
        <svg viewBox="0 0 24 24" fill="none" class="h-8 w-8">
            <defs>
                <linearGradient id="basketGrad1" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#F97316" />
                    <stop offset="100%" stop-color="#F59E0B" />
                </linearGradient>
            </defs>
            <circle cx="12" cy="12" r="10" fill="url(#basketGrad1)" />
            <path d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" opacity="0.3" />
        </svg>
    `,
    default: `
        <svg viewBox="0 0 24 24" fill="none" class="h-8 w-8">
            <defs>
                <linearGradient id="defaultGrad1" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#4F46E5" />
                    <stop offset="100%" stop-color="#8B5CF6" />
                </linearGradient>
            </defs>
            <circle cx="12" cy="12" r="10" fill="url(#defaultGrad1)" opacity="0.15" />
            <path d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M6 6h.008v.008H6V6z" stroke="#FBBF24" stroke-width="1.5" stroke-linecap="round" />
            <path d="M14.25 18l1.5 1.5" stroke="#EC4899" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    `
};
</script>

<template>
    <Head title="Inicio" />
    <TiendaLayout>
        <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-950 via-indigo-900 to-slate-900 px-8 py-16 text-white sm:px-14">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-300">Joselyn Lesan · Alta Gama en Calzado</p>
                <h1 class="mt-4 text-4xl font-black tracking-tight leading-tight sm:text-5xl">Diseño, distinción y confort en cada paso</h1>
                <p class="mt-4 text-base text-slate-300 leading-relaxed">Explore nuestra selecta colección de calzado deportivo, urbano y casual diseñada para brindar sofisticación en su día a día. Distribución garantizada a nivel nacional.</p>
                <Link :href="route('catalogo')" class="mt-8 inline-flex items-center gap-2 rounded-full bg-indigo-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-950/50 transition hover:bg-indigo-500 hover:scale-[1.02]">
                    Ver catálogo completo
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </Link>
            </div>
        </section>

        <section class="mt-16">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">Nuestras Líneas</h2>
                <p class="text-xl font-extrabold text-gray-900 mt-0.5">Explorar por categoría</p>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                <Link
                    v-for="cat in categorias"
                    :key="cat.id"
                    :href="route('catalogo', { categoria: cat.slug })"
                    class="group flex flex-col items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-md"
                >
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-50/60 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white"
                        v-html="iconoCatColorido[cat.slug] ?? iconoCatColorido.default"
                    >
                    </div>
                    
                    <div class="text-center">
                        <span class="block font-bold text-sm text-gray-800 transition group-hover:text-indigo-600">{{ cat.nombre }}</span>
                        <span class="text-xs font-medium text-gray-400 mt-0.5 block">{{ cat.productos_count }} disponibles</span>
                    </div>
                </Link>
            </div>
        </section>

        <section class="mt-16 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 px-8 py-12 sm:px-12 ring-1 ring-white/10">
            <div class="flex flex-col items-start gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="text-white max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-400">Programa de Beneficios</p>
                    <h2 class="mt-2 text-2xl font-black tracking-tight sm:text-3xl">Membresía VIP · Joselyn Lesan</h2>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">Forme parte de nuestro círculo selecto para acceder a preventas prioritarias, ediciones limitadas y lanzamientos exclusivos antes de su distribución global.</p>
                </div>
                <Link :href="route('membresias.index')" class="shrink-0 rounded-full bg-gradient-to-r from-amber-400 to-amber-500 px-8 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-950 shadow-xl shadow-black/40 transition hover:from-amber-300 hover:to-amber-400 hover:scale-[1.02]">
                    Solicitar acceso VIP
                </Link>
            </div>
        </section>

        <section class="mt-16">
            <div class="flex items-end justify-between border-b border-gray-100 pb-4">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">Selección Especial</h2>
                    <p class="text-xl font-extrabold text-gray-900 mt-0.5">Artículos recomendados</p>
                </div>
                <Link :href="route('catalogo')" class="text-xs font-bold uppercase tracking-wider text-indigo-600 hover:text-indigo-800 transition hover:underline">Ver toda la colección</Link>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                <ProductoCard v-for="p in destacados" :key="p.id" :producto="p" />
            </div>
        </section>
    </TiendaLayout>
</template>