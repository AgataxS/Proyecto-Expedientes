<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head title="Verificación de correo" />

        <div class="mb-5">
            <h1 class="text-xl font-semibold text-slate-900">Verificación de correo</h1>
            <p class="mt-1 text-sm text-slate-600">
                ¡Gracias por registrarte! Antes de comenzar, verifica tu dirección de correo
                electrónico haciendo clic en el enlace que te acabamos de enviar. Si no lo
                recibiste, te enviaremos otro con gusto.
            </p>
        </div>

        <div
            v-if="verificationLinkSent"
            class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
        >
            Se ha enviado un nuevo enlace de verificación al correo electrónico que
            proporcionaste durante el registro.
        </div>

        <form @submit.prevent="submit">
            <div class="flex items-center justify-between gap-4">
                <button
                    type="submit"
                    class="btn-brand justify-center"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    Reenviar correo de verificación
                </button>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors"
                >
                    Cerrar sesión
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
