<script setup>
import { computed } from 'vue'
import { iconDef } from '@/composables/useIconPaths'

const props = defineProps({
  name: { type: String, required: true },
  size: { type: [String, Number], default: 20 },
  strokeWidth: { type: [String, Number], default: 1.5 },
})

const def = computed(() => iconDef(props.name))
const isStroke = computed(() => def.value?.isStroke ?? false)
const paths = computed(() => {
  if (!def.value) return []
  return isStroke.value ? def.value.strokePaths : def.value.fillPaths
})
</script>

<template>
  <svg
    v-if="def"
    :width="size"
    :height="size"
    viewBox="0 0 24 24"
    :fill="isStroke ? 'none' : 'currentColor'"
    :stroke="isStroke ? 'currentColor' : undefined"
    :stroke-width="isStroke ? strokeWidth : undefined"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
  >
    <path v-for="(d, i) in paths" :key="i" :d="d" />
  </svg>
</template>
