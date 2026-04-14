<script setup>
import { computed } from 'vue'

const props = defineProps({
  docStats: { type: Object, default: () => ({}) },
  obsStats: { type: Object, default: () => ({}) },
})

const docPercent = computed(() => {
  const { total = 0, recibidos = 0 } = props.docStats ?? {}
  return total === 0 ? 0 : Math.round((recibidos / total) * 100)
})

const obsTotal = computed(() => props.obsStats?.total ?? 0)

const obsItems = computed(() => {
  if (obsTotal.value === 0) return []
  const t = obsTotal.value
  const { pendientes = 0, subsanadas = 0, cerradas = 0 } = props.obsStats ?? {}
  const items = []
  if (pendientes > 0) items.push({ label: 'Pendientes', count: pendientes, pct: Math.round((pendientes / t) * 100), color: 'bg-amber-500' })
  if (subsanadas > 0) items.push({ label: 'Subsanadas', count: subsanadas, pct: Math.round((subsanadas / t) * 100), color: 'bg-blue-500' })
  if (cerradas > 0) items.push({ label: 'Cerradas', count: cerradas, pct: Math.round((cerradas / t) * 100), color: 'bg-emerald-500' })
  return items
})
</script>

<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div v-if="docStats && docStats.total > 0" class="card card-body space-y-3">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100">
            <svg class="h-4 w-4 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
          </div>
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Documentos</span>
        </div>
        <span class="text-lg font-bold text-slate-900">{{ docPercent }}%</span>
      </div>
      <div class="h-2.5 w-full rounded-full bg-slate-100">
        <div
          class="h-2.5 rounded-full transition-all duration-500"
          :class="docPercent === 100 ? 'bg-emerald-500' : 'bg-sky-500'"
          :style="{ width: docPercent + '%' }"
        />
      </div>
      <div class="flex gap-4 text-xs text-slate-500">
        <span><span class="font-bold text-slate-700">{{ docStats.recibidos }}</span> recibidos</span>
        <span><span class="font-bold text-slate-700">{{ docStats.pendientes }}</span> pendientes</span>
      </div>
    </div>

    <div v-if="obsTotal > 0" class="card card-body space-y-3">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100">
            <svg class="h-4 w-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
          </div>
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Observaciones</span>
        </div>
        <span class="text-lg font-bold text-slate-900">{{ obsTotal }}</span>
      </div>
      <div v-for="item in obsItems" :key="item.label" class="space-y-1">
        <div class="flex items-center justify-between text-xs">
          <span class="text-slate-600">{{ item.label }}</span>
          <span class="font-bold text-slate-700">{{ item.count }}</span>
        </div>
        <div class="h-1.5 w-full rounded-full bg-slate-100">
          <div class="h-1.5 rounded-full transition-all" :class="item.color" :style="{ width: item.pct + '%' }" />
        </div>
      </div>
    </div>
  </div>
</template>
