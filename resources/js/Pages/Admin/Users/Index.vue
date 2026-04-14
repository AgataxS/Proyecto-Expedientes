<script setup>
import { onBeforeUnmount, ref, watch } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import SearchInput from '@/Components/UI/SearchInput.vue'
import Badge from '@/Components/UI/Badge.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { initials } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  users: Object,
  filters: Object,
  protectedAdminEmail: String,
})

const q = ref(props.filters?.q ?? '')

let t = null
watch(q, (val) => {
  clearTimeout(t)
  t = setTimeout(() => {
    router.get(route('admin.users.index'), { q: val || undefined }, { preserveState: true, replace: true, preserveScroll: true })
  }, 350)
})

onBeforeUnmount(() => clearTimeout(t))

const isProtected = (u) => {
  const roles = (u.roles ?? []).map(r => r.name)
  return roles.includes('admin') || u.email === props.protectedAdminEmail
}

// Delete modal
const confirmDelete = ref({ show: false, user: null })
const openDelete = (u) => {
  if (isProtected(u)) return
  confirmDelete.value = { show: true, user: u }
}
const closeDelete = () => { confirmDelete.value = { show: false, user: null } }
const destroyUser = () => {
  router.delete(route('admin.users.destroy', confirmDelete.value.user.id), {
    preserveScroll: true,
    onSuccess: closeDelete,
  })
}

// Reset password modal
const resetModal = ref({ show: false, user: null })
const resetForm = useForm({
  password: '',
  password_confirmation: '',
})
const resetErrors = ref({})

const openReset = (u) => {
  resetModal.value = { show: true, user: u }
  resetForm.reset()
  resetErrors.value = {}
}
const closeReset = () => {
  resetModal.value = { show: false, user: null }
  resetForm.reset()
  resetErrors.value = {}
}
const submitReset = () => {
  const e = {}
  if (!resetForm.password || resetForm.password.length < 8) e.password = 'Minimo 8 caracteres.'
  if (resetForm.password !== resetForm.password_confirmation) e.password_confirmation = 'Las contrasenas no coinciden.'
  resetErrors.value = e
  if (Object.keys(e).length > 0) return

  resetForm.put(route('admin.users.reset-password', resetModal.value.user.id), {
    preserveScroll: true,
    onSuccess: closeReset,
  })
}

const roleBadgeVariant = (name) => {
  const map = {
    admin: 'danger',
    supervisor: 'warning',
    evaluador: 'info',
    registrador: 'success',
  }
  return map[(name || '').toLowerCase()] || 'soft'
}
</script>

