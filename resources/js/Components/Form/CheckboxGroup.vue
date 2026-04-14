<script setup>
const props = defineProps({
  modelValue: { type: Array, default: () => [] }, // array de strings
  label: String,
  items: { type: Array, default: () => [] }, // [{label, value}]
  error: String,
})

const emit = defineEmits(['update:modelValue'])

const isChecked = (val) => (props.modelValue ?? []).includes(val)

const toggle = (val) => {
  const current = Array.isArray(props.modelValue) ? [...props.modelValue] : []
  const i = current.indexOf(val)
  if (i >= 0) current.splice(i, 1)
  else current.push(val)
  emit('update:modelValue', current)
}
</script>

<template>
  <div class="space-y-2">
    <label v-if="label" class="block text-sm font-medium text-gray-700">{{ label }}</label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
      <label v-for="it in items" :key="it.value" class="flex items-center gap-2 p-2 rounded border">
        <input
          type="checkbox"
          class="rounded"
          :checked="isChecked(it.value)"
          @change="toggle(it.value)"
        />
        <span class="text-sm text-gray-800">{{ it.label }}</span>
      </label>
    </div>

    <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
  </div>
</template>
