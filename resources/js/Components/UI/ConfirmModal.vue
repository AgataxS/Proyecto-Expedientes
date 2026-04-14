<script setup>
import { ref, watch } from 'vue'
import Button from '@/Components/UI/Button.vue'

const props = defineProps({
  show: { type: Boolean, default: false },
  title: { type: String, default: '¿Confirmar acción?' },
  message: { type: String, default: '¿Estás seguro de que deseas continuar?' },
  confirmLabel: { type: String, default: 'Confirmar' },
  cancelLabel: { type: String, default: 'Cancelar' },
  variant: { type: String, default: 'danger' }, // danger | warning | primary
  processing: { type: Boolean, default: false },
})

const emit = defineEmits(['confirm', 'cancel'])

const iconPath = {
  danger: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
  warning: 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z',
  primary: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
}

const iconColor = {
  danger: 'text-rose-600 dark:text-rose-400',
  warning: 'text-amber-600 dark:text-amber-400',
  primary: 'text-emerald-600 dark:text-emerald-400',
}

const iconBg = {
  danger: 'bg-rose-100 dark:bg-rose-900/30',
  warning: 'bg-amber-100 dark:bg-amber-900/30',
  primary: 'bg-emerald-100 dark:bg-emerald-900/30',
}
</script>

<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="show" class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="emit('cancel')" />

        <!-- Modal -->
        <Transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="opacity-0 scale-95 translate-y-2"
          enter-to-class="opacity-100 scale-100 translate-y-0"
          leave-active-class="transition duration-150 ease-in"
          leave-from-class="opacity-100 scale-100"
          leave-to-class="opacity-0 scale-95"
        >
          <div
            v-if="show"
            class="relative w-full max-w-md rounded-2xl shadow-xl ring-1 p-6"
            style="background-color: rgb(var(--surface-card)); --tw-ring-color: rgb(var(--border) / 0.7);"
          >
            <div class="flex items-start gap-4">
              <!-- Icono -->
              <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl" :class="iconBg[variant]">
                <svg class="h-5 w-5" :class="iconColor[variant]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" :d="iconPath[variant]" />
                </svg>
              </div>

              <div class="flex-1 min-w-0">
                <h3 class="text-base font-semibold" style="color: rgb(var(--text-primary))">{{ title }}</h3>
                <p class="mt-1.5 text-sm" style="color: rgb(var(--text-secondary))">{{ message }}</p>
              </div>
            </div>

            <!-- Slot para contenido extra (formularios inline, etc.) -->
            <div v-if="$slots.default" class="mt-4">
              <slot />
            </div>

            <!-- Botones -->
            <div class="mt-5 flex items-center justify-end gap-2">
              <Button variant="secondary" @click="emit('cancel')" :disabled="processing">{{ cancelLabel }}</Button>
              <Button :variant="variant === 'primary' ? 'primary' : 'danger'" @click="emit('confirm')" :disabled="processing" :loading="processing">{{ confirmLabel }}</Button>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>
