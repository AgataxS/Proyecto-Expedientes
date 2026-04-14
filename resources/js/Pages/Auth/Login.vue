<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  canResetPassword: { type: Boolean },
  status: { type: String },
})

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const showPassword = ref(false)

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  })
}
</script>

<template>
  <GuestLayout>
    <Head title="Iniciar sesion" />

    <div class="mb-5">
      <h1 class="text-xl font-bold" style="color: rgb(var(--text-primary))">Iniciar sesion</h1>
      <p class="mt-1 text-sm" style="color: rgb(var(--text-muted))">
        Accede para gestionar expedientes, documentos y validaciones.
      </p>
    </div>

    <div
      v-if="status"
      class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3"
    >
      <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
      </svg>
      <p class="text-sm text-emerald-800">{{ status }}</p>
    </div>

    <form @submit.prevent="submit" class="space-y-5">
      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium mb-1" style="color: rgb(var(--text-primary) / 0.8)">Correo electronico</label>
        <div class="relative">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
            <svg class="h-5 w-5" style="color: rgb(var(--text-muted))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
            </svg>
          </div>
          <input
            id="email"
            type="email"
            v-model="form.email"
            required
            autofocus
            autocomplete="username"
            placeholder="tu-correo@vlpharma.com"
            class="block w-full rounded-xl py-2.5 pl-10 pr-4 text-sm shadow-sm shadow-black/5 transition-colors
                   focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25"
            style="background-color: rgb(var(--surface-card)); color: rgb(var(--text-primary)); border: 1px solid rgb(var(--border))"
            :class="{ 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/25': form.errors.email }"
          />
        </div>
        <p v-if="form.errors.email" class="mt-1.5 text-sm text-rose-600">{{ form.errors.email }}</p>
      </div>

      <div>
        <div class="flex items-center justify-between mb-1">
          <label for="password" class="block text-sm font-medium" style="color: rgb(var(--text-primary) / 0.8)">Contrasena</label>
          <Link
            v-if="canResetPassword"
            :href="route('password.request')"
            class="text-xs font-medium transition-colors hover:opacity-80"
            style="color: rgb(var(--brand))"
          >
            Olvidaste tu contrasena?
          </Link>
        </div>
        <div class="relative">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
            <svg class="h-5 w-5" style="color: rgb(var(--text-muted))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
          </div>
          <input
            id="password" :type="showPassword ? 'text' : 'password'"
            v-model="form.password" required autocomplete="current-password"
            placeholder="Tu contrasena"
            class="block w-full rounded-xl py-2.5 pl-10 pr-11 text-sm shadow-sm shadow-black/5 transition-colors
                   focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25"
            style="background-color: rgb(var(--surface-card)); color: rgb(var(--text-primary)); border: 1px solid rgb(var(--border))"
            :class="{ 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/25': form.errors.password }"
          />
          <button
            type="button"
            class="absolute inset-y-0 right-0 flex items-center pr-3 transition-colors hover:opacity-70"
            style="color: rgb(var(--text-muted))"
            @click="showPassword = !showPassword"
            tabindex="-1"
          >
            <svg v-if="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
          </button>
        </div>
        <p v-if="form.errors.password" class="mt-1.5 text-sm text-rose-600">{{ form.errors.password }}</p>
      </div>

      <!-- Recordarme -->
      <div class="flex items-center">
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input
            type="checkbox"
            v-model="form.remember"
            class="h-4 w-4 rounded shadow-sm
                   text-[rgb(var(--brand))] focus:ring-[rgb(var(--brand))]/25"
            style="border-color: rgb(var(--border))"
          />
          <span class="text-sm" style="color: rgb(var(--text-primary) / 0.7)">Recordarme</span>
        </label>
      </div>

      <!-- Boton -->
      <button
        type="submit"
        class="btn-brand w-full justify-center gap-2"
        :class="{ 'opacity-60 pointer-events-none': form.processing }"
        :disabled="form.processing"
      >
        <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
        </svg>
        <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
        </svg>
        {{ form.processing ? 'Ingresando...' : 'Entrar' }}
      </button>

      <p class="text-center text-xs" style="color: rgb(var(--text-muted))">
        Si no tienes acceso, solicita habilitacion al administrador.
      </p>
    </form>
  </GuestLayout>
</template>
