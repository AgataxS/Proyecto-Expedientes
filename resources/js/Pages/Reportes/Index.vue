<script setup>
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Icon from '@/Components/UI/Icon.vue'
import { barBgClass, barColorClass, estadoBadgeClass, initials, pct } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  porEstado: Array,
  porResponsable: Array,
  tiempoPorEstado: Array,
  observaciones: Object,
  sinResponsable: Number,
  bloqueados: Number,
  activos: Number,
  totalExpedientes: Number,
})

const totalEstados = computed(() =>
  (props.porEstado ?? []).reduce((a, x) => a + Number(x.total ?? 0), 0)
)

const totalObs = computed(() => {
  const o = props.observaciones ?? {}
  return (o.PENDIENTE ?? 0) + (o.SUBSANADA ?? 0) + (o.CERRADA ?? 0)
})
</script>

<template>
  <Head title="Reportes" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Informes"
        title="Reportes"
        subtitle="Indicadores operativos del sistema de expedientes regulatorios"
      >
        <template #actions>
          <div class="flex items-center gap-3">
            <a
              :href="route('reportes.exportar')"
              target="_blank"
              class="btn-brand inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:opacity-90"
            >
              <Icon name="download" size="16" />
              Exportar PDF
            </a>
            <div class="hidden sm:flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-xs ring-1 ring-slate-200">
              <Icon name="info" size="16" class="text-slate-400" />
              <span class="text-slate-600">Los datos reflejan el estado actual del sistema</span>
            </div>
          </div>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-6">
      <!-- KPIs -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total expedientes -->
        <div class="kpi relative overflow-hidden">
          <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-slate-100/60" />
          <div class="relative">
            <div class="flex items-center gap-2">
              <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100">
                <svg class="h-4 w-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
              </div>
              <span class="kpi-label">Total expedientes</span>
            </div>
            <div class="kpi-value">{{ totalExpedientes }}</div>
            <div class="kpi-foot">Registro general</div>
          </div>
        </div>

        <!-- Activos / Bloqueados -->
        <div class="kpi relative overflow-hidden">
          <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-blue-100/40" />
          <div class="relative">
            <div class="flex items-center gap-2">
              <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100">
                <svg class="h-4 w-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                </svg>
              </div>
              <span class="kpi-label">Activos / Bloqueados</span>
            </div>
            <div class="mt-2 flex items-end gap-4">
              <div>
                <div class="text-3xl font-semibold text-slate-900">{{ activos }}</div>
                <div class="text-xs text-slate-500">activos</div>
              </div>
              <div>
                <div class="text-2xl font-semibold text-rose-600">{{ bloqueados }}</div>
                <div class="text-xs text-rose-500">bloqueados</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sin responsable -->
        <div class="kpi relative overflow-hidden">
          <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-amber-100/40" />
          <div class="relative">
            <div class="flex items-center gap-2">
              <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100">
                <svg class="h-4 w-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
              </div>
              <span class="kpi-label">Sin responsable</span>
            </div>
            <div class="kpi-value" :class="sinResponsable > 0 ? 'text-amber-700' : ''">{{ sinResponsable }}</div>
            <div class="kpi-foot">Expedientes no asignados</div>
          </div>
        </div>

        <!-- Total observaciones -->
        <div class="kpi relative overflow-hidden">
          <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-emerald-100/40" />
          <div class="relative">
            <div class="flex items-center gap-2">
              <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100">
                <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
              </div>
              <span class="kpi-label">Total observaciones</span>
            </div>
            <div class="kpi-value">{{ totalObs }}</div>
            <div class="kpi-foot">En todas las evaluaciones</div>
          </div>
        </div>
      </div>

      <!-- Expedientes por estado + Responsable -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card">
          <div class="card-header">
            <h2 class="section-title">Expedientes por estado</h2>
            <p class="section-subtitle">Distribución del flujo de trabajo</p>
          </div>
          <div class="card-body">
            <div class="space-y-3">
              <div
                v-for="e in (porEstado ?? [])"
                :key="e.id"
                class="rounded-xl px-4 py-3 ring-1 ring-inset"
                :class="barBgClass(e.color)"
              >
                <div class="flex items-center justify-between gap-3">
                  <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 ring-inset"
                          :class="estadoBadgeClass(e.color)">
                      {{ e.nombre }}
                    </span>
                    <span class="text-xs text-slate-500">{{ e.codigo }}</span>
                  </div>
                  <div class="flex items-center gap-3">
                    <span class="text-lg font-semibold text-slate-900">{{ e.total }}</span>
                    <span class="text-xs text-slate-500 w-10 text-right">{{ pct(e.total, totalEstados) }}%</span>
                  </div>
                </div>
                <div class="mt-2 h-2 rounded-full bg-white/80 ring-1 ring-inset ring-slate-200/50 overflow-hidden">
                  <div
                    class="h-2 rounded-full transition-all duration-500"
                    :class="barColorClass(e.color)"
                    :style="{ width: pct(e.total, totalEstados) + '%' }"
                  />
                </div>
              </div>

              <div v-if="(porEstado ?? []).length === 0" class="py-6 text-center">
                <div class="text-sm text-slate-600">Sin estados configurados.</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Responsables -->
        <div class="card">
          <div class="card-header">
            <h2 class="section-title">Expedientes por responsable</h2>
            <p class="section-subtitle">Carga de trabajo por usuario</p>
          </div>
          <div class="card-body">
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="border-b border-slate-200">
                    <th class="text-left py-2.5 px-3 font-semibold text-slate-700 text-xs uppercase tracking-wide">Responsable</th>
                    <th class="text-left py-2.5 px-3 font-semibold text-slate-700 text-xs uppercase tracking-wide hidden sm:table-cell">Email</th>
                    <th class="text-right py-2.5 px-3 font-semibold text-slate-700 text-xs uppercase tracking-wide">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(u, idx) in (porResponsable ?? [])"
                    :key="u.id"
                    class="border-b border-slate-100 transition-colors"
                    :class="idx % 2 === 0 ? 'bg-white' : 'bg-slate-50/50'"
                  >
                    <td class="py-2.5 px-3">
                      <div class="flex items-center gap-2">
                        <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-900 text-[10px] font-semibold text-white">
                          {{ initials(u.name) }}
                        </span>
                        <span class="font-medium text-slate-900">{{ u.name }}</span>
                      </div>
                    </td>
                    <td class="py-2.5 px-3 text-slate-600 hidden sm:table-cell">{{ u.email }}</td>
                    <td class="py-2.5 px-3 text-right">
                      <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-900 ring-1 ring-inset ring-slate-200">
                        {{ u.total }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>

              <div v-if="(porResponsable ?? []).length === 0" class="py-6 text-center">
                <div class="text-sm text-slate-600">Sin expedientes asignados.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tiempo promedio + Observaciones -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Tiempo promedio -->
        <div class="card">
          <div class="card-header">
            <h2 class="section-title">Tiempo promedio por estado</h2>
            <p class="section-subtitle">Días promedio que un expediente permanece en cada estado</p>
          </div>
          <div class="card-body">
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="border-b border-slate-200">
                    <th class="text-left py-2.5 px-3 font-semibold text-slate-700 text-xs uppercase tracking-wide">Estado</th>
                    <th class="text-right py-2.5 px-3 font-semibold text-slate-700 text-xs uppercase tracking-wide">Promedio (días)</th>
                    <th class="text-right py-2.5 px-3 font-semibold text-slate-700 text-xs uppercase tracking-wide hidden sm:table-cell">Transiciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(t, idx) in (tiempoPorEstado ?? [])"
                    :key="t.id"
                    class="border-b border-slate-100"
                    :class="idx % 2 === 0 ? 'bg-white' : 'bg-slate-50/50'"
                  >
                    <td class="py-2.5 px-3">
                      <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 ring-inset"
                            :class="estadoBadgeClass(t.color)">
                        {{ t.nombre }}
                      </span>
                    </td>
                    <td class="py-2.5 px-3 text-right font-semibold text-slate-900">
                      {{ t.promedio_dias }}
                    </td>
                    <td class="py-2.5 px-3 text-right text-slate-600 hidden sm:table-cell">
                      {{ t.total_transiciones }}
                    </td>
                  </tr>
                </tbody>
              </table>

              <div v-if="(tiempoPorEstado ?? []).length === 0" class="py-6 text-center">
                <div class="text-sm text-slate-600">Sin historial de estados disponible.</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Observaciones por estado -->
        <div class="card">
          <div class="card-header">
            <h2 class="section-title">Observaciones por estado</h2>
            <p class="section-subtitle">Distribución de observaciones en evaluaciones</p>
          </div>
          <div class="card-body">
            <div class="space-y-3">
              <div class="rounded-xl bg-amber-50 ring-1 ring-amber-200 px-4 py-3">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-amber-500" />
                    <span class="text-sm font-medium text-amber-900">Pendientes</span>
                  </div>
                  <span class="text-lg font-semibold text-amber-900">{{ observaciones?.PENDIENTE ?? 0 }}</span>
                </div>
                <div class="mt-2 h-2 rounded-full bg-white ring-1 ring-amber-200 overflow-hidden">
                  <div
                    class="h-2 rounded-full bg-amber-500 transition-all duration-500"
                    :style="{ width: pct(observaciones?.PENDIENTE ?? 0, totalObs) + '%' }"
                  />
                </div>
              </div>

              <div class="rounded-xl bg-blue-50 ring-1 ring-blue-200 px-4 py-3">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-blue-500" />
                    <span class="text-sm font-medium text-blue-900">Subsanadas</span>
                  </div>
                  <span class="text-lg font-semibold text-blue-900">{{ observaciones?.SUBSANADA ?? 0 }}</span>
                </div>
                <div class="mt-2 h-2 rounded-full bg-white ring-1 ring-blue-200 overflow-hidden">
                  <div
                    class="h-2 rounded-full bg-blue-500 transition-all duration-500"
                    :style="{ width: pct(observaciones?.SUBSANADA ?? 0, totalObs) + '%' }"
                  />
                </div>
              </div>

              <div class="rounded-xl bg-green-50 ring-1 ring-green-200 px-4 py-3">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-green-500" />
                    <span class="text-sm font-medium text-green-900">Cerradas</span>
                  </div>
                  <span class="text-lg font-semibold text-green-900">{{ observaciones?.CERRADA ?? 0 }}</span>
                </div>
                <div class="mt-2 h-2 rounded-full bg-white ring-1 ring-green-200 overflow-hidden">
                  <div
                    class="h-2 rounded-full bg-green-500 transition-all duration-500"
                    :style="{ width: pct(observaciones?.CERRADA ?? 0, totalObs) + '%' }"
                  />
                </div>
              </div>
            </div>

            <div class="mt-4 flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200">
              <Icon name="info" size="16" class="text-slate-400" />
              <span class="text-xs text-slate-500">
                Total de observaciones registradas: <span class="font-semibold text-slate-700">{{ totalObs }}</span>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
