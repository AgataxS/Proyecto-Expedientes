<script setup>
defineProps({
  modelValue: { type: [String, Number], default: '' },
  label: { type: String, default: '' },
  type: { type: String, default: 'text' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
  placeholder: { type: String, default: '' },
  disabled: { type: Boolean, default: false },
  hint: { type: String, default: '' },
})

defineEmits(['update:modelValue'])
</script>

<template>
  <div class="space-y-1.5">
    <label v-if="label" class="block text-sm font-medium" style="color: rgb(var(--text-secondary))">
      {{ label }}
      <span v-if="required" class="text-rose-600 dark:text-rose-400">*</span>
    </label>

    <input
      :type="type"
      class="ui-input"
      :class="[
        error
          ? 'border-rose-300 dark:border-rose-700 focus:border-rose-400'
          : '',
        disabled ? 'opacity-50 cursor-not-allowed' : ''
      ]"
      :placeholder="placeholder"
      :disabled="disabled"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <p v-if="hint && !error" class="text-xs" style="color: rgb(var(--text-muted))">{{ hint }}</p>
    <p v-if="error" class="text-sm text-rose-600 dark:text-rose-400">{{ error }}</p>
  </div>
</template>
