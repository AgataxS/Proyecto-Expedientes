<script setup>
import { computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import Pagination from '@/Components/Pagination.vue'
import { fmtDate, initials, timeAgo } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  filters: { type: Object, default: () => ({}) },
  logs: { type: Object, default: () => ({ data: [], links: [], meta: {} }) },
})

const hasRoute = (name) => {
  try { return route().has(name) } catch { return true }
}

const indexRouteName = computed(() => {
  if (hasRoute('admin.actividad.index')) return 'admin.actividad.index'
  if (hasRoute('auditoria.index')) return 'auditoria.index'
  return 'dashboard'
})

const form = useForm({
  q: props.filters?.q ?? '',
  accion: props.filters?.accion ?? '',
  entidad: props.filters?.entidad ?? '',
  actor: props.filters?.actor ?? '',
  expediente_id: props.filters?.expediente_id ?? '',
})

const submit = () => {
  form.get(route(indexRouteName.value), {
    preserveScroll: true,
    preserveState: true,
    replace: true,
  })
}

const clear = () => {
  form.q = ''
  form.accion = ''
  form.entidad = ''
  form.actor = ''
  form.expediente_id = ''
  submit()
}

const meta = computed(() => props.logs?.meta ?? {
  from: props.logs?.from ?? null,
  to: props.logs?.to ?? null,
  total: props.logs?.total ?? 0,
  last_page: props.logs?.last_page ?? 1,
})

const total = computed(() => meta.value?.total ?? props.logs?.total ?? 0)

const activeFiltersCount = computed(() => {
  const vals = [form.q, form.accion, form.entidad, form.actor, form.expediente_id]
  return vals.filter((v) => String(v ?? '').trim().length > 0).length
})

const shortEntity = (fqcn) => {
  if (!fqcn) return '—'
  const parts = String(fqcn).split('\\')
  return parts[parts.length - 1] || String(fqcn)
}

const accionBadgeMap = [
  { keys: ['CREAT', 'CREAD'], cls: 'bg-green-100 text-green-800 ring-green-200' },
  { keys: ['ACTUALIZ', 'UPDATE', 'MODIFIC'], cls: 'bg-blue-100 text-blue-800 ring-blue-200' },
  { keys: ['ELIMINAD', 'DELET', 'BORR'], cls: 'bg-red-100 text-red-800 ring-red-200' },
  { keys: ['SUBID', 'UPLOAD'], cls: 'bg-indigo-100 text-indigo-800 ring-indigo-200' },
  { keys: ['CAMBIO', 'ESTADO'], cls: 'bg-amber-100 text-amber-900 ring-amber-200' },
  { keys: ['DESBLOQUE'], cls: 'bg-emerald-100 text-emerald-800 ring-emerald-200' },
  { keys: ['BLOQU'], cls: 'bg-rose-100 text-rose-800 ring-rose-200' },
]

const accionBadge = (accion) => {
  const a = String(accion ?? '').toUpperCase()
  for (const { keys, cls } of accionBadgeMap) {
    if (keys.some((k) => a.includes(k))) return cls
  }
  return 'bg-slate-100 text-slate-800 ring-slate-200'
}
</script>

