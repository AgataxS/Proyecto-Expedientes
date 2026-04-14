<script setup>
import { computed } from 'vue'
import Badge from '@/Components/UI/Badge.vue'
import { estadoBadgeClass } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: { type: Object, required: true },
  docStats: { type: Object, default: () => ({}) },
  analistasTotal: { type: Number, default: 0 },
  analistasCompletados: { type: Number, default: 0 },
  bloqueado: { type: Boolean, default: false },
  validacionBadge: { type: Object, required: true },
})

const tiempoEnEstado = computed(() => {
  const h = props.expediente?.historial_estados
  if (!h?.length || !h[0]?.created_at) return '—'
  const days = Math.floor((Date.now() - new Date(h[0].created_at)) / 86400000)
  return days === 0 ? 'Hoy' : days === 1 ? '1 día' : `${days} días`
})

const docPercent = computed(() => {
  const { total = 0, recibidos = 0 } = props.docStats ?? {}
  return total === 0 ? 0 : Math.round((recibidos / total) * 100)
})

const analistasPercent = computed(() =>
  props.analistasTotal === 0 ? 0 : Math.round((props.analistasCompletados / props.analistasTotal) * 100)
)
</script>

<template>
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
      <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Estado</div>
      <div class="mt-2 flex justify-center">
        <span
          class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
          :class="estadoBadgeClass(expediente.estado?.color)"
        >
          {{ expediente.estado?.nombre ?? '—' }}
        </span>
      </div>
      <div class="mt-2 text-xs text-slate-500">{{ tiempoEnEstado }} en este estado</div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
      <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Validación</div>
      <div class="mt-2 flex justify-center">
        <Badge :variant="validacionBadge.variant" class="text-sm">{{ validacionBadge.text }}</Badge>
      </div>
      <div class="mt-2 text-xs text-slate-500">{{ bloqueado ? 'Bloqueado' : 'Sin bloqueo' }}</div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
      <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Documentos</div>
      <div class="mt-1 text-2xl font-bold text-slate-900">
        {{ docPercent }}<span class="text-sm font-medium text-slate-400">%</span>
      </div>
      <div class="mt-1 text-xs text-slate-500">
        {{ docStats?.recibidos ?? 0 }}/{{ docStats?.total ?? 0 }} recibidos
      </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
      <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Analistas</div>
      <div class="mt-1 text-2xl font-bold text-slate-900">
        {{ analistasCompletados }}<span class="text-sm font-medium text-slate-400">/{{ analistasTotal }}</span>
      </div>
      <div class="mt-1 text-xs text-slate-500">{{ analistasPercent }}% completado</div>
    </div>
  </div>
</template>
