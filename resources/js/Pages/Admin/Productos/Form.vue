<script setup>
import { imagenUrl } from '@/helpers';
import { computed } from 'vue';

const props = defineProps({
    form: { type: Object, required: true },
    categorias: { type: Array, required: true },
    imagenActual: { type: String, default: null },
});

const previewActual = computed(() => imagenUrl(props.imagenActual));

function agregarTalla() {
    props.form.tallas.push({ talla: '', stock: 0 });
}

function quitarTalla(i) {
    props.form.tallas.splice(i, 1);
}
</script>

<template>
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Columna principal -->
        <div class="space-y-5 lg:col-span-2">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Información del producto</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-gray-700">Nombre</label>
                        <input v-model="form.nombre" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                        <p v-if="form.errors.nombre" class="mt-1 text-xs text-rose-500">{{ form.errors.nombre }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">SKU</label>
                        <input v-model="form.sku" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                        <p v-if="form.errors.sku" class="mt-1 text-xs text-rose-500">{{ form.errors.sku }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Marca</label>
                        <input v-model="form.marca" type="text" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Categoría</label>
                        <select v-model="form.categoria_id" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400">
                            <option :value="null">Sin categoría</option>
                            <option v-for="c in categorias" :key="c.id" :value="c.id">{{ c.nombre }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-gray-700">Descripción</label>
                        <textarea v-model="form.descripcion" rows="3" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400"></textarea>
                    </div>
                </div>
            </div>

            <!-- Tallas -->
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-gray-800">Tallas y stock</h2>
                    <button type="button" @click="agregarTalla" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-100">+ Agregar talla</button>
                </div>
                <div class="mt-4 space-y-2">
                    <div v-for="(t, i) in form.tallas" :key="i" class="flex items-center gap-3">
                        <input v-model="t.talla" type="text" placeholder="Talla (38)" class="w-32 rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
                        <input v-model.number="t.stock" type="number" min="0" placeholder="Stock" class="w-32 rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400" />
                        <button type="button" @click="quitarTalla(i)" class="text-gray-300 hover:text-rose-500">🗑️</button>
                    </div>
                    <p v-if="!form.tallas.length" class="text-sm text-gray-400">Agrega al menos una talla con su stock.</p>
                </div>
            </div>
        </div>

        <!-- Columna lateral -->
        <div class="space-y-5">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Precios</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Precio (S/)</label>
                        <input v-model="form.precio" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                        <p v-if="form.errors.precio" class="mt-1 text-xs text-rose-500">{{ form.errors.precio }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Precio oferta (opcional)</label>
                        <input v-model="form.precio_oferta" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Imagen</h2>
                <div v-if="previewActual" class="mt-3 overflow-hidden rounded-xl">
                    <img :src="previewActual" class="h-40 w-full object-cover" />
                </div>
                <input type="file" accept="image/*" @input="form.imagen = $event.target.files[0]" class="mt-3 w-full text-sm text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-600" />
                <p v-if="form.errors.imagen" class="mt-1 text-xs text-rose-500">{{ form.errors.imagen }}</p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">Estado</h2>
                <label class="mt-3 flex items-center gap-2 text-sm text-gray-700">
                    <input v-model="form.activo" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" /> Activo (visible en la tienda)
                </label>
                <label class="mt-2 flex items-center gap-2 text-sm text-gray-700">
                    <input v-model="form.destacado" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" /> Destacado
                </label>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-800">👑 Acceso VIP</h2>
                <label class="mt-3 flex items-center gap-2 text-sm text-gray-700">
                    <input v-model="form.es_preventa" type="checkbox" class="rounded border-gray-300 text-amber-500 focus:ring-amber-400" /> Producto en preventa (solo VIP)
                </label>
                <label class="mt-2 flex items-center gap-2 text-sm text-gray-700">
                    <input v-model="form.es_exclusivo" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" /> Producto exclusivo de colección
                </label>
                <div class="mt-3">
                    <label class="text-sm font-medium text-gray-700">Nivel VIP mínimo para verlo</label>
                    <select v-model.number="form.vip_nivel_requerido" class="mt-1 w-full rounded-lg border-gray-200 text-sm focus:border-indigo-400 focus:ring-indigo-400">
                        <option :value="0">Abierto a todos</option>
                        <option :value="1">VIP Plata (1)</option>
                        <option :value="2">VIP Oro (2)</option>
                        <option :value="3">VIP Diamante (3)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</template>
