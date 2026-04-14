<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  href: { type: String, default: '#' },
  active: { type: Boolean, default: false },
  collapsed: { type: Boolean, default: false },
})
</script>

<template>
  <Link
    :href="href"
    class="group relative flex items-center gap-3 rounded-xl px-3 py-2 text-sm transition-all duration-200
           focus:outline-none focus:ring-2 focus:ring-[rgb(var(--brand)/0.2)]"
    :class="active
      ? 'font-semibold'
      : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-700/60'"
    :style="active ? 'background: rgb(var(--brand) / 0.08); color: rgb(var(--brand))' : ''"
    :title="collapsed ? ($slots.default?.()[0]?.children ?? '') : ''"
  >
    <!-- indicador activo -->
    <span
      v-if="active"
      class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full"
      style="background: rgb(var(--brand))"
    />

    <!-- icon -->
    <span
      class="grid h-8 w-8 shrink-0 place-items-center rounded-lg transition-colors duration-200"
      :class="active
        ? ''
        : 'text-slate-400 dark:text-slate-500 group-hover:text-slate-600 dark:group-hover:text-slate-300'"
      :style="active ? 'background: rgb(var(--brand) / 0.12); color: rgb(var(--brand))' : ''"
    >
      <slot name="icon">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z" opacity=".35"/>
          <path d="M15 2v5h5" />
        </svg>
      </slot>
    </span>

    <!-- label -->
    <span v-if="!collapsed" class="min-w-0 flex-1 truncate">
      <slot />
    </span>
  </Link>
</template>
