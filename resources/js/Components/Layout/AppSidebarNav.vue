<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

import SidebarLink from '@/Components/Sidebar/SidebarLink.vue'
import SidebarGroup from '@/Components/Sidebar/SidebarGroup.vue'
import Icon from '@/Components/UI/Icon.vue'
import { hasRoute, routeSafe, currentRoute } from '@/composables/useRouteHelpers'
import { useSidebarState } from '@/composables/useSidebarState'

defineProps({
  collapsed: { type: Boolean, default: false },
})

const emit = defineEmits(['navigate'])
const onNavigate = () => emit('navigate')

const page = usePage()
const { groups, toggleGroup } = useSidebarState()

const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)
const canAny = (list) => (list ?? []).some(can)

const isAdminUsers = computed(() => currentRoute('admin.users.*'))
const isAdminRoles = computed(() => currentRoute('admin.roles.*'))
const isAuditoria = computed(() => currentRoute('auditoria.*'))
const isControl = computed(() => currentRoute('control.*'))
const isExpedientes = computed(() => currentRoute('expedientes.*'))
const isReportes = computed(() => currentRoute('reportes.*'))

const isExpResumen = computed(() => currentRoute('expedientes.show'))
const isExpDocs = computed(() => currentRoute('expedientes.documentos.*') || currentRoute('documentos.versiones.*'))
const isExpEval = computed(() => currentRoute('expedientes.evaluaciones.*') || currentRoute('expedientes.observaciones.*'))
const isExpArmado = computed(() => currentRoute('expedientes.armado.*'))
const isExpValid = computed(() => currentRoute('expedientes.validaciones.*'))
const isExpHist = computed(() => currentRoute('expedientes.historial.*'))

const expedienteId = computed(() => {
  const e = page.props?.expediente
  if (e?.id) return e.id
  if (e?.data?.id) return e.data.id
  const m = String(page.url || '').match(/\/expedientes\/(\d+)/)
  return m ? Number(m[1]) : null
})

const inExpedienteContext = computed(() => !!expedienteId.value && currentRoute('expedientes.*'))

const canSeeAdminGroup = computed(() =>
  canAny(['usuarios.ver', 'roles.ver', 'auditoria.ver', 'reportes.ver'])
)

const adminGroupActiveWithin = computed(() =>
  isAdminUsers.value || isAdminRoles.value || isAuditoria.value
    || isControl.value || isReportes.value || currentRoute('admin.*')
)
</script>

<template>
  <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
    <div
      v-if="!collapsed"
      class="px-2 pt-1 pb-2 text-[11px] font-semibold tracking-wider uppercase"
      style="color: rgb(var(--text-muted))"
    >
      Principal
    </div>

    <SidebarLink
      :href="routeSafe('dashboard')"
      :active="currentRoute('dashboard')"
      :collapsed="collapsed"
      @click="onNavigate"
    >
      <template #icon><Icon name="dashboard" /></template>
      Panel
    </SidebarLink>

    <SidebarLink
      v-if="can('expedientes.ver') && hasRoute('expedientes.index')"
      :href="routeSafe('expedientes.index')"
      :active="isExpedientes"
      :collapsed="collapsed"
      @click="onNavigate"
    >
      <template #icon><Icon name="document" /></template>
      Expedientes
    </SidebarLink>

    <SidebarGroup
      v-if="inExpedienteContext"
      title="Expediente actual"
      :open="groups.expediente"
      :collapsed="collapsed"
      :active-within="inExpedienteContext"
      @toggle="toggleGroup('expediente')"
    >
      <template #icon><Icon name="folderOpen" /></template>

      <SidebarLink
        :href="routeSafe('expedientes.show', expedienteId)"
        :active="isExpResumen"
        :collapsed="collapsed"
        @click="onNavigate"
      >
        Resumen
      </SidebarLink>
      <SidebarLink
        v-if="can('documentos.ver')"
        :href="routeSafe('expedientes.documentos.index', expedienteId)"
        :active="isExpDocs"
        :collapsed="collapsed"
        @click="onNavigate"
      >
        Documentos
      </SidebarLink>
      <SidebarLink
        v-if="can('evaluaciones.ver')"
        :href="routeSafe('expedientes.evaluaciones.show', expedienteId)"
        :active="isExpEval"
        :collapsed="collapsed"
        @click="onNavigate"
      >
        Evaluación
      </SidebarLink>
      <SidebarLink
        v-if="can('armados.ver')"
        :href="routeSafe('expedientes.armado.show', expedienteId)"
        :active="isExpArmado"
        :collapsed="collapsed"
        @click="onNavigate"
      >
        Armado PDF
      </SidebarLink>
      <SidebarLink
        v-if="can('validaciones.ver')"
        :href="routeSafe('expedientes.validaciones.show', expedienteId)"
        :active="isExpValid"
        :collapsed="collapsed"
        @click="onNavigate"
      >
        Validación
      </SidebarLink>
      <SidebarLink
        v-if="can('expedientes.ver_historial')"
        :href="routeSafe('expedientes.historial.show', expedienteId)"
        :active="isExpHist"
        :collapsed="collapsed"
        @click="onNavigate"
      >
        Historial
      </SidebarLink>
    </SidebarGroup>

    <div v-if="canSeeAdminGroup" class="pt-2">
      <div
        v-if="!collapsed"
        class="px-2 pt-2 pb-2 text-[11px] font-semibold tracking-wider uppercase"
        style="color: rgb(var(--text-muted))"
      >
        Administración
      </div>

      <SidebarGroup
        title="Administración"
        :open="groups.admin"
        :collapsed="collapsed"
        :active-within="adminGroupActiveWithin"
        @toggle="toggleGroup('admin')"
      >
        <template #icon><Icon name="settings" /></template>

        <SidebarLink
          v-if="can('usuarios.ver')"
          :href="routeSafe('admin.users.index')"
          :active="isAdminUsers"
          :collapsed="collapsed"
          @click="onNavigate"
        >
          Usuarios
        </SidebarLink>
        <SidebarLink
          v-if="can('roles.ver')"
          :href="routeSafe('admin.roles.index')"
          :active="isAdminRoles"
          :collapsed="collapsed"
          @click="onNavigate"
        >
          Roles
        </SidebarLink>
        <SidebarLink
          v-if="can('auditoria.ver') && hasRoute('auditoria.index')"
          :href="routeSafe('auditoria.index')"
          :active="isAuditoria"
          :collapsed="collapsed"
          @click="onNavigate"
        >
          <template #icon><Icon name="clock" /></template>
          Registro de actividad
        </SidebarLink>
        <SidebarLink
          v-if="can('auditoria.ver') && hasRoute('control.index')"
          :href="routeSafe('control.index')"
          :active="isControl"
          :collapsed="collapsed"
          @click="onNavigate"
        >
          <template #icon><Icon name="sliders" /></template>
          Control
        </SidebarLink>
        <SidebarLink
          v-if="can('reportes.ver') && hasRoute('reportes.index')"
          :href="routeSafe('reportes.index')"
          :active="isReportes"
          :collapsed="collapsed"
          @click="onNavigate"
        >
          <template #icon><Icon name="bars" /></template>
          Reportes
        </SidebarLink>
      </SidebarGroup>
    </div>
  </nav>
</template>
