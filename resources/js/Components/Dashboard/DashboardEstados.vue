<script setup>
import { computed } from 'vue'
import { estadoBadgeClass, pct } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  porEstado: { type: Array, default: () => [] },
  porTipo: { type: Array, default: () => [] },
})

const totalEstados = computed(() =>
  props.porEstado.reduce((a, x) => a + Number(x.total ?? 0), 0)
)
</script>

<template>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 card">
      <div class="card-header">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="section-title">Expedientes por estado</h2>
            <p class="section-subtitle">Distribución del flujo de trabajo</p>
          </div>
          <span class="text-sm text-slate-600">
            Total: <span class="font-semibold text-slate-900">{{ totalEstados }}</span>
          </span>
        </div>
      </div>
      <div class="card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
          <div
            v-for="e in porEstado"
            :key="e.id"
            class="rounded-xl bg-slate-50 ring-1 ring-slate-200 p-3"
          >
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-2 min-w-0">
                <span
                  class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1"
                  :class="estadoBadgeClass(e.color)"
                >
                  {{ e.nombre }}
                </span>
                <span class="text-xs text-slate-400">{{ e.codigo }}</span>
              </div>
              <span class="text-xl font-semibold text-slate-900">{{ e.total }}</span>
            </div>
            <div class="mt-2 flex items-center gap-2">
              <div class="flex-1 h-1.5 rounded-full bg-white ring-1 ring-slate-200 overflow-hidden">
                <div class="h-1.5 rounded-full bg-slate-900" :style="{ width: pct(e.total, totalEstados) + '%' }" />
              </div>
              <span class="text-xs text-slate-500 w-8 text-right">{{ pct(e.total, totalEstados) }}%</span>
            </div>
          </div>

          <div v-if="porEstado.length === 0" class="col-span-full py-6 text-center text-sm text-slate-500">
            Sin estados configurados
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2 class="section-title">Por tipo de trámite</h2>
        <p class="section-subtitle">Distribución por categoría</p>
      </div>
      <div class="card-body space-y-2">
        <div
          v-for="t in porTipo"
          :key="t.id"
          class="flex items-center justify-between rounded-xl bg-slate-50 ring-1 ring-slate-200 px-3 py-2.5"
        >
          <div class="min-w-0">
            <div class="text-sm font-semibold text-slate-900 truncate">{{ t.nombre }}</div>
            <div class="text-xs" :class="t.activo ? 'text-slate-500' : 'text-rose-700'">
              {{ t.activo ? 'Activo' : 'Inactivo' }}
            </div>
          </div>
          <span class="text-lg font-semibold text-slate-900">{{ t.total }}</span>
        </div>

        <div v-if="porTipo.length === 0" class="py-6 text-center text-sm text-slate-500">
          Sin tipos configurados
        </div>
      </div>
    </div>
  </div>
</template>
