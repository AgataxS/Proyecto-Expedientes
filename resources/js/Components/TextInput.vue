<script setup>
defineOptions({ inheritAttrs: false })

defineProps({
    modelValue: {
        type: [String, Number],
        default: '',
    },
})

defineEmits(['update:modelValue'])
</script>

<template>
    <input
        v-bind="$attrs"
        class="rounded-xl border border-slate-300 bg-white
               text-slate-900 placeholder:text-slate-400
               shadow-sm shadow-black/5
               focus:border-[rgb(var(--brand))] focus:ring-2 focus:ring-[rgb(var(--brand))]/25
               disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
    />
</template>
