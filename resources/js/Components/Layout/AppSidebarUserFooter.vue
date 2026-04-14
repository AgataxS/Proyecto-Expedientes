<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

defineProps({
  collapsed: { type: Boolean, default: false },
})

const page = usePage()
const user = computed(() => page.props?.auth?.user ?? null)
const initial = computed(() => (user.value?.name ?? 'U').slice(0, 1).toUpperCase())
</script>

<template>
  <div class="p-3" style="border-top: 1px solid rgb(var(--border) / 0.7);">
    <div
      class="flex items-center gap-3 rounded-xl px-3 py-2.5"
      :class="collapsed ? 'justify-center' : ''"
      style="background-color: rgb(var(--surface-raised) / 0.6);"
    >
      <div
        class="h-9 w-9 rounded-full text-white grid place-items-center text-sm font-semibold"
        style="background: rgb(var(--brand))"
      >
        {{ initial }}
      </div>
      <div v-if="!collapsed" class="min-w-0">
        <div class="truncate text-sm font-semibold" style="color: rgb(var(--text-primary))">
          {{ user?.name ?? '' }}
        </div>
        <div class="truncate text-xs" style="color: rgb(var(--text-muted))">
          {{ user?.email ?? '' }}
        </div>
      </div>
    </div>
  </div>
</template>
