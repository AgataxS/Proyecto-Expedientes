<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import CheckboxGroup from '@/Components/Form/CheckboxGroup.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Icon from '@/Components/UI/Icon.vue'
import { computed, ref } from 'vue'

const props = defineProps({ roles: Array })

const roleItems = computed(() => (props.roles ?? []).map(r => ({ label: r.name, value: r.name })))

const form = useForm({
  name: '',
  email: '',
  telefono: '',
  password: '',
  roles: [],
})

const clientErrors = ref({})

const validateClient = () => {
  const e = {}
  if (!form.name.trim()) e.name = 'El nombre es obligatorio.'
  if (!form.email.trim()) e.email = 'El email es obligatorio.'
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) e.email = 'El email no es válido.'
  if (!form.password) e.password = 'El password es obligatorio.'
  else if (form.password.length < 8) e.password = 'El password debe tener mínimo 8 caracteres.'
  clientErrors.value = e
  return Object.keys(e).length === 0
}

const submit = () => {
  if (!validateClient()) return

  form
    .transform((data) => ({
      ...data,
      roles: (data.roles ?? []).map(v => (typeof v === 'object' ? v.value : v)),
    }))
    .post(route('admin.users.store'), {
      preserveScroll: true,
      onSuccess: () => form.reset('password'),
    })
}
</script>

<template>
  <Head title="Crear usuario" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administración"
        title="Crear usuario"
        subtitle="Registrar una nueva cuenta de acceso al sistema."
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
        <TextInput v-model="form.name" label="Nombre" required
          :error="form.errors.name || clientErrors.name" />

        <TextInput v-model="form.email" label="Correo electrónico" required
          :error="form.errors.email || clientErrors.email" />

        <TextInput v-model="form.telefono" label="Teléfono (WhatsApp)" placeholder="59170000000"
          :error="form.errors.telefono" />

        <TextInput v-model="form.password" label="Contraseña" type="password" required
          :error="form.errors.password || clientErrors.password" />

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
            Guardar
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
