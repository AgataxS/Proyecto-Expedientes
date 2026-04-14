<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Icon from '@/Components/UI/Icon.vue'
import { estadoBadgeClass, fmtDateShort, fmtBytes } from '@/composables/useExpedienteHelpers'
import { hasRoute, routeSafe } from '@/composables/useRouteHelpers'

const props = defineProps({
  recientes: { type: Array, default: () => [] },
  armadosRecientes: { type: Array, default: () => [] },
  actividad: { type: Array, default: () => [] },
  puedeVerAuditoria: { type: Boolean, default: false },
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const q = ref('')
const normalize = (s) =>
  String(s ?? '').toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '')

const recientesFiltrados = computed(() => {
  const term = normalize(q.value).trim()
  if (!term) return props.recientes
  return props.recientes.filter((x) => {
    const blob = [
      x.codigo, x.numero, x.solicitante, x.entidad,
      x.tipo?.nombre, x.estado?.nombre, x.responsable?.name, x.validacion_estado,
    ].join(' ')
    return normalize(blob).includes(term)
  })
})
</script>

<template>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 card">
      <div class="card-header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 class="section-title">Últimos expedientes</h2>
            <p class="section-subtitle">Registro reciente</p>
          </div>
          <div class="flex flex-col sm:flex-row gap-2 sm:items-center">
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                <Icon name="search" size="16" />
              </span>
              <input
                v-model="q"
                type="text"
                class="w-full sm:w-64 rounded-xl border border-slate-200 bg-white px-9 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                placeholder="Buscar código, solicitante..."
              />
            </div>
            <Link
              v-if="can('expedientes.ver') && hasRoute('expedientes.index')"
              :href="routeSafe('expedientes.index')"
              class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800 shadow-sm"
            >
              Ver listado
            </Link>
          </div>
        </div>
      </div>

      <div class="divide-y divide-slate-100">
        <div v-for="x in recientesFiltrados" :key="x.id" class="px-5 py-3 sm:px-6">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <Link
                  :href="routeSafe('expedientes.show', x.id)"
                  class="text-sm font-semibold text-slate-900 hover:underline"
                >
                  {{ x.codigo || ('EXP-' + String(x.numero || x.id).padStart(6, '0')) }}
                </Link>
                <span
                  class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1"
                  :class="estadoBadgeClass(x.estado?.color)"
                >
                  {{ x.estado?.nombre ?? '—' }}
                </span>
                <span
                  v-if="x.bloqueado"
                  class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 bg-rose-100 text-rose-800 ring-rose-200"
                >
                  Bloqueado
                </span>
                <span
                  v-else
                  class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 bg-slate-100 text-slate-800 ring-slate-200"
                >
                  {{ x.validacion_estado ?? '—' }}
                </span>
              </div>
              <div class="mt-1 text-sm text-slate-700 truncate">
                <span class="font-medium">{{ x.solicitante }}</span>
                <span v-if="x.entidad" class="text-slate-500"> · {{ x.entidad }}</span>
              </div>
              <div class="mt-0.5 text-xs text-slate-500">
                {{ x.tipo?.nombre ?? '—' }} · Ingreso: {{ fmtDateShort(x.fecha_ingreso || x.created_at) }}
                <span v-if="x.responsable?.name"> · <span class="font-medium text-slate-700">{{ x.responsable.name }}</span></span>
              </div>
            </div>
            <Link
              :href="routeSafe('expedientes.show', x.id)"
              class="shrink-0 inline-flex items-center justify-center rounded-xl px-3 py-2 text-sm font-semibold bg-white text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50 shadow-sm"
            >
              Ver
            </Link>
          </div>
        </div>

        <div v-if="recientesFiltrados.length === 0" class="px-5 py-12 text-center">
          <div class="text-sm font-semibold text-slate-900">Sin coincidencias</div>
          <div class="text-sm text-slate-500">Prueba con otro término de búsqueda.</div>
        </div>
        <div v-else-if="recientes.length === 0" class="px-5 py-12 text-center">
          <div class="text-sm font-semibold text-slate-900">Sin registros</div>
          <div class="text-sm text-slate-500">Cuando registres expedientes, aparecerán aquí.</div>
        </div>
      </div>
    </div>

    <div class="space-y-4">
      <div class="card">
        <div class="card-header">
          <h2 class="section-title">Armados recientes</h2>
          <p class="section-subtitle">Paquetes PDF generados</p>
        </div>
        <div class="card-body space-y-2">
          <div
            v-for="a in armadosRecientes"
            :key="a.id"
            class="rounded-xl bg-slate-50 ring-1 ring-slate-200 p-3"
          >
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <div class="text-sm font-semibold text-slate-900 truncate">{{ a.expediente?.codigo ?? 'Expediente' }}</div>
                <div class="text-xs text-slate-500 truncate">{{ a.archivo_nombre }} · {{ fmtBytes(a.tamano) }}</div>
              </div>
              <div class="text-xs text-slate-500 whitespace-nowrap">{{ fmtDateShort(a.generado_en || a.created_at) }}</div>
            </div>
            <div class="mt-1.5 text-xs text-slate-500">
              Por: <span class="font-semibold text-slate-700">{{ a.generado_por?.name ?? '—' }}</span>
            </div>
          </div>

          <div v-if="armadosRecientes.length === 0" class="py-4 text-center text-sm text-slate-500">
            Sin armados recientes
          </div>
        </div>
      </div>

      <div v-if="puedeVerAuditoria" class="card">
        <div class="card-header">
          <h2 class="section-title">Actividad reciente</h2>
          <p class="section-subtitle">Últimas acciones del sistema</p>
        </div>
        <div class="card-body space-y-2">
          <div
            v-for="l in actividad"
            :key="l.id"
            class="rounded-xl bg-slate-50 ring-1 ring-slate-200 px-3 py-2"
          >
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <div class="text-sm text-slate-900">
                  <span class="font-semibold">{{ l.actor?.name ?? 'Sistema' }}</span>
                  <span class="text-slate-400"> · </span>
                  <span class="font-semibold">{{ l.accion }}</span>
                </div>
                <div class="text-xs text-slate-500 truncate">
                  {{ l.expediente?.codigo
                    ? ('Exp: ' + l.expediente.codigo)
                    : (l.entidad_type ? (l.entidad_type + ' #' + (l.entidad_id ?? '')) : '—')
                  }}
                </div>
              </div>
              <div class="text-xs text-slate-500 whitespace-nowrap">{{ fmtDateShort(l.created_at) }}</div>
            </div>
          </div>

          <div v-if="actividad.length === 0" class="py-4 text-center text-sm text-slate-500">
            Sin actividad registrada
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
