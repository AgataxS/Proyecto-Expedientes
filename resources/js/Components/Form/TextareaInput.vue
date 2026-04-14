<script setup>
const props = defineProps({
  modelValue: { type: String, default: '' },
  label: { type: String, default: '' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
  placeholder: { type: String, default: '' },
  rows: { type: [Number, String], default: 4 },
  disabled: { type: Boolean, default: false },
  hint: { type: String, default: '' },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="space-y-1.5">
    <label v-if="label" class="block text-sm font-medium" style="color: rgb(var(--text-secondary))">
      {{ label }}
      <span v-if="required" class="text-rose-600 dark:text-rose-400">*</span>
    </label>

    <textarea
      class="ui-textarea"
      :class="[
        error
          ? 'border-rose-300 dark:border-rose-700 focus:border-rose-400'
          : '',
        disabled ? 'opacity-50 cursor-not-allowed' : ''
      ]"
      :rows="rows"
      :placeholder="placeholder"
      :disabled="disabled"
      :value="modelValue"
      @input="emit('update:modelValue', $event.target.value)"
    />

    <p v-if="hint && !error" class="text-xs" style="color: rgb(var(--text-muted))">{{ hint }}</p>
    <p v-if="error" class="text-sm text-rose-600 dark:text-rose-400">{{ error }}</p>
  </div>
</template>
