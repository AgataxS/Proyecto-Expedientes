<script setup>
import { Link } from '@inertiajs/vue3'
import Icon from '@/Components/UI/Icon.vue'
import { routeSafe } from '@/composables/useRouteHelpers'

defineProps({
  showText: { type: Boolean, default: true },
  actionIcon: { type: String, default: null },
})

defineEmits(['action', 'navigate'])

const LOGO_SRC = '/brand/logo.png'
</script>

<template>
  <div
    class="h-16 flex items-center justify-between px-4"
    style="border-bottom: 1px solid rgb(var(--border) / 0.7);"
  >
    <Link :href="routeSafe('dashboard')" class="flex items-center gap-3" @click="$emit('navigate')">
      <div class="h-9 w-9 rounded-xl grid place-items-center" style="background: rgb(var(--brand) / 0.1)">
        <img :src="LOGO_SRC" alt="Logo" class="h-7 w-7 object-contain" />
      </div>
      <div v-if="showText" class="leading-tight">
        <div class="text-sm font-bold" style="color: rgb(var(--text-primary))">VLPHARMA</div>
        <div class="text-xs" style="color: rgb(var(--text-muted))">Expedientes Regulatorios</div>
      </div>
    </Link>

    <button
      v-if="actionIcon"
      type="button"
      class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400"
      @click="$emit('action')"
    >
      <Icon :name="actionIcon" />
    </button>
  </div>
</template>
