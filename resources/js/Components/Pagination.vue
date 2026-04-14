<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  links: { type: Array, default: () => [] },
  meta: { type: Object, default: () => ({}) }, // {from,to,total,last_page}
})

const clean = (raw) => {
  let s = String(raw ?? '')

  s = s.replace(/<[^>]*>/g, '')

  s = s
    .replace(/&laquo;|«/g, '')
    .replace(/&raquo;|»/g, '')
    .replace(/&hellip;/g, '…')
    .trim()

  if (s === '...') s = '…'

  const lower = s.toLowerCase()

  if (s === 'pagination.previous' || lower.includes('previous')) return 'Anterior'
  if (s === 'pagination.next' || lower.includes('next')) return 'Siguiente'
  if (lower === 'anterior' || lower === 'siguiente') return s

  return s
}

const normalizedLinks = computed(() =>
  (props.links ?? []).map((l, idx, arr) => {
    const label = clean(l.label)
    const isEllipsis = label === '…'
    const isPrev = idx === 0
    const isNext = idx === arr.length - 1
    return { ...l, _label: label, _isEllipsis: isEllipsis, _isPrev: isPrev, _isNext: isNext }
  })
)

const hasMultiplePages = computed(() => normalizedLinks.value.length > 3)

const lastPage = computed(() => props.meta?.last_page ?? null)

const showInfo = computed(() => {
  const total = props.meta?.total ?? null
  return total !== null && total > 0
})

const showNav = computed(() => {
  if (lastPage.value !== null) return lastPage.value > 1
  return hasMultiplePages.value
})

const info = computed(() => {
  const total = props.meta?.total ?? null
  if (!total) return null
  return {
    from: props.meta?.from ?? 0,
    to: props.meta?.to ?? 0,
    total,
  }
})
</script>

<template>
  <div v-if="showInfo || showNav" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="text-sm" style="color: rgb(var(--text-secondary))">
      <template v-if="info">
        Mostrando <span class="font-semibold" style="color: rgb(var(--text-primary))">{{ info.from }}</span>
        a <span class="font-semibold" style="color: rgb(var(--text-primary))">{{ info.to }}</span>
        de <span class="font-semibold" style="color: rgb(var(--text-primary))">{{ info.total }}</span>
      </template>
      <span v-else>Sin resultados</span>
    </div>

    <nav v-if="showNav" class="flex flex-wrap items-center gap-1" aria-label="Paginación">
      <template v-for="l in normalizedLinks" :key="l.url ?? l._label">
        <!-- Ellipsis -->
        <span
          v-if="l._isEllipsis"
          class="min-w-[40px] select-none rounded-xl px-3 py-2 text-center text-sm ring-1 ring-inset"
          style="color: rgb(var(--text-muted)); background-color: rgb(var(--surface-card)); --tw-ring-color: rgb(var(--border))"
        >
          {{ l._label }}
        </span>

        <!-- Link -->
        <Link
          v-else
          :href="l.url ?? ''"
          class="min-w-[40px] rounded-xl px-3 py-2 text-center text-sm transition ring-1 ring-inset focus:outline-none focus:ring-2 focus:ring-slate-300"
          :class="[
            l.active
              ? 'bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 ring-slate-900 dark:ring-slate-100 shadow-sm'
              : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 ring-slate-200 dark:ring-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700',
            !l.url ? 'pointer-events-none opacity-50' : '',
            (l._isPrev || l._isNext) ? 'px-4' : ''
          ]"
          :aria-current="l.active ? 'page' : undefined"
        >
          {{ l._label }}
        </Link>
      </template>
    </nav>
  </div>
</template>