<template>
  <Head title="Registro de actividad" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administración"
        title="Registro de actividad"
        subtitle="Trazabilidad transversal de acciones realizadas dentro del sistema"
      >
        <template #actions>
          <div class="flex items-center gap-2">
            <div
              class="hidden sm:flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-sm ring-1 ring-slate-200"
            >
              <Icon name="sliders" size="16" class="text-slate-400" />
              <span class="text-slate-500">Total</span>
              <span class="font-semibold text-slate-900">{{ total }}</span>
              <span v-if="activeFiltersCount" class="text-slate-300">|</span>
              <span v-if="activeFiltersCount" class="text-slate-600">
                Filtros: <span class="font-semibold text-slate-900">{{ activeFiltersCount }}</span>
              </span>
            </div>

            <Button variant="secondary" @click="clear">
              <Icon name="refresh" size="16" />
              Limpiar
            </Button>
          </div>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-4">
      <!-- Filtros -->
      <div class="card">
        <div class="card-header">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h3 class="section-title">Filtros</h3>
              <p class="section-subtitle">Afina la búsqueda por acción, entidad, usuario o expediente.</p>
            </div>
            <div class="flex items-center gap-2">
              <Button :disabled="form.processing" :loading="form.processing" @click="submit">
                <Icon name="search2" size="16" />
                Buscar
              </Button>
              <Button type="button" variant="secondary" :disabled="form.processing" @click="clear">Restablecer</Button>
            </div>
          </div>
        </div>

        <div class="card-body">
          <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
              <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Búsqueda</label>
              <input
                v-model="form.q"
                class="ui-input"
                placeholder="Acción, entidad o texto..."
                autocomplete="off"
              />
            </div>

            <div>
              <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Acción</label>
              <input
                v-model="form.accion"
                class="ui-input"
                placeholder="DOCUMENTO_SUBIDO"
                autocomplete="off"
              />
            </div>

            <div>
              <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Entidad</label>
              <input
                v-model="form.entidad"
                class="ui-input"
                placeholder="Expediente, Documento..."
                autocomplete="off"
              />
            </div>

            <div>
              <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Usuario</label>
              <input
                v-model="form.actor"
                class="ui-input"
                placeholder="Nombre"
                autocomplete="off"
              />
            </div>

            <div>
              <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Expediente</label>
              <input
                v-model="form.expediente_id"
                class="ui-input"
                placeholder="Código o referencia"
                inputmode="numeric"
                autocomplete="off"
              />
            </div>

            <!-- Submit oculto para enter -->
            <button class="hidden" type="submit"></button>
          </form>
        </div>
      </div>

      <!-- Tabla -->
      <div class="card overflow-hidden">
        <div class="card-header">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="section-title">Registros</h3>
              <p class="section-subtitle">Listado de acciones registradas en el sistema.</p>
            </div>
            <div class="text-sm text-slate-600">
              <span class="hidden sm:inline">Total:</span>
              <span class="font-semibold text-slate-900">{{ total }}</span>
            </div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="table-ui min-w-full">
            <thead>
              <tr>
                <th>Acción</th>
                <th>Entidad</th>
                <th>Usuario</th>
                <th class="hidden md:table-cell">Expediente</th>
                <th>Fecha</th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="l in (logs?.data ?? [])"
                :key="l.id"
              >
                <td>
                  <span
                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                    :class="accionBadge(l.accion)"
                  >
                    {{ l.accion ?? '—' }}
                  </span>
                </td>

                <td>
                  <div class="font-medium text-slate-900">{{ shortEntity(l.entidad_type) }}</div>
                </td>

                <td>
                  <div class="flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600">
                      {{ initials(l.actor?.name) }}
                    </span>
                    <div class="min-w-0">
                      <div class="font-medium text-slate-900 truncate">{{ l.actor?.name ?? '—' }}</div>
                      <div class="text-xs text-slate-500 truncate hidden sm:block">{{ l.actor?.email ?? '' }}</div>
                    </div>
                  </div>
                </td>

                <td class="hidden md:table-cell">
                  <span v-if="l.expediente_codigo" class="inline-flex items-center rounded-xl bg-slate-50 px-3 py-1 text-sm font-medium ring-1 ring-slate-200">
                    {{ l.expediente_codigo }}
                  </span>
                  <span v-else class="text-xs text-slate-400">—</span>
                </td>

                <td>
                  <div class="font-medium text-slate-900 whitespace-nowrap">{{ fmtDate(l.created_at) }}</div>
                  <div v-if="l.created_at" class="text-xs text-slate-500">{{ timeAgo(l.created_at) }}</div>
                </td>
              </tr>

              <tr v-if="(logs?.data ?? []).length === 0">
                <td colspan="5" class="px-5 py-16 text-center">
                  <div class="mx-auto max-w-sm">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                      <Icon name="search2" size="28" />
                    </div>
                    <div class="text-sm font-semibold text-slate-900">Sin resultados</div>
                    <p class="mt-1 text-sm text-slate-500">
                      Ajusta los filtros o limpia la búsqueda para ver registros disponibles.
                    </p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="border-t border-slate-200 px-5 pb-5">
          <Pagination :links="logs.links ?? []" :meta="meta" />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
