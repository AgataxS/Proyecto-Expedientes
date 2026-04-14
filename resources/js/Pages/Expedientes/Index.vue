<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import SearchInput from '@/Components/UI/SearchInput.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import { estadoBadgeClass, fmtDateShort, initials, timeAgo } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expedientes: Object,
  filters: Object,
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const q = ref(props.filters?.q ?? '')
let t = null

watch(q, (val) => {
  clearTimeout(t)
  t = setTimeout(() => {
    router.get(
      route('expedientes.index'),
      { q: val || undefined },
      { preserveState: true, replace: true, preserveScroll: true }
    )
  }, 350)
})

onBeforeUnmount(() => clearTimeout(t))

const confirmDelete = ref({ show: false, id: null, codigo: '' })
const openDelete = (id, codigo) => { confirmDelete.value = { show: true, id, codigo } }
const closeDelete = () => { confirmDelete.value = { show: false, id: null, codigo: '' } }
const destroyItem = () => {
  router.delete(route('expedientes.destroy', confirmDelete.value.id), {
    preserveScroll: true,
    onSuccess: closeDelete,
  })
}
</script>

<template>
  <Head title="Expedientes" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Gestión"
        title="Expedientes"
        subtitle="Gestión y seguimiento de expedientes regulatorios."
      >
        <template #actions>
          <Link v-if="can('expedientes.crear')" :href="route('expedientes.create')">
            <button class="btn-brand">
              <Icon name="plus" size="16" :stroke-width="2" />
              Nuevo expediente
            </button>
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-5">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="w-full sm:max-w-md">
          <SearchInput v-model="q" placeholder="Buscar por codigo, producto, cliente..." />
        </div>

        <div class="flex items-center gap-3">
          <div class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm ring-1 ring-slate-200 shadow-sm">
            <Icon name="document" size="16" class="text-slate-400" />
            <span class="text-slate-500">Total:</span>
            <span class="font-bold text-slate-900">{{ expedientes.total }}</span>
          </div>
        </div>
      </div>

      <!-- Cards de expedientes -->
      <div class="space-y-3">
        <Link
          v-for="e in expedientes.data"
          :key="e.id"
          :href="route('expedientes.show', e.id)"
          class="group block rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm
                 transition-all duration-200 hover:shadow-md hover:ring-slate-300 hover:-translate-y-0.5"
        >
          <div class="p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div class="flex items-center gap-3">
                <div
                  class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors"
                  :class="e.bloqueado
                    ? 'bg-rose-100 text-rose-600'
                    : 'bg-slate-100 text-slate-600 group-hover:bg-slate-900 group-hover:text-white'"
                >
                  <Icon :name="e.bloqueado ? 'lock' : 'document'" size="20" />
                </div>

                <div>
                  <div class="flex items-center gap-2">
                    <span class="text-base font-bold text-slate-900">{{ e.codigo }}</span>
                    <span class="text-xs text-slate-400">N.{{ e.numero }}</span>
                  </div>
                  <div v-if="e.nombre_comercial" class="text-sm font-medium text-slate-700">
                    {{ e.nombre_comercial }} <span class="text-slate-400">{{ e.concentracion }}</span>
                  </div>
                  <div class="text-xs text-slate-500">{{ e.tipo?.nombre ?? '--' }}</div>
                </div>
              </div>

              <!-- Badges de estado -->
              <div class="flex flex-wrap items-center gap-2">
                <span
                  class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                  :class="estadoBadgeClass(e.estado?.color)"
                >
                  {{ e.estado?.nombre ?? '—' }}
                </span>
                <Badge v-if="e.bloqueado" variant="dark">
                  <Icon name="lock" size="12" :stroke-width="2" class="mr-1" />
                  Bloqueado
                </Badge>
              </div>
            </div>

            <!-- Fila inferior: datos clave -->
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
              <!-- Cliente -->
              <div class="min-w-0">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Cliente</div>
                <div class="mt-0.5 text-sm font-medium text-slate-900 truncate">{{ e.cliente || e.solicitante }}</div>
                <div v-if="e.entidad" class="text-xs text-slate-500 truncate">{{ e.entidad }}</div>
              </div>

              <!-- Responsable -->
              <div class="min-w-0">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Responsable</div>
                <div v-if="e.responsable" class="mt-0.5 flex items-center gap-2">
                  <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[9px] font-bold text-white" style="background: rgb(var(--brand))">
                    {{ initials(e.responsable?.name) }}
                  </span>
                  <span class="text-sm text-slate-700 truncate">{{ e.responsable?.name }}</span>
                </div>
                <div v-else class="mt-0.5 text-sm text-slate-400">Sin asignar</div>
              </div>

              <!-- Fecha ingreso -->
              <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ingreso</div>
                <div class="mt-0.5 text-sm text-slate-700">{{ fmtDateShort(e.fecha_ingreso) }}</div>
              </div>

              <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Actividad</div>
                <div v-if="e.ultima_actividad_at" class="mt-0.5 text-sm text-slate-700">{{ timeAgo(e.ultima_actividad_at) }}</div>
                <div v-else class="mt-0.5 text-sm text-slate-400">—</div>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between border-t border-slate-100 px-5 py-2.5">
            <div class="flex items-center gap-1 text-xs text-slate-400">
              <Icon name="eye" size="14" />
              <span>Ver detalle</span>
            </div>

            <div class="flex items-center gap-1" @click.prevent>
              <Link
                v-if="can('expedientes.actualizar')"
                :href="route('expedientes.edit', e.id)"
                class="rounded-lg p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                title="Editar"
                @click.stop
              >
                <Icon name="pencil" size="16" />
              </Link>

              <button
                v-if="can('expedientes.eliminar')"
                type="button"
                class="rounded-lg p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                title="Eliminar"
                @click.stop="openDelete(e.id, e.codigo)"
              >
                <Icon name="trash" size="16" />
              </button>
            </div>
          </div>
        </Link>

        <div v-if="expedientes.data.length === 0" class="rounded-2xl bg-white ring-1 ring-slate-200 px-5 py-16 text-center shadow-sm">
          <div class="mx-auto max-w-sm">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
              <Icon name="document" size="32" />
            </div>
            <div class="text-base font-semibold text-slate-900">Sin expedientes</div>
            <p class="mt-1 text-sm text-slate-500">No se encontraron expedientes con los criterios actuales.</p>
            <Link v-if="can('expedientes.crear')" :href="route('expedientes.create')" class="btn-brand mt-4 inline-flex">
              <Icon name="plus" size="16" :stroke-width="2" />
              Crear expediente
            </Link>
          </div>
        </div>
      </div>

      <Pagination
        :links="expedientes.links ?? []"
        :meta="{ from: expedientes.from, to: expedientes.to, total: expedientes.total, last_page: expedientes.last_page }"
      />
    </div>

    <ConfirmModal
      :show="confirmDelete.show"
      title="Eliminar expediente"
      :message="`¿Estás seguro de eliminar el expediente ${confirmDelete.codigo}? Esta acción no se puede deshacer.`"
      confirmLabel="Eliminar"
      @confirm="destroyItem"
      @cancel="closeDelete"
    />
  </AuthenticatedLayout>
</template>
