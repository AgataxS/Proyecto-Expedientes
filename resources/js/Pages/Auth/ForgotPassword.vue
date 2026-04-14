<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  status: { type: String },
  resetCode: { type: String },
  resetEmail: { type: String },
})

const form = useForm({ email: '' })

const submit = () => {
  form.post(route('password.email'))
}
</script>

<template>
  <GuestLayout>
    <Head title="Recuperar contrasena" />

    <template v-if="resetCode">
      <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50">
          <svg class="h-7 w-7 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
          </svg>
        </div>
        <h1 class="text-xl font-bold" style="color: rgb(var(--text-primary))">Codigo de recuperacion</h1>
        <p class="mt-1 text-sm" style="color: rgb(var(--text-muted))">
          Usa el siguiente codigo para restablecer tu contrasena.
        </p>
      </div>

      <div class="mb-5 rounded-xl px-6 py-5 text-center" style="background: rgb(var(--surface-raised)); border: 1px solid rgb(var(--border))">
        <p class="mb-2 text-xs font-medium uppercase tracking-wider" style="color: rgb(var(--text-muted))">Tu codigo</p>
        <p class="font-mono text-3xl font-bold tracking-[0.3em]" style="color: rgb(var(--text-primary))">{{ resetCode }}</p>
        <p class="mt-3 text-xs" style="color: rgb(var(--text-muted))">Valido por 15 minutos</p>
      </div>

      <Link :href="route('password.reset', { email: resetEmail })" class="btn-brand w-full justify-center gap-2">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
        </svg>
        Continuar
      </Link>

      <div class="mt-4 text-center">
        <button
          type="button"
          class="text-sm font-medium transition-colors hover:opacity-80"
          style="color: rgb(var(--brand))"
          @click="form.email = resetEmail; submit()"
          :disabled="form.processing"
        >
          Generar nuevo codigo
        </button>
      </div>
    </template>

    <template v-else>
      <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl" style="background: rgb(var(--brand) / 0.1)">
          <svg class="h-7 w-7" style="color: rgb(var(--brand))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
          </svg>
        </div>
        <h1 class="text-xl font-bold" style="color: rgb(var(--text-primary))">Recuperar contrasena</h1>
        <p class="mt-1 text-sm" style="color: rgb(var(--text-muted))">
          Ingresa tu correo electronico y te generaremos un codigo de recuperacion.
        </p>
      </div>

      <form @submit.prevent="submit" class="space-y-5">
        <div>
          <label for="email" class="block text-sm font-medium mb-1" style="color: rgb(var(--text-primary) / 0.8)">Correo electronico</label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
              <svg class="h-5 w-5" style="color: rgb(var(--text-muted))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
              </svg>
            </div>
            <input
              id="email" type="email" v-model="form.email"
              required autofocus autocomplete="username"
              placeholder="tu-correo@vlpharma.com"
              class="block w-full rounded-xl py-2.5 pl-10 pr-4 text-sm shadow-sm shadow-black/5 transition-colors
                     focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25"
              style="background-color: rgb(var(--surface-card)); color: rgb(var(--text-primary)); border: 1px solid rgb(var(--border))"
              :class="{ 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/25': form.errors.email }"
            />
          </div>
          <p v-if="form.errors.email" class="mt-1.5 text-sm text-rose-600">{{ form.errors.email }}</p>
        </div>

        <button
          type="submit" class="btn-brand w-full justify-center gap-2"
          :class="{ 'opacity-60 pointer-events-none': form.processing }"
          :disabled="form.processing"
        >
          <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
          </svg>
          {{ form.processing ? 'Generando...' : 'Generar codigo' }}
        </button>
      </form>
    </template>

    <div class="mt-6 border-t pt-5" style="border-color: rgb(var(--border) / 0.7)">
      <Link
        :href="route('login')"
        class="flex items-center justify-center gap-2 text-sm font-medium transition-colors hover:opacity-80"
        style="color: rgb(var(--brand))"
      >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Volver al inicio de sesion
      </Link>
    </div>
  </GuestLayout>
</template>
