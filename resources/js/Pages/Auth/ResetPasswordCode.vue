<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  email: { type: String, required: true },
})

const form = useForm({
  email: props.email,
  code: '',
  password: '',
  password_confirmation: '',
})

const showPassword = ref(false)
const showConfirm = ref(false)

const submit = () => {
  form.post(route('password.store'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  })
}
</script>

<template>
  <GuestLayout>
    <Head title="Restablecer contrasena" />

    <div class="mb-6 text-center">
      <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl" style="background: rgb(var(--brand) / 0.1)">
        <svg class="h-7 w-7" style="color: rgb(var(--brand))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
        </svg>
      </div>
      <h1 class="text-xl font-bold" style="color: rgb(var(--text-primary))">Restablecer contrasena</h1>
      <p class="mt-1 text-sm" style="color: rgb(var(--text-muted))">
        Ingresa el codigo de recuperacion y tu nueva contrasena.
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
            id="email" type="email" v-model="form.email" readonly
            class="block w-full rounded-xl py-2.5 pl-10 pr-4 text-sm shadow-sm shadow-black/5 cursor-not-allowed"
            style="background-color: rgb(var(--surface-raised)); color: rgb(var(--text-primary) / 0.7); border: 1px solid rgb(var(--border))"
          />
        </div>
        <p v-if="form.errors.email" class="mt-1.5 text-sm text-rose-600">{{ form.errors.email }}</p>
      </div>

      <div>
        <label for="code" class="block text-sm font-medium mb-1" style="color: rgb(var(--text-primary) / 0.8)">Codigo de recuperacion</label>
        <div class="relative">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
            <svg class="h-5 w-5" style="color: rgb(var(--text-muted))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
            </svg>
          </div>
          <input
            id="code" type="text" v-model="form.code"
            required autofocus maxlength="6" inputmode="numeric"
            placeholder="000000"
            class="block w-full rounded-xl py-2.5 pl-10 pr-4 text-sm font-mono tracking-[0.2em] text-center
                   shadow-sm shadow-black/5 transition-colors
                   focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25"
            style="background-color: rgb(var(--surface-card)); color: rgb(var(--text-primary)); border: 1px solid rgb(var(--border))"
            :class="{ 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/25': form.errors.code }"
          />
        </div>
        <p v-if="form.errors.code" class="mt-1.5 text-sm text-rose-600">{{ form.errors.code }}</p>
      </div>

      <div>
        <label for="password" class="block text-sm font-medium mb-1" style="color: rgb(var(--text-primary) / 0.8)">Nueva contrasena</label>
        <div class="relative">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
            <svg class="h-5 w-5" style="color: rgb(var(--text-muted))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
            </svg>
          </div>
          <input
            id="password" :type="showPassword ? 'text' : 'password'"
            v-model="form.password" required autocomplete="new-password"
            placeholder="Minimo 8 caracteres"
            class="block w-full rounded-xl py-2.5 pl-10 pr-11 text-sm shadow-sm shadow-black/5 transition-colors
                   focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25"
            style="background-color: rgb(var(--surface-card)); color: rgb(var(--text-primary)); border: 1px solid rgb(var(--border))"
            :class="{ 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/25': form.errors.password }"
          />
          <button type="button" tabindex="-1"
            class="absolute inset-y-0 right-0 flex items-center pr-3 transition-colors hover:opacity-70"
            style="color: rgb(var(--text-muted))" @click="showPassword = !showPassword">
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

      <div>
        <label for="password_confirmation" class="block text-sm font-medium mb-1" style="color: rgb(var(--text-primary) / 0.8)">Confirmar contrasena</label>
        <div class="relative">
          <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
            <svg class="h-5 w-5" style="color: rgb(var(--text-muted))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
            </svg>
          </div>
          <input
            id="password_confirmation" :type="showConfirm ? 'text' : 'password'"
            v-model="form.password_confirmation" required autocomplete="new-password"
            placeholder="Repita la contrasena"
            class="block w-full rounded-xl py-2.5 pl-10 pr-11 text-sm shadow-sm shadow-black/5 transition-colors
                   focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25"
            style="background-color: rgb(var(--surface-card)); color: rgb(var(--text-primary)); border: 1px solid rgb(var(--border))"
            :class="{ 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/25': form.errors.password_confirmation }"
          />
          <button type="button" tabindex="-1"
            class="absolute inset-y-0 right-0 flex items-center pr-3 transition-colors hover:opacity-70"
            style="color: rgb(var(--text-muted))" @click="showConfirm = !showConfirm">
            <svg v-if="!showConfirm" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
          </button>
        </div>
        <p v-if="form.errors.password_confirmation" class="mt-1.5 text-sm text-rose-600">{{ form.errors.password_confirmation }}</p>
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
          <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
        </svg>
        {{ form.processing ? 'Restableciendo...' : 'Restablecer contrasena' }}
      </button>
    </form>

    <div class="mt-6 border-t pt-5" style="border-color: rgb(var(--border) / 0.7)">
      <Link
        :href="route('password.request')"
        class="flex items-center justify-center gap-2 text-sm font-medium transition-colors hover:opacity-80"
        style="color: rgb(var(--brand))"
      >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Volver a solicitar codigo
      </Link>
    </div>
  </GuestLayout>
</template>