<template>
  <Head title="Usuarios" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administracion"
        title="Usuarios"
        subtitle="Gestion de cuentas, roles y acceso al sistema."
      >
        <template #actions>
          <Link :href="route('admin.users.create')">
            <button class="btn-brand">
              <Icon name="plus" size="16" :stroke-width="2" />
              Nuevo usuario
            </button>
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-4">
      <div class="card">
        <div class="card-body">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-xl w-full">
              <SearchInput v-model="q" placeholder="Buscar por nombre o correo..." />
            </div>

            <div class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200">
              <Icon name="users" size="16" class="text-slate-400" />
              <span class="text-xs text-slate-500">Total:</span>
              <span class="text-sm font-semibold text-slate-900">{{ users.total }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="card overflow-hidden">
        <div class="overflow-x-auto">
          <table class="table-ui table-zebra min-w-full">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Roles</th>
                <th class="text-right">Acciones</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="u in users.data" :key="u.id">
                <td>
                  <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full text-white grid place-items-center text-xs font-semibold shrink-0" style="background: rgb(var(--brand))">
                      {{ initials(u.name) }}
                    </div>
                    <div class="min-w-0">
                      <div class="font-medium text-slate-900 truncate">{{ u.name }}</div>
                    </div>
                  </div>
                </td>

                <td class="text-sm text-slate-700">
                  {{ u.email }}
                </td>

                <td>
                  <div class="flex flex-wrap gap-1.5 items-center">
                    <Badge v-for="r in (u.roles ?? [])" :key="r.id" :variant="roleBadgeVariant(r.name)">{{ r.name }}</Badge>
                    <Badge v-if="isProtected(u)" variant="dark">protegido</Badge>
                    <span v-if="!(u.roles ?? []).length" class="text-sm text-slate-400">Sin roles</span>
                  </div>
                </td>

                <td class="text-right">
                  <div class="inline-flex items-center gap-1.5">
                    <Button variant="secondary" size="sm" @click="openReset(u)" title="Restablecer contrasena">
                      <Icon name="lock" size="16" />
                    </Button>

                    <Link :href="route('admin.users.edit', u.id)">
                      <Button variant="secondary" size="sm">
                        <Icon name="pencil" size="16" />
                        Editar
                      </Button>
                    </Link>

                    <Button
                      variant="danger"
                      size="sm"
                      :disabled="isProtected(u)"
                      @click="openDelete(u)"
                    >
                      <Icon name="trash" size="16" />
                      Eliminar
                    </Button>
                  </div>
                </td>
              </tr>

              <tr v-if="users.data.length === 0">
                <td colspan="4" class="px-5 py-16 text-center">
                  <div class="mx-auto max-w-sm">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                      <Icon name="users" size="28" class="text-slate-400" />
                    </div>
                    <div class="text-sm font-semibold text-slate-900">Sin usuarios</div>
                    <p class="mt-1 text-sm text-slate-500">No hay usuarios para mostrar.</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="px-5 pb-5">
          <Pagination :links="users.links ?? []" :meta="{ from: users.from, to: users.to, total: users.total, last_page: users.last_page }" />
        </div>
      </div>
    </div>

    <!-- Modal: Eliminar usuario -->
    <ConfirmModal
      :show="confirmDelete.show"
      title="Eliminar usuario"
      :message="`Eliminar al usuario ${confirmDelete.user?.name ?? ''}? Se perderan sus datos y asignaciones.`"
      confirmLabel="Eliminar"
      @confirm="destroyUser"
      @cancel="closeDelete"
    />

    <!-- Modal: Restablecer contrasena -->
    <Teleport to="body">
      <Transition
        enter-active-class="duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="resetModal.show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
          <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeReset" />

          <div class="relative w-full max-w-md rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 overflow-hidden">
            <!-- Header con acento -->
            <div class="h-1" style="background: linear-gradient(90deg, rgb(var(--brand)), rgb(var(--accent)))" />

            <div class="p-6">
              <!-- Icono + info del usuario -->
              <div class="flex items-start gap-4 mb-6">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl" style="background: rgb(var(--brand) / 0.1)">
                  <svg class="h-6 w-6" style="color: rgb(var(--brand))" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                  </svg>
                </div>
                <div>
                  <h3 class="text-base font-bold text-slate-900">Restablecer contrasena</h3>
                  <div class="mt-1 flex items-center gap-2">
                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[9px] font-bold text-white" style="background: rgb(var(--brand))">
                      {{ initials(resetModal.user?.name) }}
                    </span>
                    <span class="text-sm text-slate-600">{{ resetModal.user?.name }}</span>
                    <span class="text-xs text-slate-400">{{ resetModal.user?.email }}</span>
                  </div>
                </div>
              </div>

              <form @submit.prevent="submitReset" class="space-y-4">
                <div>
                  <TextInput
                    v-model="resetForm.password"
                    label="Nueva contrasena"
                    type="password"
                    placeholder="Minimo 8 caracteres"
                    :error="resetForm.errors.password || resetErrors.password"
                    required
                  />
                </div>

                <div>
                  <TextInput
                    v-model="resetForm.password_confirmation"
                    label="Confirmar contrasena"
                    type="password"
                    placeholder="Repita la contrasena"
                    :error="resetErrors.password_confirmation"
                    required
                  />
                </div>

                <div class="flex items-center gap-3 pt-3 border-t border-slate-200/70">
                  <button
                    type="submit"
                    class="btn-brand inline-flex items-center gap-2 text-sm"
                    :class="{ 'opacity-60 pointer-events-none': resetForm.processing }"
                    :disabled="resetForm.processing"
                  >
                    <svg v-if="resetForm.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Restablecer
                  </button>
                  <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                    @click="closeReset"
                  >
                    Cancelar
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </AuthenticatedLayout>
</template>
