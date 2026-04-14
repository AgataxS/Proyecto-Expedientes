<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import ExpedienteNav from '@/Components/Expedientes/ExpedienteNav.vue'

import ExpedienteBloqueoAlert from '@/Components/Expedientes/ExpedienteBloqueoAlert.vue'
import ExpedienteKpiGrid from '@/Components/Expedientes/ExpedienteKpiGrid.vue'
import ExpedienteInfoCard from '@/Components/Expedientes/ExpedienteInfoCard.vue'
import ExpedienteProgresoCards from '@/Components/Expedientes/ExpedienteProgresoCards.vue'
import ExpedienteAnalistasSection from '@/Components/Expedientes/ExpedienteAnalistasSection.vue'
import ExpedienteEstadoCard from '@/Components/Expedientes/ExpedienteEstadoCard.vue'
import ExpedienteSidebar from '@/Components/Expedientes/ExpedienteSidebar.vue'

import { validacionBadge as getValidacionBadge } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  estados: Array,
  docStats: Object,
  obsStats: Object,
  actividadTimeline: Array,
  evaluacionActiva: Object,
  usuariosDisponibles: Array,
  modulosAnalista: Object,
})

const page = usePage()
const can = (p) => (page.props?.auth?.user?.permissions ?? []).includes(p)

const bloqueado = computed(() => !!props.expediente?.bloqueado)
const validacionEstado = computed(() => props.expediente?.validacion_estado ?? 'PENDIENTE')
const vBadge = computed(() => getValidacionBadge(validacionEstado.value))

const analistas = computed(() => props.expediente?.analistas ?? [])
const analistasTotal = computed(() => analistas.value.length)
const analistasCompletados = computed(() => analistas.value.filter((a) => a.estado === 'COMPLETADO').length)
</script>

<template>
  <Head :title="`Expediente ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="expediente.codigo"
        :subtitle="expediente.solicitante"
        :back-href="route('expedientes.index')"
        back-label="Volver"
      >
        <template #actions>
          <Link :href="route('expedientes.edit', expediente.id)">
            <Button variant="secondary" :disabled="bloqueado">
              <Icon name="pencil" size="16" />
              Editar
            </Button>
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-5">
      <ExpedienteNav :expediente="expediente" />

      <ExpedienteBloqueoAlert v-if="bloqueado" :validacion-badge="vBadge" />

      <ExpedienteKpiGrid
        :expediente="expediente"
        :doc-stats="docStats"
        :analistas-total="analistasTotal"
        :analistas-completados="analistasCompletados"
        :bloqueado="bloqueado"
        :validacion-badge="vBadge"
      />

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 space-y-5">
          <ExpedienteInfoCard :expediente="expediente" />
          <ExpedienteProgresoCards :doc-stats="docStats" :obs-stats="obsStats" />

          <ExpedienteAnalistasSection
            v-if="can('analistas.ver')"
            :expediente="expediente"
            :usuarios-disponibles="usuariosDisponibles ?? []"
            :modulos-analista="modulosAnalista ?? {}"
            :bloqueado="bloqueado"
          />

          <ExpedienteEstadoCard
            :expediente="expediente"
            :estados="estados ?? []"
            :bloqueado="bloqueado"
          />
        </div>

        <ExpedienteSidebar
          :expediente="expediente"
          :evaluacion-activa="evaluacionActiva"
          :actividad-timeline="actividadTimeline ?? []"
        />
      </div>
    </div>
  </AuthenticatedLayout>
</template>
