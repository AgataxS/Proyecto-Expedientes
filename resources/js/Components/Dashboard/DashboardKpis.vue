<script setup>
defineProps({
  kpis: { type: Object, required: true },
})
</script>

<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
    <div class="kpi kpi-brand">
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="kpi-label">Total expedientes</div>
          <div class="h-8 w-8 rounded-lg grid place-items-center" style="background: rgb(var(--brand) / 0.1)">
            <svg class="h-4 w-4" style="color: rgb(var(--brand))" viewBox="0 0 24 24" fill="currentColor">
              <path d="M3 13h8V3H3v10Zm10 8h8V11h-8v10ZM3 21h8v-6H3v6Zm10-18v6h8V3h-8Z"/>
            </svg>
          </div>
        </div>
        <div class="kpi-value">{{ kpis.total_expedientes }}</div>
        <div class="kpi-foot">Registro general</div>
      </div>
    </div>

    <div class="kpi kpi-emerald">
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="kpi-label">Docs. recibidos</div>
          <div class="h-8 w-8 rounded-lg bg-emerald-100 grid place-items-center">
            <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 24 24" fill="currentColor">
              <path d="M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm2 5h6v2H9V8Zm0 4h6v2H9v-2Z"/>
            </svg>
          </div>
        </div>
        <div class="kpi-value">{{ kpis.documentos_recibidos }}</div>
        <div class="kpi-foot">{{ kpis.documentos_pendientes }} pendientes</div>
      </div>
    </div>

    <div class="kpi kpi-amber">
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="kpi-label">Eval. abiertas</div>
          <div class="h-8 w-8 rounded-lg bg-amber-100 grid place-items-center">
            <svg class="h-4 w-4 text-amber-600" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 11H7v-2h4V6h2Z"/>
            </svg>
          </div>
        </div>
        <div class="kpi-value">{{ kpis.evaluaciones_abiertas }}</div>
        <div class="kpi-foot">Revisión en curso</div>
      </div>
    </div>

    <div class="kpi kpi-rose">
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="kpi-label">Observaciones</div>
          <div class="h-8 w-8 rounded-lg bg-rose-100 grid place-items-center">
            <svg class="h-4 w-4 text-rose-600" viewBox="0 0 24 24" fill="currentColor">
              <path d="M21 6h-2v9H7l-4 4V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2Z"/>
            </svg>
          </div>
        </div>
        <div class="kpi-value">{{ kpis.obs_pendientes }}</div>
        <div class="kpi-foot">{{ kpis.obs_subsanadas }} subsanadas</div>
      </div>
    </div>

    <div class="kpi kpi-brand">
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="kpi-label">Aprobados</div>
          <div class="h-8 w-8 rounded-lg bg-green-100 grid place-items-center">
            <svg class="h-4 w-4 text-green-600" viewBox="0 0 24 24" fill="currentColor">
              <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
            </svg>
          </div>
        </div>
        <div class="kpi-value">{{ kpis.aprobados }}</div>
        <div class="kpi-foot">Validación final</div>
      </div>
    </div>

    <div class="kpi kpi-rose">
      <div class="relative">
        <div class="flex items-center justify-between">
          <div class="kpi-label">Bloqueados</div>
          <div class="h-8 w-8 rounded-lg bg-rose-100 grid place-items-center">
            <svg class="h-4 w-4 text-rose-600" viewBox="0 0 24 24" fill="currentColor">
              <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2ZM12 17c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2ZM9 8V6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9Z"/>
            </svg>
          </div>
        </div>
        <div class="kpi-value" :class="kpis.bloqueados > 0 ? 'text-rose-600' : ''">{{ kpis.bloqueados }}</div>
        <div class="kpi-foot">Por validación</div>
      </div>
    </div>
  </div>
</template>
