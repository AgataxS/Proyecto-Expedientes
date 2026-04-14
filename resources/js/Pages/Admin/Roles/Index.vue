<script setup>
import { reactive, ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Badge from '@/Components/UI/Badge.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import { Head, Link, router } from '@inertiajs/vue3'

const props = defineProps({ roles: Array })

const expanded = reactive({})

const toggle = (id) => {
  expanded[id] = !expanded[id]
}

const confirmDelete = ref({ show: false, id: null, name: '' })
const openDelete = (id, name) => {
  if (name === 'admin' || name === 'Admin') return
  confirmDelete.value = { show: true, id, name }
}
const closeDelete = () => { confirmDelete.value = { show: false, id: null, name: '' } }
const destroyRole = () => {
  router.delete(route('admin.roles.destroy', confirmDelete.value.id), {
    preserveScroll: true,
    onSuccess: closeDelete,
  })
}

const visiblePermissions = (perms) => Array.isArray(perms) ? perms.slice(0, 10) : []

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
  <Head title="Roles" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administración"
        title="Roles"
        subtitle="Gestión de roles y permisos del sistema."
      >
        <template #actions>
          <Link :href="route('admin.roles.create')">
            <button class="btn-brand">
              <Icon name="plus" size="16" :stroke-width="2" />
              Nuevo rol
            </button>
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="table-ui table-zebra min-w-full">
          <thead>
            <tr>
              <th>Rol</th>
              <th>Usuarios</th>
              <th>Permisos</th>
              <th class="text-right">Acciones</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="r in roles" :key="r.id" class="align-top">
              <td>
                <div class="flex items-center gap-2">
                  <div class="h-8 w-8 rounded-lg grid place-items-center shrink-0"
                    :class="{
                      'bg-rose-100 text-rose-600': r.name === 'admin',
                      'bg-sky-100 text-sky-600': r.name !== 'admin',
                    }"
                  >
                    <Icon name="shield" size="16" />
                  </div>
                  <div>
                    <Badge :variant="roleBadgeVariant(r.name)">{{ r.name }}</Badge>
                    <Badge v-if="r.name === 'admin'" class="ml-1" variant="dark">Total</Badge>
                  </div>
                </div>
              </td>

              <td class="text-sm text-slate-700">
                <div class="flex items-center gap-1.5">
                  <Icon name="users" size="16" class="text-slate-400" />
                  <span class="font-semibold">{{ r.users_count }}</span>
                </div>
              </td>

              <td>
                <div class="flex flex-wrap gap-1.5">
                  <Badge v-for="p in (expanded[r.id] ? (r.permissions ?? []) : visiblePermissions(r.permissions))"
                        :key="p.id"
                        variant="soft">
                    {{ p.name }}
                  </Badge>

                  <button
                    v-if="(r.permissions ?? []).length > 10"
                    type="button"
                    class="text-xs font-medium hover:text-slate-900 underline decoration-slate-300 transition-colors"
                    style="color: rgb(var(--brand))"
                    @click="toggle(r.id)"
                  >
                    {{ expanded[r.id] ? 'Ver menos' : `Ver todos (${r.permissions.length})` }}
                  </button>
                </div>
              </td>

              <td class="text-right">
                <div class="inline-flex items-center gap-1.5">
                  <Link :href="route('admin.roles.edit', r.id)">
                    <Button variant="secondary" size="sm">
                      <Icon name="pencil" size="16" />
                      Editar
                    </Button>
                  </Link>

                  <Button
                    v-if="r.name !== 'admin'"
                    variant="danger"
                    size="sm"
                    @click="openDelete(r.id, r.name)"
                  >
                    <Icon name="trash" size="16" />
                    Eliminar
                  </Button>
                </div>
              </td>
            </tr>

            <tr v-if="roles.length === 0">
              <td colspan="4" class="px-5 py-16 text-center">
                <div class="mx-auto max-w-sm">
                  <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                    <Icon name="shield" size="28" class="text-slate-400" />
                  </div>
                  <div class="text-sm font-semibold text-slate-900">Sin roles</div>
                  <p class="mt-1 text-sm text-slate-500">No hay roles para mostrar.</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <ConfirmModal
      :show="confirmDelete.show"
      title="Eliminar rol"
      :message="`¿Eliminar el rol '${confirmDelete.name}'? Los usuarios con este rol perderán sus permisos asociados.`"
      confirmLabel="Eliminar"
      @confirm="destroyRole"
      @cancel="closeDelete"
    />
  </AuthenticatedLayout>
</template>
