<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    dni: '',
    telefono: '',
    password: '',
    password_confirmation: '',
    acepta_privacidad: false,
});

// Solo dígitos, con tope de longitud
function soloDigitos(campo, max) {
    form[campo] = form[campo].replace(/\D/g, '').slice(0, max);
}

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Crear cuenta" />

        <h1 class="text-2xl font-extrabold text-gray-900">Crea tu cuenta</h1>
        <p class="mt-1 text-sm text-gray-500">Regístrate y recibe un <span class="font-semibold text-indigo-600">cupón de bienvenida del 10%</span>. 🎁</p>

        <form @submit.prevent="submit" class="mt-6 space-y-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Nombre completo</label>
                <input v-model="form.name" type="text" required autofocus autocomplete="name"
                    class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                <InputError class="mt-1" :message="form.errors.name" />
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Correo</label>
                <input v-model="form.email" type="email" required autocomplete="username"
                    class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                <InputError class="mt-1" :message="form.errors.email" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-gray-700">DNI</label>
                    <input v-model="form.dni" @input="soloDigitos('dni', 8)" type="text" inputmode="numeric" required placeholder="12345678"
                        class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                    <InputError class="mt-1" :message="form.errors.dni" />
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Teléfono</label>
                    <div class="mt-1 flex">
                        <span class="inline-flex items-center rounded-l-xl border border-r-0 border-gray-200 bg-gray-50 px-3 text-sm text-gray-500">+51</span>
                        <input v-model="form.telefono" @input="soloDigitos('telefono', 9)" type="text" inputmode="numeric" required placeholder="987654321"
                            class="w-full rounded-r-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                    </div>
                    <InputError class="mt-1" :message="form.errors.telefono" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-gray-700">Contraseña</label>
                    <input v-model="form.password" type="password" required autocomplete="new-password"
                        class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                    <InputError class="mt-1" :message="form.errors.password" />
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Confirmar</label>
                    <input v-model="form.password_confirmation" type="password" required autocomplete="new-password"
                        class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" />
                </div>
            </div>

            <label class="flex items-start gap-2 text-sm text-gray-600">
                <input type="checkbox" v-model="form.acepta_privacidad" class="mt-0.5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" />
                <span>Acepto la <a href="#" class="text-indigo-600 underline">política de privacidad</a> y el tratamiento de mis datos personales.</span>
            </label>
            <InputError :message="form.errors.acepta_privacidad" />

            <button type="submit" :disabled="form.processing"
                class="w-full rounded-xl bg-indigo-600 py-3 font-bold text-white shadow-lg transition hover:bg-indigo-700 disabled:opacity-50">
                {{ form.processing ? 'Creando cuenta…' : 'Crear mi cuenta' }}
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            ¿Ya tienes cuenta?
            <Link :href="route('login')" class="font-semibold text-indigo-600 hover:underline">Inicia sesión</Link>
        </p>
    </GuestLayout>
</template>
