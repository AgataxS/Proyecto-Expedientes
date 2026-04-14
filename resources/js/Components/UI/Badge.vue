<script setup>
defineProps({
  variant: { type: String, default: 'soft' },
  // soft | default | dark | success | warning | danger | info
})
</script>

<template>
  <span
    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
    :class="{
      'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 ring-slate-200 dark:ring-slate-700': variant === 'default',
      'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 ring-slate-200 dark:ring-slate-700': variant === 'soft',
      'bg-slate-900 dark:bg-slate-200 text-white dark:text-slate-900 ring-slate-900 dark:ring-slate-200': variant === 'dark',

      'bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 ring-emerald-200 dark:ring-emerald-800': variant === 'success',
      'bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 ring-amber-200 dark:ring-amber-800': variant === 'warning',
      'bg-rose-50 dark:bg-rose-950 text-rose-700 dark:text-rose-400 ring-rose-200 dark:ring-rose-800': variant === 'danger',
      'bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-400 ring-sky-200 dark:ring-sky-800': variant === 'info',
    }"
  >
    <slot />
  </span>
</template>
