<script setup>
const props = defineProps({
  errors: { type: Object, default: () => ({}) },
})

const messages = () => Object.values(props.errors || {}).filter(Boolean)
</script>

<template>
  <div v-if="messages().length" class="rounded-xl bg-red-50 p-4 text-red-800 ring-1 ring-inset ring-red-200">
    <div class="text-sm font-semibold">Revisa los campos marcados</div>
    <ul class="mt-2 list-disc pl-5 text-sm">
      <li v-for="(m, idx) in messages()" :key="idx">{{ m }}</li>
    </ul>
  </div>
</template>
