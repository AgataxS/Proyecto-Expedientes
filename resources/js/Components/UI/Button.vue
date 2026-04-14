<script setup>
import { computed, useAttrs } from 'vue'
import { Link } from '@inertiajs/vue3'

defineOptions({ inheritAttrs: false })

const attrs = useAttrs()

const props = defineProps({
  variant: { type: String, default: 'secondary' },
  type: { type: String, default: null },
  disabled: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
  size: { type: String, default: 'md' },
  href: { type: String, default: null },
  block: { type: Boolean, default: false },
})

const isLink = computed(() => !!props.href)
const isDisabled = computed(() => props.disabled || props.loading)

const base =
  'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition ' +
  'focus:outline-none focus:ring-2 focus:ring-slate-900/15 ' +
  'disabled:opacity-60 disabled:cursor-not-allowed'

const sizes = {
  sm: 'px-3 py-1.5 text-sm',
  md: 'px-4 py-2 text-sm',
  lg: 'px-5 py-2.5 text-sm',
}

const variants = {
  primary: 'bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 hover:bg-black dark:hover:bg-white shadow-sm',
  secondary: 'bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-200 ring-1 ring-inset ring-slate-200 dark:ring-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700',
  danger: 'bg-rose-600 dark:bg-rose-700 text-white hover:bg-rose-700 dark:hover:bg-rose-600 shadow-sm',
  soft: 'bg-slate-900/5 dark:bg-slate-100/10 text-slate-900 dark:text-slate-200 hover:bg-slate-900/10 dark:hover:bg-slate-100/15 ring-1 ring-inset ring-slate-200/60 dark:ring-slate-700/60',
  ghost: 'bg-transparent text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700',
}

const classes = computed(() => {
  const cls = [
    base,
    sizes[props.size] ?? sizes.md,
    variants[props.variant] ?? variants.secondary,
    props.block ? 'w-full' : '',
    isLink.value && isDisabled.value ? 'pointer-events-none opacity-60 cursor-not-allowed' : '',
  ]
  return cls.filter(Boolean).join(' ')
})

const forwardedAttrs = computed(() => {
  const { class: _c, disabled: _d, href: _h, type: _t, ...rest } = attrs
  return rest
})

const resolvedType = computed(() => props.type ?? undefined)
</script>

<template>
  <component
    :is="isLink ? Link : 'button'"
    v-bind="forwardedAttrs"
    :href="isLink ? href : undefined"
    :type="!isLink ? resolvedType : undefined"
    :disabled="!isLink ? isDisabled : undefined"
    :aria-disabled="isLink && isDisabled ? 'true' : undefined"
    :aria-busy="loading ? 'true' : undefined"
    :class="[classes, attrs.class]"
  >
    <svg
      v-if="loading"
      class="h-4 w-4 animate-spin"
      viewBox="0 0 24 24"
      fill="none"
      aria-hidden="true"
    >
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 0 1 8-8v2a6 6 0 0 0-6 6H4Z"
      />
    </svg>

    <slot />
  </component>
</template>
