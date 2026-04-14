<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Badge from '@/Components/UI/Badge.vue'

const props = defineProps({
  expediente: { type: Object, required: true },
  counts: { type: Object, default: () => ({}) },
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const hasRoute = (name) => {
  try { return route().has(name) } catch { return true }
}
const r = (name, params) => {
  if (!name || !hasRoute(name)) return '#'
  try { return route(name, params) } catch { return '#' }
}
const isCurrent = (pattern) => {
  try { return route().current(pattern) } catch { return false }
}

const bloqueado = computed(() => !!props.expediente?.bloqueado)
const validacionEstado = computed(() => props.expediente?.validacion_estado ?? 'PENDIENTE')

const validacionBadge = computed(() => {
  if (validacionEstado.value === 'APROBADO') return { text: 'APROBADO', variant: 'success' }
  if (validacionEstado.value === 'RECHAZADO') return { text: 'RECHAZADO', variant: 'danger' }
  return { text: 'PENDIENTE', variant: 'soft' }
})

const id = computed(() => props.expediente?.id)

const compactCode = computed(() => props.expediente?.codigo ?? `Expediente #${id.value}`)

const tabs = computed(() => {
  const all = [
    {
      key: 'resumen',
      label: 'Resumen',
      href: r('expedientes.show', id.value),
      active: isCurrent('expedientes.show'),
      show: can('expedientes.ver') && hasRoute('expedientes.show'),
      icon: 'home',
      count: null,
    },
    {
      key: 'documentos',
      label: 'Documentos',
      href: r('expedientes.documentos.index', id.value),
      active: isCurrent('expedientes.documentos.*') || isCurrent('documentos.versiones.*'),
      show: can('documentos.ver') && hasRoute('expedientes.documentos.index'),
      icon: 'file',
      count: props.counts?.documentos ?? null,
    },
    {
      key: 'evaluaciones',
      label: 'Evaluación',
      href: r('expedientes.evaluaciones.show', id.value),
      active: isCurrent('expedientes.evaluaciones.*') || isCurrent('expedientes.observaciones.*'),
      show: can('evaluaciones.ver') && hasRoute('expedientes.evaluaciones.show'),
      icon: 'check',
      count: props.counts?.observaciones ?? null,
    },
    {
      key: 'armado',
      label: 'Armado',
      href: r('expedientes.armado.show', id.value),
      active: isCurrent('expedientes.armado.*'),
      show: can('armados.ver') && hasRoute('expedientes.armado.show'),
      icon: 'pdf',
      count: props.counts?.armados ?? null,
    },
    {
      key: 'validaciones',
      label: 'Validación',
      href: r('expedientes.validaciones.show', id.value),
      active: isCurrent('expedientes.validaciones.*'),
      show: can('validaciones.ver') && hasRoute('expedientes.validaciones.show'),
      icon: 'shield',
      count: props.counts?.validaciones ?? null,
    },
    {
      key: 'historial',
      label: 'Historial',
      href: r('expedientes.historial.show', id.value),
      active: isCurrent('expedientes.historial.*'),
      show: can('expedientes.ver_historial') && hasRoute('expedientes.historial.show'),
      icon: 'clock',
      count: null,
    },
  ]

  return all.filter((x) => x.show)
})

const tabOuter = (active) =>
  active
    ? 'tab-active shadow-sm'
    : 'tab-inactive'

const tabIcon = (active) =>
  active ? 'text-white/95' : 'tab-icon-inactive'

const tabBadge = (active) =>
  active
    ? 'bg-white/15 text-white ring-1 ring-inset ring-white/20'
    : 'tab-badge-inactive ring-1 ring-inset'

const fmtCount = (n) => {
  const v = Number(n)
  if (!Number.isFinite(v)) return null
  if (v > 99) return '99+'
  return String(v)
}

const iconPath = (name) => {
  if (name === 'home') return 'M3 10.5 12 3l9 7.5V21a2 2 0 0 1-2 2h-5v-7H10v7H5a2 2 0 0 1-2-2v-10.5Z'
  if (name === 'file') return 'M7 3h7l5 5v13a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 1.5V8h3.5L14 4.5Z'
  if (name === 'check') return 'M9 12.5 6.8 10.3l-1.4 1.4L9 15.3l9.6-9.6-1.4-1.4L9 12.5Z'
  if (name === 'pdf') return 'M7 2h7l5 5v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm7 1.5V7h3.5L14 3.5Z'
  if (name === 'shield') return 'M12 2 20 6v6c0 5-3.4 9.4-8 10-4.6-.6-8-5-8-10V6l8-4Z'
  if (name === 'trace') return 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 1 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z'
  if (name === 'clock') return 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 5h-2v6l5 3 1-1.7-4-2.3Z'
  return 'M3 13h8V3H3v10Zm10 8h8V11h-8v10ZM3 21h8v-6H3v6Zm10-18v6h8V3h-8Z'
}
</script>

<template>
  <div class="card overflow-hidden">
    <div class="card-body py-4">
      <!-- Header -->
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">
              {{ compactCode }}
            </div>

            <Badge :variant="validacionBadge.variant">{{ validacionBadge.text }}</Badge>
            <Badge v-if="bloqueado" variant="dark">BLOQUEADO</Badge>

            <span v-else class="pill pill-slate">
              <span class="h-2 w-2 rounded-full bg-emerald-600" />
              Sin bloqueo
            </span>
          </div>

          <div class="mt-2 text-sm text-slate-700 truncate">
            <span class="font-semibold text-slate-900">{{ expediente.solicitante ?? '—' }}</span>
            <span v-if="expediente.entidad" class="text-slate-500"> · {{ expediente.entidad }}</span>
          </div>
        </div>

        <!-- Hint bloqueado -->
        <div v-if="bloqueado" class="rounded-2xl bg-rose-50 ring-1 ring-rose-200 px-4 py-3">
          <div class="text-sm font-semibold text-rose-900">Acciones restringidas</div>
          <div class="text-sm text-rose-800/90">
            El expediente está bloqueado por validación.
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <div class="mt-4 -mx-1">
        <nav class="flex gap-2 overflow-x-auto px-1 pb-1">
          <Link
            v-for="t in tabs"
            :key="t.key"
            :href="t.href"
            class="group inline-flex items-center gap-2 rounded-2xl px-3 py-2 text-sm font-semibold
                   transition ring-1 ring-inset whitespace-nowrap"
            :class="tabOuter(t.active)"
          >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" :class="tabIcon(t.active)">
              <path :d="iconPath(t.icon)" />
            </svg>

            <span>{{ t.label }}</span>

            <span
              v-if="fmtCount(t.count) !== null"
              class="ml-1 inline-flex min-w-[34px] justify-center rounded-full px-2 py-0.5 text-[11px] font-semibold"
              :class="tabBadge(t.active)"
            >
              {{ fmtCount(t.count) }}
            </span>
          </Link>
        </nav>

        <div class="mt-2 h-px" style="background-color: rgb(var(--border) / 0.7)" />
      </div>
    </div>
  </div>
</template>
