<script setup>
import { ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({ email: '', password: '', remember: false });

// Variable reactiva para controlar la visibilidad de la contraseña
const showPassword = ref(false);

const submit = () => {
    form.post(route('login'), { onFinish: () => form.reset('password') });
};
</script>

<template>
    <GuestLayout>
        <Head title="Iniciar sesión" />

        <h1 class="text-2xl font-extrabold text-gray-900">Iniciar sesión</h1>
        <p class="mt-1 text-sm text-gray-500">Ingresa a tu cuenta de Joselyn Lesan.</p>

        <div v-if="status" class="mt-4 rounded-lg bg-green-50 px-4 py-3 text-sm font-medium text-green-700">{{ status }}</div>

        <form @submit.prevent="submit" class="mt-6 space-y-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Correo electrónico</label>
                <input v-model="form.email" type="email" required autofocus autocomplete="username"
                    class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-400 focus:ring-indigo-400" placeholder="tucorreo@ejemplo.com" />
                <InputError class="mt-1" :message="form.errors.email" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-gray-700">Contraseña</label>
                    <Link v-if="canResetPassword" :href="route('password.request')" class="text-xs text-indigo-600 hover:underline">¿Olvidaste tu contraseña?</Link>
                </div>
                
                <div class="relative mt-1">
                    <input 
                        v-model="form.password" 
                        :type="showPassword ? 'text' : 'password'" 
                        required 
                        autocomplete="current-password"
                        class="w-full rounded-xl border-gray-200 pr-10 focus:border-indigo-400 focus:ring-indigo-400" 
                        placeholder="••••••••" 
                    />
                    
                    <button 
                        type="button" 
                        @click="showPassword = !showPassword" 
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition"
                    >
                        <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        
                        <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                
                <InputError class="mt-1" :message="form.errors.password" />
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input v-model="form.remember" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400" />
                Mantener sesión iniciada
            </label>

            <button type="submit" :disabled="form.processing"
                class="w-full rounded-xl bg-indigo-600 py-3 font-bold text-white shadow-lg transition hover:bg-indigo-700 disabled:opacity-50">
                {{ form.processing ? 'Ingresando…' : 'Ingresar' }}
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            ¿No tienes cuenta?
            <Link :href="route('register')" class="font-semibold text-indigo-600 hover:underline">Regístrate gratis</Link>
        </p>
    </GuestLayout>
</template>