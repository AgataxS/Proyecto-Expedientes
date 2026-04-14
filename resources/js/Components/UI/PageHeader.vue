<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  kicker: { type: String, default: '' },
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
  backHref: { type: String, default: '' },
  backLabel: { type: String, default: 'Volver' },
})
</script>

<template>
  <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
    <div class="min-w-0">
      <div class="flex items-center gap-3">
        <Link
          v-if="backHref"
          :href="backHref"
          class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium
                 text-gray-700 dark:text-slate-300 ring-1 ring-inset ring-gray-200 dark:ring-slate-700
                 hover:bg-gray-50 dark:hover:bg-slate-800"
        >
          <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M12.707 15.707a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414l5-5a1 1 0 111.414 1.414L8.414 10l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
          </svg>
          {{ backLabel }}
        </Link>

        <div v-if="kicker" class="text-xs font-medium" style="color: rgb(var(--text-muted))">{{ kicker }}</div>
      </div>

      <h1 class="mt-2 text-xl font-semibold truncate" style="color: rgb(var(--text-primary))">{{ title }}</h1>
      <p v-if="subtitle" class="mt-1 text-sm" style="color: rgb(var(--text-secondary))">{{ subtitle }}</p>
    </div>

    <div class="flex items-center gap-2">
      <slot name="actions" />
    </div>
  </div>
</template>
