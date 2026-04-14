<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import {
  actionColor, evaluacionEstadoBadge, fmtDate, fmtDateShort,
  getActionLabel, initials, timeAgo,
} from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: { type: Object, required: true },
  evaluacionActiva: { type: Object, default: null },
  actividadTimeline: { type: Array, default: () => [] },
})

const page = usePage()
const can = (p) => (page.props?.auth?.user?.permissions ?? []).includes(p)

const timelineEntries = computed(() => props.actividadTimeline.slice(0, 5))
</script>

<template>
  <div class="space-y-4">
    <div class="card overflow-hidden">
      <div class="card-body space-y-3">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Responsable</div>
        <div v-if="expediente.responsable" class="flex items-center gap-3">
          <span
            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white shadow-sm"
            style="background: rgb(var(--brand))"
          >
            {{ initials(expediente.responsable?.name) }}
          </span>
          <div class="min-w-0">
            <div class="text-sm font-bold text-slate-900 truncate">{{ expediente.responsable?.name ?? '—' }}</div>
            <div class="text-xs text-slate-500 truncate">{{ expediente.responsable?.email ?? '' }}</div>
          </div>
        </div>
        <div v-else class="flex items-center gap-3 rounded-xl bg-amber-50 ring-1 ring-amber-200 px-3 py-2.5 text-amber-700">
          <Icon name="info" />
          <span class="text-sm text-amber-800 font-medium">Sin responsable</span>
        </div>
      </div>
    </div>

    <div v-if="evaluacionActiva" class="card card-body space-y-3">
      <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Evaluación activa</div>
      <div class="space-y-2.5">
        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-500">Estado</span>
          <Badge :variant="evaluacionEstadoBadge(evaluacionActiva.estado).variant">
            {{ evaluacionEstadoBadge(evaluacionActiva.estado).text }}
          </Badge>
        </div>
        <div v-if="evaluacionActiva.evaluador" class="flex items-center justify-between text-sm">
          <span class="text-slate-500">Evaluador</span>
          <span class="text-xs font-semibold text-slate-700">{{ evaluacionActiva.evaluador?.name }}</span>
        </div>
        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-500">Fecha</span>
          <span class="text-xs text-slate-700">{{ fmtDateShort(evaluacionActiva.created_at) }}</span>
        </div>
      </div>
    </div>

    <div v-if="expediente.ultima_validacion" class="card card-body space-y-3">
      <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Última validación</div>
      <div class="space-y-2.5">
        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-500">Decisión</span>
          <Badge
            :variant="expediente.ultima_validacion.decision === 'APROBADO' ? 'success' :
              expediente.ultima_validacion.decision === 'RECHAZADO' ? 'danger' : 'soft'"
          >
            {{ expediente.ultima_validacion.decision ?? '—' }}
          </Badge>
        </div>
        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-500">Fecha</span>
          <span class="text-xs text-slate-700">{{ fmtDateShort(expediente.ultima_validacion.created_at) }}</span>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="flex items-center justify-between">
          <h3 class="section-title">Actividad reciente</h3>
          <Link
            v-if="can('auditoria.ver')"
            :href="route('control.show', expediente.id)"
            class="text-xs font-medium text-slate-500 hover:text-slate-900 transition-colors"
          >
            Ver control
          </Link>
        </div>
      </div>
      <div class="card-body">
        <div v-if="!timelineEntries.length" class="py-6 text-center">
          <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
            <Icon name="clock" />
          </div>
          <div class="text-sm text-slate-500">Sin actividad registrada</div>
        </div>
        <div v-else class="space-y-1">
          <div
            v-for="e in timelineEntries"
            :key="e.id"
            class="flex items-start gap-2.5 rounded-lg px-2 py-2 hover:bg-slate-50 transition-colors"
          >
            <span
              class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full ring-2 ring-white"
              :class="actionColor(e.accion)"
            />
            <div class="flex-1 min-w-0">
              <div class="text-xs font-semibold text-slate-900">{{ getActionLabel(e.accion) }}</div>
              <div class="text-[11px] text-slate-400">{{ e.actor?.name }} · {{ timeAgo(e.created_at) }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card card-body">
      <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Última actividad</div>
      <div class="mt-2 text-xl font-bold text-slate-900">{{ timeAgo(expediente.ultima_actividad_at) }}</div>
      <div v-if="expediente.ultima_actividad_at" class="mt-1 text-xs text-slate-500">
        {{ fmtDate(expediente.ultima_actividad_at) }}
      </div>
    </div>
  </div>
</template>
