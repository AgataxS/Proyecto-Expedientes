<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import CheckboxGroup from '@/Components/Form/CheckboxGroup.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Icon from '@/Components/UI/Icon.vue'
import { computed, ref } from 'vue'

const props = defineProps({ permissions: Array })
const permItems = computed(() => (props.permissions ?? []).map(p => ({ label: p.name, value: p.name })))

const form = useForm({
  name: '',
  permissions: [],
})

const clientErrors = ref({})

const validateClient = () => {
  const e = {}
  if (!form.name.trim()) e.name = 'El nombre del rol es obligatorio.'
  clientErrors.value = e
  return Object.keys(e).length === 0
}

const submit = () => {
  if (!validateClient()) return

  form.transform((data) => ({
    ...data,
    permissions: (data.permissions ?? []).map(v => (typeof v === 'object' ? v.value : v)),
  }))
  .post(route('admin.roles.store'), { preserveScroll: true })
}
</script>

<template>
  <Head title="Crear rol" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administración"
        title="Crear rol"
        subtitle="Definir un nuevo rol y asignar sus permisos."
      >
        <template #actions>
          <Link :href="route('admin.roles.index')"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
            <Icon name="arrowLeft" size="16" />
            Volver
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="max-w-3xl">
      <form @submit.prevent="submit" class="card p-6 space-y-5">
        <TextInput v-model="form.name" label="Nombre del rol" required
          :error="form.errors.name || clientErrors.name" />

        <CheckboxGroup
          v-model="form.permissions"
          label="Permisos"
          :items="permItems"
          :error="form.errors.permissions || form.errors['permissions.0']"
        />

        <div class="flex items-center gap-3 pt-2">
          <button type="submit"
            class="btn-brand inline-flex items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-medium text-white shadow-sm transition"
            :disabled="form.processing">
            <Icon v-if="form.processing" name="spinner" size="16" class="animate-spin" />
            Guardar
          </button>
          <Link :href="route('admin.roles.index')"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
            Cancelar
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
