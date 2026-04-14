<script setup>
import { computed, ref } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import {
  estadoBadgeClass, fmtDate, formatAuditData, getActionLabel,
  getCatColor, getCategoriaFromAccion, initials, timeAgo,
} from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  historialEstados: Array,
  actividad: Object,
  stats: Object,
})

const filtroActivo = ref('todos')

const categorias = [
  { key: 'todos',        label: 'Todos',        icon: 'sliders' },
  { key: 'expedientes',  label: 'Expediente',   icon: 'folder' },
  { key: 'documentos',   label: 'Documentos',   icon: 'document' },
  { key: 'evaluaciones', label: 'Evaluaciones', icon: 'check' },
  { key: 'armados',      label: 'Armado',       icon: 'folderOpen' },
  { key: 'validaciones', label: 'Validaciones', icon: 'check' },
  { key: 'analistas',    label: 'Analistas',    icon: 'users' },
]

const actividadItems = computed(() => {
  const items = props.actividad?.data ?? []
  if (filtroActivo.value === 'todos') return items
  return items.filter(e => getCategoriaFromAccion(e.accion) === filtroActivo.value)
})
</script>

<template>
  <Head :title="`Control - ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="`Control - ${expediente.codigo}`"
        :subtitle="expediente.solicitante"
        :backHref="route('control.index')"
        backLabel="Volver a control"
      />
    </template>

    <div class="space-y-4">
      <!-- KPIs de control -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="card card-body text-center">
          <div class="text-2xl font-bold text-slate-900">{{ stats.totalEventos }}</div>
          <div class="text-xs text-slate-500 mt-1">Eventos totales</div>
        </div>
        <div class="card card-body text-center">
          <div class="text-2xl font-bold text-indigo-600">{{ stats.totalEstados }}</div>
          <div class="text-xs text-slate-500 mt-1">Cambios de estado</div>
        </div>
        <div class="card card-body text-center">
          <div class="text-2xl font-bold text-sky-600">{{ stats.porCategoria?.documentos ?? 0 }}</div>
          <div class="text-xs text-slate-500 mt-1">Eventos documentos</div>
        </div>
        <div class="card card-body text-center">
          <div class="text-2xl font-bold text-purple-600">{{ stats.porCategoria?.evaluaciones ?? 0 }}</div>
          <div class="text-xs text-slate-500 mt-1">Eventos evaluaciones</div>
        </div>
        <div class="card card-body text-center">
          <div class="text-2xl font-bold text-violet-600">{{ stats.totalAnalistas }}</div>
          <div class="text-xs text-slate-500 mt-1">Analistas asignados</div>
        </div>
      </div>

      <!-- Layout principal -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">

        <!-- Columna izquierda: Filtros + Linea de estados -->
        <div class="space-y-4">

          <!-- Filtros por categoria -->
          <div class="card">
            <div class="card-header">
              <h3 class="section-title">Filtrar por modulo</h3>
            </div>
            <div class="card-body space-y-1">
              <button
                v-for="cat in categorias"
                :key="cat.key"
                type="button"
                class="w-full flex items-center gap-3 rounded-xl px-3 py-2 text-sm transition-colors text-left"
                :class="filtroActivo === cat.key
                  ? 'bg-slate-900 text-white font-semibold'
                  : 'text-slate-600 hover:bg-slate-50'"
                @click="filtroActivo = cat.key"
              >
                <Icon :name="cat.icon" size="16" class="shrink-0" />
                <span class="flex-1">{{ cat.label }}</span>
                <span
                  v-if="cat.key !== 'todos' && (stats.porCategoria?.[cat.key] ?? 0) > 0"
                  class="text-xs font-medium rounded-full px-2 py-0.5"
                  :class="filtroActivo === cat.key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                >
                  {{ stats.porCategoria[cat.key] }}
                </span>
                <span
                  v-if="cat.key === 'todos'"
                  class="text-xs font-medium rounded-full px-2 py-0.5"
                  :class="filtroActivo === 'todos' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                >
                  {{ stats.totalEventos }}
                </span>
              </button>
            </div>
          </div>

          <!-- Linea de estados -->
          <div class="card">
            <div class="card-header">
              <h3 class="section-title">Flujo de estados</h3>
            </div>
            <div class="card-body">
              <div v-if="historialEstados.length === 0" class="text-sm text-slate-500 text-center py-4">Sin cambios de estado</div>
              <div v-else class="relative space-y-0">
                <div class="absolute left-4 top-3 bottom-3 w-px bg-slate-200" />
                <div
                  v-for="(h, idx) in historialEstados"
                  :key="h.id"
                  class="relative flex items-start gap-3 py-2.5"
                >
                  <div class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center">
                    <span
                      class="h-3 w-3 rounded-full ring-4 ring-white"
                      :class="idx === historialEstados.length - 1 ? 'bg-emerald-500 animate-pulse' : estadoBadgeClass(h.estado?.color).split(' ')[0]"
                    />
                  </div>
                  <div class="flex-1 min-w-0 -mt-0.5">
                    <span
                      class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset"
                      :class="estadoBadgeClass(h.estado?.color)"
                    >
                      {{ h.estado?.nombre ?? '—' }}
                    </span>
                    <div class="mt-1 text-[11px] text-slate-400">{{ fmtDate(h.created_at) }}</div>
                    <div v-if="h.user" class="mt-0.5 text-[11px] text-slate-500">{{ h.user.name }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Asignaciones -->
          <div v-if="expediente.asignaciones?.length" class="card">
            <div class="card-header">
              <h3 class="section-title">Responsables</h3>
            </div>
            <div class="card-body space-y-2">
              <div
                v-for="a in expediente.asignaciones"
                :key="a.id"
                class="flex items-center gap-2 rounded-lg p-2"
                :class="a.activo ? 'bg-emerald-50 ring-1 ring-emerald-200' : ''"
              >
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-800 text-[10px] font-bold text-white">
                  {{ initials(a.usuario?.name) }}
                </span>
                <div class="flex-1 min-w-0">
                  <div class="text-xs font-semibold text-slate-900 truncate">{{ a.usuario?.name ?? '—' }}</div>
                  <div class="text-[10px] text-slate-400">{{ fmtDate(a.fecha_inicio ?? a.created_at) }}</div>
                </div>
                <Badge v-if="a.activo" variant="success" class="text-[9px]">Actual</Badge>
              </div>
            </div>
          </div>
        </div>

        <!-- Columna derecha: Timeline principal -->
        <div class="lg:col-span-3">
          <div class="card">
            <div class="card-header">
              <div class="flex items-center justify-between">
                <h3 class="section-title">
                  {{ filtroActivo === 'todos' ? 'Registro completo de control' : `Eventos de ${categorias.find(c => c.key === filtroActivo)?.label ?? ''}` }}
                </h3>
                <span class="text-xs text-slate-500">{{ actividadItems.length }} evento{{ actividadItems.length !== 1 ? 's' : '' }}</span>
              </div>
            </div>
            <div class="card-body">

              <div v-if="actividadItems.length === 0" class="py-10 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                  <Icon name="clock" size="24" />
                </div>
                <div class="text-sm font-semibold text-slate-900">Sin eventos</div>
                <p class="mt-1 text-sm text-slate-500">No hay eventos registrados en esta categoria.</p>
              </div>

              <!-- Timeline -->
              <div v-else class="space-y-3">
                <div
                  v-for="entry in actividadItems"
                  :key="entry.id"
                  class="flex gap-3 rounded-xl p-3 ring-1 transition-colors hover:bg-slate-50/50"
                  :class="getCatColor(entry.accion).ring"
                >
                  <!-- Dot + Categoria indicator -->
                  <div class="flex flex-col items-center gap-1 pt-1">
                    <span class="h-3 w-3 rounded-full" :class="getCatColor(entry.accion).dot" />
                    <div class="w-px flex-1 bg-slate-200" />
                  </div>

                  <!-- Content -->
                  <div class="flex-1 min-w-0 space-y-1.5">
                    <!-- Header: Accion + Categoria badge + Tiempo -->
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="text-sm font-semibold text-slate-900">{{ getActionLabel(entry.accion) }}</span>
                      <span
                        class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold"
                        :class="[getCatColor(entry.accion).bg, getCatColor(entry.accion).text]"
                      >
                        {{ getCategoriaFromAccion(entry.accion) }}
                      </span>
                      <span class="text-xs text-slate-400 ml-auto">{{ timeAgo(entry.created_at) }}</span>
                    </div>

                    <!-- Actor -->
                    <div v-if="entry.actor" class="flex items-center gap-2">
                      <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600">
                        {{ initials(entry.actor?.name) }}
                      </span>
                      <span class="text-xs text-slate-600">{{ entry.actor?.name }}</span>
                    </div>

                    <!-- Data details -->
                    <div v-if="formatAuditData(entry.data).length" class="flex flex-wrap gap-x-4 gap-y-1">
                      <span v-for="f in formatAuditData(entry.data)" :key="f.label" class="text-xs text-slate-500">
                        <span class="text-slate-400">{{ f.label }}:</span>
                        <span class="ml-1 font-medium text-slate-700">{{ f.value }}</span>
                      </span>
                    </div>

                    <!-- Full date -->
                    <div class="text-[11px] text-slate-400">{{ fmtDate(entry.created_at) }}</div>
                  </div>
                </div>
              </div>

              <!-- Paginacion -->
              <div v-if="actividad.last_page > 1" class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                <Link
                  v-if="actividad.prev_page_url"
                  :href="actividad.prev_page_url"
                  class="text-sm font-medium text-slate-600 hover:text-slate-900"
                  preserve-scroll
                >
                  Anterior
                </Link>
                <span v-else />
                <span class="text-xs text-slate-500">{{ actividad.current_page }} / {{ actividad.last_page }}</span>
                <Link
                  v-if="actividad.next_page_url"
                  :href="actividad.next_page_url"
                  class="text-sm font-medium text-slate-600 hover:text-slate-900"
                  preserve-scroll
                >
                  Siguiente
                </Link>
                <span v-else />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
