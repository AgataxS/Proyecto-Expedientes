<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import CheckboxGroup from '@/Components/Form/CheckboxGroup.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Icon from '@/Components/UI/Icon.vue'
import { computed, ref } from 'vue'

const props = defineProps({
  user: Object,
  roles: Array,
})

const roleItems = computed(() => (props.roles ?? []).map(r => ({ label: r.name, value: r.name })))

const form = useForm({
  name: props.user.name ?? '',
  email: props.user.email ?? '',
  telefono: props.user.telefono ?? '',
  password: '',
  roles: Array.isArray(props.user.roles) ? [...props.user.roles] : [],
})

const clientErrors = ref({})

const validateClient = () => {
  const e = {}
  if (!form.name.trim()) e.name = 'El nombre es obligatorio.'
  if (!form.email.trim()) e.email = 'El email es obligatorio.'
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) e.email = 'El email no es válido.'
  if (form.password && form.password.length < 8) e.password = 'El password debe tener mínimo 8 caracteres.'
  clientErrors.value = e
  return Object.keys(e).length === 0
}

const submit = () => {
  if (!validateClient()) return

  form
    .transform((data) => {
      const payload = {
        ...data,
        roles: (data.roles ?? []).map(v => (typeof v === 'object' ? v.value : v)),
      }
      if (!payload.password) delete payload.password
      return payload
    })
    .put(route('admin.users.update', props.user.id), {
      preserveScroll: true,
      onSuccess: () => form.reset('password'),
    })
}
</script>

<template>
  <Head title="Editar usuario" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administración"
        title="Editar usuario"
        subtitle="Modificar datos de la cuenta y roles asignados."
      >
        <template #actions>
          <Link :href="route('admin.users.index')"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
            <Icon name="arrowLeft" size="16" />
            Volver
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="max-w-2xl">
      <form @submit.prevent="submit" class="card p-6 space-y-5">
        <p v-if="props.user.is_protected_admin"
          class="flex items-center gap-2 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
          <Icon name="warning" size="20" class="shrink-0 text-amber-500" />
          Este usuario está protegido. No se permite quitar el rol admin.
        </p>

        <TextInput v-model="form.name" label="Nombre" required
          :error="form.errors.name || clientErrors.name" />

        <TextInput v-model="form.email" label="Correo electrónico" required
          :error="form.errors.email || clientErrors.email" />

        <TextInput v-model="form.telefono" label="Teléfono (WhatsApp)" placeholder="59170000000"
          :error="form.errors.telefono" />

        <div class="rounded-xl p-4" style="background-color: rgb(var(--surface-raised) / 0.5); border: 1px solid rgb(var(--border) / 0.5);">
          <div class="flex items-center gap-2 mb-3" style="color: rgb(var(--text-muted))">
            <Icon name="lock" size="16" />
            <span class="text-xs font-semibold uppercase tracking-wider">Cambiar contraseña</span>
          </div>
          <TextInput v-model="form.password" label="Nueva contraseña" type="password"
            placeholder="Dejar vacío para no cambiar"
            hint="Mínimo 8 caracteres. Solo complete este campo si desea cambiar la contraseña del usuario."
            :error="form.errors.password || clientErrors.password" />
        </div>

        <CheckboxGroup
          v-model="form.roles"
          label="Roles"
          :items="roleItems"
          :error="form.errors.roles || form.errors['roles.0']"
        />

        <div class="flex items-center gap-3 pt-2">
          <button type="submit"
            class="btn-brand inline-flex items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-medium text-white shadow-sm transition"
            :disabled="form.processing">
            <Icon v-if="form.processing" name="spinner" size="16" class="animate-spin" />
            Actualizar
          </button>
          <Link :href="route('admin.users.index')"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
            Cancelar
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
