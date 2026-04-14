<script setup>
const props = defineProps({
  title: { type: String, required: true },
  open: { type: Boolean, default: false },
  collapsed: { type: Boolean, default: false },
  activeWithin: { type: Boolean, default: false },
})

const emit = defineEmits(['toggle'])
</script>

<template>
  <div class="space-y-1">
    <button
      type="button"
      class="group flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-sm font-semibold transition-all duration-200
             hover:bg-slate-100 dark:hover:bg-slate-700/60 focus:outline-none focus:ring-2 focus:ring-[rgb(var(--brand)/0.2)]"
      :class="activeWithin ? 'text-slate-900 dark:text-slate-100' : 'text-slate-500 dark:text-slate-400'"
      @click="emit('toggle')"
      :title="collapsed ? title : ''"
    >
      <span class="flex items-center gap-3">
        <span
          class="grid h-8 w-8 place-items-center rounded-lg transition-colors duration-200"
          :class="activeWithin
            ? ''
            : 'text-slate-400 dark:text-slate-500 group-hover:text-slate-600 dark:group-hover:text-slate-300'"
          :style="activeWithin ? 'background: rgb(var(--brand) / 0.12); color: rgb(var(--brand))' : ''"
        >
          <slot name="icon">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12 1a3 3 0 0 1 3 3v1a7 7 0 0 1 2.6 1.1l.7-.7a3 3 0 0 1 4.2 4.2l-.7.7A7 7 0 0 1 23 12a7 7 0 0 1-1.1 2.6l.7.7a3 3 0 0 1-4.2 4.2l-.7-.7A7 7 0 0 1 15 20v1a3 3 0 0 1-6 0v-1a7 7 0 0 1-2.6-1.1l-.7.7a3 3 0 0 1-4.2-4.2l.7-.7A7 7 0 0 1 1 12a7 7 0 0 1 1.1-2.6l-.7-.7a3 3 0 0 1 4.2-4.2l.7.7A7 7 0 0 1 9 5V4a3 3 0 0 1 3-3Z"/>
            </svg>
          </slot>
        </span>

        <span v-if="!collapsed" class="truncate">{{ title }}</span>
      </span>

      <svg
        v-if="!collapsed"
        class="h-4 w-4 text-slate-400 transition-transform duration-200"
        :class="open ? 'rotate-180' : ''"
        viewBox="0 0 20 20"
        fill="currentColor"
        aria-hidden="true"
      >
        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"/>
      </svg>
    </button>

    <div v-show="open && !collapsed" class="pl-1 space-y-1">
      <slot />
    </div>
  </div>
</template>
