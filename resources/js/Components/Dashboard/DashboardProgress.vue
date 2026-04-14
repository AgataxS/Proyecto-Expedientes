<script setup>
import { computed } from 'vue'

const props = defineProps({
  kpis: { type: Object, required: true },
})

const totalDocs = computed(() => props.kpis.documentos_pendientes + props.kpis.documentos_recibidos)
const docsPct = computed(() => totalDocs.value ? Math.round((props.kpis.documentos_recibidos / totalDocs.value) * 100) : 0)

const totalObs = computed(() => props.kpis.obs_pendientes + props.kpis.obs_subsanadas)
const obsPct = computed(() => totalObs.value ? Math.round((props.kpis.obs_subsanadas / totalObs.value) * 100) : 0)

const totalValid = computed(() => props.kpis.pendientes_validacion + props.kpis.aprobados + props.kpis.rechazados)
const valParts = computed(() => {
  const t = totalValid.value || 0
  const a = t ? Math.round((props.kpis.aprobados / t) * 100) : 0
  const p = t ? Math.round((props.kpis.pendientes_validacion / t) * 100) : 0
  const rj = Math.max(0, 100 - a - p)
  return { a, p, rj }
})

const donutStyle = computed(() => {
  const { a, p } = valParts.value
  const c1 = 'rgb(var(--brand, 15 23 42))'
  const c2 = 'rgb(var(--accent, 59 130 246))'
  const c3 = 'rgb(244 63 94)'
  return {
    background: `conic-gradient(${c1} 0 ${a}%, ${c2} ${a}% ${a + p}%, ${c3} ${a + p}% 100%)`,
  }
})
</script>

<template>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <div class="card">
      <div class="card-header">
        <h2 class="section-title">Documentación</h2>
        <p class="section-subtitle">Progreso de recepción de documentos</p>
      </div>
      <div class="card-body">
        <div class="flex items-end justify-between">
          <div class="text-4xl font-semibold text-slate-900">{{ docsPct }}%</div>
          <div class="text-right text-sm text-slate-600">
            <div><span class="font-semibold text-emerald-700">{{ kpis.documentos_recibidos }}</span> recibidos</div>
            <div><span class="font-semibold text-amber-700">{{ kpis.documentos_pendientes }}</span> pendientes</div>
          </div>
        </div>
        <div class="mt-3 h-2.5 rounded-full bg-slate-100 ring-1 ring-slate-200 overflow-hidden">
          <div class="h-2.5 rounded-full bg-emerald-500 transition-all duration-500" :style="{ width: docsPct + '%' }" />
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2 class="section-title">Observaciones</h2>
        <p class="section-subtitle">Tasa de subsanación</p>
      </div>
      <div class="card-body">
        <div class="flex items-end justify-between">
          <div class="text-4xl font-semibold text-slate-900">{{ obsPct }}%</div>
          <div class="text-right text-sm text-slate-600">
            <div><span class="font-semibold text-emerald-700">{{ kpis.obs_subsanadas }}</span> subsanadas</div>
            <div><span class="font-semibold text-rose-700">{{ kpis.obs_pendientes }}</span> pendientes</div>
          </div>
        </div>
        <div class="mt-3 h-2.5 rounded-full bg-slate-100 ring-1 ring-slate-200 overflow-hidden">
          <div class="h-2.5 rounded-full bg-rose-500 transition-all duration-500" :style="{ width: (100 - obsPct) + '%' }" />
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="section-title">Validación final</h2>
            <p class="section-subtitle">Distribución de decisiones</p>
          </div>
          <span class="text-xs text-slate-500">
            Total: <span class="font-semibold text-slate-900">{{ totalValid }}</span>
          </span>
        </div>
      </div>
      <div class="card-body">
        <div class="flex items-center gap-4">
          <div class="relative h-24 w-24 shrink-0 rounded-full ring-1 ring-slate-200" :style="donutStyle">
            <div class="absolute inset-3 rounded-full bg-white ring-1 ring-slate-200 grid place-items-center">
              <div class="text-center">
                <div class="text-lg font-semibold" style="color: rgb(var(--brand))">{{ valParts.a }}%</div>
                <div class="text-[10px] text-slate-500">aprob.</div>
              </div>
            </div>
          </div>

          <div class="flex-1 space-y-1.5">
            <div class="flex items-center justify-between rounded-lg bg-slate-50 ring-1 ring-slate-200 px-3 py-1.5">
              <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-slate-900" />
                <span class="text-xs text-slate-700">Aprobados</span>
              </div>
              <span class="text-sm font-semibold text-slate-900">{{ kpis.aprobados }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-slate-50 ring-1 ring-slate-200 px-3 py-1.5">
              <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-blue-600" />
                <span class="text-xs text-slate-700">Pendientes</span>
              </div>
              <span class="text-sm font-semibold text-slate-900">{{ kpis.pendientes_validacion }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-slate-50 ring-1 ring-slate-200 px-3 py-1.5">
              <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-rose-600" />
                <span class="text-xs text-slate-700">Rechazados</span>
              </div>
              <span class="text-sm font-semibold text-slate-900">{{ kpis.rechazados }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
