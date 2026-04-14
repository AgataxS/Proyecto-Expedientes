<script setup>
import { fmtDateShort, timeAgo } from '@/composables/useExpedienteHelpers'

const tipoTramiteLabels = {
  inscripcion: 'Inscripcion',
  renovacion: 'Renovacion',
  modificacion: 'Modificacion',
}

defineProps({
  expediente: { type: Object, required: true },
})
</script>

<template>
  <div class="space-y-4">
    <!-- Datos del producto -->
    <div class="card">
      <div class="card-header">
        <h3 class="section-title">Datos del producto</h3>
      </div>
      <div class="card-body">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nombre comercial</dt>
            <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ expediente.nombre_comercial ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nombre generico</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.nombre_generico ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Concentracion</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.concentracion ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Forma farmaceutica</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.forma_farmaceutica ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tipo de tramite</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ tipoTramiteLabels[expediente.tipo_tramite] ?? expediente.tipo_tramite ?? '--' }}</dd>
          </div>
        </dl>
      </div>
    </div>

    <!-- Datos operativos -->
    <div class="card">
      <div class="card-header">
        <h3 class="section-title">Datos operativos</h3>
      </div>
      <div class="card-body">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Cliente</dt>
            <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ expediente.cliente ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Proveedor</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.proveedor ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Solicitante</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.solicitante }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Entidad</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.entidad ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tipo de expediente</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.tipo?.nombre ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Fecha ingreso</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ fmtDateShort(expediente.fecha_ingreso) }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Referencia</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ expediente.referencia ?? '--' }}</dd>
          </div>
          <div class="rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ultima actividad</dt>
            <dd class="mt-1.5 text-sm text-slate-900">{{ timeAgo(expediente.ultima_actividad_at) }}</dd>
          </div>
          <div v-if="expediente.descripcion" class="sm:col-span-2 rounded-xl bg-slate-50/80 p-3.5">
            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Descripcion</dt>
            <dd class="mt-1.5 text-sm text-slate-900 whitespace-pre-wrap leading-relaxed">
              {{ expediente.descripcion }}
            </dd>
          </div>
        </dl>
      </div>
    </div>
  </div>
</template>
