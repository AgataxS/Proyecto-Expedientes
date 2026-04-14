<script setup>
import { ref, onMounted, watch } from 'vue'

const props = defineProps({
  type: { type: String, default: 'info' },
  message: { type: String, default: '' },
  dismissible: { type: Boolean, default: true },
  autoDismiss: { type: Number, default: 0 },
})

const open = ref(true)
const leaving = ref(false)

const dismiss = () => {
  leaving.value = true
  setTimeout(() => { open.value = false }, 300)
}

const startAutoDismiss = () => {
  if (props.autoDismiss > 0) {
    setTimeout(dismiss, props.autoDismiss)
  }
}

onMounted(startAutoDismiss)
watch(() => props.message, () => { open.value = true; leaving.value = false; startAutoDismiss() })

const styles = {
  success: { bg: 'bg-emerald-50 dark:bg-emerald-950/50', text: 'text-emerald-800 dark:text-emerald-300', ring: 'ring-emerald-200 dark:ring-emerald-800', icon: 'text-emerald-500 dark:text-emerald-400', bar: 'bg-emerald-500' },
  error: { bg: 'bg-red-50 dark:bg-red-950/50', text: 'text-red-800 dark:text-red-300', ring: 'ring-red-200 dark:ring-red-800', icon: 'text-red-500 dark:text-red-400', bar: 'bg-red-500' },
  warning: { bg: 'bg-amber-50 dark:bg-amber-950/50', text: 'text-amber-800 dark:text-amber-300', ring: 'ring-amber-200 dark:ring-amber-800', icon: 'text-amber-500 dark:text-amber-400', bar: 'bg-amber-500' },
  info: { bg: 'bg-sky-50 dark:bg-sky-950/50', text: 'text-sky-800 dark:text-sky-300', ring: 'ring-sky-200 dark:ring-sky-800', icon: 'text-sky-500 dark:text-sky-400', bar: 'bg-sky-500' },
}

const iconPaths = {
  success: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
  error: 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z',
  warning: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
  info: 'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z',
}

const s = (t) => styles[t] || styles.info
</script>

<template>
  <Transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="opacity-0 -translate-y-2"
    enter-to-class="opacity-100 translate-y-0"
    leave-active-class="transition duration-300 ease-in"
    leave-from-class="opacity-100 translate-y-0"
    leave-to-class="opacity-0 -translate-y-2"
  >
    <div
      v-if="open && message"
      class="rounded-xl ring-1 ring-inset overflow-hidden"
      :class="[s(type).bg, s(type).ring, leaving ? 'opacity-0 -translate-y-2' : '']"
    >
      <div class="flex items-start gap-3 p-4">
        <svg class="h-5 w-5 shrink-0 mt-0.5" :class="s(type).icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" :d="iconPaths[type] || iconPaths.info" />
        </svg>

        <div class="flex-1 min-w-0">
          <div class="text-sm font-medium leading-6" :class="s(type).text">
            {{ message }}
          </div>
        </div>

        <button
          v-if="dismissible"
          type="button"
          class="shrink-0 rounded-lg p-1 transition-colors hover:bg-black/5"
          :class="s(type).text"
          @click="dismiss"
          title="Cerrar"
        >
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div v-if="autoDismiss > 0" class="h-0.5 w-full" :class="s(type).bar" :style="{ animation: `shrink ${autoDismiss}ms linear forwards` }" />
    </div>
  </Transition>
</template>

<style scoped>
@keyframes shrink {
  from { width: 100%; }
  to { width: 0%; }
}
</style>
