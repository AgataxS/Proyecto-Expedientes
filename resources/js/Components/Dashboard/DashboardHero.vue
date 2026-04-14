<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Icon from '@/Components/UI/Icon.vue'
import { hasRoute, routeSafe } from '@/composables/useRouteHelpers'

const props = defineProps({
  kpis: { type: Object, required: true },
})

const page = usePage()
const user = computed(() => page.props?.auth?.user ?? null)
const permissions = computed(() => user.value?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const nowText = computed(() => {
  try {
    return new Intl.DateTimeFormat('es-BO', {
      weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
    })
      .format(new Date())
      .replace(/^\w/, (c) => c.toUpperCase())
  } catch { return '' }
})

const atajos = computed(() => [
  {
    key: 'nuevoExp',
    label: 'Nuevo expediente',
    desc: 'Registrar solicitud y datos base',
    href: routeSafe('expedientes.create'),
    show: can('expedientes.crear') && hasRoute('expedientes.create'),
    icon: 'document',
  },
  {
    key: 'verExp',
    label: 'Expedientes',
    desc: 'Listado y seguimiento',
    href: routeSafe('expedientes.index'),
    show: can('expedientes.ver') && hasRoute('expedientes.index'),
    icon: 'folder',
  },
  {
    key: 'control',
    label: 'Control',
    desc: 'Trazabilidad por expediente',
    href: routeSafe('control.index'),
    show: can('auditoria.ver') && hasRoute('control.index'),
    icon: 'sliders',
  },
  {
    key: 'aud',
    label: 'Registro de actividad',
    desc: 'Trazabilidad transversal',
    href: routeSafe('auditoria.index'),
    show: can('auditoria.ver') && hasRoute('auditoria.index'),
    icon: 'clock',
  },
  {
    key: 'adminUsers',
    label: 'Usuarios',
    desc: 'Gestión de acceso',
    href: routeSafe('admin.users.index'),
    show: can('usuarios.ver') && hasRoute('admin.users.index'),
    icon: 'users',
  },
].filter((i) => i.show))

const hasAlerts = computed(() =>
  props.kpis.bloqueados || props.kpis.obs_pendientes
  || props.kpis.pendientes_validacion || props.kpis.documentos_pendientes
)
</script>

<template>
  <div class="card overflow-hidden">
    <div class="relative px-5 py-5 sm:px-6 sm:py-6">
      <div
        class="absolute inset-0"
        style="background: linear-gradient(135deg, rgb(var(--brand) / 0.04) 0%, rgb(var(--surface-card)) 40%, rgb(var(--accent) / 0.03) 100%)"
      />
      <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full blur-2xl" style="background: rgb(var(--brand) / 0.08)" />
      <div class="absolute -left-16 -bottom-16 h-48 w-48 rounded-full blur-2xl" style="background: rgb(var(--accent) / 0.06)" />

      <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <div class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Panel</div>
          <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
            <h1 class="text-xl sm:text-2xl font-semibold text-slate-900">
              Hola, {{ user?.name ?? 'Usuario' }}
            </h1>
            <span class="text-sm text-slate-600">· {{ nowText }}</span>
          </div>
          <p class="mt-2 text-sm text-slate-600">
            Vista rápida del estado operativo y acciones prioritarias.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <Link
            v-if="can('expedientes.crear') && hasRoute('expedientes.create')"
            :href="routeSafe('expedientes.create')"
            class="btn-brand"
          >
            <Icon name="plus" />
            Nuevo expediente
          </Link>
          <Link
            v-if="can('expedientes.ver') && hasRoute('expedientes.index')"
            :href="routeSafe('expedientes.index')"
            class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold bg-white text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50 shadow-sm"
          >
            <Icon name="folder" />
            Ver expedientes
          </Link>
        </div>
      </div>

      <div v-if="atajos.length" class="relative mt-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <Link v-for="a in atajos" :key="a.key" :href="a.href" class="group card-interactive p-3">
          <div class="flex items-center gap-3">
            <div
              class="h-9 w-9 shrink-0 rounded-xl text-white grid place-items-center shadow-sm"
              style="background: rgb(var(--brand))"
            >
              <Icon :name="a.icon" size="16" />
            </div>
            <div class="min-w-0">
              <div class="text-sm font-semibold text-slate-900 group-hover:underline truncate">{{ a.label }}</div>
              <div class="text-xs text-slate-500 truncate">{{ a.desc }}</div>
            </div>
          </div>
        </Link>
      </div>
    </div>

    <div v-if="hasAlerts" class="border-t border-slate-200 bg-slate-50 px-5 py-3 sm:px-6">
      <div class="flex flex-wrap items-center gap-2 text-sm">
        <span class="font-semibold text-slate-900">Alertas:</span>
        <span v-if="kpis.documentos_pendientes" class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 ring-1 ring-amber-200 bg-amber-50">
          <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse" />
          <span class="text-amber-800">Docs. pendientes:</span>
          <span class="font-bold text-amber-900">{{ kpis.documentos_pendientes }}</span>
        </span>
        <span v-if="kpis.obs_pendientes" class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 ring-1 ring-orange-200 bg-orange-50">
          <span class="h-2 w-2 rounded-full bg-orange-500 animate-pulse" />
          <span class="text-orange-800">Obs. pendientes:</span>
          <span class="font-bold text-orange-900">{{ kpis.obs_pendientes }}</span>
        </span>
        <span
          v-if="kpis.pendientes_validacion"
          class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 ring-1 bg-sky-50"
          style="--tw-ring-color: rgb(var(--brand) / 0.3)"
        >
          <span class="h-2 w-2 rounded-full animate-pulse" style="background: rgb(var(--brand))" />
          <span style="color: rgb(var(--brand))">Pend. validación:</span>
          <span class="font-bold text-slate-900">{{ kpis.pendientes_validacion }}</span>
        </span>
        <span v-if="kpis.bloqueados" class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 ring-1 ring-rose-200 bg-rose-50">
          <span class="h-2 w-2 rounded-full bg-rose-600 animate-pulse" />
          <span class="text-rose-800">Bloqueados:</span>
          <span class="font-bold text-rose-900">{{ kpis.bloqueados }}</span>
        </span>
      </div>
    </div>
  </div>
</template>
