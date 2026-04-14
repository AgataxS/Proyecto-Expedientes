<script setup>
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

import DashboardHero from '@/Components/Dashboard/DashboardHero.vue'
import DashboardKpis from '@/Components/Dashboard/DashboardKpis.vue'
import DashboardProgress from '@/Components/Dashboard/DashboardProgress.vue'
import DashboardEstados from '@/Components/Dashboard/DashboardEstados.vue'
import DashboardMiCarga from '@/Components/Dashboard/DashboardMiCarga.vue'
import DashboardRecientes from '@/Components/Dashboard/DashboardRecientes.vue'

const props = defineProps({
  kpis: Object,
  porEstado: Array,
  porTipo: Array,
  recientes: Array,
  armadosRecientes: Array,
  actividad: Array,
  puedeVerAuditoria: Boolean,
  miCargaExpedientes: Array,
  miCargaPorEstado: Array,
  miActividadReciente: Array,
})

const k = computed(() => ({
  total_expedientes: Number(props.kpis?.total_expedientes ?? 0),
  bloqueados: Number(props.kpis?.bloqueados ?? 0),
  pendientes_validacion: Number(props.kpis?.pendientes_validacion ?? 0),
  aprobados: Number(props.kpis?.aprobados ?? 0),
  rechazados: Number(props.kpis?.rechazados ?? 0),
  documentos_pendientes: Number(props.kpis?.documentos_pendientes ?? 0),
  documentos_recibidos: Number(props.kpis?.documentos_recibidos ?? 0),
  evaluaciones_abiertas: Number(props.kpis?.evaluaciones_abiertas ?? 0),
  obs_pendientes: Number(props.kpis?.obs_pendientes ?? 0),
  obs_subsanadas: Number(props.kpis?.obs_subsanadas ?? 0),
}))
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <DashboardHero :kpis="k" />
    </template>

    <div class="space-y-5">
      <DashboardKpis :kpis="k" />
      <DashboardProgress :kpis="k" />
      <DashboardEstados :por-estado="porEstado ?? []" :por-tipo="porTipo ?? []" />
      <DashboardMiCarga
        :expedientes="miCargaExpedientes ?? []"
        :estados="miCargaPorEstado ?? []"
        :actividad="miActividadReciente ?? []"
      />
      <DashboardRecientes
        :recientes="recientes ?? []"
        :armados-recientes="armadosRecientes ?? []"
        :actividad="actividad ?? []"
        :puede-ver-auditoria="!!puedeVerAuditoria"
      />
    </div>
  </AuthenticatedLayout>
</template>
