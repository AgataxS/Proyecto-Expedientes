<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { estadoBadgeClass, fmtDate } from '@/composables/useExpedienteHelpers'
import { routeSafe } from '@/composables/useRouteHelpers'

const props = defineProps({
  expedientes: { type: Array, default: () => [] },
  estados: { type: Array, default: () => [] },
  actividad: { type: Array, default: () => [] },
})

const total = computed(() => props.expedientes.length)
const estadosActivos = computed(() => props.estados.filter((e) => Number(e.total) > 0))
</script>

<template>
  <div class="card">
    <div class="card-header">
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="section-title">Mi carga de trabajo</h2>
          <p class="section-subtitle">Expedientes asignados y actividad reciente</p>
        </div>
        <div class="flex items-center gap-3">
          <div v-if="estadosActivos.length" class="flex flex-wrap gap-1.5">
            <div
              v-for="e in estadosActivos"
              :key="'mi-' + e.id"
              class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 ring-1 ring-slate-200 bg-slate-50 text-xs"
            >
              <span
                class="inline-flex items-center rounded-full px-1.5 py-0.5 text-[10px] font-semibold ring-1"
                :class="estadoBadgeClass(e.color)"
              >
                {{ e.nombre }}
              </span>
              <span class="font-semibold text-slate-900">{{ e.total }}</span>
            </div>
          </div>
          <span class="text-sm text-slate-600">
            Total: <span class="font-semibold text-slate-900">{{ total }}</span>
          </span>
        </div>
      </div>
    </div>

    <div class="card-body">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div>
          <h3 class="text-sm font-semibold text-slate-700 mb-2">Mis expedientes</h3>
          <div
            v-if="expedientes.length === 0"
            class="rounded-xl bg-slate-50 ring-1 ring-slate-200 px-4 py-6 text-center text-sm text-slate-500"
          >
            No tienes expedientes asignados.
          </div>
          <div class="space-y-2">
            <div
              v-for="x in expedientes"
              :key="'mic-' + x.id"
              class="rounded-xl bg-slate-50 ring-1 ring-slate-200 px-3 py-2.5"
            >
              <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                  <div class="flex items-center gap-2 flex-wrap">
                    <Link
                      :href="routeSafe('expedientes.show', x.id)"
                      class="text-sm font-semibold text-slate-900 hover:underline truncate"
                    >
                      {{ x.codigo || ('EXP-' + String(x.numero || x.id).padStart(6, '0')) }}
                    </Link>
                    <span
                      class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1"
                      :class="estadoBadgeClass(x.estado?.color)"
                    >
                      {{ x.estado?.nombre ?? '---' }}
                    </span>
                    <span
                      v-if="x.bloqueado"
                      class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 bg-rose-100 text-rose-800 ring-rose-200"
                    >
                      Bloqueado
                    </span>
                  </div>
                  <div class="mt-0.5 text-xs text-slate-500 truncate">
                    {{ x.solicitante }}<span v-if="x.entidad"> · {{ x.entidad }}</span>
                  </div>
                </div>
                <Link
                  :href="routeSafe('expedientes.show', x.id)"
                  class="shrink-0 inline-flex items-center justify-center rounded-lg px-2.5 py-1 text-xs font-semibold bg-white text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50"
                >
                  Ver
                </Link>
              </div>
            </div>
          </div>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-slate-700 mb-2">Mi actividad reciente</h3>
          <div
            v-if="actividad.length === 0"
            class="rounded-xl bg-slate-50 ring-1 ring-slate-200 px-4 py-6 text-center text-sm text-slate-500"
          >
            Sin actividad registrada.
          </div>
          <div class="space-y-2">
            <div
              v-for="l in actividad"
              :key="'mia-' + l.id"
              class="rounded-xl bg-slate-50 ring-1 ring-slate-200 px-3 py-2.5"
            >
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <div class="text-sm text-slate-900 font-semibold">{{ l.accion }}</div>
                  <div class="text-xs text-slate-500 truncate">
                    {{ l.expediente?.codigo
                      ? ('Expediente: ' + l.expediente.codigo)
                      : (l.entidad_type ? (l.entidad_type + ' #' + (l.entidad_id ?? '')) : '---')
                    }}
                  </div>
                </div>
                <div class="text-xs text-slate-500 whitespace-nowrap">{{ fmtDate(l.created_at) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
